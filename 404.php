<?php get_header(); ?>
<main id="main-content">
<section class="page-hero"><div class="container"><span class="kicker">PAGE NOT FOUND</span><h1>Looks like this page took a different path.</h1><p>The link may be outdated or the page may have moved. Let's get you back to useful things.</p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/')); ?>">Back to Home ↗</a></div></section>
<section class="section"><div class="container"><figure class="category-visual"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/images/not-found.svg'); ?>" alt="404 page not found illustration" loading="eager"></figure><div class="cta"><div><h2>Need a hand?</h2><p>Tell us what you were looking for and we will help point you in the right direction.</p></div><a class="btn btn-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact Us ↗</a></div></div></section>
</main>
<?php get_footer(); ?>