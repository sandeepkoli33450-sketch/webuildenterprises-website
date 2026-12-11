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


/*
 * Prepare five editorial launch articles as WordPress DRAFTS.
 * They are intentionally not published automatically: review the copy and add
 * approved featured images before publishing from the WordPress dashboard.
 */
function wbt_seed_editorial_drafts(){
 if(get_option('wbt_editorial_drafts_seeded')) return;

 $articles=[
  [
   'slug'=>'website-visitors-no-enquiries-website-problems',
   'title'=>'Getting Website Visitors but No Enquiries? 7 Website Problems That Could Be Costing Your Business Customers',
   'category'=>'Website Development',
   'excerpt'=>'A website can attract visitors and still fail to turn interest into enquiries. Learn seven common usability and website issues to investigate.',
   'content'=>'
<h2>Your website is getting visits, but where are the enquiries?</h2>
<p>When people visit your website but rarely contact you, it is tempting to assume you simply need more traffic. Sometimes that is true. But before investing more in promotion, look at the experience visitors already have. A website should make it easy for the right person to understand what you offer, trust your business and take the next step.</p>
<p>Here are seven issues worth checking.</p>
<h2>1. Visitors cannot understand what you do</h2>
<p>Your first screen should quickly explain who you help, what you provide and what someone can do next. Vague headlines and generic descriptions make visitors work too hard. Use clear service language and explain the value in terms your customers recognise.</p>
<h2>2. Navigation makes important information hard to find</h2>
<p>Confusing menus, too many choices or buried contact details interrupt the journey. Group related services logically, use familiar labels and make the next step easy to spot on every important page.</p>
<h2>3. The mobile experience is an afterthought</h2>
<p>Small text, cramped buttons, horizontal scrolling and forms that are difficult to complete can frustrate phone users. Review real pages at common mobile widths. Make text readable, buttons comfortable to tap and forms short enough to complete.</p>
<h2>4. Pages take too long to load</h2>
<p>Large images, unnecessary scripts, heavy plugins and poor hosting can slow a site down. Compress images, use appropriate formats, remove unused components and test important pages. Speed work should be measured rather than guessed.</p>
<h2>5. Service pages do not answer customer questions</h2>
<p>A service page needs more than a short slogan. Explain what is included, who the service is suited to, how the work is approached, what information is needed and what happens after someone enquires. Be specific without promising outcomes you cannot guarantee.</p>
<h2>6. There is no clear call to action</h2>
<p>Do not make visitors guess how to proceed. Use clear prompts such as “Request a quote” or “Discuss your project”, and place them near relevant information. Make sure each button leads to the correct page or working form.</p>
<h2>7. Enquiry forms create unnecessary friction</h2>
<p>Only ask for information you genuinely need at the first stage. Label fields clearly, explain required information and provide a helpful confirmation after submission. Test the form on desktop and mobile, including whether the enquiry reaches the intended inbox.</p>
<h2>A practical website check</h2>
<ul><li>Ask someone unfamiliar with your business to explain your offer after viewing the homepage.</li><li>Try to find a service and contact the business using only a phone.</li><li>Check page speed and image sizes.</li><li>Submit a test enquiry and confirm delivery.</li><li>Review analytics for pages where visitors leave the journey.</li></ul>
<h2>How Webuildtogether can help</h2>
<p>Webuildtogether can review your website structure, design, responsive behaviour, content flow and enquiry journey, then scope improvements around your priorities. Depending on the project, this may include website design, development, performance improvements and form integration.</p>
<p><strong>Your website should make the next step clear.</strong> If visitors are not becoming enquiries, start by finding where the journey becomes difficult.</p>
<p><a href="/get-a-quote/">Talk to Webuildtogether about your website.</a></p>'
  ],
  [
   'slug'=>'posting-every-day-no-customers-social-media-marketing',
   'title'=>'Posting Every Day but Getting No Customers? Why Your Social Media Marketing Isn’t Working',
   'category'=>'Social Media Marketing',
   'excerpt'=>'Consistent posting is only one part of social media marketing. Discover the strategy, content and conversion gaps that can keep activity from supporting business goals.',
   'content'=>'
<h2>More posts do not automatically mean more business</h2>
<p>Many businesses spend hours creating posts, reels and stories, yet struggle to see meaningful enquiries. The problem is not always the platform or the posting frequency. Often, the content is being published without a clear audience, purpose or journey to the next step.</p>
<h2>1. You are speaking to everyone</h2>
<p>Content becomes generic when it tries to appeal to every possible customer. Define the audience you want to reach, the questions they ask and the problems they are trying to solve. A focused message is easier for the right people to recognise.</p>
<h2>2. Every post is a sales pitch</h2>
<p>People use social platforms for information, ideas and connection as well as shopping. If every post asks for a purchase, audiences may stop paying attention. Balance service explanations with useful tips, demonstrations, behind-the-scenes context and answers to common questions.</p>
<h2>3. Your content has no consistent identity</h2>
<p>Changing colours, fonts, tone and visual style from post to post can make a business harder to recognise. Create a simple set of brand guidelines for layouts, colours, typography, image treatment and writing style. Consistency should make content recognisable without making every post look identical.</p>
<h2>4. You are measuring activity instead of progress</h2>
<p>Likes and follower counts can offer context, but they do not explain the whole picture. Decide what each campaign is meant to achieve. Depending on the goal, review relevant measures such as saves, shares, profile visits, link clicks, qualified messages or enquiries. Compare performance over a meaningful period.</p>
<h2>5. There is no path from content to enquiry</h2>
<p>A useful post should make the next step natural. Keep profile information current, link to relevant service pages, explain how to enquire and respond to genuine questions. Check that links work and that someone can move from a social profile to a useful page without confusion.</p>
<h2>6. You publish without learning from results</h2>
<p>A content calendar is a starting point, not a strategy by itself. Review which topics attract the right audience, which formats create useful conversations and which messages lead to relevant visits. Use those observations to refine future content rather than repeating the same plan automatically.</p>
<h2>Build a more useful social media routine</h2>
<ul><li>Choose a small number of clear content themes.</li><li>Plan posts around customer questions and business priorities.</li><li>Use a consistent visual and verbal identity.</li><li>Include a relevant next step when appropriate.</li><li>Review meaningful metrics and adjust the plan.</li></ul>
<h2>How Webuildtogether can help</h2>
<p>Our social media and content services can support strategy, content pillars, creative design, publishing plans and ongoing channel management. The right scope depends on your audience, platforms, available resources and objectives.</p>
<p>Social media works best when every post has a purpose. Build a plan that helps people understand your business, not just notice that you are active.</p>
<p><a href="/get-a-quote/">Discuss your social media marketing goals with Webuildtogether.</a></p>'
  ],
  [
   'slug'=>'google-meta-ads-spend-no-quality-leads',
   'title'=>'Spending Money on Google and Meta Ads but Not Getting Quality Leads? Here’s What Might Be Going Wrong',
   'category'=>'Performance Marketing',
   'excerpt'=>'Ad spend alone does not create a reliable lead pipeline. Learn how targeting, creative, landing pages, tracking and follow-up affect campaign quality.',
   'content'=>'
<h2>Clicks are not the same as qualified leads</h2>
<p>Paid campaigns can generate impressions and clicks while producing few useful enquiries. Before increasing the budget, examine the complete journey: who sees the ad, what the message promises, where the click lands, what happens after the form is submitted and how lead quality is assessed.</p>
<h2>1. The audience or search intent is too broad</h2>
<p>For search campaigns, broad or loosely related terms can attract people who are researching something different from your offer. For social campaigns, audience settings may reach people who are unlikely to need the service. Review search terms, placements, locations and audience signals against the actual customer profile.</p>
<h2>2. The ad message attracts the wrong expectation</h2>
<p>Creative that focuses only on a discount, broad promise or dramatic headline may attract attention without explaining who the offer is for. Make the service, audience and next step clear. Ensure the landing page continues the same message.</p>
<h2>3. The landing page does not match the ad</h2>
<p>If an ad promotes one service but sends visitors to a generic homepage, people may struggle to find the information they expected. Use a relevant landing page with a clear headline, useful details, credible information and a focused action.</p>
<h2>4. The enquiry process is difficult</h2>
<p>Long forms, unclear fields, slow pages and broken mobile layouts can interrupt a promising visit. Ask only for essential information at first, test the full form and make the next step clear after submission.</p>
<h2>5. Conversion tracking is incomplete</h2>
<p>Without reliable tracking, it is difficult to distinguish meaningful enquiries from button clicks or accidental interactions. Define what counts as a conversion, test the tracking setup and check that duplicate or irrelevant events are not being counted as leads.</p>
<h2>6. Leads are not followed up consistently</h2>
<p>Campaign performance does not end at the form. If enquiries are not reviewed, assigned and answered promptly, the business may lose opportunities and misjudge campaign quality. Agree on a follow-up process and record lead outcomes where possible.</p>
<h2>7. Decisions are made too quickly</h2>
<p>Small data samples and frequent changes can make performance difficult to interpret. Set a measurement plan, allow an appropriate learning period and review results against the campaign objective. Avoid assuming that one short-term fluctuation proves a campaign is working or failing.</p>
<h2>A campaign review checklist</h2>
<ul><li>Check audience, location and search intent.</li><li>Compare ad promises with landing-page content.</li><li>Test the experience on a mobile device.</li><li>Verify conversion events and enquiry delivery.</li><li>Review lead quality, not just cost per click.</li><li>Document changes and their measured impact.</li></ul>
<h2>How Webuildtogether can help</h2>
<p>Webuildtogether can help plan and manage Google Ads and Meta Ads, review campaign structure and creative, improve landing-page journeys and establish practical measurement. Budgets, deliverables and success measures should be agreed before work begins. Advertising results depend on market conditions, competition, offer, website experience and many other factors; specific outcomes cannot be guaranteed.</p>
<p>Before spending more, find out where the current campaign journey is losing relevance or trust.</p>
<p><a href="/get-a-quote/">Discuss a performance marketing review with Webuildtogether.</a></p>'
  ],
  [
   'slug'=>'ecommerce-cart-abandonment-online-store-sales',
   'title'=>'Customers Add Products to Their Cart but Don’t Buy? 6 Reasons Your Online Store May Be Losing Sales',
   'category'=>'E-commerce',
   'excerpt'=>'Cart abandonment can have several causes. Review checkout friction, delivery information, payment choices, product details, trust and mobile usability.',
   'content'=>'
<h2>The shopping journey does not end when a product enters the cart</h2>
<p>A customer may like a product, add it to the cart and still leave before paying. That does not point to one universal cause. The checkout journey, delivery terms, payment options, product information and customer confidence all influence whether someone feels ready to complete an order.</p>
<h2>1. Unexpected costs appear late</h2>
<p>Delivery charges, taxes or additional fees revealed only at the final step can surprise shoppers. Explain shipping costs, delivery estimates and relevant charges as early as practical. If costs vary, make the calculation method clear.</p>
<h2>2. Checkout asks for too much information</h2>
<p>Unnecessary fields and complicated steps create friction. Review every field and ask whether it is essential to fulfil the order. Where appropriate, offer guest checkout and make progress through the steps easy to understand.</p>
<h2>3. Payment choices do not suit the customer</h2>
<p>Customers may hesitate if their preferred payment method is unavailable or the payment process feels unfamiliar. Select payment options based on your market and operational needs, explain accepted methods clearly and test the full payment flow.</p>
<h2>4. Product pages leave important questions unanswered</h2>
<p>Unclear photos, incomplete descriptions, missing size or specification details and uncertain return information can make a purchase feel risky. Provide accurate images, useful product details, availability information and clear policies. Never use invented reviews or claims to create trust.</p>
<h2>5. The store is difficult to use on mobile</h2>
<p>Small controls, slow image loading, awkward quantity selectors and forms that are hard to complete can disrupt mobile shopping. Test browsing, cart updates, checkout and payment on real mobile devices, not just a desktop preview.</p>
<h2>6. Customers do not feel confident about the store</h2>
<p>Make contact information, delivery details, returns, privacy information and terms easy to find. Use a secure, properly configured checkout and explain how customers can get help. Trust comes from clear and consistent information, not decorative badges alone.</p>
<h2>How to investigate cart abandonment</h2>
<ul><li>Review analytics to identify the step where shoppers leave.</li><li>Place a test order on desktop and mobile.</li><li>Check delivery, tax and payment information for clarity.</li><li>Review product pages for missing details.</li><li>Confirm checkout errors and order notifications are handled correctly.</li></ul>
<h2>How Webuildtogether can help</h2>
<p>Our e-commerce website service can help with storefront structure, product-page design, shopping journeys, cart and checkout planning, and agreed payment or shipping integrations. The best improvements depend on the platform, customer feedback and evidence from the store\'s own analytics.</p>
<p>A smoother checkout is built by finding and removing real points of friction, one step at a time.</p>
<p><a href="/get-a-quote/">Talk to Webuildtogether about your e-commerce website.</a></p>'
  ],
  [
   'slug'=>'inconsistent-branding-customers-dont-remember-brand',
   'title'=>'People See Your Business but Don’t Remember Your Brand? The Hidden Cost of Inconsistent Branding',
   'category'=>'Branding & Marketing Strategy',
   'excerpt'=>'Inconsistent visuals and messaging can make a business harder to recognise. Learn how to create a more coherent brand across your website and marketing.',
   'content'=>'
<h2>Being visible is not the same as being memorable</h2>
<p>A business may appear on social media, run advertisements and maintain a website, yet still feel unfamiliar to potential customers. One possible reason is inconsistency: every channel looks or sounds as if it belongs to a different business. A recognisable brand gives people repeated cues that help them understand who you are and what you offer.</p>
<h2>1. Visual styles change from platform to platform</h2>
<p>Different colours, fonts, logo treatments and image styles can weaken recognition. Create a practical visual guide covering logo versions, colour palette, typography, spacing and image direction. Make sure the guide is easy for anyone creating content to use.</p>
<h2>2. Your message changes too often</h2>
<p>If your website describes one promise, your social profiles describe another and your ads use unrelated language, people may struggle to understand your positioning. Define the audience you serve, the problems you address, the services you provide and the tone you want to use.</p>
<h2>3. Your logo is doing all the work</h2>
<p>A logo is an important identifier, but a brand is larger than a symbol. The experience also includes writing, service explanations, customer communication, visual design and how consistently the business delivers what it says.</p>
<h2>4. Marketing has no shared direction</h2>
<p>When each campaign is planned in isolation, the business can end up with disconnected messages and duplicated effort. Set a small number of marketing priorities and connect content, creative, website updates and campaigns to those priorities.</p>
<h2>5. Design is not adapted to each channel</h2>
<p>Consistency does not mean posting the exact same artwork everywhere. A website banner, social post, presentation and advertisement have different dimensions and purposes. Keep the underlying identity consistent while adapting layouts and messages to the channel.</p>
<h2>Create a simple brand consistency system</h2>
<ul><li>Write a short positioning statement and audience description.</li><li>Document logo use, colours, fonts and image style.</li><li>Choose a consistent tone of voice and key messages.</li><li>Build reusable templates for common content formats.</li><li>Review the website, social profiles and campaign materials together.</li></ul>
<h2>How Webuildtogether can help</h2>
<p>Webuildtogether can support brand identity and logo direction, graphic design, content creation and marketing strategy. The scope may include a visual system, practical brand-use guidance, campaign creative and a channel plan aligned to your business priorities.</p>
<p>A consistent brand helps every customer touchpoint feel connected. Start with clarity, document the essentials and apply them steadily.</p>
<p><a href="/get-a-quote/">Discuss branding and marketing strategy with Webuildtogether.</a></p>\'
  ]
 ];

 foreach($articles as $article){
  $existing=get_page_by_path($article[\'slug\'],OBJECT,\'post\');
  if($existing) continue;
  $category=term_exists($article[\'category\'],\'category\');
  if(!$category) $category=wp_insert_term($article[\'category\'],\'category\');
  $category_id=is_array($category)?(int)$category[\'term_id\']:(is_int($category)?$category:0);
  $post_id=wp_insert_post([
   \'post_type\'=>\'post\',\'post_status\'=>\'draft\',\'post_title\'=>$article[\'title\'],
   \'post_name\'=>$article[\'slug\'],\'post_excerpt\'=>$article[\'excerpt\'],
   \'post_content\'=>trim($article[\'content\']),\'post_category\'=>$category_id?[$category_id]:[],
   \'comment_status\'=>\'closed'
  ],true);
  if(!is_wp_error($post_id) && $post_id){
   update_post_meta($post_id,'_wbt_editorial_draft','1');
  }
 }
 update_option('wbt_editorial_drafts_seeded',1);
}
add_action('admin_init','wbt_seed_editorial_drafts');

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
