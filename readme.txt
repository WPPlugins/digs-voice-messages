=== DIGS Voice Messages ===
Contributors: morpheous7
Tags: voice message, voicemail, voice recorder, transcription, contact
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let visitors leave you a voice message from any page. Each message arrives with a written transcript.

== Description ==

Adds a record button to your site. Visitors press it, speak, and send. You get the recording with a written transcript by email, and can play, read and reply from your DIGS dashboard.

There is a free plan. Paid plans and the full feature list are at [digsapps.com/voice-messages](https://digsapps.com/voice-messages).

= How to use it =

1. Sign in at [digsapps.com](https://digsapps.com/account) with your email and add this website.
2. Copy the site ID and paste it under Settings > DIGS Voice Messages.
3. Put the shortcode `[digs_voice_messages]` on a page or post; or turn on the floating button to show it on every page.

== External services ==

This plugin connects to DIGS, a service run by DIGS LLC, which provides the voice recorder, transcription and message inbox.

* On pages that show the recorder, visitors' browsers load the DIGS script from `https://voice-messages.ike-kennedy-474.workers.dev` and send it the page's address.
* When a visitor sends a message, DIGS receives the recording, the name and contact details the visitor chooses to give, and the address of the page they were on.
* Nothing is sent from pages without the recorder, and nothing is sent until you add your site ID.

Terms of Use: https://digsapps.com/terms/websites
Privacy Policy: https://digsapps.com/privacy

== Frequently Asked Questions ==

= Do I need a DIGS account? =

Yes, a free one. It is where you listen to and read your messages.

= How long can a message be? =

2 minutes on the free plan, 10 minutes on Pro and 15 minutes on Business.

= Does it work without WordPress? =

Yes. DIGS works on any website, and on Wix through the Wix App Market.

== Changelog ==

= 1.0.1 =
* Notes for translators.

= 1.0.0 =
* First release.
