<?php
if (!defined('ABSPATH')) exit;
function wbt_setup(){
 add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('custom-logo',['height'=>80,'width'=>260,'flex-height'=>true,'flex-width'=>true]);
 register_nav_menus(['primary'=>__('Primary Navigation','webuildtogether')]);
}
add_action('after_setup_theme','wbt_setup');
function wbt_assets(){
 wp_enqueue_style('wbt-fonts','https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@500;600;700;800&display=swap',[],null);
 wp_enqueue_style('wbt-style',get_stylesheet_uri(),['wbt-fonts'],'1.0.0');
 wp_enqueue_script('wbt-main',get_template_directory_uri().'/assets/js/main.js',[], '1.0.0',true);
}
add_action('wp_enqueue_scripts','wbt_assets');
function wbt_fallback_menu(){echo '<ul class="nav-menu">';foreach(['Home'=>'/','About'=>'/about/','Services'=>'/services/','Our Work'=>'/our-work/','Insights'=>'/insights/','Contact'=>'/contact/'] as $label=>$path)echo '<li><a href="'.esc_url(home_url($path)).'">'.esc_html($label).'</a></li>';echo '</ul>';}
function wbt_description(){if(is_front_page())echo '<meta name="description" content="Webuildtogether helps businesses build websites, strengthen brands and grow through digital marketing.">'. "\n";elseif(is_singular()&&has_excerpt())echo '<meta name="description" content="'.esc_attr(get_the_excerpt()).'">'. "\n";}
add_action('wp_head','wbt_description',1);
