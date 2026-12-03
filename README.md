# pandawaamerta.co.id Website Optimization

A case study in performance, SEO, and content improvements for the company website of **PT Pandawa Amerta Packindo**, a plastic packaging manufacturer (laundry bags, rice packaging, charcoal briquette inner bags, snack packaging) based in Sukoharjo, Central Java, Indonesia.

🔗 Website: https://pandawaamerta.co.id

**Period:** October – December 2026
**Stack:** WordPress · Astra · Elementor · Yoast SEO · LiteSpeed Cache · QUIC.cloud · Cloudflare · Hostinger

---

## Key results

| Metric | Before | After |
|---|---|---|
| Homepage weight | ~13 MB | ~2 MB |
| Mobile LCP (Lighthouse) | ~45 s | ~6–8 s |
| Desktop LCP | — | ~1.8 s |
| Mobile PageSpeed score | ~21 | ~42 |
| SEO titles & meta descriptions | Many empty / no keywords | Every page and post within 60 / 160 characters |
| Ahrefs "Meta description too short" | 84 URLs | 0 |
| Ahrefs "Open Graph URL not matching canonical" | 92 URLs | 0 |
| Ahrefs AI Discoverability Score | 75 | 85 |
| Ahrefs Site Audit Health Score | 87 (crawl during maintenance) | 100, 0 errors (re-crawl, 26 Nov) |
| Email authentication | SPF + DKIM, no DMARC | SPF + DKIM + DMARC with aggregate reports |

## What was done

### 1. Performance
- Recompressed the 34 heaviest images in place, then purged those URLs from the Cloudflare cache.
- Re-enabled lazy loading that had been switched off at page level, and turned on WebP conversion via QUIC.cloud.
- Disabled LiteSpeed Guest Mode, which was reloading the page (a ~44 s "redirect").
- Added a Cloudflare Cache Rule for guest HTML (excluding admin, login, and logged-in users). It started as a 2-hour edge cache and became a 1-day cache once LiteSpeed could purge Cloudflare (see section 4).
- Fixed the header logo rendering as a 294 px grey square caused by lazy loading.
- Tested LiteSpeed's *delay JS* option, found it broke the Elementor carousels, and settled on a safe configuration instead.

### 2. Technical SEO
- Built a keyword map per page (national keywords plus local Solo Raya terms).
- Switched the site schema from *Person* to *Organization*, linked to the company's social profiles.
- Set the focus keyphrase, SEO title, and meta description for every page, post, category, and tag.
- Added descriptive alt text to 110 product images.
- Configured `llms.txt` and the site tagline so AI assistants (ChatGPT, Gemini, Perplexity) understand the business better.
- Submitted sitemaps to Google Search Console and Bing Webmaster Tools, and enabled IndexNow.
- Migrated the old domain pandawaamerta.com → pandawaamerta.co.id with page-level 301 redirects and a Search Console Change of Address.
- Redirected legacy 404 URLs and consolidated duplicate posts.

### 3. Content
- Wrote new pages and posts targeting specific keywords (laundry hanger bags, tempeh & tofu bags, cotton packaging bags, laundry bag price per kg, plastic factory in Solo).
- Added a closing call-to-action to 41 product articles.
- Rewrote 33 articles from drafts and scheduled them to publish one per day (Nov – Dec 2026).

### 4. Ahrefs Site Audit fixes (5 November 2026)
- **Meta description too short (84 URLs):** wrote new 120–158 character descriptions for 9 older posts, 21 categories, and 42 tags. Some posts had no description at all; the category and tag descriptions from the earlier pass were under 110 characters.
- **Open Graph URL not matching canonical (92 URLs):** on paginated archives (`/category/…/page/2/`), Yoast set `og:url` to page 1 while the canonical pointed to the page itself. A small plugin, [`pap-seo-fixes`](plugins/pap-seo-fixes/pap-seo-fixes.php), sets `og:url` to the canonical through the `wpseo_opengraph_url` filter.
- **Slow server response for AI crawlers (Ahrefs threshold: TTFB > 1.8 s):** no AI bots were blocked. The slow pages were cache misses rendered by a busy shared host. The fixes:
  - Turned on LiteSpeed *Serve Stale*, so a purged page is served from the old copy while the new one is built.
  - Turned on Cloudflare Smart Tiered Cache.
  - Connected LiteSpeed to the Cloudflare API with a token scoped to this zone. A LiteSpeed *Purge All* now also purges Cloudflare, which made it safe to raise the Cloudflare edge cache from 2 hours to 1 day.
- **Changed pages not submitted to IndexNow:** added an IndexNow key to the Ahrefs project, served the key file from the plugin above, and submitted 250 changed URLs. Cloudflare Crawler Hints keeps sending IndexNow pings automatically.

