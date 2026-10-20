# SEO Action Plan — rtmtravel.co.za

**Generated:** 04/09/2026
**Overall SEO Health Score:** 74 / 100
**Companion report:** `FULL-AUDIT-REPORT-2026-09-04.md`
**Priority order:** Critical → High → Medium → Low

Edit the source `.html` files in the repo root, then rebuild — do not edit `dist/` directly, it is generated output.

---

## CRITICAL — this week

### C1. Capture lead source on the contact form
**Impact:** High — every enquiry currently arrives with no indication of which page produced it, so nothing about the funnel can be measured or improved.
**Effort:** Low.

The single site-wide form (`index.html`, `id="contact-form"`) has no `action` attribute and no hidden fields. Add:
- a hidden `source_page` field populated from `document.referrer` or the anchor click origin;
- a hidden `source_persona` or topic field set by which page's CTA was clicked;
- confirm `contact.php` writes both into the lead record.

**Verification:** submit from `/corporate-travel-budget-south-africa` and from `/` and confirm the two leads are distinguishable in the stored output.

### C2. Give the high-intent pages their own conversion path
**Impact:** High — this is the highest-leverage change on the site. Well-targeted content is currently funnelled into one cold, generic form.
**Effort:** Medium.

- Embed a form (or a page-specific CTA block with pre-filled subject) on each of the six service pages.
- `/corporate-travel-budget-south-africa`: add a "benchmark my spend" capture matched to company size and annual travel spend — this is the page's actual promise and it currently has zero form fields.
- `/duty-of-care-business-travel`: add a "duty-of-care gap review" CTA and a scannable "what you must do" checklist near the top. One buried CTA in 1,295 words is the weakest persona result on the site (52/100).
- Split the urgent path from the sales path: `wa.me` and `tel:` links already exist on every page but are undifferentiated. Label one clearly for a traveller who needs help now, the other for new business.
- Connect the `/corporate-travel-policy-template` download gate to a follow-up sequence.

### C3. Verify the Google Business Profile directly
**Impact:** High — cannot be checked from the website, and a wrong primary category is the single largest negative local ranking factor.
**Effort:** Low (dashboard check).

- Confirm the profile is configured as a **service-area business with a hidden address**, not a storefront.
- Confirm the primary category is a corporate/travel-agency category.
- Check review count and velocity. Zero on-site review proof makes a lapse invisible from outside.

### C4. Add a Content-Security-Policy header
**Impact:** Medium-High — only genuinely missing security header; everything else is correct.
**Effort:** Low.

In the `<IfModule mod_headers.c>` block of `public/.htaccess`, add a CSP permitting self plus `fonts.googleapis.com`, `fonts.gstatic.com` and the GTM domain. Add `Cross-Origin-Opener-Policy: same-origin` alongside it.

**Verification:** `curl -I https://rtmtravel.co.za/ | grep -i content-security-policy`

---

## HIGH — within a week

### H1. Fix the `100%%` typo
Six source files: `business-accommodation.html`, `conference-event-travel.html`, `corporate-flight-booking.html`, `travel-policy-approval-management.html`, `in-house-vs-travel-management-company.html`, `corporate-travel-management-johannesburg.html`. Line ~305 in the first, similar bio block in the rest. User-visible in the author bio.

### H2. Source or reframe the "15–20% savings" claim
Repeated on 5 of 6 guide pages, sourced on none. Either cite a named third party (GBTA regional data, ASATA, SAACI) with a live URL, or restate as RTM's own client data with a named cohort and date range. Then reference that one source consistently. Unattributed numeric claims are both a CFO trust problem and a direct suppressor of AI citation.

### H3. Build the proof layer
`/about`, `/team`, `/case-studies`, `/testimonials`, `/pricing` all currently 404. Minimum viable set:
- **About/Team page** — Anthea's full bio, photo, ASATA/IATA registration numbers, years and scale of experience. Link every author byline to it, and add `url` to the founder Person node in schema.
- **Case studies or results page** — at least one named outcome per persona (cost, speed, risk). Anonymise by sector if client names cannot be used, but keep the numbers real.
- **Testimonials** on `/` and the top commercial pages, then mark them up with `Review`/`aggregateRating` on the `TravelAgency` entity. No placeholder ratings.
- **Fee model** — a "how we charge" section. The R80–R250-per-booking figures already sit in FAQ prose on the service pages; surface them as a fee model.

