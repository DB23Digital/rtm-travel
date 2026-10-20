# SEO & AI-Visibility Pass: SARS online traveller declaration page

Page: https://rtmtravel.co.za/sars-online-traveller-declaration-business-travel
Date: 12/10/2026. Run against Google's June 2026 guidance on generative AI search. Companion to `BRIEF-SARS-DECLARATION-2026-10-12.md`.

## Bottom line

AI Overviews and AI Mode draw on the same core Search ranking and quality systems as normal results, so winning the answer block means a better page, not an AI trick. The page already has a dated trigger event, a direct-answer box, an FAQ and a named author. The biggest gain is that the answer box and the "entity" queries (position 5 to 8 in Search Console) are not yet answered in plain language, and the answer box contains two claims SARS does not make.

## Fix these first

1. **Replace the answer box with a self-contained, SARS-accurate answer.** Impact: High · Effort: S. Remove "QR code confirmation" and "statutory fines". Draft below.
2. **Add the "what does travelling on behalf of an entity mean" section and FAQ.** Impact: High · Effort: S. About 114 impressions in 90 days sit on these queries at positions 5 to 8. Draft below.
3. **Turn the H2s into the questions people type.** Impact: Medium · Effort: S. Headings that match the query let the passage stand alone when quoted.
4. **Separate "SARS says" from "RTM advice" in every section.** Impact: High · Effort: S. This is the trust signal for a tax and customs topic.
5. **Add a visible "Sources and last verified" line, refresh dates, and in-body internal links.** Impact: Medium · Effort: S.

## Pillar scores

- Technical foundation: 4/5. Indexed and ranking (position 9.3 over 90 days). Title is 59 characters. Meta description is about 160 characters and will truncate. Slug is long but should not change. **UNCONFIRMED:** Core Web Vitals, not measured in this pass.
- Content quality: 3/5. Accurate on most SARS points and the author is named, but the opening is a generic restatement of the SARS page and the first-hand layer is missing.
- Local and commercial authority: N/A for this page. It is an information article. (Site-wide NAP is a separate task, `/seo-local`.)
- Entity and schema signals: 3/5. BlogPosting and BreadcrumbList are present and match visible content. The 04/09 audit flagged trailing-slash `@id` and `mainEntityOfPage` mismatches; `mainEntityOfPage` in the source now matches the canonical, but check the built `dist` copy.

## Draft copy (for Anthea to approve)

Written first person, short lines, plain South African English, per the sample posts. Every rule below comes from the SARS declaration page or its FAQ. Where something is RTM's reading or advice, the copy says so. Client-facing wording needs your sign-off before it goes on the page.

### 1. Answer block (replaces the current "Key Takeaway" box)

Heading: **Do business travellers have to complete the SARS online traveller declaration?**

> Yes. Since 1 July 2026, everyone entering or leaving South Africa must submit an online traveller declaration to SARS before they travel, and that includes business travellers. Submit it no more than 24 hours before departure. Every person files their own. If you are travelling for business, you say so and give entity details. Nobody is refused entry or departure only for not declaring in advance, but a false or missing declaration can mean delays, detention or forfeiture of goods, and penalties.

About 85 words. Sources: SARS FAQ Q2, Q5, Q16, Q20.

### 2. New section: entity details

Heading: **What does "travelling on behalf of an entity" mean?**

> When you declare as a business traveller, SARS asks for entity details.
>
> As we read it, the entity is the business you are travelling for. Usually your employer. Sometimes your own company.
>
> SARS has not published a definition beyond that, so I am not going to pretend there is one.
>
> What I tell our clients: have the registered company name and contact details at hand before you open the form. It takes the guesswork out of it.
>
> If your situation is unusual, for example you are employed by one company but travelling for another, ask SARS or a customs broker before you submit.

Notes for the writer: the first sentence is SARS (main page, FAQ Q20). "As we read it" and the advice are RTM's. **UNCONFIRMED:** the exact fields on the SATMS form. Open the form and check before publishing.

