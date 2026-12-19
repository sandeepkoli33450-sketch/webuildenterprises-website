# Webuildtogether — Website Visual Asset Checklist

**Audit date:** 20 December 2026  
**Theme version in GitHub:** 1.1.0  
**Purpose:** Plan the images and creative content needed for the current website without duplicating existing artwork.

## 1. Audit snapshot

### Current project library
The GitHub `assets/images/` folder contains 41 image files at the time of this audit (SVG and WebP). The library includes:
- Brand logo and chatbot mascot.
- Homepage and service illustrations / photographs.
- Service category and concept artwork.
- Five article feature illustrations.
- Contact, quote, FAQ, process, industries, legal and 404 illustrations.

### Live-site checks
The following core routes were checked on the GoDaddy temporary site:
- Home, About, Services, Our Work, Industries, Process, Insights, Contact, Get a Quote, FAQ, Privacy Policy and Terms.
- Five service-category pages.
- Six representative individual service pages.
- All five current Insights articles.

**Observed issues / notes**
- Most inspected public pages load and display their expected copy and existing image assets.
- The live homepage still shows the older W+T hero artwork in its HTML; the photographic hero is a CSS background, so verify the deployed stylesheet/cache in a browser after the latest upload.
- The About page is already using `team-collaboration.webp`.
- The Services overview and service-category pages are using the newer WebP set.
- Service pages reuse a small number of images across multiple services. This is acceptable for now, but more tailored service imagery would make the pages feel less repetitive.
- Insights uses five article-specific SVG feature images. They work as placeholders, but richer editorial WebP images would improve the article cards and article headers.
- Our Work has six labelled illustrative concepts, not real client case studies. The concept visuals are backgrounds in CSS and should remain clearly marked as demonstrations until approved client screenshots are available.
- `/privacy-policy/` returned a 404 during this audit. The Terms page still contains a starter/legal-review notice. Legal pages are listed for completeness only; no legal-content changes are included in this visual plan.

## 2. Page-by-page visual checklist

Legend: **Existing** = asset is already in the repository/live page; **Create / upgrade** = recommended new visual; **Optional** = useful but not essential.

