<?php get_header(); ?>
<main id="main" class="section shell team-page">
  <div class="section-heading"><div><p class="eyebrow">/ The people behind the work</p><h1>Meet our team.</h1></div><p>Across disciplines, cities and stories.</p></div>
  <?php $team=new WP_Query(['post_type'=>'gtv_team','meta_query'=>[['key'=>'_gtv_team_duplicate_of','compare'=>'NOT EXISTS']],'posts_per_page'=>-1,'post_status'=>'publish','orderby'=>['menu_order'=>'ASC','date'=>'ASC'],'no_found_rows'=>true]); ?>
  <?php if ($team->have_posts()) : ?><div class="team-page__grid"><?php while ($team->have_posts()) : $team->the_post(); get_template_part('template-parts/team-card'); endwhile; wp_reset_postdata(); ?></div><?php else : ?><div class="showcase-empty"><h2>Our team profiles are on the way.</h2><p>Check back soon to meet the people behind GTVAFRIK.</p></div><?php endif; ?>
</main>
<?php get_footer(); ?>
