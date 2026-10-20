# SEO Action Plan — skillspassportsa.co.za

**Generated:** 28 May 2026  
**Overall SEO Health Score:** 57 / 100  
**Priority order:** Critical → High → Medium → Low

---

## CRITICAL — Fix Immediately (this week)

These issues are actively blocking indexation, wasting crawl budget, or will cause site downtime.

---

### C1. Purge 404 URLs from sitemap.xml

**Impact:** High — 32 dead URLs in sitemap waste crawl budget and generate GSC coverage errors  
**Effort:** Low — edit one XML file

**Action:**  
Remove all `/blog/<slug>.html` subdirectory entries from `sitemap.xml` that return 404. Confirmed dead patterns include:

```
/blog/impact-of-grade-10-choices.html
/blog/engineering-career-paths.html
/blog/core-maths-vs-maths-lit-grade-10.html
/blog/safe-subject-combination-grade-10.html
/blog/nsfas-funding-requirements-2026.html
/blog/grade-10-subject-choices-guide.html
/blog/data-science-career-south-africa.html
/blog/hidden-costs-dropping-out-university.html
/blog/higher-certificate-vs-diploma-vs-degree.html
/blog/computer-it-systems-careers.html
/blog/what-if-no-career-idea-grade-10.html
/blog/missed-aps-requirements-backup-options.html
/blog/tvet-colleges-in-south-africa.html
/blog/architecture-career-south-africa.html
/blog/medical-and-health-careers.html
/blog/ai-business-consultant-career.html
/blog/agriculture-environmental-careers.html
/blog/benefits-of-skillspassport.html
/blog/jobs-created-by-ai.html
/blog/impact-of-ai-on-careers.html
(plus ~12 others in /blog/ subdirectory — run full 404 check on all 32)
```

If these pages are planned for future launch, keep them out of the sitemap until they are live.

**Verification:** After saving, run: `python scripts/check_sitemap.py` or manually curl each URL.

---

### C2. Fix sitemap homepage URL

**Impact:** High — Google cannot find the canonical homepage URL in the sitemap  
**Effort:** Low — 2-line change

**Current state:** sitemap contains `https://skillspassportsa.co.za/index.html`  
**Required state:** sitemap should contain `https://skillspassportsa.co.za/` (with trailing slash)

**Action:**
1. Replace `<loc>https://skillspassportsa.co.za/index.html</loc>` with `<loc>https://skillspassportsa.co.za/</loc>` in sitemap.xml
2. Also add canonical tag to `/index.html` pointing to `/` (see C3 below)

---

### C3. Add canonical tags to all inner pages

**Impact:** Critical — without canonicals, Google cannot consolidate link equity across duplicate/near-duplicate URLs  
**Effort:** Medium — template change, but affects all pages

**Action:**  
Add the following to the `<head>` of every page template. Use the page's own URL as the canonical:

```html
<link rel="canonical" href="https://skillspassportsa.co.za/PAGE-PATH-HERE" />
```

Priority pages to fix first:
1. `/index.html` → canonical to `https://skillspassportsa.co.za/`
2. `/grade-10-subject-choices.html`
3. `/career-guidance-south-africa.html`
4. `/schools.html`
5. `/tertiary-study-choices.html`
6. All `/career-guidance/*.html` pages (if using a template, add once)
7. All `/tertiary-study-choices/*.html` pages
8. All blog posts

---

### C4. Fix or remove the APS calculator placeholder

**Impact:** High — a page titled "My Google AI Studio App" with 5 words of content is being indexed and listed in the sitemap  
**Effort:** Low

**Option A (Recommended if not ready):**  
Add `<meta name="robots" content="noindex, nofollow">` to `/aps_calculator/index.html` until the real page is built. Also remove it from `sitemap.xml`.

**Option B (Better long-term):**  
Build the actual APS calculator at `/aps-calculator.html` (the URL referenced in `llms.txt`). Add a 301 redirect from `/aps_calculator/index.html` to `/aps-calculator.html`.

**Update llms.txt** to point to the correct, working URL once it's live.

---

### C5. Renew SSL certificate (urgent — expires 29 June 2026)

**Impact:** Critical — site will go offline/show security warnings in ~32 days  
**Effort:** Low — check auto-renewal config

**Action:**  
1. SSH into the server and check certbot/Let's Encrypt renewal status:
   ```bash
   certbot renew --dry-run
   ```
2. If auto-renewal is not configured, run:
   ```bash
   certbot renew
   sudo nginx -s reload
   ```
3. Verify renewal via `openssl s_client -connect skillspassportsa.co.za:443 | grep "Not After"`

---

## HIGH — Fix Within 1 Week