| Page / area | Recommended visual assets | Current status | Image brief / content to show |
|---|---:|---|---|
| Home — hero | 1 wide hero background | Existing: `hero-team-collaboration.webp` in GitHub | Wide 16:9 or 2:1 scene of a small diverse creative/digital team planning around a screen; generous darker negative space on the left for white headline and buttons. |
| Home — selected work | 3 card visuals | Existing: older WebP visuals referenced by homepage template | Replace/refresh with three polished mockups: business website on laptop/mobile, paid campaign analytics dashboard, and brand identity stationery/social kit. Mark as illustrative concepts. |
| About | 1 team/collaboration photo | Existing: `team-collaboration.webp` | Warm but professional collaborative team planning scene. Avoid implying the people are actual employees; caption as illustrative if needed. |
| Services overview | 1 overview illustration + 5 category-card images | Existing: `services-overview.svg` and 5 category WebPs | Keep the overview as SVG. Keep category images distinct: website workspace, marketing analytics, campaign planning, social/content production, brand identity. |
| Web Solutions category | 1 banner | Existing: `website-design-workspace.webp` | Responsive website design on laptop/tablet/mobile; clean UI, no readable fake client data. |
| Digital Marketing category | 1 banner | Existing: `performance-analytics.webp` | Marketing planning and channel analytics on screens; use fictional/non-readable dashboard data. |
| Performance Marketing category | 1 banner | Existing: `project-planning-process.webp` | Campaign optimisation, reporting and measurement scene; avoid fabricated results or metrics. |
| Social Media & Content category | 1 banner | Existing but reuses `performance-analytics.webp` | **Upgrade recommended:** content creator arranging social posts, camera/phone and content calendar; no third-party platform logos unless approved. |
| Creative & Branding category | 1 banner | Existing: `brand-identity-studio.webp` | Brand moodboard, typography, colour swatches and packaging/identity applications. |
| 17 individual service pages | 1 relevant lead visual per page (can be shared by closely related services) | Existing: 7 newer WebP themes are mapped across the 17 pages; several are reused | See service-page image plan below. No need to create 17 separate files immediately; create 8–10 distinct service visuals and reuse only within related service groups. |
| Our Work / Portfolio | 6 concept mockup visuals | Existing: 6 CSS background images | **Upgrade recommended:** six realistic device/mockup compositions (e-commerce storefront, property discovery site, brand identity, paid campaign creative, B2B service website, social content system). Keep “DEMO CONCEPT — NOT CLIENT WORK” labels. |
| Industries | 1 overview illustration + 8 industry card visuals | Existing: `industries-overview.svg`; no individual card photos | **Optional upgrade:** 8 consistent photos or editorial illustrations for retail/e-commerce, real estate, healthcare, education, hospitality, startups/SMEs, professional services and corporate/B2B. Can be one image per card or a single 8-panel image only if it remains legible. |
| Process | 1 four-step roadmap visual | Existing: `process-roadmap.svg` | Keep SVG. Optional four small icons for Discover, Strategize, Build & Execute, Grow; do not add four large stock photos. |
| Insights listing | 1 editorial header + 5 article thumbnails | Existing: `insights-editorial.svg` + 5 article-specific SVGs | Keep header SVG. Upgrade the five article thumbnails to 5 matching WebP editorial images; same image can be reused as that article's hero. |
| Blog article 1 — website enquiries | 1 feature image | Existing SVG: `featured-website-enquiries.svg` | Website analytics on screen beside a contact/enquiry form; visual idea: visitors not converting. |
| Blog article 2 — social media | 1 feature image | Existing SVG: `featured-social-media.svg` | Content calendar, phone with generic social tiles, creator planning content; avoid fake engagement counts. |
| Blog article 3 — paid ads | 1 feature image | Existing SVG: `featured-performance-ads.svg` | Ad campaign dashboard, search/social campaign planning and lead-quality review; no invented performance numbers. |
| Blog article 4 — e-commerce cart | 1 feature image | Existing SVG: `featured-ecommerce.svg` | Product page, shopping cart and checkout flow on mobile/laptop; no real brand/product marks. |
| Blog article 5 — branding | 1 feature image | Existing SVG: `featured-branding.svg` | Cohesive brand board showing logo applications, palette, typography and packaging. |
| Contact | 1 supporting illustration | Existing: `contact-support.svg` | Keep. Optional replacement only if a matching real team/contact photo is approved. |
| Get a Quote | 1 supporting illustration | Existing: `quote-project.svg` | Keep. Optional visual: project brief, wireframe and planning desk; do not duplicate Contact artwork. |
| FAQ | 1 supporting illustration | Existing: `faq-help.svg` | Keep. No extra images needed. |
| Privacy Policy / Terms | 1 illustration each | Existing: `privacy-security.svg`, `terms-agreement.svg` | Keep current illustrations if/when pages are restored and legally reviewed. |
| 404 page | 1 illustration | Existing: `not-found.svg` | Keep. |
| Chatbot | 1 mascot | Existing: `chatbot-mascot.webp` | Keep the approved mascot and current animation; no new image needed. |
| Header / footer | 1 brand logo | Existing: `webuildtogether-logo.svg` | Keep exact approved logo; do not recreate or stretch. |

## 3. Individual service page image plan

The 17 individual service pages currently share images by category. This is the recommended subject for each page. Related services can share a visual where the subject genuinely overlaps.

| Individual service page | Image subject / creative brief |
|---|---|
| Website Design | Desktop and mobile website wireframes becoming a polished responsive page. |
| Website Development | Developer workspace with code/editor and a live responsive site preview. |
| E-commerce Website | Product grid, product detail, cart and checkout on laptop/mobile. |
| Website Maintenance | Website health check, update/backup checklist and support workspace. |
| Digital Marketing Strategy | Channel planning board connecting audience, content, campaigns and goals. |
| SEO | Search visibility concept: site structure, content planning and technical audit dashboard; no ranking claims. |
| Google Ads & PPC | Search ad structure, keyword grouping and campaign dashboard; no fake spend or ROAS. |
| Meta Ads | Social campaign creative variations and audience planning; generic interface only. |
| Social Media Management | Monthly content calendar, post previews and publishing workflow. |
| Social Media Marketing | Creator/community engagement planning and social campaign concepts. |
| Content Creation | Copywriting, photography/video setup and content production desk. |
| Branding & Logo Design | Brand moodboard, logo explorations, typography and colour palette. |
| Graphic Design | Designer's desk with digital/print layouts, posters and social graphics. |
| Video Production | Camera/lighting/editing timeline and a video preview screen. |
| Influencer Marketing | Creator collaboration planning, content brief and approval workflow; no real influencer likeness without permission. |
| Lead Generation | Landing page, enquiry form and lead-routing/follow-up flow; no fake conversion metrics. |
| Marketing Strategy | Customer journey, positioning and channel roadmap on a planning board. |

