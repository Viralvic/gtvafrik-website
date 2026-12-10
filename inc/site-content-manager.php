<?php
if (!defined('ABSPATH')) exit;

function gtvafrik_site_content_defaults() {
    return [
        'home' => [
            'hero_eyebrow' => 'On air from Africa to everywhere',
            'hero_heading' => "Africa's\nstory.\nUncut,\nunstoppable.",
            'hero_lede' => 'GTVAFRIK is the media, marketing and advocacy platform helping African businesses, startups and change-makers get seen worldwide.',
            'hero_cta_text' => 'Book a Call',
            'hero_cta_url' => home_url('/book-a-call/'),
            'hero_reel_url' => 'https://gtvafrik.com/wp-content/uploads/2026/09/HEADER-SECTION.mov',
            'hero_image_id' => 0,
            'hero_stat_value' => '54',
            'hero_stat_label' => "countries\nin frame",
        ],
        'services' => [
            'eyebrow' => '/ What we do',
            'heading' => "Not just a message.\nA movement with momentum.",
            'intro' => 'We work where culture, media and impact meet, building the strategy, stories and platforms that carry ideas further.',
            'video_url' => 'https://gtvafrik.com/wp-content/uploads/2026/09/WHAT-WE-DO-SECTION-VIDEO.mp4',
            'cards' => [
                ['heading'=>'Make the signal impossible to miss.','tags'=>"Brand strategy\nCampaigns\nCreative direction",'description'=>'We turn sharp ideas into stories people stop for, across screens, cities and conversations.','url'=>''],
                ['heading'=>'Give culture a bigger stage.','tags'=>"Original shows\nTalent partnerships\nLive production",'description'=>'From original formats to live moments, we build programming that puts African voices in the frame.','url'=>''],
                ['heading'=>'Move people from aware to active.','tags'=>"Impact narratives\nPublic engagement\nMovement design",'description'=>'Advocacy with a pulse: human campaigns that make complex issues clear, urgent and actionable.','url'=>''],
            ],
            'spotlights' => [
                ['image_id'=>0,'alt'=>'We Are Active','url'=>'https://www.facebook.com/share/1DnvGBMPUE/?mibextid=wwXIfr','action'=>'link'],
                ['image_id'=>0,'alt'=>'Who We Are','url'=>'https://www.facebook.com/share/1DnvGBMPUE/?mibextid=wwXIfr','action'=>'link'],
                ['image_id'=>0,'alt'=>'Our Pillars','url'=>'','action'=>'modal'],
            ],
        ],
    ];
}

function gtvafrik_site_content() {
    $saved = get_option('gtvafrik_site_content', []);
    return array_replace_recursive(gtvafrik_site_content_defaults(), is_array($saved) ? $saved : []);
}

