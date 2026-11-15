# LevelledUp — WordPress Content Architecture and Deployment Roadmap

**Decision date:** 2026-11-15  
**State:** Approved architecture and implementation roadmap. No code or deployment action is authorized by this document alone.

## 1. Final architecture decision

LevelledUp uses a hybrid architecture.

- WordPress remains the editorial CMS and continues serving the niche sections: Health, Finance, and AI/Tech.
- The PHP gaming rebuild owns the public gaming surface: home, games, game-play, gaming guide archive, gaming guide posts, About, Contact, Privacy, Terms, errors, robots and sitemaps.
- WordPress is the source for gaming-guide drafts, media, authors and editorial publishing.
- PHP retrieves eligible WordPress gaming posts on the server, sanitizes and caches them, then sends complete HTML to visitors and crawlers at the final public gaming URLs.
- Browser JavaScript may enhance filters/share controls, but it must never be required to create article title, body, canonical metadata, structured data or internal links.

This is server-side rendering with WordPress as a headless editorial source. It avoids the current client-side wrapper problem and preserves the existing WordPress authoring workflow.

## 2. Public URL and ownership decision

| URL family | Public owner | Canonical policy |
|---|---|---|
| / | PHP gaming rebuild | self-canonical |
| /games/ and game directories | PHP gaming rebuild | self-canonical |
| /games/play/{slug}/ | PHP gaming rebuild | self-canonical when quality/approved-provider checks pass |
| /games/blogs/ and paginated archive | PHP gaming rebuild | self-canonical |
| /games/blogs/{slug}/ | PHP gaming rebuild | one canonical gaming-guide URL |
| /health/, /finance/, /ai-tech/ | WordPress | WordPress remains canonical |
| /wp-admin/, /wp-login.php, /wp-json/, wp-content, wp-includes | WordPress infrastructure | never routed to gaming PHP |
| frozen gaming application routes | PHP source retained, public route disabled | 404 plus noindex until feature is reactivated |

A qualifying gaming WordPress post has one final public URL: /games/blogs/{slug}/. Its old/native WordPress post URL must issue a permanent server-side redirect to that URL. The WordPress gaming category/archive must redirect to /games/blogs/ or be removed from discovery. It must not appear in a WordPress sitemap after migration.

No duplicate gaming post is allowed in two sitemaps, with two canonicals, or with one page rendered by PHP and a second public copy rendered by WordPress.

## 3. WordPress editorial contract

Use the normal WordPress editor. No manual PHP/HTML publishing process is required.

A post is eligible for the public gaming guide system only when all are true:

- status is published;
- post type is post;
- assigned to the configured Gaming category;
- stable unique slug;
- meaningful title, excerpt, author, visible publication/modified date and approved featured image;
- original useful body content with sources where factual claims need them;
- no unreviewed medical or financial advice in gaming posts;
- no scripts, forms, unknown embeds or copied/thin content.

Drafts, private posts, scheduled posts before publication, revisions and non-Gaming categories never appear in the public PHP guide archive, public blog sitemap or gaming API cache.

The existing Health, Finance and AI/Tech WordPress content remains unchanged and is not fetched into gaming routes.

## 4. Server-side WordPress adapter decision

Create a dedicated PHP content module, not a browser fetch:

- app/content/wordpress-client.php: fixed configured WordPress REST API client;
- app/content/gaming-guides.php: eligibility, archive, single-post and lookup logic;
- app/content/gaming-guide-cache.php: atomic file cache, locks, stale-last-known-good fallback and invalidation;
- app/content/gaming-guide-renderer.php: server HTML, metadata and schema preparation;
- tools/gaming-guide-preflight.php: validates a publication batch without publishing;
- tests/gaming-guide-test.php: fixture-based unit and integration tests.

Configuration is host-only:

- LEVELLEDUP_WORDPRESS_API_BASE: the exact approved HTTPS WordPress API base;
- LEVELLEDUP_WORDPRESS_GAMING_CATEGORY: Gaming category ID/slug;
- LEVELLEDUP_WORDPRESS_ALLOWED_HOST: exact host allowed for server fetch;
- LEVELLEDUP_WORDPRESS_WEBHOOK_SECRET: secret shared only with the WordPress bridge;
- LEVELLEDUP_CONTENT_CACHE_DIR: writable directory outside the public web root.

