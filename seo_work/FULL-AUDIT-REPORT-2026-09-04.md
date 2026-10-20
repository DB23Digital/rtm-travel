# Full SEO Audit — rtmtravel.co.za

**Date:** 04/09/2026
**Scope:** all 14 indexable pages (full site), live site + `dist/` deployment source
**Overall SEO Health Score:** **74 / 100**
**Business type detected:** B2B professional service — Travel Management Company (TMC). Service-area business, head office Cape Town, second target metro Johannesburg. No storefront. Locale en-ZA.

## Category scores

| Category | Weight | Score | Weighted |
|---|---|---|---|
| Technical SEO | 22% | 82 | 18.0 |
| Content Quality | 23% | 62 | 14.3 |
| On-Page SEO | 20% | 80 | 16.0 |
| Schema / Structured Data | 10% | 76 | 7.6 |
| Performance (CWV) | 10% | 62* | 6.2 |
| AI Search Readiness | 10% | 78 | 7.8 |
| Images | 5% | 92 | 4.6 |
| **Total** | | | **74.5** |

\* Performance is an **estimate from static inspection only**. The PageSpeed Insights API returned a daily-quota-exceeded error and no API key is configured, so there is no lab or CrUX field data in this audit. Treat the performance score as provisional.

---

## Executive summary

This is a well-built static site with unusually good technical hygiene for its size. Redirects, canonicals, robots directives, image alt coverage and structured-data breadth are all in better shape than typical for a 14-page SME site. The score is held down by two things, both off the technical axis: **the site cannot prove anything it claims**, and **the conversion layer discards the traffic the content earns**.

### Top 5 critical / high issues

1. **Every CTA site-wide points to one generic form.** All pages funnel to `/#contact`, a single homepage form with no `action` attribute (JS-submitted) and — confirmed by inspection — **no hidden source field**. Lead source is not captured at all, so a CFO arriving on the budget-benchmark page and a cold homepage visitor are operationally indistinguishable. Articles carry a single buried CTA in ~1,300 words.
2. **No proof assets exist.** `/about`, `/team`, `/case-studies`, `/testimonials`, `/pricing` all return 404. Zero testimonials, zero client logos, zero named case studies, zero review or `aggregateRating` schema anywhere. For a B2B TMC selling to CFOs this is the largest single credibility gap.
3. **The "15–20% savings" claim is unsourced** and repeated across 5 of 6 guide pages. Only one instance is even loosely qualified ("according to industry spend studies"), with no named report, link or year. This is both a trust problem with the CFO persona and an active suppressor of AI citation, which downweights untraceable numeric claims.
4. **No Content-Security-Policy header** (and no COOP/CORP). Confirmed absent on live responses. All other security headers are present and correct.
5. **`100%%` double-percent typo** in the author bio block, user-visible on 6 pages: `business-accommodation`, `conference-event-travel`, `corporate-flight-booking`, `travel-policy-approval-management`, `in-house-vs-travel-management-company`, `corporate-travel-management-johannesburg` (plus their `dist/` copies).

### Top 5 quick wins

1. Fix the `100%%` typo — 6 files, one `sed`.
2. Strip `.html` from the 7 URLs in `/llms.txt` so the one file whose purpose is handing crawlers canonical URLs stops emitting 301s.
3. Add CSP + COOP headers to the `mod_headers` block in `.htaccess`.
4. Extend `AddOutputFilterByType DEFLATE` to cover `image/svg+xml`, `application/xml`, `text/xml`, `text/plain` — confirmed that `sitemap.xml` and `robots.txt` currently ship uncompressed.
5. Rewrite the homepage `<h1>` to carry the service + geography, demoting the narrative line to a subhead.

---

## Technical SEO — 82/100

**Verified correct** (no action needed): `http` to `https`, `www` to bare, `/x.html` to `/x`, `/index.html` to `/`, trailing-slash strip — all single 301s. Self-referencing canonical on all 14 pages. Unknown paths return a true 404. HSTS (`max-age=31536000; includeSubDomains`), `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy` all present. `robots.txt` allows all and declares the sitemap. Viewport correct, no `user-scalable=no`. `lang="en-ZA"` throughout. All content is server-rendered — body text *and* JSON-LD both parse from raw `curl` with no JS execution.

### Findings

