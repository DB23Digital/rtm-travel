# Content quality and E-E-A-T review: rtmtravel.co.za

Date: 12/10/2026. Scope: 12 indexable content pages in the repo source (homepage, pillar, five service pages, four articles plus the SARS article) and `/articles`. Method: scripted word, link and image counts; full read of homepage, duty-of-care, flight-booking and SARS pages; stripped-text search of all pages for statistics. Scores below are my judgement against the rubric, not measured values. **Not checked:** the live site (repo source only), backlinks, brand mentions, Core Web Vitals, rankings other than the 02/10/2026 Search Console pull.

## Who / How / Why test

| Question | Verdict |
|---|---|
| Who | Strong. Every article carries Anthea Ronne's name, photo, bio, LinkedIn and a last-reviewed date. Accreditation (ASATA, IATA, BEE Level 1) is stated on every page. |
| How | Weak. No page shows how a number was produced or what first-hand evidence sits behind a claim. "We routinely help companies" and "in our experience" appear with no example. |
| Why | Good. Pages answer buyer questions (policy, budget, SARS, in-house vs TMC) and carry a clear enquiry route. Not written to a word target. |

## Content Quality Score: 61/100 (judgement)

### E-E-A-T breakdown

| Factor | Score | Key signals |
|---|---|---|
| Experience | 11/25 | Real operator voice and concrete operational detail (02:00 reroutes, unused-ticket tracking, R80 to R250 fee). But no client case, no anonymised before-and-after, no testimonial, no photo or screenshot of the actual process. The Nairobi unrest scenario on the duty-of-care page is hypothetical. |
| Expertise | 17/25 | Named founder with 18 years in the trade, accurate treatment of the SARS rules (checked against the SARS FAQ on 12/10/2026), OHSA reference on duty of care. Gaps: legal claims not linked to the Act or the Department of Employment and Labour. |
| Authoritativeness | 12/25 | ASATA and IATA, BEE Level 1, eTravel association, founder LinkedIn. Only one authoritative outbound link on the whole site (sars.gov.za). No third-party mentions, awards, speaking or press found in the repo. |
| Trustworthiness | 21/25 | Visible NAP block, WhatsApp and email, privacy policy, review dates, transparent fee disclosure. Held back by unsourced statistics (below) and by inconsistent figures between pages. |

### AI citation readiness: 72/100 (judgement)

Good: answer-first summary boxes on the main articles, FAQs, comparison tables, dated claims ("as of July 2026"). Weak: the figures AI engines would quote (15% to 20% savings, 40% to 80% fare premium, 1% to 3% of revenue) have no source, so a careful engine may skip them. The 04/09 audit scored the SARS page highest on citability (82); it still carries the two inaccurate claims in the answer box, flagged in the AEO pass.

## Issues found, highest impact first

1. **Unsourced headline statistics, repeated across the site.** Impact: High · Effort: M.
   - "15% to 20% savings with a TMC" appears on the homepage, pillar, budget page, in-house vs TMC page and in the FAQs. The policy-template article says "15% to 22%". Same claim, two ranges.
   - "40% to 80% fare premium for last-minute domestic flights" appears on the budget and policy-template pages with no source.
   - "1% to 3% of revenue" on the budget page has no source.
   - None links to a study or to RTM data. This is YMYL-adjacent (money decisions) and the main trust risk on the site. Fix: either cite a named, dated source with a link, or reword as "in RTM's experience across our client accounts" and state the basis (for example, an internal review of N bookings in a given period). Make the policy template match the others.
