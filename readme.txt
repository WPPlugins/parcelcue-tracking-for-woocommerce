=== ParcelCue Tracking for WooCommerce ===
Contributors: storeopswp
Tags: woocommerce, paypal, tracking, shipment tracking, orders
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add shipment tracking to WooCommerce orders, mark orders as Completed, include tracking in emails, and sync tracking to PayPal.

== Description ==

ParcelCue Tracking for WooCommerce is a lightweight shipment tracking workflow for small WooCommerce stores.

It helps store owners add tracking number, carrier, and shipped date to WooCommerce orders, automatically complete paid Processing orders, include tracking details in the WooCommerce completed-order email, and sync shipment tracking to PayPal when the order was paid through PayPal.

Core features:

* Simple shipment tracking box on the WooCommerce order page
* Tracking number, carrier, optional custom carrier name, and shipped date
* Automatically mark paid Processing orders as Completed after saving tracking
* Tracking details in WooCommerce completed-order emails, including clickable official tracking links for recognized carriers
* Automatic PayPal tracking sync for PayPal-paid orders
* PayPal tracking correction when tracking number or carrier changes
* One clear save button: PayPal orders sync automatically, non-PayPal orders save locally
* Works for non-PayPal orders too; PayPal sync is skipped when not needed
* Live PayPal REST API setup with optional Sandbox/Test mode
* PayPal connection test
* Human-readable sync status on each order
* Always-on recent plugin activity logs (latest 50 entries)

ParcelCue does not replace WooCommerce, PayPal, or your shipping carrier. It provides a simple tracking workflow inside WooCommerce.

== Installation ==

1. Upload the plugin ZIP through Plugins > Add New > Upload Plugin, or install it from the WordPress.org plugin directory when available.
2. Activate the plugin.
3. Go to WooCommerce > ParcelCue Tracking and select Open Orders.
4. Open an order and use the ParcelCue Shipment Tracking box to save tracking.
5. For optional PayPal tracking sync, expand PayPal sync on the ParcelCue Tracking settings page to enter your Live PayPal REST API credentials.
6. Use Sandbox/Test mode only if your PayPal checkout is also using PayPal Sandbox/Test mode.

== Frequently Asked Questions ==

= Does this plugin require PayPal? =

No. You can use ParcelCue to add tracking information to non-PayPal orders too. For non-PayPal orders, the plugin saves the tracking details and skips PayPal sync.

= Does this plugin send the WooCommerce completed order email? =

Saving tracking automatically completes paid Processing orders. WooCommerce handles its normal completed-order email according to its own email settings. ParcelCue includes carrier, tracking number, and shipped date. For recognized carriers, the tracking number links to the official tracking website (some carriers require entering the number manually). Unrecognized carriers are shown as plain text. Other order statuses are not automatically changed. ParcelCue uses one tracking record per order; saving tracking on an eligible order completes the entire order.

= Does this plugin track carrier delivery status? =

No. This Lite version saves shipment tracking details and syncs them to PayPal when possible. It does not monitor real-time carrier status or automatically change orders to Delivered.

= Do I need Sandbox/Test mode? =

Most live stores should use Live mode. Use Sandbox/Test mode only when your PayPal checkout is also running in PayPal Sandbox/Test mode.

= Where are PayPal API credentials stored? =

The Client ID and Client Secret are stored on your own WordPress site and used only to request PayPal API access for tracking sync.

== Third-Party Services ==

For recognized carriers, customer completed-order emails include a link to the carrier's official tracking website. These links are generated locally, and no requests to carrier websites are made by the plugin. If a recipient opens a link, their browser visits the carrier website; direct tracking links include the shipment tracking number. Carrier privacy policies apply when the recipient follows the link.

ParcelCue Tracking for WooCommerce can connect to PayPal's REST API when you test PayPal credentials or sync shipment tracking for a PayPal-paid order.

This plugin may send requests to PayPal only when:

* A store administrator clicks the PayPal connection test button.
* Shipment tracking is saved for an order that the plugin detects as PayPal-paid.
* A store administrator manually provides PayPal order, capture, or transaction details for sync.

Data sent to PayPal may include:

* PayPal REST API Client ID and Client Secret when requesting an access token
* PayPal order, capture, or transaction identifiers found on the WooCommerce order
* Tracking number
* Carrier
* Custom carrier name, if used
* Shipped date
* Order item names, SKUs, and quantities when included in the PayPal tracking request

PayPal API requests are sent to PayPal's live or sandbox API endpoints depending on the selected plugin mode.

PayPal REST API documentation: https://developer.paypal.com/api/rest/

PayPal Privacy Statement: https://www.paypal.com/us/legalhub/paypal/privacy-full

PayPal User Agreement: https://www.paypal.com/us/legalhub/paypal/useragreement-full

== Screenshots ==

1. Add or correct tracking on a PayPal-paid WooCommerce order and sync the latest tracking number and carrier to PayPal.
2. Configure PayPal Live credentials, test the connection, and access separate Sandbox/Test controls.
3. Configure PayPal synchronization and view the latest 50 plugin activity logs.
4. Include carrier, tracking number, and shipped date in the WooCommerce completed-order email.
5. Save tracking for COD and other non-PayPal orders without sending tracking information to PayPal.