- **Critical — no Content-Security-Policy.** Add to the `<IfModule mod_headers.c>` block in `.htaccess`. Must permit `fonts.googleapis.com`, `fonts.gstatic.com` and the GTM domain, all of which are in current use.
- **High — no Cross-Origin-Opener-Policy / Cross-Origin-Resource-Policy.** Same block.
- **Medium — 3-hop redirect chain** for legacy inbound links. Verified: `http://www.rtmtravel.co.za/corporate-travel-management.html` resolves in 3 hops. Affects old backlinks, bookmarks and print material. Merge the force-HTTPS and strip-www rules into one rewrite with an `[OR]` condition group so external links resolve in a single hop.
- **Medium — `/404` returns HTTP 200 with a real title** ("Page Not Found | RTM Travel"). `/404.html` 301s to `/404`, which then serves 200. The 404 *route* correctly returns 404 status, so this is a soft-404-indexation hygiene issue rather than a crawl error. Add `<meta name="robots" content="noindex">` to `404.html`. Same for `google912e8d5282937ca7.html`, which has no robots meta and an empty `<title>`.
- **Medium — compression gaps.** Confirmed: `sitemap.xml` and `robots.txt` return no `Content-Encoding`. HTML/CSS/JS gzip correctly.
- **Medium — Google Fonts is a render-blocking third-party dependency** (Inter + Montserrat, 7 weights). `display=swap` is set, which avoids invisible text, but there is no `preload` for the above-fold weight and no self-hosted fallback. Relevant here specifically because the audience is on corporate networks, some of which block Google Fonts domains. Self-hosting would remove the dependency, allow local cache control, and shrink the CSP allowance.
- **Medium — sitemap `lastmod` is a deploy timestamp, not a content date.** All 14 URLs share `2026-09-03`. Every future deploy will flatten all values regardless of what changed, degrading re-crawl prioritisation. Source `lastmod` from git file history or a content hash in `generate_sitemap.cjs`.
- **Low — IndexNow not implemented.** Cheap to add as a post-deploy step in `scripts/build_cpanel_zip.py`. Low urgency (Google and Bing already have full sitemap access) but near-zero cost for Bing/Yandex freshness on the newer pages.
- **Low — no `Cache-Control: immutable`** on the content-hashed assets (`main-*.js`, `main-*.css`), which are safe to mark as such.
- **Low — orphan pages are all correctly handled.** `rtm-portal-landing`, `rtm-process-workflow`, `rtm-travel-request-form` and the gated download landing are absent from the sitemap and carry `noindex, nofollow` — correct. `contact.php` and `download.php` are POST-only handlers, not pages. No content page is missing from the sitemap.
- **Low — 40 `ezgif-frame-*.jpg` files** (~1.3MB) ship to production but are only reachable behind an undocumented `?hero=classic` A/B toggle. Confirm the experiment is meant to remain shipped; if not, remove the code path and the files.

---

## Content Quality — 62/100

The writing itself is strong: specific, numerate, aimed squarely at a finance audience, and free of the generic filler most TMC sites run. Word counts are healthy (service pages 863–1,119; guides 1,072–1,980). A named author with tenure appears on every guide page. Dates are server-rendered correctly inside `<time datetime="...">`. Boilerplate overlap between service pages was measured and is confined to nav, footer, NAP and the bio block — **there is no duplicated body copy**.

The problem is corroboration.

### Findings