### 5. Health check and audit follow-up (26 November 2026)
- **Site health check:** all 179 sitemap URLs returned 200, with no PHP or JavaScript errors and no broken images. All 26 scheduled articles so far had published on time. WordPress Site Health reported "Good".
- **Cleanup:** removed an inactive link-checker plugin, a leftover copy of the site plugin, two unused default themes, and two orphaned cron events left behind by an uninstalled slider plugin (one ran every minute). Turned off Yoast's `llms.txt` generator, which was conflicting with the one the host's plugin already serves.
- **A crawl that hit maintenance:** the weekly Ahrefs crawl ran while plugins were being changed. Each plugin change fires a full LiteSpeed + Cloudflare purge, so every request became a cache miss on the shared host. The result was 26 pages and 21 CSS/JS files returning Cloudflare 520, and the Health Score dropping to 87. All of them returned 200 when rechecked. After warming the cache for every sitemap URL, a fresh crawl scored **100 with 0 errors**.
- **Page has links to redirect (280):** 275 came from the "By *author*" byline on every post. It linked to the author archive, which Yoast redirects to the homepage, and the author slug was derived from an email address. Version 1.2.0 of [`pap-seo-fixes`](plugins/pap-seo-fixes/pap-seo-fixes.php) points author links to the About page through the `author_link` filter. The byline stays, and the redirect and the slug are gone from the HTML.
- **Title too long (24):** all came from the scheduled article series, whose post titles plus " | Pandawa Amerta" ran to 76–84 characters. Set a Yoast SEO title of 60 characters or less, with the keyword first, for all 33 articles in the series, including the 7 not yet published. The visible post titles did not change.

### 6. Email authentication: DMARC (3 December 2026)
- **Starting point:** the domain receives mail through Cloudflare Email Routing (`admin@` is forwarded to a team inbox). SPF (`include:_spf.mx.cloudflare.net ~all`) and a Cloudflare DKIM key were already in place, but there was no DMARC record. Without one, anyone can send mail that claims to come from `@pandawaamerta.co.id`, and receivers have no policy to check it against. That matters here, because the site already warns visitors about scammers using the company's name.
- **Change:** enabled Cloudflare DMARC Management, which published `v=DMARC1; p=none; rua=mailto:…@dmarc-reports.cloudflare.net`. Confirmed on public resolvers (1.1.1.1 and 8.8.8.8).
- **Why `p=none` first:** monitoring mode rejects nothing. Gmail, Outlook and Yahoo send daily aggregate reports, which Cloudflare turns into a list of every service sending mail as the domain.
- **Next step:** after 2–4 weeks of reports, move to `p=quarantine` and then `p=reject`. Before that, any legitimate sender that is not covered by SPF or DKIM must be added, for example WordPress form notifications sent from the web host, or a mailbox that replies as `admin@`. Otherwise those messages would start landing in spam.

## Lessons learned

- **Layered caches need layered purges.** On its own, LiteSpeed does not clear the Cloudflare cache. It also deletes its combined CSS/JS files on *Purge All*, and that can fire automatically when a category or tag is saved. Cloudflare then kept serving HTML that pointed to deleted CSS/JS files, which broke the styling. Connecting LiteSpeed to the Cloudflare API, so both purge together, fixed this for good. A longer edge TTL is only safe after that link is in place.
- **Hosting capacity sets the floor.** Caching hides it most of the time, but every cache miss still costs a full render on a shared server.
- **Keep maintenance away from crawl windows, and warm the cache after a purge.** A full purge in the middle of a crawl turns a healthy site into dozens of 5xx errors on a shared host. Requesting every sitemap URL once after a purge refills the cache before bots arrive.
- **Publish DMARC in monitoring mode before enforcing it.** The reports show who really sends mail as the domain, so tightening the policy does not silently break legitimate mail.
- **Ahrefs verifies the IndexNow key file when you generate the key.** Host the file first, then click Recheck and Save. Otherwise the key is never stored.
- **Aggressive JS optimization is not always safe.** *Delay JS* raised the score but broke the carousels. Working features matter more than the number.
- **Popups are a major source of CLS.** Fixing it properly is a business decision (when the popup should appear), not just a technical one.

## Repository contents

| File | Description |
|---|---|
| `restore-guide.txt` | How to restore the site from an UpdraftPlus backup |
| `cloudflare-purge-urls-20261029.txt` | List of recompressed image URLs that were purged from Cloudflare |
| `plugins/pap-seo-fixes/` | Source of the small site plugin: `og:url` = canonical, author links → About page, plus the IndexNow key file (public by design) |

Backup files (database, plugins, themes, media) are intentionally not included in this repository.
