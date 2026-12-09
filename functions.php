<?php
if (!defined('ABSPATH')) exit;

function wbt_setup(){
 add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('custom-logo',['height'=>80,'width'=>260,'flex-height'=>true,'flex-width'=>true]);
 add_theme_support('html5',['search-form','comment-form','comment-list','gallery','caption','style','script']);
 register_nav_menus(['primary'=>__('Primary Navigation','webuildtogether')]);
}
add_action('after_setup_theme','wbt_setup');

function wbt_assets(){
 wp_enqueue_style('wbt-fonts','https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@500;600;700;800&display=swap',[],null);
 wp_enqueue_style('wbt-style',get_stylesheet_uri(),['wbt-fonts'],'1.1.0');
 wp_enqueue_script('wbt-main',get_template_directory_uri().'/assets/js/main.js',[], '1.1.0',true);
}
add_action('wp_enqueue_scripts','wbt_assets');

function wbt_fallback_menu(){
 echo '<ul class="nav-menu">';
 foreach(['Home'=>'/','About Us'=>'/about/','Services'=>'/services/','Our Work'=>'/our-work/','Industries'=>'/industries/','Process'=>'/process/','Insights'=>'/insights/','Contact'=>'/contact/'] as $label=>$path)
  echo '<li><a href="'.esc_url(home_url($path)).'">'.esc_html($label).'</a></li>';
 echo '</ul>';
}
function wbt_description(){
 if(is_front_page()) echo '<meta name="description" content="Webuildtogether helps businesses build websites, strengthen brands and grow through digital marketing.">'. "\n";
 elseif(is_singular()&&has_excerpt()) echo '<meta name="description" content="'.esc_attr(get_the_excerpt()).'">'. "\n";
}
add_action('wp_head','wbt_description',1);

/* Create the complete page structure once after theme activation. */
function wbt_seed_site_pages(){
 if(get_option('wbt_pages_seeded')) return;
 $pages=[
  ['about','About Us','A digital growth partner for modern businesses.'],
  ['services','Our Services','Connected digital capabilities for your business.'],
  ['web-solutions','Web Solutions','Website design, development, e-commerce and maintenance.','services'],
  ['digital-marketing','Digital Marketing','Digital strategy, campaigns and lead generation.','services'],
  ['performance-marketing','Performance Marketing','SEO, Google Ads and Meta Ads.','services'],
  ['social-media-content','Social Media & Content','Social media management, marketing and content creation.','services'],
  ['creative-branding','Creative & Branding','Brand identity, graphic design, video and influencer marketing.','services'],
  ['website-design','Website Design','Design a clear, engaging website aligned to your brand.','services'],
  ['website-development','Website Development','Responsive, maintainable websites built around your requirements.','services'],
  ['ecommerce-website','E-commerce Website','An online shopping experience designed around your customers.','services'],
  ['website-maintenance','Website Maintenance','Planned website updates, checks and support.','services'],
  ['digital-marketing-strategy','Digital Marketing Strategy','A practical digital strategy shaped around business goals.','services'],
  ['seo','Search Engine Optimisation (SEO)','Improve the foundations that support organic search visibility.','services'],
  ['google-ads','Google Ads & PPC','Paid search campaigns aligned to your objectives.','services'],
  ['meta-ads','Meta Ads','Facebook and Instagram advertising campaigns.','services'],
  ['social-media-management','Social Media Management','A consistent publishing and community workflow.','services'],
  ['social-media-marketing','Social Media Marketing','Build awareness and audience relationships across social channels.','services'],
  ['content-creation','Content Creation','Useful, on-brand content for your audience.','services'],
  ['branding-logo-design','Branding & Logo Design','Create a distinctive visual identity for your business.','services'],
  ['graphic-design','Graphic Design','Purposeful visual communication for digital and print.','services'],
  ['video-production','Video Production','Video content for your audience and chosen platforms.','services'],
  ['influencer-marketing','Influencer Marketing','Creator partnerships built around relevant communities.','services'],
  ['lead-generation','Lead Generation','Create a clearer path from audience interest to enquiry.','services'],
  ['marketing-strategy','Marketing Strategy','Connect your audience, positioning, channels and goals.','services'],
  ['our-work','Our Work','A selection of projects and case studies.'],
  ['industries','Industries We Serve','Digital solutions adapted to your sector and audience.'],
  ['process','Our Process','A clear, transparent and collaborative approach.'],
  ['insights','Insights','Ideas and practical guidance for digital growth.'],
  ['contact','Contact Us','Let’s talk about your next project.'],
  ['get-a-quote','Get a Quote','Tell us about your project and requirements.'],
  ['faq','Frequently Asked Questions','Helpful answers about our services and process.'],
  ['privacy-policy','Privacy Policy','How website information is handled.'],
  ['terms','Terms & Conditions','Terms for using this website.']
 ];
 $parent_ids=[];
 foreach($pages as $p){
  $parent=isset($p[3])?($parent_ids[$p[3]]??0):0;
  $existing=get_page_by_path($p[0],OBJECT,'page');
  if($existing){$id=$existing->ID;}else{
   $id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$p[1],'post_name'=>$p[0],'post_excerpt'=>$p[2],'post_content'=>'','post_parent'=>$parent]);
  }
  if($p[0]==='services') $parent_ids['services']=$id;
 }
 $home=get_page_by_path('home',OBJECT,'page');
 if(!$home) $home_id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Home','post_name'=>'home','post_content'=>'']);
 else $home_id=$home->ID;
 if($home_id && !is_wp_error($home_id)){update_option('show_on_front','page');update_option('page_on_front',$home_id);}
 $menu=wp_get_nav_menu_object('Main Navigation');
 if(!$menu){$menu_id=wp_create_nav_menu('Main Navigation');}else{$menu_id=$menu->term_id;}
 if($menu_id && !is_wp_error($menu_id)){
  $menu_items=wp_get_nav_menu_items($menu_id);
  if(empty($menu_items)){
   foreach(['About Us'=>'about','Services'=>'services','Our Work'=>'our-work','Industries'=>'industries','Process'=>'process','Insights'=>'insights','Contact'=>'contact','Get a Quote'=>'get-a-quote'] as $label=>$slug){
    $page=get_page_by_path($slug,OBJECT,'page');
    if($page) wp_update_nav_menu_item($menu_id,0,['menu-item-title'=>$label,'menu-item-object'=>'page','menu-item-object-id'=>$page->ID,'menu-item-type'=>'post_type','menu-item-status'=>'publish']);
   }
  }
  $locations=get_theme_mod('nav_menu_locations',[]);$locations['primary']=$menu_id;set_theme_mod('nav_menu_locations',$locations);
 }
 update_option('wbt_pages_seeded',1);
}
add_action('admin_init','wbt_seed_site_pages');