- **High — no proof pages exist.** `/about`, `/about-us`, `/team`, `/case-studies`, `/testimonials`, `/clients`, `/reviews`, `/pricing` all confirmed 404. Build, at minimum, an About/Team page and a results or case-studies page with real numbers (anonymised by sector if client names cannot be used).
- **High — the "15–20% savings" claim is unsourced** on 5 of 6 guide pages. Either cite a named third party (GBTA regional data, ASATA, SAACI) with a URL, or reframe as RTM's own client-outcome data with a stated cohort and date range. First-hand data is the stronger E-E-A-T play and RTM presumably has it.
- **High — no pricing or fee-model disclosure anywhere.** "Transaction fee" and "management fee" are discussed as concepts on `/corporate-flight-booking` and `/in-house-vs-travel-management-company` without ever stating how RTM charges. For a CFO this is a required decision input; its absence pushes the enquiry to a competitor who publishes ranges. (Note: real figures — R80–R250 per booking — do appear in FAQ prose on the service pages, so the information exists but is not presented as a fee model.)
- **High — `/articles` is thin at 296 words**, essentially a bare directory of teaser snippets. Add a 150–250-word intro framing the hub's purpose and audience, plus original one-line summaries per article rather than reused meta descriptions.
- **Medium — the brand/legal-entity relationship is never explained.** Every bio says "Anthea Ronne has run Remmitz Travel Management since 2008" while the brand and domain are RTM Travel, and the footer adds "in association with eTravel" with no explanation. Schema handles it correctly via `alternateName`, but no human-readable sentence states the relationship. To a CFO running due diligence an unexplained name mismatch reads as a flag. One declarative sentence fixes it.
- **Medium — accreditation claims are asserted but never verifiable.** ASATA, IATA and BEE Level 1 appear repeatedly in prose and as footer logos, never hyperlinked to a registry entry, accreditation number or certificate. The ASATA public member-directory listing could not be confirmed to exist — worth checking in the member portal directly, because an unlinked accreditation claim is materially weaker than a citation with a live backlink.
- **Medium — author credentialing is thin beyond the name.** No bio page, no accreditation numbers tied to the person, no other named staff. If a wider team exists it is invisible; if the operation is single-principal, key-person continuity is worth addressing directly, because buyers at this deal size ask.
- **Medium — only one authoritative outbound citation site-wide** (`sars.gov.za`, on the SARS page). `/duty-of-care-business-travel` names the OHS Act and BCEA without linking to the legislation or the Department of Employment and Labour.
- **Medium — structural cannibalisation risk** between `/`, `/corporate-travel-management` and `/in-house-vs-travel-management-company`, all plausibly targeting "corporate travel management South Africa." This is an on-page targeting assessment, **not confirmed against Search Console query data**. Differentiate deliberately: `/` commercial, the guide as definitional pillar, the comparison page as decision-stage — then verify in GSC whether clicks are actually splitting.

---

## On-Page SEO — 80/100

Titles and meta descriptions are present, unique and well-written on all 14 pages. Every page has exactly one `<h1>`. Heading depth is healthy (H2 2–13, H3 0–26). Internal linking is dense and reciprocal — an early impression of an orphaned site was a measurement artefact; links are relative without a leading slash (`href="articles"`), which resolves correctly on a flat root.

### Findings

- **High — the homepage `<h1>` carries no keyword or geography.** It reads "This is what corporate travel looks like when nobody's managing it." The `<title>` is correctly optimised, so rankings are not crippled, but the highest-weight on-page element does none of the work, and a CFO who searched a functional term lands on copywriting. Every competitor in the top 10 leads with a literal service+location H1. Move the narrative line to a subhead; make the H1 "Corporate Travel Management for South African Businesses" or similar.
- **Medium — `100%%` typo** in the bio block on 6 pages (see executive summary).
- **Medium — two titles exceed the SERP display width:** `/sars-online-traveller-declaration-business-travel` at 82 characters and `/corporate-travel-budget-south-africa` at 75. Both will truncate. Trim to 60 or fewer.
- **Low — two dead `href="#"` links** on the homepage.
- **Low — relative hrefs without a leading slash** work today on a flat root and will break the day any page moves into a subdirectory. Cheap to normalise to root-relative now.
- **Info — `?hero=classic` and `?` parameter URLs are crawlable** but correctly canonicalise to `/`. No duplicate-content risk.

---

## Schema & Structured Data — 76/100

Coverage is genuinely good: `TravelAgency` + `WebSite` + `FAQPage` on the homepage, `Service` + `FAQPage` + `BreadcrumbList` on service pages, `Article`/`BlogPosting` + `BreadcrumbList` on guides, `CollectionPage` + `ItemList` on `/articles`. All server-rendered. No deprecated types. `@context`, `@type` validity, required properties, date formats and absolute URLs all pass. The `TravelAgency` node is referenced by `@id` from service pages rather than duplicated — correct practice. `sameAs` is complete (company LinkedIn, founder LinkedIn, Instagram, Google Knowledge Graph), `alternateName` is set, `memberOf` links ASATA and IATA, and a `founder` Person sub-entity is present.

### Findings

