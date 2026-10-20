# AI-readiness plan: rtmtravel.co.za

20/10/2026. Baseline from the dashboard's 20/10/2026 snapshot (`reports/rtm-travel/2026-10-20/geo-audit.json`): **adjusted readiness 75 out of 100**, unchanged across three readings (02/10, 14/10, 20/10). **Status 20/10/2026:** drafts A, B and C are applied to the source files in the working tree (uncommitted, not built, not deployed, not re-audited live). D waits on a true date and a feed decision.

**Not checked:** how many points each fix is worth (the audit tool doesn't publish its weights, so gains are estimates), whether any of it moves citations (the latest citation check for this site was 0 of 2 questions), and the live site's Search Console data.

**Why I have not edited the site:** the repo has 62 uncommitted changes: the 12/10 SARS-declaration page work, a rebuilt `dist/`, regenerated sitemap and `llms-full.txt`, deleted `.agent/skills`, and other in-progress work. The live homepage is byte-identical to `dist/index.html` (checked 20/10), so `dist/` is what is deployed. Editing the root HTML means a rebuild (`vite build`, whose `prebuild` also regenerates the sitemap), which would touch every file in `dist/` that is already modified. That should be a deliberate step by you.

## Where the points are

| Category (scored / available) | Gap | Honest fix | Worth chasing? |
|---|---|---|---|
| AI access, 15 / 18 | `robots.txt` names GPTBot, OAI-SearchBot, ClaudeBot and PerplexityBot, but not ChatGPT-User, Perplexity-User, Claude-SearchBot, Claude-User, Googlebot or Applebot; the audit's five citation bots are OAI-SearchBot, Claude-SearchBot, PerplexityBot, Googlebot and Applebot, and all five must be named | Add the missing user-triggered and search agents (draft A). **Keep your existing decisions**: CCBot and anthropic-ai stay blocked, as the file's own comment says | Yes. No change to what is blocked |
| Structured data, 7 / 16 | No FAQPage (the homepage has a visible 5-question FAQ); `TravelAgency` has phone and address locality but no `contactPoint`; no `Organization` node | FAQPage (draft B), `contactPoint` (draft C). `TravelAgency` is already an Organization subtype, so a second `Organization` node isn't needed | Yes |
| Who you are, 6 / 10 | Only 1 of 4 knowledge-graph pillars (LinkedIn); `sameAs` already holds LinkedIn (company and a person), Instagram and the Google Maps listing | Nothing honest to add: no Wikipedia, Wikidata or Crunchbase entry exists for a firm this size, so don't chase them | No |
| Freshness and language, 3 / 6 | No freshness date detected; no feed. `lang` is already `en-ZA` | A true `dateModified` and visible last-reviewed date (needs you); an optional RSS feed from the articles page | Partly |
| Meta tags 14 / 14, Content structure 12 / 12 | None | None | No |

**Skip on purpose:** `llms.txt` and the `/ai/*.json` and `/.well-known/ai.txt` files. They are excluded from the readiness figure and no major engine is documented to read them. (The repo has an `llms-full.txt`; I did not touch it.)

**Content flags, not fixes:** the audit reports "travel" at 6.8% of homepage text as keyword stuffing, which is partly unavoidable for a travel company, so I would not rewrite for it. The meta description is 168 characters, over the usual 160 limit (it may truncate in results). The `TravelAgency` address has no street, probably deliberate; I did not add one.

## Drafts

### A. `public/robots.txt` (add the missing agents; keep every existing rule)

```
# Search and user-triggered assistant crawlers, named so the permission is explicit.
User-agent: ChatGPT-User
User-agent: Perplexity-User
User-agent: Claude-SearchBot
User-agent: Claude-User
User-agent: Googlebot
User-agent: Applebot
Allow: /
```

Add this block above the existing `User-agent: *` group. Leave the "Block training-only crawlers" section (CCBot, anthropic-ai) exactly as it is. GPTBot and ClaudeBot are currently allowed; whether that is still intended is your and the client's call.

### B. `FAQPage` JSON-LD for `index.html`

Copied word for word from the visible "Frequently Asked Questions" section. If that wording changes, this must change with it.

```json
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is a Travel Management Company (TMC)?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "A Travel Management Company manages all aspects of business travel on behalf of a company. Unlike a standard travel agent, a TMC integrates with your corporate travel policy, provides detailed spend reporting, manages duty of care obligations, and offers 24/7 support for active travellers."
      }
    },
    {
      "@type": "Question",
      "name": "How does RTM Travel differ from booking online?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Online platforms offer no policy enforcement, no consolidated reporting, no duty of care coverage, and no live support when disruptions occur. RTM Travel acts as an extension of your finance and operations teams — negotiating corporate rates, enforcing your travel policy, and providing 24/7 support when your employees are in transit."
      }
    },
    {
      "@type": "Question",
      "name": "Is RTM Travel ASATA and IATA accredited?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. RTM Travel is fully accredited by ASATA (Association of Southern African Travel Agents) and IATA (International Air Transport Association), and operates in association with eTravel. This ensures the highest standards of financial security and professional conduct."
      }
    },
    {
      "@type": "Question",
      "name": "Does RTM Travel provide 24/7 support?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. We provide 24/7 support for all active bookings. Whether a flight is cancelled, a traveller is stranded, or an emergency arises, our team is available around the clock to reroute, rebook, and resolve the situation."
      }
    },
    {
      "@type": "Question",
      "name": "What types of businesses does RTM Travel work with?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "RTM Travel works with South African businesses of all sizes — from growing SMEs with regular domestic travel to large corporates managing complex international programmes. Our service scales to your travel volume and complexity."
      }
    }
  ]
}
```

Add it as another `<script type="application/ld+json">` in `index.html`'s `<head>`, next to the existing `TravelAgency` block, then rebuild.

### C. `contactPoint` on the existing `TravelAgency` node

The page already carries `telephone` (`+27825746211`) and `email`. Add, using those same values:

```json
"contactPoint": {
  "@type": "ContactPoint",
  "contactType": "customer service",
  "telephone": "+27825746211",
  "email": "<the email already in the TravelAgency block>",
  "areaServed": "ZA",
  "availableLanguage": ["en"]
}
```

The site says RTM offers 24/7 support to active travellers. If that applies to this number, add `hoursAvailable`. **Don't, unless it is true for this line.**

### D. Freshness

- A visible "Last reviewed: DD/MM/YYYY" line and a matching `dateModified` on the homepage, **only with a true date** (see Needs from you).
- Optional: an RSS feed from `articles.html` (it needs the real titles and dates), linked in `<head>`.

## Expected result (an estimate, not measured)

If A, B, C and D (with a true date) all land, the adjusted figure should move from 75 into the 80s. I can't give a tighter number without the audit's weights. The only way to know is to re-run `geo audit` on the live site after deploy.

## Needs from you

1. **How to apply it.** Choose one: (a) I edit the root HTML and `public/robots.txt` directly in the working tree and you run the build, (b) I work in a separate `git worktree` from `HEAD` and you merge, or (c) you commit your current work first and I branch from that. I would pick (c): the 12/10 SARS work looks nearly finished.
2. **A true "last reviewed" date** for the homepage.
3. **Whether the 24/7 line is the phone number in the schema** (for `hoursAvailable`).
4. **Whether to add the articles feed.**
5. **Deploy:** the cPanel upload is yours. Then I re-run the audit on the live site and report before and after.

## Applied 20/10/2026 (source files only)
- `public/robots.txt`: draft A. Every existing rule is unchanged (CCBot and anthropic-ai still blocked).
- `index.html`: `contactPoint` added to the `TravelAgency` node (reusing its own phone and email), and a new `FAQPage` JSON-LD block after the existing one, built from the five visible FAQs. All JSON-LD blocks parse (types: TravelAgency, WebSite, FAQPage).
- **Not built.** `dist/` is what is live and still has the old files. Run `npm run build` (its `prebuild` step regenerates the sitemap) and upload; until then nothing on rtmtravel.co.za changes.
- Not verified: `geo audit` refuses local addresses, so the new score needs a live run after deploy. Originals of `index.html` and `public/robots.txt` are backed up in the session scratchpad.