function gtvafrik_sanitize_site_content($input) {
    $defaults = gtvafrik_site_content_defaults();
    if (!is_array($input)) return $defaults;
    $clean = $defaults;
    $text_fields = [
        'home' => ['hero_eyebrow','hero_cta_text','hero_stat_value'],
        'services' => ['eyebrow'],
    ];
    foreach ($text_fields as $group => $fields) {
        foreach ($fields as $field) {
            if (isset($input[$group][$field]) && is_scalar($input[$group][$field])) $clean[$group][$field] = sanitize_text_field(wp_unslash($input[$group][$field]));
        }
    }
    $textarea_fields = [
        'home' => ['hero_heading','hero_lede','hero_stat_label'],
        'services' => ['heading','intro'],
    ];
    foreach ($textarea_fields as $group => $fields) {
        foreach ($fields as $field) {
            if (isset($input[$group][$field]) && is_string($input[$group][$field])) $clean[$group][$field] = sanitize_textarea_field(wp_unslash($input[$group][$field]));
        }
    }
    foreach ([['home','hero_cta_url'],['home','hero_reel_url'],['services','video_url']] as $pair) {
        [$group,$field] = $pair;
        if (isset($input[$group][$field]) && is_string($input[$group][$field])) $clean[$group][$field] = esc_url_raw(wp_unslash($input[$group][$field]));
    }
    if (isset($input['home']['hero_image_id'])) $clean['home']['hero_image_id'] = absint($input['home']['hero_image_id']);

    if (isset($input['services']['cards']) && is_array($input['services']['cards'])) {
        foreach ($clean['services']['cards'] as $index => $defaults_for_card) {
            $card = $input['services']['cards'][$index] ?? [];
            if (!is_array($card)) continue;
            foreach (['heading','description'] as $field) {
                if (isset($card[$field]) && is_scalar($card[$field])) $clean['services']['cards'][$index][$field] = sanitize_text_field(wp_unslash($card[$field]));
            }
            if (isset($card['tags']) && is_string($card['tags'])) $clean['services']['cards'][$index]['tags'] = sanitize_textarea_field(wp_unslash($card['tags']));
            if (isset($card['url']) && is_string($card['url'])) $clean['services']['cards'][$index]['url'] = esc_url_raw(wp_unslash($card['url']));
        }
    }
    if (isset($input['services']['spotlights']) && is_array($input['services']['spotlights'])) {
        foreach ($clean['services']['spotlights'] as $index => $defaults_for_spotlight) {
            $spotlight = $input['services']['spotlights'][$index] ?? [];
            if (!is_array($spotlight)) continue;
            if (isset($spotlight['image_id'])) $clean['services']['spotlights'][$index]['image_id'] = absint($spotlight['image_id']);
            if (isset($spotlight['alt']) && is_scalar($spotlight['alt'])) $clean['services']['spotlights'][$index]['alt'] = sanitize_text_field(wp_unslash($spotlight['alt']));
            if (isset($spotlight['url']) && is_string($spotlight['url'])) $clean['services']['spotlights'][$index]['url'] = esc_url_raw(wp_unslash($spotlight['url']));
            if (isset($spotlight['action']) && in_array($spotlight['action'], ['link','modal','none'], true)) $clean['services']['spotlights'][$index]['action'] = $spotlight['action'];
        }
    }
    return $clean;
}

function gtvafrik_site_content_menu() {
    add_menu_page('GTVAFRIK Site Content','Site Content','edit_pages','gtvafrik-site-content','gtvafrik_site_content_admin','dashicons-edit-page',26);
}
add_action('admin_menu','gtvafrik_site_content_menu');

function gtvafrik_site_content_register() {
    register_setting('gtvafrik_site_content_group','gtvafrik_site_content',[
        'type'=>'array',
        'sanitize_callback'=>'gtvafrik_sanitize_site_content',
        'default'=>gtvafrik_site_content_defaults(),
    ]);
}
add_action('admin_init','gtvafrik_site_content_register');
add_filter('option_page_capability_gtvafrik_site_content_group',function(){ return 'edit_pages'; });

function gtvafrik_site_content_admin_assets($hook) {
    if ('toplevel_page_gtvafrik-site-content' !== $hook) return;
    wp_enqueue_media();
    wp_enqueue_script('gtvafrik-content-manager',get_template_directory_uri().'/assets/js/content-manager-admin.js',[],wp_get_theme()->get('Version'),true);
    wp_enqueue_style('gtvafrik-content-manager',get_template_directory_uri().'/assets/css/content-manager-admin.css',[],wp_get_theme()->get('Version'));
}
add_action('admin_enqueue_scripts','gtvafrik_site_content_admin_assets');

function gtvafrik_site_content_text_field($group,$field,$label,$value,$description='') {
    $name = 'gtvafrik_site_content['.$group.']['.$field.']';
    printf('<label class="gtv-content-field"><span>%s</span><input class="regular-text" type="text" name="%s" value="%s">%s</label>',esc_html($label),esc_attr($name),esc_attr($value),$description ? '<small>'.esc_html($description).'</small>' : '');
}