- **High — `@id` / `mainEntityOfPage` on the SARS post use trailing-slash URLs** while its canonical, BreadcrumbList and the `/articles` ItemList reference use the extensionless no-slash form. `mainEntityOfPage` must equal the canonical exactly; it currently does not.
- **Medium — three different `@id` conventions in use** across six near-identical hand-authored templates. `corporate-travel-management`, `corporate-travel-budget-south-africa` and `corporate-travel-policy-template` build FAQ `@id` as `{url}/#faq` against their own no-slash canonical. `in-house-vs-travel-management-company` is the only internally consistent page. There is no shared build step, so each file needs correcting by hand.
- **Medium — four Article nodes have no `@id` at all**, so they cannot be referenced or de-duplicated within the graph.
- **Medium — no `aggregateRating` or `Review` schema anywhere.** This is a content gap before it is a markup gap: there is nothing to mark up because there are no testimonials. Do not add placeholder ratings.
- **Low — `mainEntityOfPage` missing** from 5 of 6 Article/BlogPosting pages; **`isPartOf` back-reference to the WebSite node missing** from every page except `/privacy-policy`.
- **Low — real pricing exists in FAQ prose (R80–R250 per booking) but is never structured.** No `Offer.priceSpecification` on any Service node, and no `hasOfferCatalog` on either the `TravelAgency` node or the six Service nodes.
- **Low — `priceRange: "$$"`** is meaningless on a B2B TMC; the field is designed for consumer local business. Remove.
- **Low — geo coordinates at 4 decimal places** (-33.9249, 18.4241) rather than 5. Pull the exact GBP pin.
- **Low — the founder Person node has no `url`** because there is no bio page to point at.
- **Medium — remove the FAQPage markup.** It earns nothing from Google: FAQ rich results were removed for **all** sites on 07/05/2026 (previously gov/health-only since Aug 2023); docs pulled Jun 2026, GSC reporting ended Jun 2026. The markup here is well-formed and matches the visible on-page FAQs (spot-checked), so it is not actively harmful — but the house rule in `DB23 AI Agency/seo-aeo-geo-skills/TEAM-RUNBOOK.md` is explicit that finding FAQPage on a client site makes removal a valid task, and the RTM vault note already carries an open thread to strip it from 4 pages (it was reintroduced by the 12/08/2026 remediation against that rule). Keep the question-based *headings* and Q&A content — those still drive answer selection. Only the markup goes.
- **Dropped recommendation:** a `WebSite`/`SearchAction` sitelinks search box was suggested during the audit. Rejected — that feature was retired in late 2024.

---

## Performance — 62/100 (provisional, not measured this run)

No lab or field data captured this run. PSI API quota exhausted, no key configured, no CrUX access. Findings below are from static inspection of `dist/` and the hero implementation.

**Prior measurement on record:** the 17/08/2026 audit logged **LCP 9.0s**, attributed to the hero film. Two things have changed since: the doubled-path `assets/assets/` hero-frame 404 bug is **fixed** (verified — 1280 and 720 `frame_000` and a mid-sequence frame all return 200), and a 16KB LCP frame is now preloaded at `fetchpriority="high"`. So the 9.0s figure is stale and probably much improved, but it is the only real measurement that exists and nothing has re-measured since. Against the standing thresholds (LCP 2.5s, INP 200ms, CLS 0.1), re-measuring is the priority — this category should not be scored from inspection twice in a row.

- **Medium — the scroll-film hero is 361 JPEG frames per breakpoint: 15MB at 1280, 7.1MB at 720.** Loading is windowed (18-frame radius, decoded off-thread via `ImageBitmap`), so this is not an eager 22MB download, and the LCP element is handled well — `frame_000` is preloaded at `fetchpriority="high"` and is only 16KB at 720. But a mobile user who scrolls the full hero still pulls up to 7.1MB.
- **Medium — no `navigator.connection.saveData` or `effectiveType` guard.** A `prefers-reduced-motion` check exists at `src/hero-film.js:78` and a `max-width: 820px` branch at line 97, but nothing responds to a metered or slow connection. Per the standing assumption that the primary visitor is a mid-range Android on metered data, add a data-saver branch that falls back to the static poster frame.
- **Medium — INP risk.** Frame decode/paint is driven off scroll position via `requestAnimationFrame`. Tapping a nav link while the film is still resolving is the realistic worst case on a mid-range device. Verify the canvas has fixed `width`/`height` *attributes* (not only CSS) so the fallback-to-film swap cannot shift layout.
- **Consider replacing 361 JPEGs with a real H.264/WebM video** (~2–4MB for equivalent duration), or cutting the frame count hard.
- **Note:** `assets/RTM_travel.mp4` (10.8MB, untracked) is the frame-extraction source and is not referenced from `dist/`. Not deployed, no impact — but it is sitting untracked in the working tree along with three `rtmtravel-cpanel-*.zip` build artefacts.

---

