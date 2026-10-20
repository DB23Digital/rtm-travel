# Content Brief (Improve mode): SARS online traveller declaration for business travel

Page: https://rtmtravel.co.za/sars-online-traveller-declaration-business-travel
Source file: `sars-online-traveller-declaration-business-travel.html`
Brief date: 12/10/2026. Goal: move the page from position 11.7 to 9.7 (500 impressions) and win the answer block.

Evidence base: live page source (read in repo), GSC pull of 02/10/2026 (`GOOGLE-API-REPORT-rtmtravel.co.za.md`), SARS official page and FAQ (fetched 12/10/2026), four competitor pages fetched 12/10/2026. Anything not confirmed is marked **UNCONFIRMED**.

## Search Intent

Informational with a compliance edge. Searchers split three ways: (1) "what is it / do I have to" (sars travel declaration, sars traveller declaration, south africa traveller declaration requirements); (2) "what do I put in the business fields" (entity instructions, travelling on behalf of an entity meaning); (3) "what does my company have to do". SERP rewards short explainers with a direct answer, then FAQ-style detail. The audience is an EA, finance manager or travel booker at a South African company, knowledge level: has heard of the rule, needs the practical steps.

## Where the page stands now

Strong, keep:
- Dated trigger event, quick-answer box, 7-question FAQ, per-person/24-hour/goods/cash/penalty coverage. All checked against SARS FAQ Q2, Q5, Q11-12, Q16, Q18-22, Q27.
- Real author (Anthea Ronne), reviewed date, outbound link to sars.gov.za.

Weak or wrong, fix:
1. **No entity section.** GSC shows "travelling on behalf of an entity meaning" (pos 5.8), "what does travelling on behalf of an entity mean" (5.2), "entity instructions meaning" (7.4), "entity instructions south africa" (8.2). About 114 impressions in 90 days, all near page one, and the page never uses the word "entity" outside one bullet. Biggest quick win.
2. **Top summary box overstates.** It says travellers must "retain the generated QR code confirmation" and that non-compliance causes "statutory fines". SARS FAQ Q9 says SARS sends a confirmation with instructions; QR codes are only a submission channel (Q6). Q16 lists "delays, detention or forfeiture of goods, penalties, or other enforcement actions", not fines specifically. It also says the declaration is "within 24 hours prior to departure" which is fine, but "registers company-owned assets" is not a SARS requirement as worded. Rewrite to SARS wording.
3. **Stale phrasing.** "What South African companies should do this month" was written in July. Now October.
4. **H1 buries the keyword.** 101 characters, starts "SARS Now Requires...". Lead with the keyword.
5. **Meta description about 160 characters.** Over the 150 limit; truncates.
6. **Company-owned equipment answer is thin.** SARS FAQ Q8 only says personal effects for your own use need not be declared and does not address work laptops (confirmed absent). Page FAQ asserts re-import registration "protects you from a duty assessment". SARS main page does say departing travellers may "register goods for re-importation", but the duty-assessment claim is the site's inference. Soften or source.
7. **No internal links in body** to duty of care, policy template, policy and approval management, corporate flight booking (audit and GSC report both flag footer-only linking).
8. **Schema identity mismatch** (trailing slash `@id` and mainEntityOfPage vs canonical) was flagged High in the 04/09 audit. Current file shows no trailing slash on mainEntityOfPage; confirm `@id` fix in the built `dist` before shipping.

## Competitor Analysis

Scored Depth / Formatting / SEO / UX out of 10 each. Word counts are estimates from fetched text.