function gtvafrik_site_content_textarea($group,$field,$label,$value,$description='',$rows=3) {
    $name = 'gtvafrik_site_content['.$group.']['.$field.']';
    printf('<label class="gtv-content-field"><span>%s</span><textarea class="large-text" rows="%d" name="%s">%s</textarea>%s</label>',esc_html($label),(int)$rows,esc_attr($name),esc_textarea($value),$description ? '<small>'.esc_html($description).'</small>' : '');
}

function gtvafrik_site_content_url_field($group,$field,$label,$value,$description='') {
    $name = 'gtvafrik_site_content['.$group.']['.$field.']';
    printf('<label class="gtv-content-field"><span>%s</span><input class="large-text" type="url" name="%s" value="%s" placeholder="https://…">%s</label>',esc_html($label),esc_attr($name),esc_attr($value),$description ? '<small>'.esc_html($description).'</small>' : '');
}

function gtvafrik_site_content_image_field($group,$field,$label,$value) {
    $name = 'gtvafrik_site_content['.$group.']['.$field.']';
    $preview = $value ? wp_get_attachment_image_url($value,'medium') : '';
    printf('<div class="gtv-content-field gtv-content-image"><span>%s</span><input type="hidden" name="%s" value="%d" data-gtv-media-id><div class="gtv-content-image__preview" data-gtv-media-preview>%s</div><div><button type="button" class="button" data-gtv-media-select data-media-type="image">Select image</button> <button type="button" class="button-link-delete" data-gtv-media-remove>Remove</button></div></div>',esc_html($label),esc_attr($name),(int)$value,$preview ? '<img src="'.esc_url($preview).'" alt="">' : '<span>No image selected</span>');
}