== Changelog ==

= 1.1.13 =
* Add official carrier tracking hyperlinks to completed-order HTML emails and tracking URLs to plain-text emails for recognized carriers.
* Support known Other carrier names, including Yamato Japan, Sagawa Express, Japan Post and Swiship Japan. Unknown names remain plain text.
* Add a shared, local tracking URL resolver for optional ParcelCue add-ons. Carrier selection, tracking data, order completion and PayPal synchronization are unchanged.

= 1.1.12 =
* Move the Save Changes button inside the PayPal sync section. Settings saving and tracking behavior are unchanged.

= 1.1.11 =
* Simplify tracking settings: Other carrier is the default for new tracking, eligible paid Processing orders complete automatically, and completed-order emails include tracking. Previously saved preferences for these behaviors are no longer configurable; existing tracking data is preserved.
* Remove More options from the normal order interface; manual PayPal ID recovery appears when needed. Existing manual IDs remain available.
* Record the latest 50 plugin activity entries automatically, with a Clear Logs action. Historical log context and arbitrary API messages are removed from recent logs; historical order sync details are unchanged.
* Clarify successful tracking saves for non-PayPal orders.
* Preserve the existing Free/Pro hooks and tracking metadata contract.

= 1.1.10 =
* Explain the free trial in the optional Pro tab and link to trial signup in StoreOpsWP My Account.

= 1.1.9 =
* Move the order completion checkbox and manual PayPal fields into a single collapsed More options section.
* Show a short completion and email note when saving tracking would mark an eligible order as Completed. Existing defaults and save behavior are unchanged.

= 1.1.8 =
* Start with a quick guide and a direct link to WooCommerce orders.
* Group existing settings under PayPal sync, Tracking defaults, and Troubleshooting. Keep the active Sandbox warning visible.
* Simplify the order tracking box and the optional Pro tab without changing tracking, order status, email, or PayPal sync behavior.

= 1.1.7 =
* Keep existing Delivered orders visible in WooCommerce when ParcelCue Tracking Pro is deactivated. No order statuses are changed.

= 1.1.6 =
* Preserve orders already marked Delivered when saving tracking again, avoiding an unwanted change back to Completed and another WooCommerce Completed order email.

= 1.1.5 =
* Add five WordPress.org screenshot captions covering PayPal tracking sync, settings, completed-order emails, and non-PayPal order workflows.
* No functional code changes.

= 1.1.4 =
* Simplify the order-page workflow to one primary save button. PayPal-paid orders show Save Tracking & Sync to PayPal; non-PayPal orders show Save Tracking.
* Hide the old Save Tracking Only button from the normal UI. ParcelCue now keeps PayPal tracking in sync automatically when tracking number or carrier changes.
* Avoid unnecessary PayPal API calls when the last successful ParcelCue PayPal sync already matches the current tracking details.

= 1.1.3 =
* Added PayPal tracking correction support. When tracking details are changed after a previous PayPal sync, ParcelCue now tries to update the existing PayPal tracker before adding a new one.

= 1.1.2 =
* Rename the WooCommerce submenu and settings page heading to ParcelCue Tracking for clearer product identification.
* Rename the optional paid add-on preview to ParcelCue Tracking Pro.
* Keep all existing settings, hooks, option keys, meta keys, and free-plugin behavior unchanged.

= 1.1.1 =
* Rename the plugin to ParcelCue Tracking for WooCommerce.
* Update the package slug, text domain, folder name, main plugin file, class names, constants, hooks, option keys, meta keys, AJAX actions, and asset handles to the ParcelCue product identity.
* Keep StoreOpsWP as the plugin author identity while avoiding restricted terms in the plugin name and slug.

= 1.0.17 =
* Clarify PayPal API credential setup for Live and Sandbox use.
* Update the optional Pro preview wording.
* Add small extension hooks for optional Pro add-ons without changing the free workflow.

= 1.0.16 =
* Remove the Plugin URI header so it does not duplicate the Author URI during WordPress.org submission.

= 1.0.15 =
* Update Tested up to header for current WordPress.org submission requirements.
* Add a translators comment for the PayPal sync failure order note.
* Add the languages folder referenced by the plugin header.
* Clarify the safe admin tab parameter handling for Plugin Check.

= 1.0.14 =
* Add a clear third-party services disclosure for PayPal REST API usage in readme.txt.
* Soften the planned Pro roadmap wording in the settings page.
* Remove placeholder screenshot entries until screenshots are ready for WordPress.org assets.
* Update plugin version and stable tag for WordPress.org submission review.

= 1.0.13 =
* Add a small optional ParcelCue Pro preview tab to the settings page.
* Add admin tab hooks so optional add-ons can extend the same ParcelCue page.
* Clarify that the free version remains fully usable without upgrading.

= 1.0.12 =
* Initial public/Lite release.
* Add shipment tracking to WooCommerce orders.
* Optionally mark orders as Completed after saving tracking.
* Sync tracking to PayPal for PayPal-paid orders.
* Include tracking details in WooCommerce completed-order emails when ParcelCue tracking exists.
* Live PayPal setup with optional Sandbox/Test mode.
