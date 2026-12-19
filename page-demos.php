<?php
/* WBT Demo Suite v1.0.0 — demo directory. */
get_header();
?>
<section class="page-hero"><div class="container"><span class="kicker">WBT DEMO SUITE · VERSION 1.0.0</span><h1>Explore what we can build.</h1><p>Three original, fully browsable website demonstrations inspired by familiar industry formats. Each experience has its own design, content and interactions.</p></div></section>
<section class="section"><div class="container grid-3">
<article class="card"><span class="kicker">WBT v1.1.0</span><h2>E-commerce storefront</h2><p>A modern shopping experience with product categories, collection highlights, filters and a sample cart.</p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/demos/ecommerce/')); ?>">Explore store demo ↗</a></article>
<article class="card"><span class="kicker">WBT v1.2.0</span><h2>News & editorial portal</h2><p>An editorial layout with lead stories, section navigation, latest headlines and search interactions.</p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/demos/news-portal/')); ?>">Explore news demo ↗</a></article>
<article class="card"><span class="kicker">WBT v1.3.0</span><h2>Creative agency website</h2><p>A distinctive studio experience with a visual hero, services, project concepts and contact call to action.</p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/demos/creative-agency/')); ?>">Explore agency demo ↗</a></article>
</div></section>
<?php get_footer(); ?>