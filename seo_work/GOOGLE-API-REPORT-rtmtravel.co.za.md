# Google API report: rtmtravel.co.za

Pulled 02/10/2026 via the Search Console API (service account, Tier 2).
Search Analytics window: 04/07/2026 to 29/09/2026 (90 days; data lags 2 to 3 days).
URL Inspection run 02/10/2026.

## 1. Indexation of the September pages

The 2026-09 audit says the six new pages are "live and being indexed". Google's URL Inspection says otherwise for five of them.

| Page | Coverage state | Last crawl |
|---|---|---|
| /in-house-vs-travel-management-company | Submitted and indexed | 27/09/2026 |
| /conference-event-travel | Discovered, currently not indexed | never |
| /business-accommodation | Discovered, currently not indexed | never |
| /corporate-flight-booking | URL is unknown to Google | never |
| /travel-policy-approval-management | URL is unknown to Google | never |
| /corporate-travel-management-johannesburg | URL is unknown to Google | never |

All five return HTTP 200 and are in the live sitemap (lastmod 18/09/2026). The sitemap was last submitted in Search Console on 03/09/2026. All 14 live sitemap URLs are counted as submitted. The API's per-sitemap "indexed" figure reads 0. That field is not reliable, so this report doesn't rely on it.

Likely cause: the site is new, has few external links and gets a low crawl rate. "Discovered, currently not indexed" means Google knows the URL and has put off crawling it. "Unknown" means Google hasn't yet followed a link to it. This is an inference, not confirmed.

Actions:
- Resubmit the sitemap in Search Console. Then use "Request indexing" in URL Inspection for each of the five pages; that has to be done manually in the GSC UI. The Indexing API only officially supports JobPosting and livestream pages, so it is not the right tool here.
- Add in-body links to the pages that are already indexed and getting impressions (SARS declaration, duty of care, policy template). Right now those pages link to the new ones mainly from the footer.

## 2. Page performance, 90 days

| Page | Clicks | Impressions | Avg position |
|---|---|---|---|
| /sars-online-traveller-declaration-business-travel | 25 | 4,179 | 9.3 |
| /corporate-travel-management | 3 | 1,032 | 34.9 |
| /duty-of-care-business-travel | 9 | 1,025 | 13.0 |
| / | 71 | 860 | 8.7 |
| /corporate-travel-policy-template | 8 | 707 | 14.5 |
| /corporate-travel-budget-south-africa | 4 | 467 | 22.8 |
| /articles | 0 | 285 | 44.2 |
| /in-house-vs-travel-management-company | 1 | 258 | 8.9 |

Site total: 121 clicks, 8,822 impressions.

## 3. Queries Google already shows the site for (non-brand)

Close to page one (position 3 to 12):
- SARS declaration cluster: "travelling on behalf of an entity meaning" (31 impressions, position 5.8); "what does travelling on behalf of an entity mean" (24, 5.2); "entity instructions meaning" (35, 7.4); "entity instructions south africa" (24, 8.2); "sars travel declaration" (83, 10.6); "sars traveller declaration" (33, 11.3).
- Duty of care: "employer duty of care business travel" (72, 11.0).
- Travel policy: "travel policy for employees" (4, 6.2); "company travel policy" (2, 3.0); "travel policy" (9, 9.0). The volumes here are small.
- In-house vs TMC: "in-house vs tmc travel management" (28, 7.1); "travel management companies vs in-house" (12, 3.1).

Further back, but with volume:
- "electronic south africa traveller declaration requirements" (124, 24.4); "south africa traveller declaration" (74, 26.0).
- "duty of care corporate travel" (78, 26.4).
- "corporate travel management south africa": impressions are split across four URLs. The policy template ranks at 16.9, the pillar at 56.5, /articles at 64.9 and the budget page at 91.7. The pillar is outranked for its own head term, which is a cannibalisation signal.

## 4. Gauteng route questions

The audit says to write to "the Gauteng route questions". There is no route or Gauteng query in the 90-day data. The only Johannesburg query is "corporate travel management johannesburg" (10 impressions, position 39.8, served by the pillar). Cape Town and Durban equivalents have 4 to 5 impressions each. That topic is not backed by this site's Search Console data. Its source in the audit is unknown.

## 5. Noise to ignore

"number of employees at travel.co.za" (304 impressions) is a navigational query for a different site.

## Method and limits

- Queries with very low volume are anonymised by Google and not returned. Totals in the query table are lower than page totals for that reason.
- CrUX, PageSpeed and GA4 were not run for this report.