### H1. Add HSTS security header

**Impact:** Medium-High — trust signal, enforces HTTPS at browser level  
**Effort:** Low — one nginx config line

**Action:** Add to nginx server block:
```nginx
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
```

---

### H2. Add missing security headers

**Impact:** Medium — security posture and minor trust signals  
**Effort:** Low — nginx config block

**Action:** Add to nginx server block:
```nginx
add_header X-Frame-Options "SAMEORIGIN" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=()" always;
```

For `Content-Security-Policy`: this requires more careful planning to avoid breaking GTM, Swiper CDN, and the careers subdomain. Start with report-only mode:
```nginx
add_header Content-Security-Policy-Report-Only "default-src 'self' https://www.googletagmanager.com https://cdn.jsdelivr.net https://careers.skillspassportsa.co.za; report-uri /csp-report" always;
```

---

### H3. Add unique H1 tags to all career-guidance pages

**Impact:** High — 60+ pages with identical H1 ("Don't Let the Wrong Subjects Close Doors on Their Future.") are near-duplicate content signals  
**Effort:** Medium — template variable needed

**Action:**  
Change the career guidance page template so the H1 incorporates the career name. Examples:

| Page | New H1 |
|---|---|
| mechanical-engineering.html | "Mechanical Engineering Career Guidance: Subject Choices & Pathways" |
| software-development.html | "Software Development Career Guidance: Subject Choices & Pathways" |
| medical-doctor.html | "Medical Doctor Career Guidance: Subject Choices & Pathways" |

If pages are generated from a data source, add the career title to the H1 template variable.

---

### H4. Fix /pricing.md — create a proper HTML pricing page

**Impact:** High — this URL is referenced in llms.txt as a key page but serves raw Markdown with no HTML, title, or meta tags  
**Effort:** Medium

**Action:**  
Create `/pricing.html` as a proper HTML page with:
- `<title>SkillsPassport Pricing — R399 Career Guidance Assessment</title>`
- Meta description
- Canonical tag
- The pricing content from `pricing.md` formatted as HTML
- A `Product` schema for the R399 assessment
- Update `llms.txt` to reference `/pricing.html` instead of `/pricing.md`

---

### H5. Update llms.txt dead references

**Impact:** Medium — AI crawlers (Perplexity, ChatGPT, Claude) use llms.txt; dead URLs reduce trust  
**Effort:** Low — text file edit