## 4. Recommended production quantities

### Priority 1 — strongest visual impact
Create or upgrade **14 visuals**:
- 3 homepage selected-work mockup images.
- 6 portfolio concept mockup images.
- 5 blog feature images (replace the current SVG thumbnails; use the same image on each article page).

### Priority 2 — improve page variety
Create **8 industry card images** (optional but recommended if the Industries page is to become more visual).

### Priority 3 — service differentiation
Create **8–10 service-specific images**. Start with Website Design, Development, E-commerce, SEO, Paid Ads, Social Media, Branding and Video Production. Reuse these sensibly across related pages rather than making 17 near-identical images.

### Already covered — do not recreate now
- 1 homepage hero background.
- 1 About collaboration image.
- 1 Services overview illustration and 5 category visuals.
- 1 Industries overview illustration.
- 1 Process roadmap illustration.
- 1 Insights header illustration.
- 2 Contact / Quote illustrations.
- 1 FAQ illustration.
- 2 legal illustrations and 1 404 illustration.
- 1 chatbot mascot and 1 logo.

**Practical total:** the site already has its foundational imagery. For the next creative batch, prepare **14 priority upgrades** first. The 8 industry images and 8–10 service visuals can follow in separate batches. This avoids generating dozens of assets before we know which ones genuinely improve the design.

## 5. Creative production standards

- Preferred formats: WebP for photographs/mockups; SVG only for simple icons, diagrams and lightweight illustrations.
- Suggested dimensions:
  - Hero backgrounds: 1920 × 1000 px (wide landscape).
  - Page/category banners: 1600 × 900 px.
  - Portfolio and service cards: 1200 × 900 px or 16:9.
  - Blog feature images: 1600 × 900 px, consistent crop across all five.
  - Industry cards: 1000 × 1000 px or 4:5, consistent treatment.
- Keep the navy/turquoise/white/ice-blue brand palette and a coherent photographic/editorial style.
- Leave clean negative space where text overlays are planned.
- Avoid text baked into images; use HTML text so it remains readable and responsive.
- Do not use fake client logos, fabricated testimonials, fake dashboards/metrics, or images that imply a fictional team is the actual staff.
- Use descriptive filenames and meaningful alt text. Decorative background images should have empty alt text or remain CSS backgrounds.
- Optimise file sizes and use responsive crops; avoid unnecessarily large full-resolution images on mobile.

## 6. Completion checklist

- [x] Audit current GitHub image library.
- [x] Check the live core pages, service categories and five blog articles.
- [x] Identify current image reuse and missing visual variety.
- [x] Define per-page image subjects and recommended formats.
- [ ] Create 3 homepage portfolio mockups.
- [ ] Create 6 portfolio concept mockups.
- [ ] Create 5 editorial WebP blog images.
- [ ] Create 8 optional industry card visuals.
- [ ] Create 8–10 tailored service visuals.
- [ ] Upload new assets to `assets/images/`.
- [ ] Map each new asset to its page and alt text.
- [ ] Verify image loading and crop at desktop, tablet and mobile sizes.
- [ ] Confirm GoDaddy is serving the latest theme files and stylesheet.

## 7. Important deployment note

This audit checked the live site and GitHub source separately. A GitHub commit does not automatically prove that GoDaddy is serving the same theme files. After uploading the latest files, clear any WordPress/hosting/CDN cache and re-check the live pages. The Privacy Policy route was still 404 in this audit; the Terms page still shows a starter/legal-review notice. Those are non-visual launch items and are not part of this image-production scope.