### H4. Rewrite the homepage H1
Currently "This is what corporate travel looks like when nobody's managing it." Replace with a service+geography H1 ("Corporate Travel Management for South African Businesses") and demote the narrative line to a subhead. The `<title>` is already correct, so this is about the highest-weight on-page element and first impression, not about a ranking collapse.

### H5. Add a direct Google Business Profile link — *already a tracked thread*
The `sameAs` array currently holds a Knowledge Graph *search* URL, not a Maps/`g.page` place link. Add the real one to the footer NAP block and to `sameAs`. **Blocked, not neglected:** the vault note records a GBP claim submitted 12/08/2026 awaiting approval. Chase the claim, then add the link.

### H6. Remove the FAQPage schema (4 pages)
House rule (`DB23 AI Agency/seo-aeo-geo-skills/TEAM-RUNBOOK.md`): FAQ rich results were removed for all sites on 07/05/2026, and finding FAQPage on a client site makes removal a valid task. It was reintroduced by the 12/08/2026 remediation against that rule, and the vault note already carries this as an open thread. **Keep the question-based headings and Q&A copy** — those still drive answer selection. Only the JSON-LD `FAQPage` blocks go. This also resolves the rule conflict logged between the 02/09/2026 brief and the house rule.

### H7. Fix the SARS post's schema identity
`@id` and `mainEntityOfPage` use trailing-slash URLs while the canonical, BreadcrumbList and `/articles` ItemList reference use the no-slash form. `mainEntityOfPage` must equal the canonical exactly.

---

## MEDIUM — within a month

### M1. Re-measure Core Web Vitals
The Performance score in this audit is a static-inspection estimate. The only real measurement on record is **LCP 9.0s from 17/08/2026**, since which the doubled-path hero-frame 404 bug has been fixed (verified) and a 16KB LCP frame preload added — so that figure is stale but unreplaced. Configure a PSI/CrUX API key and re-measure against LCP 2.5s / INP 200ms / CLS 0.1 before making further hero decisions. This is also the evidence needed to settle the standing hero-film question, which is simultaneously the LCP problem and the deploy-weight problem (22MB of a 27MB `dist/`), not two separate issues.

### M2. Collapse the 3-hop redirect chain
`http://www.` + `.html` inbound links take 3 hops. In `public/.htaccess`, merge the force-HTTPS rule and the strip-www rule into a single rewrite with an `[OR]` condition group.

### M3. Extend gzip coverage
`AddOutputFilterByType DEFLATE` currently omits `image/svg+xml`, `application/xml`, `text/xml`, `text/plain` — confirmed that `sitemap.xml` and `robots.txt` ship uncompressed.

### M4. Normalise schema `@id` conventions
Three different conventions across six hand-authored templates. Pick the no-slash form, apply to all FAQPage and Article nodes, add `@id` to the four Article nodes that have none, and add `mainEntityOfPage` + the `isPartOf` WebSite back-reference throughout. No shared build step exists, so each file needs editing by hand.

### M5. Guard the hero film on metered connections
`src/hero-film.js` has a `prefers-reduced-motion` check (line 78) and a narrow-viewport branch (line 97) but no `navigator.connection.saveData` / `effectiveType` check. A mobile user scrolling the full hero pulls up to 7.1MB. Add a data-saver branch that holds the static poster frame. Longer term, consider replacing 361 JPEGs with an H.264/WebM video (~2–4MB) or cutting the frame count.

### M6. Trim the two over-length titles
`/sars-online-traveller-declaration-business-travel` (82 chars) and `/corporate-travel-budget-south-africa` (75 chars). Both truncate in SERP.

### M7. Thicken `/articles`
296 words. Add a 150–250-word intro framing the hub and its audience, plus original per-article summaries instead of reused meta descriptions.

### M8. Explain the brand and accreditation claims
- One declarative sentence stating the RTM Travel / Remmitz Travel Management / eTravel relationship, on the About page and in the footer.
- Hyperlink ASATA, IATA and BEE claims to verifying sources. Confirm the ASATA public member-directory listing exists — it could not be verified externally.
- Add a gov.za citation to `/duty-of-care-business-travel` for the OHS Act and BCEA.

### M9. Fix sitemap `lastmod`
All 14 URLs share the deploy date. Source it from git history or a content hash in `generate_sitemap.cjs` so real change dates survive future deploys.

### M10. Add `noindex` to `404.html` and the Google verification file
`/404` currently returns 200 with a real title. The 404 route itself is correct, so this is soft-404 hygiene.

