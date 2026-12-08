<article class="team-card">
  <?php if (has_post_thumbnail()) : ?><figure><?php the_post_thumbnail('large',['loading'=>'lazy']); ?></figure><?php endif; ?>
  <div class="team-card__body"><p class="eyebrow"><?php echo esc_html(get_post_meta(get_the_ID(),'_gtv_team_location',true)); ?></p><h3><?php the_title(); ?></h3><p class="team-card__role"><?php echo esc_html(get_post_meta(get_the_ID(),'_gtv_team_designation',true)); ?></p><div class="team-card__bio"><?php echo wp_kses_post(wpautop(get_the_content())); ?></div></div>
</article>