| # | URL | Key H2 sections | Est. words | Score | Main gap |
|---|-----|-----------------|------------|-------|----------|
| 1 | sars.gov.za/travellerdeclaration (+ FAQ page) | What's new; What you need; Before you travel; Complete; Arriving/leaving; 28-question FAQ | ~1,500 combined | 30/40 (D8 F6 SEO7 UX9)... authoritative, not a competitor to outrank | No employer view, no definition of entity, silent on company laptops |
| 2 | taxtim.com/blog/sars-online-traveller-declaration... | What is it; Why; Who; When; What info; Declare everything?; How; No internet?; If you do not declare | ~1,000 | 27/40 (D6 F7 SEO7 UX7) | No table, no FAQ markup, nothing on business travellers beyond a mention, stray unfinished sentence in cash paragraph |
| 3 | xpatweb.com (SARS keeps eyes on travellers) | Who can use; Why; 4 steps; What you need; Benefits | ~650 | 19/40 (D4 F5 SEO5 UX5) | No date or byline, no thresholds, no business guidance; says "expected to soon become mandatory" (outdated) |
| 4 | bizcommunity.com (online declarations required) | Who is affected; What must be declared; Paper forms; Duty-free allowances | ~430 | 21/40 (D4 F6 SEO6 UX5) | News brief, no procedure, no definition of commercial goods |
| 5 | corporatetraveller.co.za (declare electronics) | Register possessions; Documents needed; 8 FAQs | ~1,200 | 26/40 (D6 F7 SEO6 UX7) | Pre-July advice, no date, nothing on company-owned devices or employer paperwork. Closest direct competitor |

Filtered out as non-competitors: government (sars.gov.za), news aggregators. Row 1 is kept only as the source of truth. **UNCONFIRMED:** actual live Google ranking order for the target keywords; the SERP was not pulled through a rank tool, and WebSearch results are US-biased. Re-check in Search Console after changes.

## Content Gaps and Opportunities

Topic gaps (nobody covers well):
- What "entity details" and "travelling on behalf of an entity" mean in practice, using SARS's own fields. SARS does not define the term (confirmed: not on the FAQ or main page). Explain what the form asks, state clearly that SARS gives no further definition, and tell the reader to confirm with SARS or a customs broker for edge cases.
- Employer checklist per trip: who files, when the 24-hour window opens, who confirms.
- Company-owned equipment: what is documented by SARS (register goods for re-importation on departure; commercial goods defined by purpose, nature, quantity or volume) versus what is practice advice.
- Cash advance policy against the R100 000 threshold (SARS FAQ Q27).

Depth gaps:
- Commercial goods: SARS Q21 definition exists, but competitors skip it. Page already quotes it; add concrete examples (trade show samples, demo units, tools) clearly labelled as examples, not SARS rulings.
- Declaring for another person (Q13): an EA or office manager filing for an executive is a common corporate scenario, and the person completing it takes responsibility for accuracy.

Quality gaps:
- Competitors lack dates, authors, sources. This page already has them: keep and strengthen with a "Sources and verification" block listing SARS page and FAQ with check date.

## Winning Outline

**H1:** SARS Online Traveller Declaration: What Business Travel Teams Must Do
**URL Slug:** keep `/sars-online-traveller-declaration-business-travel` (do not change; it is indexed and ranking. Slug length 82 chars was flagged but a redirect risk outweighs the gain at this stage.)
**Target Word Count:** ~1,900 words (current ~1,500; competitor average ~900 excluding SARS)

Keyword plan. Primary: "SARS online traveller declaration". Supporting: "SARS traveller declaration", "SARS travel declaration", "traveller declaration requirements", "business travel", "entity details", "SATMS". Keep density between 0.5% and 1.5%. Do not stuff "entity".