### M11. Add canonical-answer paragraphs to the guide pages
Body paragraphs top out at 86 words, so AI retrieval must stitch adjacent paragraphs. Add one self-contained ~150-word paragraph under the H1 of each of the six guides, carrying the core claim, one supporting fact and the brand attribution, written to stand alone out of context.

### M12. Differentiate the three overlapping pages
`/`, `/corporate-travel-management` and `/in-house-vs-travel-management-company` all plausibly target "corporate travel management South Africa." Assign intents deliberately (commercial / definitional pillar / decision-stage), differentiate titles and internal anchor text, then **check Search Console query data** to confirm whether clicks were actually splitting. The risk is structural, not yet measured.

### M13. Self-host the fonts
Inter + Montserrat over 7 weights, render-blocking from Google's CDN. Some corporate networks block those domains, which matters for this audience specifically. Self-hosting removes the third-party dependency, gives local cache control, and shrinks the CSP allowance.

### M14. Increase geo precision, drop `priceRange`
Geo to 5 decimals from the exact GBP pin. Remove `priceRange: "$$"` — a consumer-local-business field with no meaning for a B2B TMC.

---

## LOW — backlog

- **L1.** Structure the pricing that already exists: `Offer.priceSpecification` on Service nodes, `hasOfferCatalog` on `TravelAgency` and the six Service nodes.
- **L2.** Add IndexNow as a post-deploy step in `scripts/build_cpanel_zip.py`. Near-zero cost, Bing/Yandex freshness only.
- **L3.** Remove two dead `href="#"` links on the homepage.
- **L4.** Normalise relative hrefs (`href="articles"`) to root-relative — works today on a flat root, breaks on the first subdirectory.
- **L5.** Add a role-based email (`bookings@` / `info@`) alongside the founder's address.
- **L6.** Add `Cache-Control: immutable` to the content-hashed JS/CSS.
- **L7.** Decide the fate of the `?hero=classic` A/B toggle and its 40 `ezgif-frame-*.jpg` files (~1.3MB shipped).
- **L8.** Grow the company LinkedIn page — 1 follower undercuts the `sameAs` authority signal for anyone who clicks through.
- **L9.** Check/establish Brabys and Yellow Pages SA listings with exact NAP match.
- **L10.** Shorten the repeated bio block on service pages to a link, raising unique-content ratio per page.
- **L11.** Run a Lighthouse mobile pass for tap-target sizing — not determinable from static source.
- **L12.** Delete or relocate the root `ACTION-PLAN.md`, which is a skillspassportsa.co.za audit sitting in the wrong project.

---

## Explicitly not recommended

- **Do not add a Johannesburg 011 number or a street address.** The service-area posture is correct and the JHB page's honesty about being Cape Town-based is what keeps it clear of doorway-page risk.
- **Do not build Durban or Pretoria pages yet.** Only build them when there is genuine local operational material and demand data, as there was for Johannesburg.
- **Do not add placeholder `aggregateRating` values.** Get real reviews first.
- **Do not plan around FAQPage rich results, and do not reintroduce the markup after H6 removes it.** Removed for all sites 07/05/2026. Keep the question-based headings and Q&A copy, which still work.
- **Do not sell or extend `/llms.txt`.** Google Search confirmed on 15/06/2026 that it does not use it. The file already exists here; leave it, tidy the URLs (M9), attribute no Google value to it.
- **Do not add a `WebSite`/`SearchAction` sitelinks search box.** Retired late 2024.
- **Before the next remediation cycle, read `DB23 AI Agency/seo-aeo-geo-skills/CLAUDE.md` and `TEAM-RUNBOOK.md`.** Two findings in this audit (FAQPage, llms.txt) trace directly to a prior cycle running without those rules in scope.

---

## Blocked on credentials

These could not be assessed and would materially improve the next audit:
- **PSI / CrUX API key** — the Performance score (62) is a static-inspection estimate. No lab or field CWV data was captured this run; see M1.
- **Search Console** — indexation status, real query/click data, and confirmation of the suspected cannibalisation. Also the only legitimate source for AI-search visibility (Search Generative AI report, impressions only — do not substitute third-party "AI rank" tools).
- **GA4** — organic traffic trend. **Not actually blocked:** property ID `546281681` is on record in the vault's archived project memory. This was simply not pulled this run.
- **Moz / Bing / DataForSEO** — backlink profile and live SERP positions were not assessed at all.
