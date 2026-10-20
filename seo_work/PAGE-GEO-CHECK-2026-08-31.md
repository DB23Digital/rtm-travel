# RTM Travel — Page analysis (/articles) and GEO check

**Date:** 31 August 2026
**Scope:** single-page analysis of `https://rtmtravel.co.za/articles` plus a GEO / AI-search pass on the site. Follows the 12 Aug 2026 full audit; only findings that are new or unresolved since that audit are listed.
**Deployment state confirmed:** the live homepage is byte-identical to `dist/index.html`, so the 12–13 Aug remediation is live. Findings below describe the shipped site.

---

## Drift baseline

No drift baseline existed for this domain before today. One is now captured:

- Baseline ID 29, `https://rtmtravel.co.za/articles`, 31 Aug 2026 09:58 UTC, HTTP 200, HTML hash `6187c855f24c`.
- Comparison history is empty, so there is no prior check to diff against. The reported "fell 4.7 places since the previous check (63.1 to 67.8)" has no source in this project — no earlier baseline or score exists, and 63.1 → 67.8 is an increase of 4.7, not a fall. Treat the score direction as unverified until a second baseline gives a real comparison.

Re-run `drift_compare.py` against baseline 29 after the next content change to get a genuine delta.

---

## /articles — findings

Page is a `CollectionPage` index listing five articles. Structurally sound: single H1, self-referencing canonical, unique title (64 characters) and meta description (166 characters), `CollectionPage` + `ItemList` + `BreadcrumbList` schema all present, descriptive alt text on every image, footer NAP with `tel:` and `mailto:` in place.

### 1. Five full-width hero images load eagerly with no lazy-loading and no responsive sources — HIGH

All five article card images are served at their full intrinsic width with no `loading` attribute, no `srcset` and no `sizes`:

| Asset | Intrinsic | Transfer |
|---|---|---|
| `pillar-hero-B008pEG-.webp` | 1376×768 | 88 KB |
| `blog-duty-of-care-hero-DhqX6yY5.webp` | 1408×768 | 77 KB |
| `sars-online-declaration-airport-TiAejci1.webp` | 1376×768 | 65 KB |
| `blog-travel-policy-hero-Dhetx75r.webp` | 1408×768 | 63 KB |
| `blog-travel-budget-hero-Dt1gHhRg.webp` | 1408×768 | 60 KB |

That is roughly 353 KB of hero imagery, all of it requested on load, to fill cards that render at around 360 CSS pixels wide on a phone. The WebP conversion from the August remediation (H1) did its job on file format, but the delivery is still desktop-sized. On a mid-range Android on a metered connection this is the page's main cost.

Fix, in order of value:
- Add `loading="lazy"` to the images below the fold — on this layout that is cards two through five. Leave card one eager.
- Add `fetchpriority="high"` to card one's image only, since it is the LCP candidate.
- Add `srcset` with 400w / 800w / 1400w variants and `sizes` matching the card layout. Vite will emit the variants; this is a build-config change, not hand-cropping.

`width` and `height` are already set on all five, so there is no CLS exposure here.

### 2. `og:image` is a 1 MB square logo declared as a large summary card — MEDIUM

`og:image` and `twitter:image` both point at `https://rtmtravel.co.za/assets/Logo.png`, which is **1,023,507 bytes** — a 1 MB PNG. `twitter:card` is set to `summary_large_image`, which expects roughly 1200×630, but the asset is a logo, not a card.

Affects four pages that share this asset: `articles.html`, `index.html`, `corporate-travel-management.html`, `privacy-policy.html`. The other indexable pages use their own hero images and are fine. The three utility pages have no `og:image`, which is correct — they are `noindex`.

This never loads for a site visitor (the inline nav logo is a base64 data URI, so `Logo.png` is only ever fetched by social and AI crawlers), so it is not a Core Web Vitals problem. It is a share-preview problem: every WhatsApp, LinkedIn and Slack share of the homepage, the pillar and the articles index renders a squashed logo, and some crawlers time out or skip images this large.

