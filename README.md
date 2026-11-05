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

## Lessons learned

- **Layered caches need layered purges.** On its own, LiteSpeed does not clear the Cloudflare cache. It also deletes its combined CSS/JS files on *Purge All*, and that can fire automatically when a category or tag is saved. Cloudflare then kept serving HTML that pointed to deleted CSS/JS files, which broke the styling. Connecting LiteSpeed to the Cloudflare API, so both purge together, fixed this for good. A longer edge TTL is only safe after that link is in place.
- **Hosting capacity sets the floor.** Caching hides it most of the time, but every cache miss still costs a full render on a shared server.
- **Ahrefs verifies the IndexNow key file when you generate the key.** Host the file first, then click Recheck and Save. Otherwise the key is never stored.
- **Aggressive JS optimization is not always safe.** *Delay JS* raised the score but broke the carousels. Working features matter more than the number.
- **Popups are a major source of CLS.** Fixing it properly is a business decision (when the popup should appear), not just a technical one.

## Repository contents

| File | Description |
|---|---|
| `restore-guide.txt` | How to restore the site from an UpdraftPlus backup |
| `cloudflare-purge-urls-20261029.txt` | List of recompressed image URLs that were purged from Cloudflare |
| `plugins/pap-seo-fixes/` | Source of the small site plugin: `og:url` = canonical, plus the IndexNow key file (public by design) |

Backup files (database, plugins, themes, media) are intentionally not included in this repository.
