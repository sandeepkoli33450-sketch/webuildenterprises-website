<?php
if (!defined('ABSPATH')) exit;

function wbt_setup(){
 add_theme_support('title-tag'); add_theme_support('post-thumbnails'); add_theme_support('custom-logo',['height'=>80,'width'=>260,'flex-height'=>true,'flex-width'=>true]);
 add_theme_support('html5',['search-form','comment-form','comment-list','gallery','caption','style','script']);
 register_nav_menus(['primary'=>__('Primary Navigation','webuildtogether')]);
}
add_action('after_setup_theme','wbt_setup');

/* Prefer the original logo committed in the theme; retain Site Identity as a fallback. */
function wbt_brand_logo(){
 $logo_path=get_theme_file_path('/assets/images/webuildtogether-logo.svg');
 if(is_readable($logo_path)){
  $logo_url=get_theme_file_uri('/assets/images/webuildtogether-logo.svg');
  echo '<a class="custom-logo-link" href="'.esc_url(home_url('/')).'" rel="home"><img class="custom-logo" src="'.esc_url($logo_url).'" alt="'.esc_attr('Webuildtogether — Digital Marketing & Web Development').'" width="260" height="80" decoding="async"></a>';
  return true;
 }
 $logo_id=(int)get_theme_mod('custom_logo');
 if(!$logo_id) return false;
 $image=wp_get_attachment_image_src($logo_id,'full');
 if(!$image || empty($image[0])) return false;
 $alt=get_post_meta($logo_id,'_wp_attachment_image_alt',true);
 if(!$alt) $alt=get_bloginfo('name');
 echo '<a class="custom-logo-link" href="'.esc_url(home_url('/')).'" rel="home"><img class="custom-logo" src="'.esc_url($image[0]).'" alt="'.esc_attr($alt).'" width="'.(int)$image[1].'" height="'.(int)$image[2].'" decoding="async"></a>';
 return true;
}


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


/* Lightweight on-page SEO. Defer to a dedicated SEO plugin when one is active. */
function wbt_seo_plugin_active(){
 return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION');
}
function wbt_seo_meta(){
 if(wbt_seo_plugin_active()) return;
 if(!is_singular()) return;
 global $post;
 $slug=$post ? $post->post_name : '';
 $descriptions=[
  'home'=>'Webuildtogether helps startups and businesses grow with website design, e-commerce, SEO, Google Ads, social media marketing and creative services.',
  'about'=>'Meet Webuildtogether, a digital growth partner bringing website development, digital marketing and creative services together for ambitious businesses.',
  'services'=>'Explore Webuildtogether digital services: web design and development, e-commerce, SEO, paid advertising, social media, branding and content.',
  'web-solutions'=>'Explore website design, WordPress development, e-commerce website creation and ongoing website maintenance from Webuildtogether.',
  'digital-marketing'=>'Plan and manage digital marketing with strategy, campaign planning and lead generation aligned to your business goals.',
  'performance-marketing'=>'Improve digital campaign performance with SEO, Google Ads and Meta Ads planned around relevant audiences and measurable goals.',
  'social-media-content'=>'Build your brand presence with social media management, social media marketing and content creation services.',
  'creative-branding'=>'Develop a distinctive brand identity with logo design, graphic design, video production and influencer marketing.',
  'website-design'=>'Get a clear, responsive website design that presents your business professionally and guides visitors towards meaningful action.',
  'website-development'=>'Build a responsive, maintainable business website with Webuildtogether website development services.',
  'ecommerce-website'=>'Create an e-commerce website with product pages, shopping journeys, cart and checkout planning tailored to your business.',
  'website-maintenance'=>'Keep your business website updated and supported with planned WordPress maintenance and website care.',
  'digital-marketing-strategy'=>'Build a practical digital marketing strategy connecting your audience, positioning, channels and business objectives.',
  'seo'=>'Improve your website search visibility with technical SEO, on-page optimisation, keyword planning and useful content recommendations.',
  'google-ads'=>'Reach people searching for your products or services with Google Ads and PPC campaign planning and management.',
  'meta-ads'=>'Connect with relevant audiences through Facebook and Instagram advertising campaigns planned around your marketing goals.',
  'social-media-management'=>'Build a consistent social presence with social media calendars, publishing coordination and channel management.',
  'social-media-marketing'=>'Strengthen brand awareness and audience engagement with a focused social media marketing strategy.',
  'content-creation'=>'Create useful, on-brand digital content for your website, social media channels and marketing campaigns.',
  'branding-logo-design'=>'Create a memorable brand identity with logo design, colour direction, typography and practical brand guidance.',
  'graphic-design'=>'Communicate clearly with professional graphic design for digital campaigns, social media and print materials.',
  'video-production'=>'Tell your brand story with video production, creative planning, editing and platform-ready video assets.',
  'influencer-marketing'=>'Plan creator partnerships and influencer marketing campaigns that connect your brand with relevant communities.',
  'lead-generation'=>'Create a clearer path from audience interest to qualified enquiries with lead generation strategy and campaigns.',
  'marketing-strategy'=>'Connect your business positioning, audience, marketing channels and goals with a practical marketing strategy.',
  'our-work'=>'Explore Webuildtogether website, marketing and creative project concepts. Contact us for approved examples relevant to your brief.',
  'industries'=>'Explore digital solutions for e-commerce, real estate, healthcare, education, hospitality, startups, professional services and B2B.',
  'process'=>'See how Webuildtogether approaches digital projects through discovery, strategy, execution and ongoing improvement.',
  'insights'=>'Read Webuildtogether insights on website development, SEO, digital marketing, social media, e-commerce and branding.',
  'contact'=>'Contact Webuildtogether to discuss website design, digital marketing, SEO, creative services or your next business project.',
  'get-a-quote'=>'Request a Webuildtogether project quote for website design, e-commerce, digital marketing, SEO, paid ads or creative services.',
  'faq'=>'Find answers about Webuildtogether services, project planning, website development, digital marketing and enquiries.'
 ];
 $description=$descriptions[$slug] ?? (has_excerpt($post) ? wp_strip_all_tags(get_the_excerpt($post)) : get_bloginfo('description'));
 $description=wp_trim_words(wp_strip_all_tags($description),28,'');
 $url=get_permalink($post);
 $title=wp_get_document_title();
 echo '<meta name="description" content="'.esc_attr($description).'">'. "\n";
 echo '<link rel="canonical" href="'.esc_url($url).'">'. "\n";
 echo '<meta property="og:type" content="website">'. "\n";
 echo '<meta property="og:title" content="'.esc_attr($title).'">'. "\n";
 echo '<meta property="og:description" content="'.esc_attr($description).'">'. "\n";
 echo '<meta property="og:url" content="'.esc_url($url).'">'. "\n";
 echo '<meta name="twitter:card" content="summary_large_image">'. "\n";
 echo '<meta name="twitter:title" content="'.esc_attr($title).'">'. "\n";
 echo '<meta name="twitter:description" content="'.esc_attr($description).'">'. "\n";
}
add_action('wp_head','wbt_seo_meta',2);

