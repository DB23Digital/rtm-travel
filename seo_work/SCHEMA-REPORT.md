# Schema report: rtmtravel.co.za

Date: 12/10/2026. Scope: every root `.html` source page in the repo, plus `dist` copy of the SARS page. Parsed all JSON-LD with a script (valid JSON, no relative URLs, no placeholder text, all `@context` correct). **Not run:** Google Rich Results Test or Schema Validator (no live tool access here). Re-run both after changes.

## Detection

| Page | Types found | Status | Issues |
|---|---|---|---|
| / | TravelAgency, WebSite | ⚠️ | No `image`; `priceRange` "$$" (not ZAR); founder `jobTitle` differs from article pages |
| /sars-online-traveller-declaration-business-travel | BlogPosting, BreadcrumbList | ⚠️ | `@id` uses `/#article` (trailing slash path); author Person redefined with conflicting jobTitle; publisher is a bare `@id` reference |
| /duty-of-care-business-travel, /corporate-travel-management, /corporate-travel-policy-template, /corporate-travel-budget-south-africa | Article, BreadcrumbList | ⚠️ | No `@id`, no `mainEntityOfPage`; author redefined; publisher bare `@id` |
| /in-house-vs-travel-management-company | Article, BreadcrumbList | ⚠️ | `mainEntityOfPage` missing; author redefined; publisher bare `@id` |
| /corporate-flight-booking, /conference-event-travel, /business-accommodation, /travel-policy-approval-management, /corporate-travel-management-johannesburg | Service, BreadcrumbList | ✅ / ⚠️ | Valid. `provider` is a bare `@id` reference to a node on another page |
| /articles | CollectionPage, BreadcrumbList, ItemList | ✅ | None found |
| /privacy-policy | WebPage, BreadcrumbList | ✅ | None found |

No Microdata or RDFa anywhere. No FAQPage, HowTo or other deprecated or restricted types (correct: FAQ rich results are limited to government and health sites, and the SARS page FAQ is correctly left unmarked).

## Findings, highest impact first

1. **Conflicting Person data on one `@id`.** Impact: Medium · Effort: S. Every article redefines `https://rtmtravel.co.za/#founder` with `jobTitle` "Owner & CEO". The homepage defines the same `@id` as "Founder and Managing Director". The SARS page visible text says "CEO and Founder". Search engines merge nodes by `@id`, so these contradict each other. Fix: pick one title (client decision), define the Person once on the homepage, and reference it by `{"@id": ...}` from articles, or make every copy identical. Also `sameAs` is a string on some pages and an array on others; use an array.
2. **SARS `@id` uses `/#article`.** Impact: Medium · Effort: S. Flagged High in the 04/09 audit. `mainEntityOfPage` is now fixed, but the `@id` still has the trailing-slash path while the canonical has none. Every other page uses the no-slash `#fragment` pattern. Fixed in the generated snippet. Same fix applies to the `dist` copy once rebuilt (dist currently matches source, so it has the same issue).
3. **Cross-page `@id` references with no node on the page.** Impact: Medium · Effort: S. Articles use `"publisher": {"@id": ".../#business"}` and Service pages use `"provider": {"@id": ...}`. The TravelAgency node is defined only on the homepage. Google's Article guidance expects a publisher with `name` and `logo`. Whether Google resolves cross-page `@id` references is **UNCONFIRMED**. Safe fix: inline the minimal Organization (`@id`, `name`, `logo`) as in the generated snippet.
4. **Article node gaps.** Impact: Low · Effort: S. Four Article pages have no `@id` or `mainEntityOfPage`. Add both, matching the SARS pattern. Article vs BlogPosting is mixed; either is valid, so only standardise if convenient.
5. **TravelAgency on the homepage.** Impact: Low · Effort: S. Add `image` (Google recommends it for local business types). `priceRange` of "$$" is a generic placeholder pattern; use a ZAR-aware value only if the client wants it, or remove. No street address (service-area business, deliberate; keep it consistent with the NAP block and Google Business Profile).
6. **No `isPartOf` to the WebSite node.** Impact: Low · Effort: S. Optional; added in the snippet.

## What is fine, leave alone

- `knowsAbout`, `memberOf` (ASATA, IATA), `award`, `sameAs` including the Google Maps CID. These are real, visible-content-backed claims. **UNCONFIRMED:** the ASATA and IATA membership details were not checked against the associations' own listings.
- BreadcrumbList on every article and service page.
- SARS `about`, `mentions`, `citation`: valid and truthful.

## What not to add

No Review or AggregateRating markup unless the ratings are visible on the page and genuine. No FAQPage on any page. No schema added "for AI": Google says structured data is not needed for its AI features; the value is rich-result eligibility and clear entity identity.

## Recommendations

- Apply `generated-schema-sars.json` to the SARS page after Anthea picks one job title and the page rewrite is signed off. Set `dateModified` to the real publish date.
- Make the same author and publisher changes across the other four Article pages and five Service pages in one pass.
- Validate every changed page in Google's Rich Results Test and watch the Enhancements reports in Search Console.

## Needs from you

1. Which title for Anthea: "Founder and Managing Director", "Owner & CEO" or "CEO and Founder"? It is client-facing and has to match across the site.
2. Do you want the sitewide schema pass now, or only the SARS page?
