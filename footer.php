</main><footer class="site-footer"><div class="container"><div class="footer-grid"><div><div class="brand footer-brand"><?php if(!wbt_brand_logo()){?><span class="brand-mark">W</span><span>webuildtogether</span><?php } ?></div><p>We build digital experiences, create growth and grow together.</p></div><div><h3>Explore</h3><p><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></p><p><a href="<?php echo esc_url(home_url('/our-work/')); ?>">Our Work</a></p><p><a href="<?php echo esc_url(home_url('/insights/')); ?>">Insights</a></p></div><div><h3>Connect</h3><p><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></p><p><a href="<?php echo esc_url(home_url('/get-a-quote/')); ?>">Get a Quote</a></p><p><a href="https://wa.me/917982958489" target="_blank" rel="noopener">WhatsApp</a></p><p><a href="mailto:Sandeepkoli308@gmail.com">Sandeepkoli308@gmail.com</a></p></div></div><div class="copyright">© <?php echo esc_html(date('Y')); ?> Webuildtogether. All rights reserved.</div></div></footer>

<!-- Friendly visitor helper: enquiry forms submit through the existing secure WordPress handler. -->
<div class="wbt-chat" id="wbt-chat">
 <button class="wbt-chat-launcher" type="button" aria-expanded="false" aria-controls="wbt-chat-panel" aria-label="Open Webuildtogether visitor assistant"><span class="wbt-chat-face" aria-hidden="true">✦</span><span class="wbt-chat-launcher-label">Need a hand?</span></button>
 <section class="wbt-chat-panel" id="wbt-chat-panel" aria-label="Webuildtogether visitor assistant" hidden>
  <div class="wbt-chat-head"><div class="wbt-chat-avatar" aria-hidden="true">✦</div><div><strong>Webuildtogether</strong><small>Here to help you get started</small></div><button class="wbt-chat-close" type="button" aria-label="Close assistant">×</button></div>
  <div class="wbt-chat-body">
   <div class="wbt-chat-welcome"><strong>Hi there! 👋</strong><p>What would you like help with today?</p></div>
   <div class="wbt-chat-options">
    <button type="button" data-chat-mode="lead"><span>🚀</span><span><strong>Get a project quote</strong><small>Share your goals and requirements</small></span><b>›</b></button>
    <button type="button" data-chat-mode="message"><span>💬</span><span><strong>Drop us a message</strong><small>Ask a question or request a callback</small></span><b>›</b></button>
    <button type="button" data-chat-mode="help"><span>✨</span><span><strong>What can you help me with?</strong><small>Explore ways we can support your business</small></span><b>›</b></button>
   </div>
   <div class="wbt-chat-help" hidden><strong>Here are a few ways we can help:</strong><ul><li>Build or improve a business website or online store.</li><li>Generate enquiries through digital campaigns and lead forms.</li><li>Plan Google Ads, Meta Ads and social media content.</li><li>Create branding, graphics and video content.</li><li>Improve your website experience and ongoing maintenance.</li></ul><p>Choose an option below and we’ll help you take the next step.</p><button type="button" class="wbt-chat-back">← Back to options</button></div>
   <form class="wbt-chat-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" hidden>
    <input type="hidden" name="action" value="wbt_enquiry"><?php wp_nonce_field('wbt_enquiry','wbt_enquiry_nonce'); ?>
    <input type="hidden" name="service" value="Website enquiry">
    <label class="wbt-chat-form-title">Tell us about your project</label>
    <label>Your name<input name="name" type="text" autocomplete="name" required maxlength="120" placeholder="Your name"></label>
    <label>Email address<input name="email" type="email" autocomplete="email" required maxlength="190" placeholder="you@example.com"></label>
    <label>Business / website <span>(optional)</span><input name="company" type="text" autocomplete="organization" maxlength="190" placeholder="Business name or website"></label>
    <label class="wbt-chat-service-label">What do you need help with?<select name="wbt_chat_service"><option value="">Choose a service</option><option>Website design or development</option><option>E-commerce website</option><option>Digital marketing / lead generation</option><option>Google Ads or Meta Ads</option><option>Social media and content</option><option>Branding and creative design</option><option>Website maintenance</option><option>Not sure yet</option></select></label>
    <label>Your message<textarea name="message" rows="3" required maxlength="4000" placeholder="A few details about what you need..."></textarea></label>
    <label class="wbt-chat-honeypot" aria-hidden="true">Leave this field empty<input name="wbt_website" type="text" tabindex="-1" autocomplete="off"></label>
    <button class="wbt-chat-submit" type="submit">Send enquiry <span>→</span></button>
    <button class="wbt-chat-back" type="button">← Back to options</button>
   </form>
  </div>
  <div class="wbt-chat-foot">Prefer WhatsApp? <a href="https://wa.me/917982958489" target="_blank" rel="noopener">Chat with our team</a></div>
 </section>
</div>
<?php wp_footer(); ?></body></html>