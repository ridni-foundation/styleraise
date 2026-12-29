# Changelog

All notable changes to StyleRaise are documented here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the project uses [Semantic Versioning](https://semver.org/).

Versions before 3.1.2 were used privately by the Ridni Foundation under the
name "WCDP Elementor Integration" and were never published; they are listed so
the history of the code is complete.

## [3.2.2] — 2026-12-29

### Fixed

- A donation could leave the old total in the page cache. Each donation sends two signals, and the second one, sent when WooCommerce Analytics has the final figure, was dropped by the limit on how often caches are purged. That purge is now postponed until the limit allows it (through WP-Cron), and a donation to one campaign no longer holds back the purge for another.
- Pages showing a campaign only through the leaderboard or a dynamic tag are now purged too. A leaderboard of all campaigns is purged after a donation to any of them.
- A campaign widget shown on an archive, such as a product category, no longer makes the plugin purge an unrelated page.
- Breeze, Nginx Helper and SiteGround Optimizer are now purged after a donation.
- The "Purge page caches" button now always purges. With "Purge on donation" set to "Never", or before any campaign page had been visited, it reported success without clearing anything.
- The end date tag in the "Time remaining, bare" format says that a finished campaign has ended, instead of showing the time since then as if it were time left.
- Long values in the diagnostics panel no longer overflow the card.
- The settings screen now sits directly in the Elementor 4 menu. Elementor grouped it under an "Addons" item that has no page of its own and could lead to a 404 error.

### Added

- Diagnostics show which subscription plugin supported by Donation Platform for WooCommerce is active.
- A "Copy diagnostics" button that copies versions and states as plain text in English, ready for a support request. The address of the site is not included.
- A card on the settings screen with links to the GitHub repository and to the reviews on WordPress.org.

## [3.2.1] — 2026-12-29

### Fixed

- The donation form was missing from the page on WordPress 7.2. WordPress 7.2 rewrote `wp_kses()`, which now drops everything after the first `<noscript>` tag, and the form of Donation Platform for WooCommerce starts with one. Popup forms were not affected.
- The "Show more" button of the leaderboard works again. Since 3.1.7 it did nothing, and on WordPress 7.1 the code behind it was printed on the page as text.
- The button style controls no longer paint the back arrow of the overlay steps introduced in Donation Platform for WooCommerce 1.5.2.

### Security

- Text entered by visitors can no longer run as a shortcode on pages built with Elementor. A donor's name or city shown in the leaderboard, or a username repeated in a login error above the donation form, was passed through WordPress's shortcode processing together with the rest of the page.

### Changed

- Tested with WordPress 7.2, WooCommerce 11.4, Elementor 4.4.4 and Donation Platform for WooCommerce 1.5.2.
- The plugin link on the Plugins screen now opens the wordpress.org page.

## [3.2.0] — 2026-11-14

### Added

- The donation form widget now shows the real donation form in the Elementor editor, and updates it within about a second when you change a content setting such as the layout. WooCommerce gets a temporary cart in memory for that render only: nothing is added to your cart, and no session, cookie or order is created. Saving a page never stores the form or your details in the page. A new setting, "Show the donation form in the Elementor editor", turns it off. Needs WooCommerce 6.9 or newer; tested with Donation Platform for WooCommerce 1.5.1. With Donation Platform for WooCommerce 1.3.2 the form shows when the editor opens, but changing a content setting does not redraw it: close and reopen the editor to see the change. For a password-protected campaign, or an unpublished one you cannot read, the editor shows a hint instead of the form, both when it opens and when the widget redraws — with the setting on or off, also when another plugin (such as Elementor Pro's WooCommerce module) loads a WooCommerce cart in the editor.
- Form layouts 6 (Donation Platform for WooCommerce 1.5.0 or newer), 7 and 8 (1.5.1 or newer). With an older version they are not offered, and the editor explains a saved layout your version does not have.
- "Field Messages" style controls for the inline field messages of Donation Platform for WooCommerce 1.5.1.

### Changed

- Script protection now keeps exactly what the donation form script needs out of "delay JavaScript": the WordPress translation scripts on Donation Platform for WooCommerce 1.5.0 and newer, jQuery only on older versions. In the recommended mode it applies only to pages that contain a donation form, no longer to the whole site.
- The button style controls no longer paint the back arrow at the top of layout 6.
- Editor hints now say exactly why the form is not shown and what to do.
- Declared as tested with Elementor 4.4 and WooCommerce 11.3.

### Fixed

- The divider image of layout 2 was removed from the form since 3.1.7; it shows again.
- In the Elementor editor, a popup form without a button is no longer printed into the editor interface.

## [3.1.10] — 2026-11-06

### Fixed

- When the REST micro-cache was full, newly fetched campaigns were dropped instead of the oldest ones, so they were never served from the cache. Version 3.1.9 had this bug and was not published.
- Calls to LiteSpeed Cache's own hooks are marked as third-party hooks for the coding-standards check.

## [3.1.9] — 2026-11-06

### Security

- The live-figures REST route keeps its server-side micro-cache in a single transient holding at most 20 campaigns, keyed by the validated and normalised campaign. Previously each distinct request created its own transient, so anonymous requests could add rows to the database without limit.

## [3.1.8] — 2026-11-02

### Security

- The live-figures REST route (`wcdp-el/v1/campaigns`) now answers only for published campaigns without a password. Private, draft, pending and password-protected products are refused, also when passed as an additional product of a public campaign — then the whole campaign is refused, so its total cannot reveal the hidden one. Pages keep the figures they were rendered with.

## [3.1.7] — 2026-10-26

### Changed

- New name: StyleRaise – Connector for Elementor and Donation Platform for WooCommerce (previously "Connect WCDP for Elementor"), as requested by the WordPress.org plugin review. The plugin folder and text domain are now `styleraise`; widgets, saved pages and settings are not affected.
- The settings screen loads its styles from a stylesheet instead of an inline `<style>` block.
- Translations are loaded by WordPress itself; the plugin no longer calls `load_plugin_textdomain()`.

### Security

- Every piece of markup the widgets print — the donation form, the leaderboard, prices, titles, images and counters — now passes through `wp_kses()` with an explicit list of allowed tags and attributes.

## [3.1.6] — 2026-10-23

### Changed

- Requires WordPress 7.1 or newer, the oldest version it is tested on. No code changes.
- Declared as tested with Elementor 4.3 and WooCommerce 11.2.

## [3.1.5] — 2026-10-21

### Changed

- New screenshots and descriptions for the plugin page. No code changes.

## [3.1.4] — 2026-10-21

### Fixed

- In the Elementor editor, the donation form widget no longer blames a second form or disabled donations when the donation platform cannot build the form. The editor has no WooCommerce cart, so the widget now says so and points to Preview, where the form shows with your styles.
- Diagnostics use the correct singular and plural forms ("1 page", "2 pages").
- The widget switches on the settings screen are clearly visible on WordPress 7.1.

## [3.1.3] — 2026-10-21

### Changed

- The plugin is now listed as "Connect WCDP for Elementor – Donation Progress, Donor Wall & Fundraising Widgets". The admin screen and notices show the short name, Connect WCDP for Elementor.
- The campaign picker no longer turns off every query filter to list campaigns in all languages. It asks Polylang and WPML for all languages explicitly, so other plugins that filter queries now apply to it too.

### Fixed

- Widget wrappers print their HTML attributes through Elementor's own escaping helper.
- The translation template is complete again.

## [3.1.2] — 2026-10-21

### Changed

- First public release, on GitHub. The code is the same as in 3.1.1.
- Tested with WordPress 7.1, WooCommerce 11.2, Elementor 4.3 and Donation Platform for WooCommerce 1.5 on PHP 7.4 through 8.5.

## [3.1.1] — 2026-09-14

### Fixed

- Fixed the donation form waiting behind its loading spinner until the visitor moved the mouse. "Delay JavaScript execution" features held back the donation platform's own form script; on phones, where there is no mouse movement, the spinner stayed until the first tap or scroll. The plugin now excludes that script from delaying in WP Rocket, LiteSpeed Cache, Perfmatters and Autoptimize, and can mark it for Cloudflare Rocket Loader, WP Meteor, NitroPack and SG Optimizer.
- jQuery is always excluded together with the form script. The donation platform registers its form script without declaring jQuery as a dependency, so excluding the script on its own would run it before jQuery and break the form completely. The missing dependency is now declared as well.

### Added

- Added the "Donation form script" setting: *Only where the form is* (default) applies the exclusions only on pages that render a donation form, *Also mark the tags* adds opt-out attributes for edge optimizers that never run PHP, *Off* leaves the exclusions to you.
- Added a "Form script" diagnostics row that warns when an optimizer is detected that only the attribute mode can reach.
- The live-update script is now always excluded from delaying, so cached figures are corrected before the visitor interacts with the page.

### Changed

- If you excluded the donation platform's script or jQuery by hand in your optimizer, you can remove those entries. A manual jQuery exclusion applies to the whole site.

## [3.1.0] — 2026-09-11

### Added

- Added live figures on cached pages. A page cache stores the amount raised at the moment the page was cached, and a donation never updates a post, so cached pages kept showing an old total for hours. A small script now fetches current figures from a read-only REST endpoint (`GET /wp-json/wcdp-el/v1/campaigns`) and updates them in place. Without JavaScript the server-rendered figure stays, so nothing breaks and the layout does not jump.
- Added page cache purging when a donation is made, with adapters for WP Rocket, LiteSpeed Cache, W3 Total Cache, WP Super Cache, Cache Enabler, SG Optimizer, Nginx Helper, Hummingbird, Breeze, WP Engine and Kinsta, plus the generic `clean_post_cache()` signal used by the Cloudflare plugin and most host caches. Only the pages that actually show the campaign are purged.
- Added freshness presets in the settings (Active campaign, Balanced — the default, Maximum speed, Custom) that control the live updates, the purge throttle and how long donation data is cached.
- Added a per-widget "Live updates" switch (inherit / always / never) for Donation Progress and Donation Counter.
- Added optional live updates for dynamic tags, off by default.
- Added a "Purge page caches" button and diagnostics rows for the active preset, the last purge and the detected cache plugins.
- Added the `wcdp_el_freshness_config`, `wcdp_el_cache_adapters` and `wcdp_el_api_cache_ttl` filters and the `wcdp_el_cache_purged` action.

### Fixed

- Fixed three "Undefined array key" PHP warnings.

### Security

- The REST endpoint returns only figures that are already printed on the page that calls it. It writes nothing, exposes no personal data, caches responses for 15 seconds on the server and sends `Vary: Cookie` so a shared cache never serves one visitor's currency to another.

## [3.0.0] — 2026-09-10

### Removed

- Removed the legacy markup mode. Donation Progress and Donation Counter now always render the plugin's own markup; widgets that were still set to Legacy take their appearance from the Style tab.

### Fixed

- Fixed alignment and colour controls overflowing the Elementor panel at its minimum width.

### Changed

- Redesigned the settings screen: widget manager, diagnostics with status pills, cache reset. Still no JavaScript in the admin.

## [2.1.1] — 2026-09-09

### Fixed

- "Follow WooCommerce setting" now reads and enforces the store's currency position instead of deferring to whatever filters the format.
- Fixed Hide Symbol, Symbol Color and Symbol Size having no effect on amounts printed without markup.

### Added

- Added an "Automatic" currency position for sites that want a currency switcher to decide.

## [2.1.0] — 2026-09-09

### Added

- Added a standalone Goal element to the progress builder.
- Added separate alignment for the rows above and below the bar, with the six alignment values of an Elementor container.
- Added a currency symbol position control.

## [2.0.1] — 2026-09-09

### Fixed

- WooCommerce no longer lists the plugin as incompatible on sites with High-Performance Order Storage. The plugin now declares compatibility with HPOS and the product block editor, and incompatibility with the block checkout, which the donation platform does not support.

## [2.0.0] — 2026-09-08

### Changed

- Complete rewrite: native markup, a full Style tab on every widget, dynamic tags for campaign figures, per-instance styling and a settings screen.

## [1.0.2] — 2026-08-18

### Added

- Added variable products and variable subscriptions to the campaign picker.
- A variation ID passed to a widget now resolves to its parent campaign.
- Variations without their own image fall back to the parent product image.

## [1.0.0] — 2026-08-05

### Added

- Initial version: Elementor widgets for the donation form, progress bar, leaderboard, donation counter and campaign title, price and image, plus a Product ID dynamic tag.

[3.2.0]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.2.0
[3.1.10]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.10
[3.1.8]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.8
[3.1.7]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.7
[3.1.6]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.6
[3.1.5]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.5
[3.1.2]: https://github.com/ridni-foundation/styleraise/releases/tag/v3.1.2
