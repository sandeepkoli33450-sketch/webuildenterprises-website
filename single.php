<?php get_header(); ?>
<?php while(have_posts()): the_post(); ?>
<article <?php post_class('article-page'); ?>>
<section class="page-hero"><div class="container prose"><span class="kicker">WEBUILDTOGETHER INSIGHTS</span><h1><?php the_title(); ?></h1><p><?php echo esc_html(get_the_date()); ?><?php if(get_the_author()): ?> · <?php the_author(); ?><?php endif; ?></p><?php if(has_excerpt()): ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?></div></section>
<section class="section"><div class="container prose">
<?php if(has_post_thumbnail()): ?><figure class="article-featured-image"><?php the_post_thumbnail('large',['alt'=>esc_attr(get_the_title())]); ?></figure><?php endif; ?>
<div class="article-content"><?php the_content(); ?></div>
<div class="article-cta"><h2>Need help putting these ideas into action?</h2><p>Explore Webuildtogether services or tell us about your project.</p><a class="btn btn-primary" href="<?php echo esc_url(home_url('/get-a-quote/')); ?>">Discuss your project ↗</a></div>
</div></section></article>
<?php endwhile; ?>
<?php get_footer(); ?>