2. **No first-hand evidence anywhere.** Impact: High · Effort: M. The pages read like a competent operator's explainer, which is the commodity risk under Google's helpful-content guidance. Add at least: one anonymised client case with a real outcome (with client permission), one real process screenshot or sample report, and one or two named testimonials. **Needs client input; none invented here.**
3. **One external authority link site-wide.** Impact: Medium · Effort: S. Link the Occupational Health and Safety Act, the Basic Conditions of Employment Act mention (if kept) and SARS pages from the duty-of-care, policy and budget pages. The duty-of-care sentence "courts and legal practitioners have applied its principles to the mobile workforce" has no authority behind it. Source it or soften it.
4. **Job title inconsistency, now settled.** Impact: Medium · Effort: S. You confirmed "Founder and CEO". Currently the site uses "Owner & CEO" (visible bylines on 6 pages and in article schema), "CEO and Founder" (SARS visible byline) and "Founder and Managing Director" (homepage schema). Change all to "Founder and CEO" in the 6 source pages, the `dist` copies, `scripts/build_new_pages.py` and the schema. Count: 32 occurrences across 19 files, including docs. I have not changed any file.
5. **Thin internal linking in articles.** Impact: Medium · Effort: S. The SARS article has only 2 body links (author link and CTA). The budget page has 5. Target 3 to 5 contextual links per 1,000 words; specific anchors are in the SARS brief.
6. **Article length floor.** Impact: Low · Effort: M. The four older articles are 1,250 to 1,570 words against a 1,500-word guideline for blog posts, though word count is not a ranking factor. Do not pad. The pillar page, at 1,130 words, is the one that matters: it ranks 34.9 (GSC, 90 days) and is outranked for its own head term by the policy-template page. Treat that as a depth and cannibalisation problem, not a length one.
7. **Identical publication dates.** Impact: Low · Effort: S. The policy template, budget and duty-of-care pages all show "May 27, 2026". If the real dates differ, correct them. Uniform dates read as batch publishing. **UNCONFIRMED:** the true dates.
8. **Freshness label risk.** Impact: Low · Effort: S. Several statements carry "as of July 2026". Fine now; put a quarterly re-check on the calendar (client action), as already planned for SARS.

## Page notes

| Page | Words (body, approx.) | Assessment |
|---|---|---|
| Homepage | ~1,250 | Meets floor. Strong entity and accreditation signals. The 15% to 20% claim in the intro is unsourced. |
| /corporate-travel-management (pillar) | ~1,130 | Under-ranked. Needs depth and a clear hub role. |
| Service pages (5) | 840 to 1,115 | Above the 800 floor. Flight booking page is the strongest: concrete fee, concrete practice. Conference page is the shortest (843); add a worked example. |
| /duty-of-care-business-travel | ~1,255 | Good definition-first opening. Needs authority links and a real case. |
| /corporate-travel-policy-template | ~1,575 | Longest of the older articles. The 15% to 22% figure conflicts with the rest of the site. |
| /corporate-travel-budget-south-africa | ~1,290 | Useful tables. Heavy on unsourced numbers; fell 7.6 places per your note. |
| /in-house-vs-travel-management-company | ~1,310 | Good fee transparency (R80 to R250). Cites the same unsourced 15% to 20%. |
| /sars-online-traveller-declaration-business-travel | ~2,030 incl. author block, CTA and FAQ | Best page on the site. See the brief and AEO pass for fixes. My earlier "about 1,500" estimate in the brief was low; the page is nearer 1,800 to 2,000 words with the FAQ. |
| /articles | ~320 | Index page, fine. No dates shown on cards (flagged in the 31/08 GEO check). |

Images: all images in the scanned body areas have alt text.

## Recommendations (in order)

1. Source or reword every statistic; align 15% to 20% across all pages. Add a one-line basis to each.
2. Collect two to three proof assets from the client: an anonymised case, a testimonial, a process screenshot.
3. Add authoritative outbound links on duty-of-care, policy and budget pages.
4. Apply "Founder and CEO" everywhere (visible text, schema, build script).
5. Strengthen the pillar page so it, not the policy template, owns "corporate travel management south africa".
6. Re-check dates and add a quarterly review reminder.

## Needs from you

1. Confirm I should apply "Founder and CEO" across the source, `dist`, build script and schema now.
2. Can the client share data behind "15% to 20%"? If not, do you want it reworded as experience-based, or removed?
3. Any permissioned client case or testimonial we can use?