## Images — 92/100

The best-maintained area of the site. **Zero images missing alt text** across all 14 pages. Explicit `width`/`height` on the images sampled. WebP throughout. 18 of 19 homepage images carry `loading="lazy"`, with the LCP image correctly excluded and preloaded. No single image served from an indexed page exceeds 150KB (largest: 140KB `about-team`). Only gap: SVG and font assets are served uncompressed (covered under Technical).

---

## AI Search Readiness — 78/100

- `robots.txt` explicitly allows GPTBot, OAI-SearchBot, ClaudeBot and PerplexityBot, and blocks CCBot and `anthropic-ai` (training-only). Deliberate and correct.
- `/llms.txt` present, 200, well-structured. **Caveat, per the house rule:** Google's documentation confirmed on 15/06/2026 that Search does not use `llms.txt`, and `seo-aeo-geo-skills/TEAM-RUNBOOK.md` says never to recommend or build it. It exists here already, so it is not worth removing, but no Google-side value should be attributed to it and it should not be presented to the client as a ranking asset.
- Full SSR: content extracts cleanly with zero JS execution.
- **Low — all 7 URLs in `/llms.txt` use `.html`** and therefore 301. Single clean hop, no chains, so nothing is broken. Worth the five-minute fix for consistency while the file exists, but given the file has no Google value, this is a tidy-up rather than an optimisation. Downgraded from Medium accordingly.
- **Medium — the unsourced 15–20% stat directly suppresses citability** (see Content).
- **Medium — no third-party validation** means the site is not plausibly citable for comparative queries like "best corporate travel management company South Africa" — only for definitional and regulatory ones.
- **Low — body paragraphs are short** (max observed 86 words), so retrieval usually has to stitch adjacent paragraphs to form a complete answer. Adding one self-contained ~150-word canonical-answer paragraph per guide page, positioned under the H1, is the highest-leverage citability change available. (The "134–167 word optimal window" figure quoted during the audit is not a verified standard — treat the direction as sound and the precise number as unsupported.)
- **Low — no YouTube, no Reddit presence, no video anywhere.** A ceiling on authority signal rather than a defect.

**Per-page citability** (strongest first): `/sars-online-traveller-declaration-business-travel` 82 — dated trigger event, quick-answer lead block, 7-question FAQ; `/duty-of-care-business-travel` 78 — best definition-first opening; `/in-house-vs-travel-management-company` 76; `/corporate-travel-management` 75; `/corporate-travel-policy-template` 74; `/corporate-travel-budget-south-africa` 73.

---

## Local SEO — 54/100

Correctly modelled as a service-area business with no published street address (suburb + postcode only). **This is the right posture for a TMC — do not manufacture a street address.** NAP is character-for-character consistent across footer, schema and LinkedIn, and the source carries a comment enforcing that discipline. Keep it.