The adapter uses short connection/read timeouts, response-size limits, HTTPS, exact configured host validation, restricted REST fields, pagination and conditional fetches. It never accepts a source URL from a visitor.

Cache policy: publish/update events invalidate the precise post and archive cache immediately. A short time-based revalidation remains as fallback. If WordPress is temporarily unavailable, the last known good public guide may be served with a bounded stale window; unknown content must never become a fake 200.

## 5. HTML safety decision

WordPress rendered HTML is treated as imported rich content, not automatically trusted frontend markup.

Use Composer with the pinned HTMLPurifier dependency ezyang/htmlpurifier v4.19.1 and commit composer.lock. This release supports PHP 8.3 through 8.5 at decision time.

The PHP adapter applies a strict allowlist:

- allow normal article tags, headings, paragraphs, lists, tables, blockquotes, code, images and safe links;
- allow only HTTPS URLs;
- remove scripts, event attributes, forms, styles, objects, embeds, iframes and unknown attributes;
- external links receive safe rel attributes;
- only an explicitly approved later media-embed integration may permit an iframe;
- content images must use approved WordPress/CDN origins.

The browser does not perform primary sanitization. It receives already-sanitized server-rendered HTML.

## 6. Metadata, crawling and sitemap decision

Every eligible guide is sent in the initial HTTP HTML response with:

- unique title and description derived from approved WordPress data;
- visible H1, author, published/updated dates, article body and internal links;
- self-referencing canonical at /games/blogs/{slug}/;
- Open Graph/Twitter metadata;
- Article JSON-LD only when it matches visible title, author, dates and image;
- HTTP 404 for unknown/non-public slugs, and 410 only for intentionally retired former public guides.

The PHP sitemap index gains a dedicated gaming-guide sitemap. It contains only published eligible canonical guide URLs and correct meaningful last-modified dates. The static sitemap removes frozen leaderboard and any other disabled route.

WordPress continues its own sitemap for the niche sections. It excludes migrated gaming-guide URLs. Native old gaming post URLs permanently redirect to their PHP canonical URL.

Google Search guidance supports this decision: Google says server/static rendering improves speed and crawler reliability, advises a single canonical per content item, and treats sitemap URLs as canonical signals. Do not use bot detection or dynamic rendering as the long-term solution.

## 7. Public gaming-page scope decision

The first public gaming release contains:

- home;
- games directory and existing game-play pages;
- server-rendered gaming guide archive and posts;
- About, Contact, Privacy, Terms, 404, robots and sitemaps.

The following remain source-preserved but public-disabled until their independent foundation is complete:

- leaderboard;
- community, DMs, friends;
- gaming login/account/profile/settings;
- XP/ranking frontend and seasons;
- coins/store;
- developer portal;
- public ranking/account endpoints and Firebase client scripts.

The active public shell contains Games, Gaming Blog, About, Contact and legal links. It contains no Login, Join Free, Profile, Settings, Leaderboard or Community promotion.

Game pages use click-to-load by default. They do not show XP, account, ranking or Settings copy. An approved game-embed domain allowlist is mandatory before publishing game pages. Every provider needs a playability, rights/permission and safety review.

## 8. WordPress bridge decision

Add a small WordPress must-use plugin, not theme-specific code, named levelledup-gaming-bridge.

On an eligible Gaming post create/update/publish/unpublish/trash event, it sends the PHP rebuild a signed POST invalidation event with post ID, slug, status, modified time, event ID and timestamp.

The PHP endpoint:

- accepts POST JSON only;
- has a small body limit;
- validates a five-minute timestamp window;
- verifies HMAC-SHA-256 signature using hash_equals;
- records event IDs for idempotency;
- invalidates only relevant guide/archive/sitemap cache entries;
- returns no private data;
- rate-limits and logs failures.

The WordPress bridge secret lives in WordPress host configuration or wp-config.php outside source control. The PHP copy lives in host environment configuration. No REST API write credential or public webhook secret is exposed to browsers.

## 9. Repository and CI decision

