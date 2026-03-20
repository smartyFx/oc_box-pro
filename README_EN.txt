================================================================================
                            OcBox Sitemap v1.0.1
================================================================================

Why OcBox Sitemap?

Most sitemap modules generate the sitemap "on the fly" when accessed, which:
- Slows down the site with a large number of products
- May timeout before generating all URLs
- Loads the server with every search bot request

OcBox Sitemap works differently - generates sitemap in background via CRON, 
saves ready XML file, and serves it instantly.


KEY FEATURES
--------------------------------------------------------------------------------

* Background Generation via CRON
  Generation happens in background without affecting store performance.
  No timeouts - all URLs guaranteed to be included in sitemap.

* Automatic Chunks for Large Stores
  Automatic splitting into 50,000 URL files (Google standard).
  Sitemap Index to combine all parts.
  Suitable for stores with 100,000+ products.

* Full Google Standards Compliance
  <xhtml:link rel="alternate" hreflang="..."> for multilingual
  <image:image> for Google Images indexing
  Valid XML according to sitemaps.org

* Compatibility with Popular SEO Solutions
  - Standard OpenCart SEO URL
  - ocStore SEO Pro
  - SEOLang (Langmark) by Markimax
  Automatic detection of installed SEO engine.

* Maximum Simplicity
  - Installation in 1 minute
  - One-click generation
  - Dynamic link for automatic updates

* VPS Integration
  One-click CRON task installation via web interface.


INSTALLATION
--------------------------------------------------------------------------------

1. Upload contents of upload/ folder to site root
2. Extensions -> Modules -> OcBox Sitemap -> Install -> Edit
3. Enable module
4. Click "Generate Sitemap"
5. Done! Your sitemap: https://site.com/sitemap.xml


REQUIREMENTS
--------------------------------------------------------------------------------

- OpenCart 3.x / ocStore 3.x
- PHP 5.6+ (compatible with PHP 7.x, 8.x)
- MySQL 5.6+


CONTACTS
--------------------------------------------------------------------------------

OcBox Team - Professional OpenCart Solutions
With assistance of Magister Yoda

Website:  https://ocbox.com.ua
Forum:    https://opencartforum.com/profile/28634-ocbox/
Support:  https://opencartforum.com/topic/187685-podderzhka-ocbox-sitemap/
Telegram: https://t.me/godfatheryoda

================================================================================