1. **Quick answer box (80 words, replace current)** FS target. Plain definition: since 1 July 2026 every traveller entering or leaving South Africa must declare online before travel, through SATMS or the SARS channels, no more than 24 hours before departure, one declaration per person. Business travellers must indicate a business capacity and give entity details. Per SARS, no traveller is refused entry or departure only for not declaring in advance. Remove "QR code confirmation" and "statutory fines". Keyword in first sentence.
2. **What changed on 1 July 2026? (keep, ~90 words)** FS target. Keep.
3. **Who has to declare (keep, ~170 words)** Add one sentence: someone completing for another person takes responsibility for accuracy (Q13). Add: train travellers (Q14) only if the sentence is confirmed from the FAQ before publishing. **UNCONFIRMED** here, so leave out until read.
4. **NEW: What "entity details" mean for business travellers (~250 words)** FS target. H2 keyword: "entity" / "travelling on behalf of an entity". Content: SARS asks business travellers to indicate business capacity and give entity details (SARS main page, FAQ Q20). Say plainly that SARS does not publish a definition. Give a short "what to have ready" list: registered company name and registration details, the employer contact, purpose of trip. **Mark the list as RTM's practical guidance**, not SARS requirements, unless a writer verifies each item against the SATMS form. Link to SARS FAQ.
5. **The 24-hour window (keep, ~220 words)** Add a mini timeline table: booking date, T-48h reminder, T-24h window opens, departure. Table is RTM advice; label as such.
6. **What your traveller needs (keep, ~150 words)**
7. **Goods and equipment (restructure, ~380 words)** Use a table: Personal effects / goods above allowance / commercial goods / equipment leaving and returning, columns "SARS position" and "What it means for your company". Keep allowance table (R5 000, R5 000 to R25 000, above R25 000; once per 30 days per person; not combinable per Q25). Company laptops: state that SARS FAQ does not address work equipment, then give the documented route (register for re-importation on departure) and recommend asking SARS or a customs broker for high-value kit. Remove "protects you from a duty assessment" or reword as "reduces the chance of a dispute on return".
8. **Cash and currency (keep, ~110 words)** Keep R100 000 (Q27). Fix nothing else.
9. **How to submit (keep, ~190 words)** Say confirmation is sent by SARS with instructions; keep it on phone or printed. Drop QR-as-confirmation wording.
10. **If someone does not declare (keep, ~190 words)** Use Q16 wording.
11. **Employer checklist: what to do now (rewrite, ~220 words)** Replace "this month" with "before your next international trip". Same six points. Add a seventh: add the entity details to your traveller profile so they are ready.
12. **FAQ (expand from 7 to 10, ~450 words)** Add: "What does travelling on behalf of an entity mean?" (answer as in section 4), "Can my EA submit the declaration for my executive?" (Q13), "Do transit passengers need to declare?" (Q3, already on page). Keep FAQPage markup only if it is valid for this page type. **Note:** Google restricts FAQ rich results to authoritative government and health sites, so do not expect a rich result; the FAQ still helps answer extraction.
13. **Where RTM fits (keep, ~90 words)** Add in-body links (see below). CTA copy is client-facing wording: do not change without sign-off.
14. **Sources and last verified (NEW, ~60 words)** List SARS declaration page, SARS FAQ page, date checked. Add a next-check date. Supports AI citation.

## Recommended Meta Tags

**Title** (59 chars, keep)
SARS Online Traveller Declaration for Business | RTM Travel

**Meta Description** (target 142 chars)
SARS online traveller declaration for business: the 24-hour rule, entity details, equipment and cash limits. Get your travel policy compliant.

Count check before publishing: verify length in the build, not by eye.

## Unique Angle and Information Gain

No ranking page answers the employer question. Competitors explain the form for an individual. This page should be the one that tells a company what to put in its travel policy, who owns the filing, how to read the "entity" fields, and how to handle company equipment and cash advances, labelling clearly which parts are SARS rules and which are RTM practice. Specific new value: (a) the entity explainer built only from SARS's own wording, with a stated limit; (b) a trip-timeline table for the 24-hour window; (c) a goods table with a "what it means for your company" column.

First-hand evidence is the missing piece. Information gain would be much stronger with one or two anonymised RTM traveller cases since 1 July 2026 (e.g. what travellers asked, what went wrong at the port). I have no such data and have not invented any.

## E-E-A-T Requirements

- Named author (Anthea Ronne) with bio and credentials already present; keep.
- Updated "Last reviewed" date set to the actual review date (12/10/2026 once changes are made and verified).
- Every rule cited to the SARS page or FAQ question number; link to both.
- Clear separation of "SARS rule" and "RTM practical advice".
- Disclaimer (already present) updated to "as at October 2026".
- YMYL-adjacent (customs, tax, penalties): client should read sections 4, 7 and 8 before publish.

## Internal Linking Opportunities

Page type: spoke in the Compliance cluster, linking up to the pillar.

| Anchor text | Target |
|---|---|
| corporate travel management in South Africa | /corporate-travel-management |
| update your corporate travel policy | /corporate-travel-policy-template |
| travel policy and approval management | /travel-policy-approval-management |
| employer duty of care for business travel | /duty-of-care-business-travel |
| corporate flight booking | /corporate-flight-booking |

Also add a reciprocal link from the pillar and from `/duty-of-care-business-travel` back to this page.

## Verification gates before publish

- Re-read SARS FAQ Q3, Q13, Q14, Q22 and the live SATMS form for the entity fields; I could not open the form itself.
- Confirm the `dist` build carries the schema fix and the new dates.
- Spot-check on mobile (Android, metered): the added tables must not cause horizontal scroll.