Fix: produce one 1200×630 JPG social card at under 200 KB and point all four pages at it. Given the business, a card carrying the brand plus "Corporate Travel Management South Africa" would do more than the logo alone. Per-page cards would be better still but are not required.

### 3. No freshness signals anywhere on the index — MEDIUM

Neither the visible page nor the schema carries a single date. The `ItemList` entries have no `datePublished` or `dateModified`, there is no `Article` or `BlogPosting` schema on the listing, and no dates appear in the card copy.

For an article index this is a real gap on two fronts: it removes the freshness signal search engines use to decide how often to recrawl, and it removes the date an AI engine looks for before citing a passage. It matters most for the SARS article, whose whole value is that something changed on 1 July 2026 — an undated page making a "what changed" claim is exactly what a citing engine discards.

Fix: add a visible date to each card, and add `datePublished` and `dateModified` to each `ItemList` entry. Keep the dates consistent with whatever the individual article pages state.

### 4. Body copy is 253 words with no introduction — LOW

The page goes from H1 straight into cards. 253 words is thin even for an index. One 100–150 word introduction under the H1, framing what the resource library covers and who it is for, plus one sentence per card beyond the title, would give the page something to rank on beyond the article titles themselves. It also gives the primary keyword a natural first-100-words placement, which it currently lacks in body copy.

### 5. Article links are root-relative without a leading slash — LOW

Links are written as `href="corporate-travel-management"` rather than `href="/corporate-travel-management"`. These resolve correctly today because `/articles` is served without a trailing slash. If the host ever serves or redirects to `/articles/`, every one of these links resolves one level deep and 404s. Cheap to harden: add the leading slash.

---

## GEO / AI search — findings

### What is already right

AI crawler access is genuinely working, not just declared. All six major crawlers were served a full 200 with identical body size on the pillar page:

| Crawler | Response |
|---|---|
| GPTBot | 200, 35,776 b |
| OAI-SearchBot | 200, 35,776 b |
| ClaudeBot | 200, 35,776 b |
| PerplexityBot | 200, 35,776 b |
| bingbot | 200, 35,776 b |
| Googlebot | 200, 35,776 b |

No host-level or WAF-level bot blocking, no cloaking, no JS-gated content. `robots.txt` explicitly allows GPTBot, OAI-SearchBot, ClaudeBot and PerplexityBot.

`llms.txt` is live at `/llms.txt` (2,889 bytes) and is unusually good: a one-line business summary, services, audience, accreditations (ASATA, IATA, BEE Level 1, female-owned, eTravel association), a key-pages list, an articles list with descriptions, named contact and owner, and an explicit citation-guidance block naming the five topics the business claims authority on. Worth noting for expectations: `llms.txt` is not consumed by Google Search, so it is an upside bet on other engines, not a ranking factor.

### 6. Every URL in `llms.txt` costs a redirect hop — MEDIUM

`llms.txt` lists page URLs with the `.html` extension (`.../corporate-travel-management.html`), while the sitemap and every canonical use the extensionless form. The `.html` form 301s to extensionless — verified, one redirect, and the served canonical is correct — so nothing is broken for a crawler that follows redirects. But the file exists specifically to hand AI engines a clean list of URLs, and it hands them a list of redirects. Not every AI fetcher follows them.

Fix: rewrite all six page URLs in `llms.txt` to the extensionless canonical form, matching the sitemap exactly.

### 7. `llms.txt` omits `/articles` — LOW

The articles index is not listed under Key Pages, though all five individual articles are. Add it — it is the hub an engine would use to discover new articles between `llms.txt` updates.

### 8. The fillable policy template is `noindex, nofollow` — MEDIUM

`/downloads/corporate-travel-policy-template.html` returns 200 with `<meta name="robots" content="noindex, nofollow">`.

The `noindex` is a defensible call for a print-target utility page, but this is the site's only genuine link-magnet asset — a fillable corporate travel policy template for the South African market. A resource like this is precisely what earns inbound links and AI citations, and the audit already recorded that the domain has no scoreable backlink profile at all (not in Common Crawl's graph, no Moz or Bing key configured). Keeping it out of the index forgoes that.

