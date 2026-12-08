<?php
if (!defined('ABSPATH')) exit;

/** Match names independent of punctuation, case and Kevin's credentials. */
function gtvafrik_team_name_key($name) {
    $name = preg_replace('/^(?:mr|mrs|ms|dr)\.?\s+/i', '', trim($name));
    $name = preg_replace('/\b(?:fimc|cmc)\b/i', '', $name);
    return strtolower(preg_replace('/[^a-z0-9]/i', '', $name));
}
/** Apply the supplied roster once, preserving subsequent dashboard edits. */
function gtvafrik_import_team_profiles() {
    if (get_option('gtvafrik_team_roster_20261002_v3') || !current_user_can('manage_options') || !current_user_can('upload_files')) return;
    $profiles = json_decode(file_get_contents(get_template_directory().'/inc/team-profiles.json'), true);
    if (!is_array($profiles)) return;
    require_once ABSPATH.'wp-admin/includes/file.php';
    require_once ABSPATH.'wp-admin/includes/media.php';
    require_once ABSPATH.'wp-admin/includes/image.php';
    $existing = get_posts(['post_type'=>'gtv_team','post_status'=>['publish','draft','pending','private','future'],'numberposts'=>-1]);
    $complete = true; $selected = [];
    foreach ($profiles as $profile) {
        $matches = [];
        foreach ($existing as $member) {
            if (get_post_meta($member->ID,'_gtv_roster_key',true) === $profile['key'] || gtvafrik_team_name_key($member->post_title) === gtvafrik_team_name_key($profile['name'])) $matches[]=$member->ID;
        }
        sort($matches, SORT_NUMERIC);
        if ($matches) {
            $selected[]=$matches[0];
            delete_post_meta($matches[0],'_gtv_team_duplicate_of');
            foreach (array_slice($matches,1) as $duplicate) update_post_meta($duplicate,'_gtv_team_duplicate_of',$matches[0]);
        }
        $record=['post_type'=>'gtv_team','post_status'=>'publish','post_title'=>$profile['name'],'post_content'=>$profile['bio'],'menu_order'=>$profile['order']];
        if ($matches) $record['ID']=$matches[0];
        // wp_update_post merges existing fields safely; wp_insert_post defaults
        // unspecified title/status fields and must only create new records.
        $id=$matches ? wp_update_post(wp_slash($record),true) : wp_insert_post(wp_slash($record),true);
        if (is_wp_error($id) || !$id) { $complete=false; continue; }
        update_post_meta($id,'_gtv_roster_key',$profile['key']);
        update_post_meta($id,'_gtv_team_designation',$profile['role']);
        $selected[]=$id;
        // Retain existing location and any photo for members without an uploaded portrait.
        if (!$profile['photo']) continue;
        $attachment=(int)get_post_meta($id,'_gtv_roster_photo',true);
        if (!$attachment || !wp_attachment_is_image($attachment)) {
            $source=get_template_directory().'/assets/team/'.$profile['photo'];
            $temp=wp_tempnam($profile['photo']);
            if (!$temp || !copy($source,$temp)) { if ($temp) @unlink($temp); $complete=false; continue; }
            $attachment=media_handle_sideload(['name'=>$profile['photo'],'tmp_name'=>$temp],$id,$profile['name']);
            if (is_wp_error($attachment)) { @unlink($temp); $complete=false; continue; }
            update_post_meta($attachment,'_wp_attachment_image_alt',$profile['name']);
            update_post_meta($id,'_gtv_roster_photo',$attachment);
        }
        set_post_thumbnail($id,$attachment);
    }
    foreach ($existing as $member) {
        if (!in_array($member->ID,$selected,true) && !get_post_meta($member->ID,'_gtv_team_duplicate_of',true)) wp_update_post(['ID'=>$member->ID,'menu_order'=>max(100,(int)$member->menu_order)]);
    }
    if ($complete) { update_option('gtvafrik_team_roster_20261002_v3',1,false); delete_option('gtvafrik_team_roster_import_incomplete'); }
    else update_option('gtvafrik_team_roster_import_incomplete',1,false);
}
add_action('admin_init','gtvafrik_import_team_profiles');
function gtvafrik_team_import_notice() {
    if (current_user_can('manage_options') && get_option('gtvafrik_team_roster_import_incomplete')) echo '<div class="notice notice-warning"><p>Some team profiles could not be imported. Check Team Members for duplicate names and ensure uploads are writable. The import will retry on your next admin visit.</p></div>';
}
add_action('admin_notices','gtvafrik_team_import_notice');