- **Critical (unverifiable from the site) — confirm the Google Business Profile is configured as a service-area business** with a hidden address and the correct primary category. Wrong category is the single largest negative local ranking factor and cannot be checked from the website.
- **Critical (unverifiable from the site) — check GBP review velocity.** Zero on-site review proof makes this invisible externally. If velocity has lapsed it is an active ranking risk, not merely a trust gap.
- **High — no direct GBP/Maps link anywhere.** The `sameAs` entry is a Knowledge Graph *search* URL, not a `g.page`/Maps place link. Add the real one to the footer NAP block and to `sameAs`.
- **High — no review-acquisition path.** Build a post-trip review request flow, then surface 3–5 testimonials with `Review`/`aggregateRating` tied to the `TravelAgency` entity.
- **Medium — citation footprint unverified beyond LinkedIn.** ASATA directory listing could not be confirmed (their find-an-agent path 404'd); Brabys and Yellow Pages SA could not be checked without a SERP API. Treat as open actions, not passes.
- **Medium — the company LinkedIn page has 1 follower**, which actively undercuts authority for anyone who clicks through from `sameAs`.
- **Low — `anthea@rtmtravel.co.za` is the sole contact address.** No `bookings@` or `info@` role alias. Continuity risk, and reads as sole-proprietor for a business presenting 11–50 staff.
- **The Johannesburg page passes the doorway-page test.** It states plainly that the business is based in Cape Town and is not a branch office, answers the office question directly in its FAQ, and carries real local operational detail (OR Tambo vs Lanseria, Sandton corridor, Africa-routing visa lead times). This is exactly right. **Do not add a Johannesburg 011 number** — implying a presence that does not exist would create the guideline risk this page currently avoids.
- **Durban/Pretoria pages are not yet justified.** The JHB page works because there was substantive local nuance to write. Build more only when there is comparable real material *and* demand data, otherwise they become the doorway pages this site has so far avoided.

---

## Search Experience (SXO) — 66/100

SERP consensus across all four head terms is unambiguous: every top-10 result is a TMC homepage or service-category page from a real accredited agency (Corporate Traveller, Thompsons, XL Turners, ATPI, FCM, Travel Group). **RTM's page types match** — the money pages are commercial service pages, the guides are correctly typed as informational and are not competing for transactional terms. The mismatch is not structural; it is the homepage H1 (covered under On-Page) and the conversion layer.

**Critical — the funnel does not function as a funnel.** Confirmed by inspection: one form site-wide, on the homepage, with fields first/last name, contact number, company, email, subject, message, POPIA checkbox — **no `action` attribute (JS-submitted) and no hidden source field**. Every CTA on every page resolves to `/#contact`. Service pages repeat the same link 4–5 times; article pages carry it once, buried in ~1,300 words. A CFO on `/corporate-travel-budget-south-africa` — a bottom-of-funnel page for someone actively benchmarking spend — gets the identical cold form as a homepage visitor, and the enquiry arrives with no indication of where it came from. The content strategy is doing acquisition work the conversion layer throws away.

`/corporate-travel-policy-template` is the one page with a real download gate, which is good practice, but there is no evidence the downloader is subsequently funnelled into a sales conversation.

**Persona scores:** HR/risk 52/100 (the duty-of-care page reads as legal education, not a lead asset — 1 CTA in 1,295 words, no scannable checklist, no named legal reviewer); CFO cost-control 61/100 (right pain points, but the unsourced stat and no benchmark-capture tool despite that being the page's whole promise); EA/speed-of-booking 60/100.

One correction to the analysis: a WhatsApp path (`wa.me`) and a `tel:` link **do** exist on every page, so the urgent-support route is not absent — but it is not *differentiated*, which is the real finding. Split the paths explicitly: phone/WhatsApp-first for a traveller who needs help now, form for new business.

---

## Method and limitations

- 14/14 sitemap URLs fetched and parsed. `dist/` deployment source and `.htaccess` inspected directly.
- Delegated to six specialists: technical, content, schema, GEO, local, SXO. Findings were cross-checked against first-hand `curl` output before inclusion. **Four subagent claims were rejected as false and are not in this report:** that JSON-LD is empty in raw HTML / client-injected (it is server-rendered and parses fine); that the visible "Last reviewed" date is blank sitewide (it renders correctly inside `<time>` — a `<time>`-tag grep artefact); that `sameAs` is missing the company LinkedIn and Instagram (both present); and that `alternateName` is absent (it is set to "RTM Travel").
- **Prior-cycle context applies.** The RTM vault note (`Brain/Clients/RTM-Travel.md`) and `seo-aeo-geo-skills/TEAM-RUNBOOK.md` carry standing rules and open threads that overlap this audit — notably the no-FAQPage and no-llms.txt rules (both reflected above), the pending Google Business Profile claim submitted 12/08/2026 (which is why the GBP link is missing — that recommendation is an existing tracked thread, not a new finding), the known hero-film LCP/deploy-weight tension, and the already-logged stray `ACTION-PLAN.md`. Read that note before actioning this plan.
- **GA4 is actually reachable:** property ID `546281681` is recorded in the vault's archived project memory. Organic traffic could have been pulled this run and was not. Worth doing next cycle.
- **Not measured:** lab or field Core Web Vitals this run (PSI quota exhausted, no API key; see the stale 9.0s LCP note above); Search Console impressions, clicks and actual cannibalisation; GA4 organic traffic; backlink profile (no Moz/Bing/DataForSEO credentials); live SERP positions; GBP dashboard state (category, review count and velocity, posts, Q&A); citation presence on Brabys and Yellow Pages SA; tap-target sizing, which needs a device or Lighthouse pass rather than static grep; Flesch readability scores.
- Configuring a PSI/CrUX API key would let the Performance category move off an estimate on the next run.

**Unrelated file found:** `ACTION-PLAN.md` in the repo root is a May 2026 audit for **skillspassportsa.co.za**, not RTM. It is untracked and appears to have been dropped in the wrong project. Left untouched — worth deleting or relocating.
