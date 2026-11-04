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

## What was done

### 1. Performance
- Recompressed the 34 heaviest images in place, then purged those URLs from the Cloudflare cache.
- Re-enabled lazy loading that had been switched off at page level, and turned on WebP conversion via QUIC.cloud.
- Disabled LiteSpeed Guest Mode, which was reloading the page (a ~44 s "redirect").
- Added a Cloudflare Cache Rule for guest HTML (2-hour edge cache, excluding admin, login, and logged-in users).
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

## Lessons learned

- **Layered caches need layered purges.** LiteSpeed does not clear the Cloudflare cache, so after replacing files or editing content, both must be purged.
- **Aggressive JS optimization is not always safe.** *Delay JS* raised the score but broke the carousels. Working features matter more than the number.
- **Popups are a major source of CLS.** Fixing it properly is a business decision (when the popup should appear), not just a technical one.

## Repository contents

| File | Description |
|---|---|
| `restore-guide.txt` | How to restore the site from an UpdraftPlus backup |
| `cloudflare-purge-urls-20261029.txt` | List of recompressed image URLs that were purged from Cloudflare |

Backup files (database, plugins, themes, media) are intentionally not included in this repository.
