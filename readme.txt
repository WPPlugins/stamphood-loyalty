=== StampHood Loyalty for WooCommerce ===
Contributors: stamphood
Tags: loyalty, stamp card, rewards, points, apple wallet
Requires at least: 6.2
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

One digital loyalty card – stamps or points – for your physical shop and your WooCommerce store, saved in Apple Wallet and Google Wallet.

== Description ==

StampHood gives small shops, cafés and salons a digital loyalty card that works **both in the physical shop and in the online store**. Customers keep one card in Apple Wallet or Google Wallet – no app to download.

* **Stamps** – for example "every 10th coffee free".
* **Points** – customers get part of every purchase back as a discount next time.
* **Online and in store** – orders in your WooCommerce store earn points automatically, and the same card is scanned at the till.
* **Wallet notifications** – send offers that appear on the lock screen of customers who saved your card.
* **Birthday gifts and "we miss you" offers** – sent automatically.
* Available in English, Arabic and Swedish.

This plugin connects your store to your StampHood account, tells customers at checkout that they collect points, and adds a "My loyalty card" page to the customer's account.

= How it works =

1. Create a StampHood account at stamphood.com and choose your reward.
2. In your StampHood dashboard, open Settings → Online store, choose WooCommerce and enter your store address. WooCommerce asks you to approve the connection.
3. When an order is completed, StampHood adds the points or stamps to the customer's card.

== External services ==

This plugin is a connector for **StampHood**, a loyalty service operated by Swetual AB (Sweden). A StampHood account is required.

* **When you connect your store** from your StampHood dashboard (Settings → Online store), WooCommerce's own approval screen (wc-auth) asks you to grant StampHood API access to your store. If you approve, StampHood receives WooCommerce REST API keys for your store and creates a webhook for updated orders.
* **What is sent and when:** after you have connected, WooCommerce sends order updates (order number, status, total, customer name and email address) to StampHood so points or stamps can be added to the right customer. Nothing is sent before you connect, and the plugin itself makes no requests to external servers.
* **"My loyalty card" link:** customers who click it open their card on stamphood.com.

Terms of service: https://stamphood.com/stamphood/terms/
Privacy policy: https://stamphood.com/stamphood/privacy/

You can disconnect at any time in your StampHood dashboard or by deleting the StampHood key and webhook under WooCommerce → Settings → Advanced.

== Installation ==

1. Install and activate the plugin (WooCommerce must be active).
2. Go to WooCommerce → StampHood.
3. Create your StampHood account, connect your store from the StampHood dashboard and approve the connection.
4. Enter your Shop ID and save.

== Frequently Asked Questions ==

= Do my customers need to download an app? =

No. The card is saved in Apple Wallet or Google Wallet, or opened in the browser.

= Does it work with the block checkout? =

Yes. The checkout information is shown in both the classic and the block checkout. The plugin is compatible with High-Performance Order Storage (HPOS).

= Does it cost anything? =

The plugin is free. StampHood is a subscription service; see stamphood.com for plans.

= Can customers opt out? =

Yes, via the link in the emails they receive, and you can turn off the checkout information in the settings.

== Screenshots ==

1. Settings page under WooCommerce → StampHood.
2. Loyalty information in the checkout.
3. "My loyalty card" in the customer's account.

== Changelog ==

= 1.0.0 =
* First release: connect your store, checkout information, "My loyalty card" account page.