Two options, both better than the current state:
- Preferred: make the download page indexable with its own canonical, title and short intro, and let it accumulate links. Keep the parent article as the primary ranking page and canonical the relationship deliberately so the two do not compete.
- Minimum: drop `nofollow` while keeping `noindex`, so the page's links back into the site are followed.

### 9. `CCBot` is disallowed, and that has a cost worth naming — INFORMATIONAL

`robots.txt` blocks `CCBot` and `anthropic-ai` as training-only crawlers. That is a legitimate policy choice, but it has a consequence the audit already ran into from the other direction: the 12 Aug backlink analysis could not score the domain partly because it is absent from Common Crawl's web graph. `CCBot` is the crawler that populates that graph. Blocking it means the free Common Crawl link-graph route stays closed indefinitely, so backlink visibility depends on registering a Moz API key (free tier, 2,500 rows per month) or Bing Webmaster Tools instead.

Not a recommendation to unblock — a note that the choice and the missing backlink data are the same decision, and the Moz key is the way out.

### 10. Citability of the passage layer — MEDIUM

The site's content pages open with narrative rather than definitions. The pillar's "What is a TMC?" section is the strongest citable passage on the site and is well placed. Elsewhere, sections tend to assert ("The Hidden Cost of Unmanaged Travel") without a liftable 40–55 word standalone answer near the heading.

This is the same weakness the content briefs address structurally: every new and improved section in `CONTENT-BRIEFS-2026-08.md` specifies a definition block at the top of the section and marks explicit featured-snippet targets. No separate remediation needed here beyond executing those briefs — but the pattern should be applied retroactively to the Budget and Duty of Care spokes' opening sections, which are the two most likely pages to be cited on a South African corporate travel query.

---

## Priority order

| # | Item | Severity | Effort |
|---|---|---|---|
| 1 | Lazy-load and `srcset` the five `/articles` hero images | High | Low (build config) |
| 2 | Replace the 1 MB logo `og:image` with a 1200×630 card on four pages | Medium | Low |
| 3 | Add dates to `/articles` cards and `ItemList` schema | Medium | Low |
| 4 | Rewrite `llms.txt` URLs to extensionless canonical form | Medium | Trivial |
| 5 | Reconsider `noindex, nofollow` on the policy template download | Medium | Low, needs a decision |
| 6 | Add a 100–150 word intro to `/articles` | Low | Content |
| 7 | Add `/articles` to `llms.txt` Key Pages | Low | Trivial |
| 8 | Leading slashes on `/articles` internal links | Low | Trivial |
| 9 | Definition blocks retrofitted to Budget and Duty of Care openings | Medium | Content |

Items 1, 3, 6 and 8 all touch `articles.html`; do them as one commit. Item 2 touches four root files plus a new asset. Items 4 and 7 are one edit to `public/llms.txt`.

Remember this site has no shared header or footer component — item 2 means editing the `og:image` and `twitter:image` tags in four separate root `*.html` files and their four `dist/` counterparts, or extending `inject_seo_tags.cjs` to do it at build time.

## Not re-run, and why

- **Full site audit** — ran 12 Aug 2026 (12 agents, health 74/100); remediation shipped and verified live. Item C1, "site not indexed by Google", is still pending Google's response to the indexing request. Re-scoring before indexation lands measures the same site and returns the same number.
- **Topic clustering** — ran 7 Jul and again inside the 12 Aug audit. The output stands in `DEV-BRIEF-SEO-2026-08.md`, which names five ranked expansion topics with interlink paths. Site content has not changed since, so re-clustering returns the same plan. The two top-priority topics have now been commissioned as briefs.
- **Local SEO** — ran 7 Jul and 12 Aug, scored 28/100, the site's weakest area. Blocked on Google: the GBP claim is submitted and awaiting approval (item C2). Re-scoring before approval returns 28/100 again.
- **Maps / geo-grid** — never run, and cannot run yet. It needs both a claimed Google Business Profile (pending) and DataForSEO access (no credentials in the environment, MCP tools unavailable this session). A grid run today would return empty.
