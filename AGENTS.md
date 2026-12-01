# RTM Travel: agent instructions

Multi-page corporate travel management website for RTM Travel (B2B, South Africa), built by DB23 with Vite and Tailwind. Live at https://rtmtravel.co.za. This repo is public: keep AGENTS.md and any new docs free of internal client details.

## Layout

- Root `*.html`: the source pages (home, `corporate-travel-management.html`, articles, service pages, `privacy-policy.html`, `404.html`, portal pages, the Google verification file). No templating: each page repeats its own head, nav, schema and footer.
- `src/`: `main.js`, `hero-film.js`, `hero-film.css`, `style.css`.
- `public/`: copied as-is into the build (`.htaccess`, `robots.txt`, `sitemap.xml`, `llms.txt`, `contact.php`, `download.php`, `downloads/`, hero frame images, `assets/`).
- `dist/`: build output, committed. Do not edit by hand.
- `vite.config.js`: lists every page as a build input. A new page must be added there.
- `generate_sitemap.cjs`: regenerates `public/sitemap.xml` from the root HTML.
- `scripts/`: Python helpers (`build_cpanel_zip.py`, `verify_dist.py`, and others).
- `tailwind.config.js`, `postcss.config.js`.
- `DEV-BRIEF-*.md`, `Brief.md`, `seo_work/`: briefs and SEO working documents.

## Commands

From `package.json` (run with npm):

- `npm install`
- `npm run dev`: Vite dev server
- `npm run build`: runs `generate_sitemap.cjs` first (via `prebuild`), then `vite build` into `dist/`
- `npm run preview`
- `npm run sitemap`: regenerate the sitemap only

Documented in `scripts/build_cpanel_zip.py`: after the build, run `python scripts/build_cpanel_zip.py` to package `dist/` for cPanel.

## Checks before calling work done

- The build must pass.
- `python scripts/verify_dist.py` runs string checks on `dist/*.html` (read what it asserts before relying on it).
- All JSON-LD blocks must parse; every page keeps one H1 and a canonical.
- No lint or test script exists. Check at phone width (about 375 px) and say what you could not verify.

## Deploy

Hosting is Apache on cPanel: `public/.htaccess` (copied to `dist/.htaccess`) forces HTTPS and non-www, strips trailing slashes, serves clean URLs without `.html`, and sets caching. `scripts/build_cpanel_zip.py` packages `dist/` with forward-slash paths because Windows zip tools break cPanel extraction. Upload and cutover steps are otherwise not documented. Ask Deon before deploying.

## Repo rules

- Edit the source `.html` files in the repo root, never `dist/*.html`. Site-wide changes (nav, footer, schema) must be repeated across every root HTML file, then rebuilt. [DEV-BRIEF-SEO-AEO-GEO-2026-09.md]
- Do not delete the visible FAQ sections or question headings; keep any FAQ markup matching the visible text. [DEV-BRIEF-SEO-AEO-GEO-2026-09.md]
- Do not expand `llms.txt`, add more schema, build more regional pages, or rewrite the September pages. [DEV-BRIEF-MOBILE-HERO-2026-10.md]
- Do not create the scroll-scrub for the classic hero on mobile. [DEV-BRIEF-MOBILE-HERO-2026-10.md]
- Use semantic HTML5, an 8px spacing grid, CSS variables for all colours, and respect `prefers-reduced-motion` for animations. [.agent/rules/rules.md]
- Visual direction comes from `Brief.md` (corporate, calm, premium, high trust). Where it conflicts with the design defaults at the end of this file, `Brief.md` wins. [Brief.md]
- The privacy policy wording is a draft that needs legal sign-off; do not present it as final. [DEV-BRIEF-SEO-2026-08.md]
- Do not publish a street address; the business is set up as a service-area business. [DEV-BRIEF-MOBILE-HERO-2026-10.md]

## Owner defaults (DB23)

This repo is maintained by DB23 (Deon Botha, Cape Town). Agents running on Deon's
own machine also load his global profile. This section is for cloud runs (such as
Codex cloud) that can't see it. Anything earlier in this file that is specific to
this repo wins over this section.

- Locale: en-ZA, ZAR, DD/MM/YYYY, metric, +27 phone numbers.
- Mobile-first: assume a mid-range Android phone on a metered connection.
- The package manager follows the lockfile present. Don't add dependencies or new
  top-level folders unless the task asks for them.
- Secrets live in environment variables, never in code or committed files. If you
  find a literal key, stop and flag it.
- Spec first: if the task is ambiguous, ask one focused question rather than guess.
- Before calling work done, run the checks this repo has (listed above). If there
  are none, say what you couldn't verify instead of implying it passed.
- Mark anything you couldn't confirm. Never present an inference as fact.
- Client websites keep the footer credit "Website by DB23" linking to
  https://db23.co.za with rel="noopener". Never write "all rights reserved" for DB23.
- Design: unless the brand guide says otherwise, avoid generic-AI tells: cream or
  beige backgrounds, purple-to-blue gradients, glassmorphism, italic serif display
  headings, "01 —" section labels, monospace eyebrow labels, pill buttons
  everywhere, emoji as icons, a centred hero over three identical cards.
- Stop and ask before anything destructive or that leaves the repo: deleting data,
  force-push, production deploys, database migrations, sending messages.
- Finish every task by updating the repo's handoff file: the status or handoff
  file this document names above if there is one, otherwise HANDOFF.md in the repo
  root. Record what changed, decisions made, next steps, open questions for Deon.