function gtvafrik_site_content_admin() {
    if (!current_user_can('edit_pages')) wp_die('You do not have permission to edit site content.');
    $content = gtvafrik_site_content();
    $about = get_page_by_path('about',OBJECT,'page');
    $about_url = $about ? get_edit_post_link($about->ID,'url') : admin_url('post-new.php?post_type=page'); ?>
    <div class="wrap gtv-content-manager">
      <header class="gtv-content-manager__header"><div><p>GTVAFRIK / CONTENT STUDIO</p><h1>Site Content</h1><p>Edit the homepage hero and services section. Images are selected from the Media Library; About is edited with the standard WordPress page editor.</p></div><a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">View website ↗</a></header>
      <?php settings_errors(); ?>
      <nav class="gtv-content-manager__nav" aria-label="Content sections"><a href="#home">Home</a><a href="#services">Services</a><a href="#about">About</a></nav>
      <form action="options.php" method="post">
        <?php settings_fields('gtvafrik_site_content_group'); ?>
        <section class="gtv-content-panel" id="home"><div class="gtv-content-panel__heading"><div><p>01 / HOME</p><h2>Homepage hero</h2></div><span>Headline, call-to-action and hero media</span></div>
          <div class="gtv-content-fields">
            <?php gtvafrik_site_content_text_field('home','hero_eyebrow','Eyebrow',$content['home']['hero_eyebrow']); ?>
            <?php gtvafrik_site_content_textarea('home','hero_heading','Main heading (one line per row)',$content['home']['hero_heading'],'The last two lines receive the theme’s highlight colors.',4); ?>
            <?php gtvafrik_site_content_textarea('home','hero_lede','Short introduction',$content['home']['hero_lede'],'Keep this concise for the homepage hero.',3); ?>
            <?php gtvafrik_site_content_text_field('home','hero_cta_text','Button label',$content['home']['hero_cta_text']); ?>
            <?php gtvafrik_site_content_url_field('home','hero_cta_url','Button link',$content['home']['hero_cta_url']); ?>
            <?php gtvafrik_site_content_url_field('home','hero_reel_url','Hero reel video URL',$content['home']['hero_reel_url'],'Paste a WordPress Media Library video URL.'); ?>
            <?php gtvafrik_site_content_image_field('home','hero_image_id','Hero image fallback',$content['home']['hero_image_id']); ?>
            <?php gtvafrik_site_content_text_field('home','hero_stat_value','Hero statistic',$content['home']['hero_stat_value']); ?>
            <?php gtvafrik_site_content_textarea('home','hero_stat_label','Statistic label',$content['home']['hero_stat_label'],'One line per row.',2); ?>
          </div>
        </section>
        <section class="gtv-content-panel" id="services"><div class="gtv-content-panel__heading"><div><p>02 / SERVICES</p><h2>What we do</h2></div><span>Section copy, video, service cards and linked images</span></div>
          <div class="gtv-content-fields">
            <?php gtvafrik_site_content_text_field('services','eyebrow','Section label',$content['services']['eyebrow']); ?>
            <?php gtvafrik_site_content_textarea('services','heading','Section heading (one line per row)',$content['services']['heading'],'The final line is highlighted.',2); ?>
            <?php gtvafrik_site_content_textarea('services','intro','Section introduction',$content['services']['intro']); ?>
            <?php gtvafrik_site_content_url_field('services','video_url','Section video URL',$content['services']['video_url'],'Paste a WordPress Media Library video URL.'); ?>
          </div>
          <div class="gtv-content-card-grid">
          <?php foreach ($content['services']['cards'] as $index=>$card) : ?>
            <article class="gtv-content-card"><p>Service <?php echo esc_html(str_pad((string)($index+1),2,'0',STR_PAD_LEFT)); ?></p><h3>Service card</h3>
              <?php gtvafrik_site_content_text_field('services','cards]['.$index.'][heading','Heading',$card['heading']); ?>
              <?php gtvafrik_site_content_textarea('services','cards]['.$index.'][tags','Tags (one per row)',$card['tags'],'',3); ?>
              <?php gtvafrik_site_content_textarea('services','cards]['.$index.'][description','Description',$card['description']); ?>
              <?php gtvafrik_site_content_url_field('services','cards]['.$index.'][url','Optional link',$card['url'],'Leave blank for no link.'); ?>
            </article>
          <?php endforeach; ?>
          </div>
          <div class="gtv-content-card-grid gtv-content-card-grid--media">
          <?php foreach ($content['services']['spotlights'] as $index=>$spotlight) : ?>
            <article class="gtv-content-card"><p>Image link <?php echo esc_html(str_pad((string)($index+1),2,'0',STR_PAD_LEFT)); ?></p><h3>What We Do carousel</h3>
              <?php gtvafrik_site_content_image_field('services','spotlights]['.$index.'][image_id','Image',$spotlight['image_id']); ?>
              <?php gtvafrik_site_content_text_field('services','spotlights]['.$index.'][alt','Image description',$spotlight['alt']); ?>
              <?php gtvafrik_site_content_url_field('services','spotlights]['.$index.'][url','Link URL',$spotlight['url'],'Used when “Open action” is set to Link.'); ?>
              <label class="gtv-content-field"><span>Open action</span><select name="gtvafrik_site_content[services][spotlights][<?php echo (int)$index; ?>][action]"><option value="link" <?php selected($spotlight['action'],'link'); ?>>Open link</option><option value="modal" <?php selected($spotlight['action'],'modal'); ?>>Open Our Pillars pop-up</option><option value="none" <?php selected($spotlight['action'],'none'); ?>>Image only</option></select></label>
            </article>
          <?php endforeach; ?>
          </div>
        </section>
        <section class="gtv-content-panel gtv-content-panel--about" id="about"><div class="gtv-content-panel__heading"><div><p>03 / ABOUT</p><h2>About page</h2></div><span>Use the WordPress page editor for the full page</span></div><p>Edit headings, paragraphs, images and links in the page editor. Your existing About page content is already managed there.</p><a class="button button-primary" href="<?php echo esc_url($about_url); ?>">Edit About page ↗</a></section>
        <?php submit_button('Save site content','primary large','submit',false); ?>
      </form>
    </div>
<?php }
