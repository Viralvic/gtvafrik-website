<?php
if (!defined('ABSPATH')) exit;

function gtvafrik_gallery_items() {
    $items = get_option('gtvafrik_gallery_items', []);
    if (!is_array($items)) return [];
    usort($items, function($a, $b) {
        $a_id = isset($a['id']) ? absint($a['id']) : 0;
        $b_id = isset($b['id']) ? absint($b['id']) : 0;
        $a_date = $a_id ? (int) get_post_time('U', true, $a_id) : 0;
        $b_date = $b_id ? (int) get_post_time('U', true, $b_id) : 0;
        return $a_date === $b_date ? ($b_id <=> $a_id) : ($b_date <=> $a_date);
    });
    return $items;
}
function gtvafrik_gallery_version() {
    return hash('sha256', wp_json_encode(gtvafrik_gallery_items()));
}
function gtvafrik_gallery_menu() {
    add_menu_page('Gallery Manager', 'Gallery', 'edit_pages', 'gtvafrik-gallery', 'gtvafrik_gallery_admin', 'dashicons-format-gallery', 25);
}
add_action('admin_menu', 'gtvafrik_gallery_menu');
function gtvafrik_gallery_admin_assets($hook) {
    if ('toplevel_page_gtvafrik-gallery' !== $hook) return;
    wp_enqueue_media();
    wp_enqueue_script('gtvafrik-gallery-admin', get_template_directory_uri().'/assets/js/gallery-admin.js', ['jquery','media-views'], wp_get_theme()->get('Version'), true);
    wp_enqueue_style('gtvafrik-gallery-admin', get_template_directory_uri().'/assets/css/gallery-admin.css', [], wp_get_theme()->get('Version'));
}
add_action('admin_enqueue_scripts', 'gtvafrik_gallery_admin_assets');
function gtvafrik_gallery_admin() {
    if (!current_user_can('edit_pages') || !current_user_can('upload_files')) wp_die('You do not have permission to manage gallery images.'); ?>
    <div class="wrap gtv-gallery-admin">
      <header class="gtv-gallery-admin__header"><div><p>GTVAFRIK / CONTENT STUDIO</p><h1>Gallery</h1><p>Share moments from our work. Add images and write captions. The newest uploads appear first automatically.</p></div><a class="button" href="<?php echo esc_url(home_url('/gallery/')); ?>" target="_blank" rel="noopener">View gallery ↗</a></header>
      <?php if (isset($_GET['saved'])) : ?><div class="notice notice-success"><p>Gallery saved. Your images are now available on the Gallery page.</p></div><?php endif; ?>
      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="gtvafrik_save_gallery">
        <input type="hidden" name="gallery_version" value="<?php echo esc_attr(gtvafrik_gallery_version()); ?>">
        <?php wp_nonce_field('gtvafrik_save_gallery'); ?>
        <div class="gtv-gallery-toolbar"><button type="button" class="button button-primary" id="gtv-gallery-add">Upload / select images</button><span>Images are ordered by upload date, newest first. Save captions and alt text here.</span><button type="submit" class="button button-primary">Save gallery</button></div>
        <p id="gtv-gallery-status" role="status" aria-live="polite"></p>
        <div class="gtv-gallery-grid" id="gtv-gallery-items">
          <?php foreach (gtvafrik_gallery_items() as $index=>$item) : if (!wp_attachment_is_image($item['id'])) continue; ?>
          <article class="gtv-gallery-card" data-uploaded="<?php echo esc_attr((string)get_post_time('U', true, $item['id'])); ?>">
            <div class="gtv-gallery-preview"><?php echo wp_get_attachment_image($item['id'], 'medium'); ?></div>
            <input type="hidden" data-field="id" name="items[<?php echo (int)$index; ?>][id]" value="<?php echo (int)$item['id']; ?>">
            <label>Caption<input type="text" maxlength="180" data-field="caption" name="items[<?php echo (int)$index; ?>][caption]" value="<?php echo esc_attr($item['caption']); ?>" placeholder="Describe this moment"></label>
            <label>Image description (alt text)<input type="text" maxlength="250" data-field="alt" name="items[<?php echo (int)$index; ?>][alt]" value="<?php echo esc_attr($item['alt']); ?>" placeholder="Describe the image for accessibility"></label>
            <div class="gtv-gallery-card__actions"><button type="button" class="button" data-remove>Remove from gallery</button></div>
          </article>
          <?php endforeach; ?>
        </div>
        <div class="gtv-gallery-empty" id="gtv-gallery-empty">Your gallery starts here.<br>Choose “Upload / select images” to add your first moments.</div>
        <p>Removing a card only removes it from this gallery. The original stays in the Media Library.</p>
      </form>
    </div>
<?php }
function gtvafrik_save_gallery() {
    if (!current_user_can('edit_pages') || !current_user_can('upload_files')) wp_die('You do not have permission to manage gallery images.');
    check_admin_referer('gtvafrik_save_gallery');
    $version = isset($_POST['gallery_version']) && is_string($_POST['gallery_version']) ? sanitize_text_field(wp_unslash($_POST['gallery_version'])) : '';
    if (!hash_equals(gtvafrik_gallery_version(), $version)) wp_die('The gallery changed in another session. Reload the Gallery manager before saving again.');
    $input = isset($_POST['items']) && is_array($_POST['items']) ? wp_unslash($_POST['items']) : [];
    $items = []; $seen = [];
    foreach ($input as $item) {
        if (!is_array($item) || !isset($item['id']) || !is_scalar($item['id'])) continue;
        $id = absint($item['id']);
        if (!$id || isset($seen[$id]) || !wp_attachment_is_image($id)) continue;
        $caption = isset($item['caption']) && is_string($item['caption']) ? sanitize_text_field($item['caption']) : '';
        $alt = isset($item['alt']) && is_string($item['alt']) ? sanitize_text_field($item['alt']) : '';
        $items[] = ['id'=>$id, 'caption'=>mb_substr($caption,0,180), 'alt'=>mb_substr($alt,0,250)];
        $seen[$id] = true;
    }
    update_option('gtvafrik_gallery_items', $items, false);
    wp_safe_redirect(add_query_arg('saved','1',admin_url('admin.php?page=gtvafrik-gallery')));
    exit;
}
add_action('admin_post_gtvafrik_save_gallery', 'gtvafrik_save_gallery');
function gtvafrik_ensure_showcase_pages() {
    if (get_option('gtvafrik_showcase_pages_v1')) return;
    foreach (['gallery'=>'Gallery','team'=>'Our Team'] as $slug=>$title) {
        if (!get_page_by_path($slug, OBJECT, 'page')) {
            $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug], true);
            if (is_wp_error($id)) return;
        }
    }
    update_option('gtvafrik_showcase_pages_v1',1,false);
}
add_action('init','gtvafrik_ensure_showcase_pages',35);
