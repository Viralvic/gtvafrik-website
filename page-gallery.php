<?php get_header(); ?>
<main id="main" class="section shell gallery-page">
  <div class="section-heading"><div><p class="eyebrow">/ Gallery</p><h1>Moments from our world.</h1></div><p>Behind the scenes, on location and in the community.</p></div>
  <?php $items=array_values(array_filter(gtvafrik_gallery_items(),function($item){return wp_attachment_is_image($item['id']);})); $page=max(1,absint(get_query_var('paged') ?: get_query_var('page'))); $total=(int)ceil(count($items)/24); $page=min($page,max(1,$total)); $visible=array_slice($items,($page-1)*24,24); ?>
  <?php if ($visible) : ?>
    <div class="gallery-grid">
    <?php foreach ($visible as $item) : $full=wp_get_attachment_image_url($item['id'],'full'); ?>
      <figure class="gallery-card"><a class="gallery-open" href="<?php echo esc_url($full); ?>" data-gallery-image="<?php echo esc_url($full); ?>" data-caption="<?php echo esc_attr($item['caption']); ?>" data-alt="<?php echo esc_attr($item['alt']); ?>" aria-label="<?php echo esc_attr('View image: '.($item['caption'] ?: $item['alt'] ?: 'Gallery photograph')); ?>"><?php echo wp_get_attachment_image($item['id'],'large',false,['loading'=>'lazy','alt'=>$item['alt']]); ?><span class="gallery-card__zoom" aria-hidden="true">↗</span></a><?php if ($item['caption']) : ?><figcaption><?php echo esc_html($item['caption']); ?></figcaption><?php endif; ?></figure>
    <?php endforeach; ?>
    </div>
    <?php if ($total>1) : ?><nav class="pagination" aria-label="Gallery pages"><?php echo paginate_links(['total'=>$total,'current'=>$page]); ?></nav><?php endif; ?>
    <dialog class="gallery-lightbox" aria-label="Gallery image viewer"><button type="button" class="gallery-lightbox__close" aria-label="Close image viewer">×</button><button type="button" data-gallery-prev aria-label="Previous image">‹</button><figure><img alt=""><figcaption aria-live="polite"></figcaption></figure><button type="button" data-gallery-next aria-label="Next image">›</button></dialog>
  <?php else : ?><div class="showcase-empty"><h2>More moments are on the way.</h2><p>Visit again soon for images from our work across Africa.</p></div><?php endif; ?>
</main>
<?php get_footer(); ?>
