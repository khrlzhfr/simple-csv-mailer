=== khrlzhfr Simple CSV Mailer ===
Contributors: khrlzhfr
Tags: email, bulk email, csv, mail merge, wp_mail
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.5.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Send personalised emails to a CSV list using wp_mail(), with merge tags, attachments and a sending rate, from Tools → Mailer.

== Description ==

khrlzhfr Simple CSV Mailer sends one email per row of a CSV file through WordPress's own `wp_mail()`, so it uses whatever mail service your site already has (for example an SMTP or Amazon SES plugin).

* **CSV from a file or a URL** – upload a CSV, or import it from a web address such as a Google Sheet or a file in Google Drive or Dropbox.
* **Merge tags** – every CSV column becomes a tag such as `%first_name%` that you can use in the subject, body and attachment URLs.
* **Attachments** – one URL per line. Media Library files are read from disk; others are downloaded once and cached. A column can hold a different file for each person.
* **Background and scheduled sending** – choose how many emails to send every so many seconds, now or at a date and time. Sending runs in the background, so you can close the page.
* **Test first** – send a test to yourself using the first recipient's data.
* **Pause and resume** – each row gets an `email_status` (Sent, Skipped, Invalid or Failed) with a timestamp, so a paused list continues where it stopped.
* **Retry failed** – make a new list from the rows that failed.
* **Records** – when a list is done it is renamed `completed_…` and a copy of the email is saved next to it. Both can be downloaded.

Editors and administrators can use it.

= Use with care =

Only send to people who have asked to hear from you. Never send to purchased or scraped lists. Every email goes out from your site's mail service and under its reputation.

= Where files are kept =

Lists and records are stored in `wp-content/uploads/khrlzhfr-simple-csv-mailer/` (each site's own uploads folder on multisite). Every file name has a long random part so it can't be guessed, and an `.htaccess` file also blocks direct downloads on Apache. On Nginx you can add:

`location ^~ /wp-content/uploads/khrlzhfr-simple-csv-mailer/ { deny all; }`

File names also include a random string. Delete lists when you no longer need them.

== External services ==

This plugin only connects to other sites in two cases, and only when you ask it to:

* **Import from URL:** it downloads the CSV from the address you enter, for example a Google Sheet (`docs.google.com`), a file in Google Drive (`drive.google.com`) or Dropbox (`dropbox.com`). Only the request for that file is sent.
* **Attachments:** when you list an attachment URL that is not a Media Library file, it downloads that file once (cached for a day) to attach it to the emails.

Nothing else is sent anywhere by the plugin itself. Google's [Terms of Service](https://policies.google.com/terms) and [Privacy Policy](https://policies.google.com/privacy), or Dropbox's [Terms](https://www.dropbox.com/terms) and [Privacy Policy](https://www.dropbox.com/privacy), apply to files fetched from them. Emails are sent with `wp_mail()` through whatever mail service your site uses.

== Installation ==

1. Install and activate the plugin.
2. Go to **Tools → Mailer** and select **Upload CSV**. The CSV needs a header row and an `email` column.
3. Fill in the From address, subject and body, send a test, then select **Send**.

== Frequently Asked Questions ==

= What does the CSV need? =

A header row and a column called `email` (or a column with "email" in its name). Every other column becomes a merge tag.

= Can one row go to several people? =

Yes. Put several addresses in the email cell, separated by commas, semicolons, spaces or line breaks. They all receive the same email together, as for Cc. `Jane Doe <jane@example.com>` also works. If any address in a cell is invalid, that row is marked Invalid and isn't sent, so nobody is left out by mistake. Reply-To, Cc and Bcc accept the same separators.

= Can I use a Google Sheet as the list? =

Yes. Share the sheet so anyone with the link can view it, open **Upload CSV**, paste the link under "Or import it from a web address" and select Import. The tab in the link is used. Each import adds a new list, so a list already being sent is never changed underneath you.

= Why are some emails not delivered? =

The plugin hands each email to `wp_mail()`. Delivery depends on your site's mail setup. The From address must be one your mail service allows, and some SMTP plugins replace it with their own.

= Can I close the tab while sending? =

Yes. Sending runs in the background with WP-Cron, so you can close the page. Progress is shown under Queue on Tools → Mailer, with Pause, Resume and Cancel. You can also choose a date and time to send.

= When does background sending run? =

WP-Cron runs when someone visits the site, so on a quiet site a scheduled send can start late. For reliable timing, have a server cron job or an uptime monitor request `https://your-site/wp-cron.php` every few minutes. See [Hooking WP-Cron Into the System Task Scheduler](https://developer.wordpress.org/plugins/cron/hooking-wp-cron-into-the-system-task-scheduler/). Once a send has started, it carries on by itself at your chosen rate.

= I used an earlier version. Where are my lists? =

Versions before 1.5.0 kept files in `wp-content/uploads/mailer/`. They are moved to `wp-content/uploads/khrlzhfr-simple-csv-mailer/`, with your drafts and queued sends, the first time an administrator screen loads after updating.

== Changelog ==

= 1.5.1 =
* Marked as tested with WordPress 7.2. No other changes.

= 1.5.0 =
* Import a list from a URL, including Google Sheets, Google Drive and Dropbox sharing links. The address is remembered for the next import.
* Files now live in `uploads/khrlzhfr-simple-csv-mailer/` and every file name has a long random part. Existing lists, drafts and queued sends are moved across automatically.
* Attachments from this site are read from disk only when they are in the Media Library; other site addresses are downloaded like any other URL.
* An email cell can hold several addresses, separated by commas, semicolons, spaces or line breaks. Reply-To, Cc and Bcc accept the same separators.

= 1.4.0 =
* Renamed to khrlzhfr Simple CSV Mailer. The folder and text domain are now `khrlzhfr-simple-csv-mailer`. To switch a site, install this version, then delete the old copy: settings and data are kept.
* If two copies are installed, only one runs and the Plugins screen says which. Deleting a copy no longer removes data another installed copy still uses.
* Downloaded CSVs are safe to open in a spreadsheet: values that would run as a formula get a leading apostrophe in the download. The stored list and the emails are unchanged.

= 1.3.0 =
* Sending runs in the background with WP-Cron, so the page no longer has to stay open.
* Schedule a send for a date and time.
* New Queue table with Pause, Resume and Cancel.
* The person who started a send sees the result the next time they open Mailer.

= 1.2.0 =
* First public release as Simple CSV Mailer.
* Files are now kept in the uploads folder; existing lists move there automatically.
* All text can be translated.

== Upgrade Notice ==

= 1.5.1 =
Marked as tested with WordPress 7.2.

= 1.5.0 =
Lists can be imported from a URL and a row can go to several addresses. Files and settings move to new names automatically the first time an administrator screen loads.

= 1.4.0 =
New name and folder. Install this version first, then delete the old copy; your settings and data are kept.

= 1.3.0 =
Background and scheduled sending. Lists paused in 1.2.0 appear under Queue; select Resume to finish them.

= 1.2.0 =
Lists move from wp-content/mailer to wp-content/uploads/mailer automatically.