function wbt_document_title($title){
 if(is_front_page()) return 'Webuildtogether | Website Design & Digital Marketing Agency';
 if(!is_singular()) return $title;
 $post=get_queried_object();
 if(!$post || empty($post->post_name)) return $title;
 $titles=[
  'website-design'=>'Website Design Services',
  'website-development'=>'Website Development Services',
  'ecommerce-website'=>'E-commerce Website Development',
  'website-maintenance'=>'Website Maintenance Services',
  'seo'=>'SEO Services',
  'google-ads'=>'Google Ads & PPC Management',
  'meta-ads'=>'Meta Ads Management',
  'social-media-management'=>'Social Media Management',
  'social-media-marketing'=>'Social Media Marketing',
  'content-creation'=>'Content Creation Services',
  'branding-logo-design'=>'Branding & Logo Design',
  'graphic-design'=>'Graphic Design Services',
  'video-production'=>'Video Production Services',
  'influencer-marketing'=>'Influencer Marketing',
  'lead-generation'=>'Lead Generation Services',
  'contact'=>'Contact Webuildtogether',
  'get-a-quote'=>'Get a Digital Project Quote'
 ];
 $base=$titles[$post->post_name] ?? get_the_title($post);
 return $base.' | Webuildtogether';
}
add_filter('pre_get_document_title','wbt_document_title',20);

/* Organization and website structured data; no unverified address, ratings or claims. */
function wbt_schema_jsonld(){
 if(wbt_seo_plugin_active()) return;
 $home=home_url('/');
 $schema=[
  '@context'=>'https://schema.org',
  '@graph'=>[
   ['@type'=>'Organization','@id'=>$home.'#organization','name'=>'Webuildtogether','url'=>$home,'description'=>'Digital growth agency offering website design and development, digital marketing, performance marketing, social media, content and creative services.'],
   ['@type'=>'WebSite','@id'=>$home.'#website','url'=>$home,'name'=>'Webuildtogether','publisher'=>['@id'=>$home.'#organization'],'inLanguage'=>'en']
  ]
 ];
 echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'. "\n";
}
add_action('wp_head','wbt_schema_jsonld',30);