**Changes needed in llms.txt:**
1. Replace `APS Calculator: https://skillspassportsa.co.za/aps-calculator.html` with the working URL (either fix the page or remove it until it's live)
2. Replace `Pricing: https://skillspassportsa.co.za/pricing.md` with `/pricing.html` (after H4 above)
3. Fix UTF-8 encoding — em-dashes (`–`) appear as `?` characters; ensure file is saved as UTF-8

---

## MEDIUM — Fix Within 1 Month

### M1. Add BreadcrumbList schema to all inner pages

**Impact:** Medium — enables breadcrumb rich results in SERP, improves CTR  
**Effort:** Medium

**Example for `/career-guidance/mechanical-engineering.html`:**
```json
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://skillspassportsa.co.za/"},
    {"@type": "ListItem", "position": 2, "name": "Career Guidance", "item": "https://skillspassportsa.co.za/career-guidance-south-africa.html"},
    {"@type": "ListItem", "position": 3, "name": "Mechanical Engineering"}
  ]
}
```

---

### M2. Add WebSite schema with SearchAction to homepage

**Impact:** Medium — enables sitelinks search box in Google  
**Effort:** Low

```json
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "url": "https://skillspassportsa.co.za",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://skillspassportsa.co.za/blog.html?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
```

---

### M3. Add Service / EducationalOrganization schema

**Impact:** Medium — clarifies business type to Google, improves rich result eligibility  
**Effort:** Low

Add `EducationalOrganization` as a secondary type to the homepage Organization schema:
```json
"@type": ["Organization", "EducationalOrganization"]
```

Add `Service` schema to `/grade-10-subject-choices.html` and `/schools.html`.

---

### M4. Increase content depth on thin pages

**Impact:** Medium — competitive career guidance keywords reward longer, more comprehensive content  
**Effort:** High

| Page | Current Words | Target | Action |
|---|---|---|---|
| /the-golden-thread.html | 453 | 800+ | Add detailed explanation of the 5 pathways |
| /career-guidance-south-africa.html | ~600 | 1,500+ | Expand guide content |
| Blog posts (avg ~757 words) | 757 | 1,500+ | Add statistics, case studies, FAQ sections |
| Career guidance pages | ~1,116 | 1,400+ | Add APS requirements, subject list tables |

---

### M5. Fix broken emoji encoding in blog.html H1

**Impact:** Low-Medium — broken character in H1 looks unprofessional, may affect display in SERP snippets  
**Effort:** Low — single character fix

The H1 on `/blog.html` contains a character that renders as `?` (likely a broken emoji). Remove the emoji or ensure the HTML file is saved as UTF-8 and the character is properly encoded.

---

### M6. Align OG title with page title

**Impact:** Low-Medium — consistency between page title and OG title improves social sharing appearance  
**Effort:** Low

Current:
- Page `<title>`: "Career Guidance & Subject Choices SA | SkillsPassport"  
- `og:title`: "Career Guidance | SkillsPassport"

**Action:** Update `og:title` to match the page title, or use a slightly shorter but consistent variant that includes "Subject Choices SA".

---

### M7. Fix OG image filename (space character)

**Impact:** Low — spaces in URLs can cause issues with some social platform scrapers  
**Effort:** Low — rename file and update reference

**Action:** Rename `SP Logo 2026.webp` to `sp-logo-2026.webp` on the server and update all references in HTML and llms.txt.

---

## LOW — Backlog / Nice to Have

### L1. Create an About/Team page

**Impact:** Low-Medium — E-E-A-T signal; highlights Dr. Lanette Hattingh's credentials  
**Effort:** Medium

A dedicated `/about.html` page with the educational psychologist's credentials, the company history, and the science behind the assessments would strengthen E-E-A-T signals for competitive career guidance queries.

---

### L2. Add author bylines to blog posts

**Impact:** Low-Medium — Google's Helpful Content guidance rewards identified authorship  
**Effort:** Low — template change

Add author name, credentials, and link to author page on all blog posts. Add `author` field to BlogPosting schema.

---

### L3. Remove meta keywords tag

**Impact:** Negligible for rankings (Google ignores it) but adds noise  
**Effort:** Low

The homepage and likely all pages include a `<meta name="keywords">` tag. This is a 20-year-old signal ignored by all major search engines. Remove from templates to reduce HTML size marginally.

---

### L4. Implement breadcrumb navigation in HTML

**Impact:** Low-Medium — improves UX and internal linking depth  
**Effort:** Medium

Currently no breadcrumb navigation is visible on inner pages. HTML breadcrumbs combined with BreadcrumbList schema (M1) create the full implementation.

---

### L5. Connect Google Search Console and verify CrUX data

**Impact:** High long-term — enables real Core Web Vitals tracking, indexation monitoring, and GSC issue alerts  
**Effort:** Low-Medium — one-time setup

1. Verify property in GSC if not already done
2. Submit sitemap.xml (after fixing C1 and C2)
3. Monitor Core Web Vitals report and Coverage report weekly

---

### L6. Add Person schema for Dr. Lanette Hattingh

**Impact:** Low-Medium — directly signals author expertise to search engines  
**Effort:** Low

```json
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Dr. Lanette Hattingh",
  "jobTitle": "HPCSA-registered Educational Psychologist",
  "worksFor": {"@type": "Organization", "name": "SkillsPassport"}
}
```

---

## Implementation Roadmap

| Week | Priority | Actions |
|---|---|---|
| Week 1 | Critical | C1: Fix sitemap (remove 404s), C2: Add homepage URL, C5: Check SSL renewal |
| Week 1 | Critical | C3: Add canonicals to homepage, key service pages, career-guidance template |
| Week 1 | Critical | C4: Noindex or remove APS calculator placeholder |
| Week 2 | High | H1-H2: Add HSTS + security headers in nginx |
| Week 2 | High | H3: Add unique H1s to career-guidance pages |
| Week 2 | High | H4-H5: Create pricing.html, fix llms.txt |
| Week 3-4 | Medium | M1: BreadcrumbList schema, M2: WebSite schema |
| Week 3-4 | Medium | M3: EducationalOrganization schema |
| Month 2 | Medium | M4: Content expansion (blog posts, thin pages) |
| Backlog | Low | L1-L6: About page, author bylines, breadcrumbs |

---

## Expected Score After Critical + High Fixes

| Category | Current | After C+H Fixes | Change |
|---|---|---|---|
| Technical SEO | 45 | 72 | +27 |
| On-Page SEO | 50 | 68 | +18 |
| Content Quality | 55 | 58 | +3 |
| Schema | 60 | 70 | +10 |
| Performance | 65 | 70 | +5 |
| AI Search Readiness | 72 | 80 | +8 |
| Images | 85 | 87 | +2 |
| **Overall** | **57** | **71** | **+14** |

---

*Action Plan generated: 28 May 2026 | Based on FULL-AUDIT-REPORT.md findings*