### 3. Intro rewrite (replaces the first two paragraphs after the box)

> Since 1 July 2026, SARS wants a declaration from everyone crossing our borders. Business travellers too.
>
> It is quick. But it has a window, and it has a few business-specific bits that catch people out. If your travel policy was last updated in 2024, it is out of date.
>
> Here is what you need to know, and what I would change in your process this week.

### 4. Heading changes

| Current H2 | New H2 |
|---|---|
| Quick answer: what changed on 1 July 2026? | What changed on 1 July 2026? |
| Who has to declare | Who has to complete a SARS traveller declaration? |
| The 24-hour window is the part that catches people out | When must I submit the SARS declaration? |
| What your traveller needs to complete it | What information do I need for the declaration? |
| Where corporate travel gets complicated: goods and equipment | What must business travellers declare: goods and equipment? |
| What happens if someone does not declare | What happens if I do not declare? |
| What South African companies should do this month | What should my company do before the next international trip? |

### 5. FAQ additions (add to the existing seven)

**What does "travelling on behalf of an entity" mean on the SARS declaration?**
SARS asks business travellers to say they are travelling in a business capacity and give entity details. As we read it, the entity is the business you are travelling for, usually your employer. SARS has not published a further definition.

**Can my EA submit the declaration for me?**
Yes. SARS allows someone to submit on another person's behalf, but the person completing it takes responsibility for the accuracy of the information (SARS FAQ Q13). Remember the 24-hour window applies to the submission.

**Is a company laptop a personal effect?**
SARS says ordinary personal effects for your own use do not need to be declared (FAQ Q8). It does not say how that applies to company-owned equipment. If the equipment is high-value, or you are carrying it for work, ask SARS or a customs broker, and register goods for re-importation at the customs office when you leave.

**Do I need a separate declaration when I come back?**
**UNCONFIRMED.** SARS says everyone entering or leaving must declare; I have not confirmed the exact wording on return trips for a single round-trip booking. Check FAQ Q2 and the SATMS form before adding this one.

### 6. "Where RTM fits" (replaces the current closing section)

> Compliance admin like this tends to land on an EA or a finance manager who already has a full job.
>
> That is the part we take off your plate. I have run RTM Travel since 2008. We are ASATA and IATA accredited, and when your traveller is stuck at an airport at midnight, they call a person who picks up.
>
> If your travel policy has not been updated since 1 July, send me a WhatsApp and we will go through it together.

Keeps the existing CTA and WhatsApp link. Wording is client-facing: Anthea to approve. "Since 2008" and the accreditations are taken from the existing page.

### 7. Sources block

> **Sources.** SARS: Customs Online Traveller Declaration (sars.gov.za/travellerdeclaration) and FAQs for the Required Online Traveller Declarations from 1 July 2026. Checked 12/10/2026. We re-check this page every quarter.

Add the quarterly re-check to the client calendar; that is a client action.

## What not to spend time on

Per Google's generative AI guidance: do not add FAQ or any schema "for AI". Structured data is optional for AI features, and Google limits FAQ rich results to a small set of sites, so FAQPage markup on this page would not earn a result. The page has none today; leave it. Do not chunk the page into separate short pages per question, rewrite it "for AI", or chase brand mentions. `llms.txt` exists on the site; it is harmless but does nothing for Google Search.

## Measurement

Verify the page in Search Console. Watch impressions and position for "travelling on behalf of an entity meaning", "entity instructions south africa", "sars travel declaration" and "sars traveller declaration". Re-check 4 to 6 weeks after publishing, as indexing and ranking are not guaranteed. Target: average position 11.7 to 9.7. Cannot be confirmed in advance.

## Needs sign-off before publish

1. Anthea approves sections 1, 2, 3 and 6 (voice and client-facing wording).
2. Someone opens the live SATMS form and confirms the entity fields (section 2) and the return-trip wording (FAQ 4, otherwise leave it out).
3. Any real RTM traveller cases since 1 July, anonymised, to add as first-hand evidence. None invented here.