/* Hide the untouched WordPress starter post from the public Insights feed. */
function wbt_remove_default_starter_post(){
 if(get_option('wbt_default_post_reviewed')) return;
 $starter=get_page_by_path('hello-world',OBJECT,'post');
 if($starter && $starter->post_title==='Hello world!' && trim(wp_strip_all_tags($starter->post_content))==='Welcome to WordPress. This is your first post. Edit or delete it, then start writing.'){
  wp_trash_post($starter->ID);
 }
 update_option('wbt_default_post_reviewed',1);
}
add_action('admin_init','wbt_remove_default_starter_post');


/* Secure enquiry form handler. Uses the WordPress site's configured mail transport. */
function wbt_handle_enquiry(){
 if(!isset($_POST['wbt_enquiry_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wbt_enquiry_nonce'])),'wbt_enquiry')) wp_die('Security check failed. Please go back and try again.');
 if(!empty($_POST['wbt_website'])) wp_die('Submission rejected.');
 $name=sanitize_text_field(wp_unslash($_POST['name']??''));
 $email=sanitize_email(wp_unslash($_POST['email']??''));
 $company=sanitize_text_field(wp_unslash($_POST['company']??''));
 $service=sanitize_text_field(wp_unslash($_POST['service']??''));
 $message=sanitize_textarea_field(wp_unslash($_POST['message']??''));
 if(!$name || !is_email($email) || !$message) wp_die('Please provide your name, a valid email and project details.');
 $to='Sandeepkoli308@gmail.com';
 $subject='New website enquiry - '.$name;
 $body="Name: {$name}\nEmail: {$email}\nCompany / website: {$company}\nService: {$service}\n\nProject details:\n{$message}";
 $headers=['Reply-To: '.$name.' <'.$email.'>'];
 $sent=wp_mail($to,$subject,$body,$headers);
 $target=wp_get_referer() ?: home_url('/contact/');
 wp_safe_redirect(add_query_arg('enquiry',$sent?'sent':'error',$target));
 exit;
}
add_action('admin_post_nopriv_wbt_enquiry','wbt_handle_enquiry');
add_action('admin_post_wbt_enquiry','wbt_handle_enquiry');

function wbt_article_schema(){
 if(wbt_seo_plugin_active() || !is_singular('post')) return;
 global $post;
 $data=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>get_the_title($post),'datePublished'=>get_the_date('c',$post),'dateModified'=>get_the_modified_date('c',$post),'mainEntityOfPage'=>get_permalink($post),'publisher'=>['@type'=>'Organization','name'=>'Webuildtogether','url'=>home_url('/')]];
 if(has_post_thumbnail($post)) $data['image']=[get_the_post_thumbnail_url($post,'full')];
 echo '<script type="application/ld+json">'.wp_json_encode($data,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'. "\n";
}
add_action('wp_head','wbt_article_schema',31);


/* Restore the privacy page if it is missing; content is rendered by the page template. */
function wbt_restore_privacy_page(){
 if(get_option('wbt_privacy_page_repair_v1')) return;
 $existing=get_page_by_path('privacy-policy',OBJECT,'page');
 if(!$existing){
  wp_insert_post([
   'post_type'=>'page',
   'post_status'=>'publish',
   'post_title'=>'Privacy Policy',
   'post_name'=>'privacy-policy',
   'post_content'=>'',
   'post_excerpt'=>'How Webuildtogether handles information submitted through this website.'
  ]);
 }
 update_option('wbt_privacy_page_repair_v1',1);
}
add_action('admin_init','wbt_restore_privacy_page');