Create the private levelledup-rebuild repository before implementation. It contains PHP source, tests, tools, docs, composer.json/composer.lock, Firebase rule source/fragments and GitHub Actions. It never contains service accounts, environment files, storage/cache, builds, zips, backups or host credentials.

CI baseline:

1. PHP 8.4 and current supported PHP lint/test matrix. Production requires a current vendor-patched supported PHP release, not merely PHP 8.1 compatibility.
2. Composer dependency audit/install with locked dependencies.
3. Existing account/ranking tests plus new WordPress adapter and cache/invalidation tests.
4. JavaScript syntax checks, route/asset assertions and sitemap assertions.
5. Secret scan and public-artifact scan.
6. Firebase emulator tests once full assembled rules exist.
7. HTTP integration tests: status, canonical, robots, sitemap, noindex, cache policy and public HTML article body.

At this decision date PHP has published critical RCE fixes for PHP 8.3.36, 8.4.27 and 8.5.12. Staging/production must record actual PHP version, SAPI, loaded configuration and patch status.

## 10. Deployment roadmap

### Phase A — Freeze and source control
- Create private repository and clean initial commit.
- Add gitignore, Composer lock, CI workflow and environment example.
- Keep frozen gaming application routes/code out of navigation and public endpoints.

### Phase B — Public-shell cleanup
- Remove ranking/login/community/profile/settings links and messages from shared layout, footer, home, game, contact, About, Privacy and Terms.
- Disable Firebase scripts and direct account/ranking endpoints for public-content mode.
- Fix all shared links to be base-path safe.
- Change game pages to click-to-load only.

### Phase C — WordPress integration
- Install the WordPress must-use bridge on staging WordPress.
- Implement PHP adapter, strict sanitizer, file cache, archive/single renderer, 404/410 policy, metadata/schema and article sitemap.
- Add native WordPress gaming-post redirects and exclude those posts from the WordPress gaming sitemap/archive.
- Migrate/validate a small controlled set of gaming posts first.

### Phase D — Game-publication safety
- Create approved embed-provider registry/allowlist.
- Preflight existing games for allowed source, playability, title/description/instructions/image and rights evidence.
- Decide the first public game batch only after preflight; no automatic all-catalog launch.

### Phase E — Test and staging
- Run complete Linux CI against a named commit.
- Run WordPress bridge/cache tests and Firebase emulator tests where applicable.
- Deploy PHP and a staging WordPress copy to a noindex staging domain.
- Test representative guides, native-URL redirects, cache invalidation, sitemaps, game embeds, contact delivery, mobile layout, CSP report-only and route status/canonical headers.

### Phase F — Production preparation
- Confirm Hostinger PHP is current vendor-patched; public root is PHP public directory only; service accounts and writable caches are outside web root.
- Configure production environment, backups, rollback artifact, monitoring, logs, WAF/rate limits, CSP report collection, privacy/CMP/ads controls.
- Run Search Console URL Inspection for home, games, a game page, archive and article.
- Obtain explicit owner production approval.

### Phase G — Production release
- Deploy the reviewed artifact.
- Enable only the public-content surface.
- Verify redirects, canonical URLs, sitemap, robots, contact form, server errors, cache headers and first-party analytics.
- Submit the one sitemap index in Search Console. Monitor coverage/crawl/errors; do not promise indexing of every page.

### Phase H — Later application release
Only after security foundation and separate staging proof: account/login/profile, XP/ranking, leaderboard, community and related Firebase rules can be reconsidered. They are not part of the public-content launch.

## 11. Research basis

- Google: JavaScript SEO basics — server/pre-rendering remains beneficial for users and crawlers: https://developers.google.com/search/docs/crawling-indexing/javascript/javascript-seo-basics
- Google: dynamic rendering is a workaround, not the long-term recommendation: https://developers.google.com/search/docs/crawling-indexing/javascript/dynamic-rendering
- Google: canonical URL and sitemap guidance: https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls
- Google: sitemap construction: https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap
- WordPress REST posts reference: https://developer.wordpress.org/rest-api/reference/posts/
- WordPress post transition hook: https://developer.wordpress.org/reference/hooks/transition_post_status/
- HTMLPurifier pinned package metadata: https://packagist.org/packages/ezyang/htmlpurifier
