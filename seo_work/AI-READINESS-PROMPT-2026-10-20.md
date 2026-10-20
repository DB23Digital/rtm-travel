# Prompt: finish the AI-readiness update for rtmtravel.co.za

Paste everything below the line into a new Claude Code session opened in `Websites/RTM Travel`. Fill in the "My decisions" block first.

---

You are finishing an AI-readiness update on rtmtravel.co.za. The repo is a Vite multi-page site: the source pages are the `.html` files in the repo root, static files are in `public/`, and `dist/` is the built output that is uploaded to cPanel. The full plan is in `seo_work/AI-READINESS-PLAN-2026-10-20.md`; read it first.

## Where things stand

The dashboard's adjusted AI-readiness score for this site is **75 out of 100** (20/10/2026 snapshot, unchanged across three readings). The live homepage is byte-identical to `dist/index.html`, so `dist/` is what is deployed. Three changes are already made to the **source** files, uncommitted, not built and not deployed:

1. `public/robots.txt`: added a block naming ChatGPT-User, Perplexity-User, Claude-SearchBot, Claude-User, Googlebot and Applebot. Every existing rule is unchanged. **CCBot and anthropic-ai stay blocked.**
2. `index.html`: a `contactPoint` on the existing `TravelAgency` JSON-LD node, reusing its own phone number and email.
3. `index.html`: a new `FAQPage` JSON-LD block, built from the five questions in the visible "Frequently Asked Questions" section.

This working tree has about 63 uncommitted changes from other in-progress work, including the 12/10 SARS-declaration page and a regenerated `dist/`. They are not yours to touch or discard.

## My decisions (filled in by Deon)

- **Is the schema phone number the 24/7 line?** `[ ] yes, add hoursAvailable for 24/7   [ ] no, leave hours out`
- **Last-reviewed date for the homepage (true, confirmed):** `__/__/____`  (leave blank to skip the freshness change)
- **Articles RSS feed:** `[ ] add   [ ] skip`
- **Meta description is 168 characters (usual limit 160):** `[ ] trim to 160 or fewer, keeping the meaning   [ ] leave`
- **Training crawlers still allowed (GPTBot, ClaudeBot):** `[ ] keep allowed   [ ] block`

## Do this, in order

1. **Review the three applied changes.** Run `git diff` on `public/robots.txt` and `index.html`. Confirm the `FAQPage` text matches the visible FAQ word for word, every JSON-LD block parses (`TravelAgency`, `WebSite`, `FAQPage`), and the `contactPoint` values equal the node's own `telephone` and `email`.
2. **Apply my decisions above**, and nothing else:
   - Hours: if I said yes, add `"hoursAvailable"` to the `contactPoint` as an `OpeningHoursSpecification` covering all days, 24 hours.
   - Freshness: add a visible "Last reviewed: DD/MM/YYYY" line near the footer of the homepage and a matching `dateModified`, using exactly the date I gave. Blank means skip.
   - Feed: if I ticked "add", generate `feed.xml` (RSS 2.0) from the real titles, URLs and dates on `articles.html` and the article pages, put it in `public/` so the build copies it, and link it in the homepage `<head>` with `<link rel="alternate" type="application/rss+xml" title="RTM Travel" href="/feed.xml">`. Do not invent dates; leave out any article without one and tell me.
   - Meta description: if I ticked "trim", change only the homepage description and keep it truthful.
   - Training crawlers: change `robots.txt` only if I ticked "block".
3. **Build.** Run `npm run build`. Its `prebuild` step runs `generate_sitemap.cjs`, which rewrites the sitemap. After the build:
   - Check `git diff public/sitemap.xml dist/sitemap.xml`. Only `lastmod` values for pages that really changed should move. If the sitemap now claims changes that did not happen, say so and do not hide it.
   - Confirm `dist/index.html` contains the `FAQPage` block and the `contactPoint`, and `dist/robots.txt` contains the four new agents and still blocks CCBot and anthropic-ai.
4. **Branch and commit narrowly.** Run `git switch -c seo/ai-readiness-2026-10-20` (this keeps the working tree). Never run `git stash`, `git checkout -- <file>`, `git reset` or `git clean`. Stage **only** the files you changed for this task, by explicit path (source files and the matching `dist/` files), and commit with a plain-prose message. Do not push. If a file you need to stage already carries other uncommitted edits of mine, stop and ask before staging it.
5. **Package for upload.** Tell me which files changed in `dist/`. Do not build a zip or upload anything unless I ask.

## Rules

- Use only facts already on the site or given above. Do not invent dates, hours, street addresses, reviews, awards or profile URLs. Mark anything you could not confirm.
- Structured data must match what a visitor can see on that page.
- Do not build `llms.txt`, `/.well-known/ai.txt` or `/ai/*.json`. They don't count toward the readiness score and no major engine is documented to read them. Leave `llms-full.txt` alone.
- Do not chase Wikipedia, Wikidata or Crunchbase links. The existing `sameAs` list (LinkedIn, Instagram, the Google Maps listing) is right for a firm this size.
- Do not rewrite page copy for keyword density ("travel" is 6.8% of the homepage; that is partly unavoidable for a travel company).
- Do not deploy, upload, or message anyone.
- Locale `en-ZA`, dates DD/MM/YYYY.

## Finish

Report in this order: **Needs from you** (anything blocked), then what changed (files and the commit), then what you could not verify. End with the deploy step for me.

After I upload, I will ask you to re-audit the live site with `geo audit --url https://rtmtravel.co.za/ --format json --no-plugins` and report the score before (75) and after, per category.