/* Render the visitor assistant through wp_footer, outside the footer layout. */
function wbt_render_visitor_assistant(){
 if(is_admin()) return;
 ?>
 <div class="wbt-chat" id="wbt-chat">
  <button class="wbt-chat-launcher" type="button" aria-expanded="false" aria-controls="wbt-chat-panel" aria-label="Open Webuildtogether assistant">
   <span class="wbt-mascot-wrap" aria-hidden="true"><img class="wbt-bot-image" src="<?php echo esc_url(get_template_directory_uri().'/assets/images/chatbot-mascot.webp'); ?>" alt="" width="72" height="72"><span class="wbt-bot-open-eyes"><i></i><i></i></span><span class="wbt-bot-open-mouth"></span></span>
   <span class="wbt-chat-launcher-label">Need a hand?</span>
  </button>
  <section class="wbt-chat-panel" id="wbt-chat-panel" aria-label="Webuildtogether visitor assistant" aria-hidden="true" hidden>
   <div class="wbt-chat-head"><div class="wbt-chat-avatar" aria-hidden="true">✦</div><div><strong>Webuildtogether</strong><small>Your friendly project helper</small></div><button class="wbt-chat-close" type="button" aria-label="Close assistant">×</button></div>
   <div class="wbt-chat-body">
    <div class="wbt-chat-welcome"><strong>Hi there! <span aria-hidden="true">👋</span></strong><p>How can we help you grow today?</p></div>
    <div class="wbt-chat-options">
     <button type="button" data-chat-mode="lead"><span class="wbt-chat-option-icon">🚀</span><span><strong>Get a project quote</strong><small>Tell us what you're planning</small></span><b>›</b></button>
     <button type="button" data-chat-mode="message"><span class="wbt-chat-option-icon">💬</span><span><strong>Drop us a message</strong><small>Ask a question or request a callback</small></span><b>›</b></button>
     <button type="button" data-chat-mode="help"><span class="wbt-chat-option-icon">✨</span><span><strong>What can you help me with?</strong><small>Explore our services</small></span><b>›</b></button>
    </div>
    <div class="wbt-chat-help" hidden><strong>Here’s how we can help:</strong><ul><li>Build or improve your business website or online store.</li><li>Generate enquiries with landing pages and digital campaigns.</li><li>Plan Google Ads, Meta Ads and social media content.</li><li>Create branding, graphics and video content.</li><li>Improve website performance and ongoing maintenance.</li></ul><button type="button" class="wbt-chat-back">← Back to options</button></div>
    <form class="wbt-chat-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" hidden>
     <input type="hidden" name="action" value="wbt_enquiry"><?php wp_nonce_field('wbt_enquiry','wbt_enquiry_nonce'); ?>
     <input type="hidden" name="service" value="Project quote request">
     <label class="wbt-chat-form-title" for="wbt-chat-name">Let’s plan your project</label>
     <label for="wbt-chat-name">Your name<input id="wbt-chat-name" name="name" type="text" autocomplete="name" required maxlength="120" placeholder="Your name"></label>
     <label for="wbt-chat-email">Email address<input id="wbt-chat-email" name="email" type="email" autocomplete="email" required maxlength="190" placeholder="you@example.com"></label>
     <label for="wbt-chat-company">Business / website <span>(optional)</span><input id="wbt-chat-company" name="company" type="text" autocomplete="organization" maxlength="190" placeholder="Business name or website"></label>
     <label class="wbt-chat-service-label" for="wbt-chat-service">What do you need help with?<select id="wbt-chat-service" name="wbt_chat_service"><option value="">Choose a service</option><option>Website design or development</option><option>E-commerce website</option><option>Digital marketing / lead generation</option><option>Google Ads or Meta Ads</option><option>Social media and content</option><option>Branding and creative design</option><option>Website maintenance</option><option>Not sure yet</option></select></label>
     <label for="wbt-chat-message">Your message<textarea id="wbt-chat-message" name="message" rows="3" required maxlength="4000" placeholder="A few details about what you need..."></textarea></label>
     <label class="wbt-chat-honeypot">Leave this field empty<input name="wbt_website" type="text" tabindex="-1" autocomplete="off"></label>
     <button class="wbt-chat-submit" type="submit">Send enquiry <span>→</span></button>
     <button class="wbt-chat-back" type="button">← Back to options</button>
    </form>
   </div>
   <div class="wbt-chat-foot">Prefer WhatsApp? <a href="https://wa.me/917982958489" target="_blank" rel="noopener">Chat with our team</a></div>
  </section>
 </div>
 <?php
}
add_action('wp_footer','wbt_render_visitor_assistant',5);


/* WBT Demo Suite page bootstrap — versioned release v1.0.0. Create demo routes once. */
function wbt_register_demo_suite_pages(){
 if(get_option('wbt_demo_suite_pages_v1')) return;
 $parent=get_page_by_path('demos');
 if(!$parent){
  $parent_id=wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>'Website Demos','post_name'=>'demos','post_content'=>'Explore our interactive website demonstrations.']);
  if(is_wp_error($parent_id)||!$parent_id) return;
 } else {$parent_id=(int)$parent->ID;}
 $pages=[
  ['ecommerce','E-commerce Demo'],
  ['news-portal','News Portal Demo'],
  ['creative-agency','Creative Agency Demo'],
 ];
 foreach($pages as $item){
  $path='demos/'.$item[0];
  if(!get_page_by_path($path)){
   wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$item[1],'post_name'=>$item[0],'post_parent'=>$parent_id,'post_content'=>'']);
  }
 }
 update_option('wbt_demo_suite_pages_v1',1,false);
 flush_rewrite_rules(false);
}
add_action('admin_init','wbt_register_demo_suite_pages');
