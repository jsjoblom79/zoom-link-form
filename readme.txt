=== Zoom Link Form ===
Contributors: xAI, Justin Sjoblom
Tags: zoom, form, captcha, secure link
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.7.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A WordPress plugin to generate secure Zoom links via form submission with captcha verification.

== Description ==
This plugin allows users to submit an email address through a form with captcha verification to receive a secure, time-based Zoom link. The plugin stores submission data (email, IP, device, token) with a customizable token validity period, limits submissions per email and IP, uses random redirect keys for enhanced security, provides secure CSV export with admin authentication, logs security events for monitoring, validates reCAPTCHA keys, enforces strict Zoom URL validation, and allows deleting stored data.

== Installation ==
1. Upload the plugin files to the `/wp-content/plugins/zoom-link-form` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Configure the plugin settings under Settings > Zoom Link Form.
4. Use the [zlf_form] shortcode to display the form on any page or post.

== Changelog ==
= 1.7.0 =
* Added IP-based rate limiting with a new "Max Submissions per IP" setting (default: 5) to prevent abuse.
* Added reCAPTCHA key validation to prevent form rendering if keys are missing.
* Added strict Zoom URL validation to ensure only valid Zoom meeting URLs are accepted.
* Updated security logs to include IP limit violations.
* Updated documentation to reflect new features.

= 1.6.0 =
* Added security logging for failed submission attempts and invalid/expired redirects using a new `wp_zlf_logs` table.
* Added "Security Logs" section in settings to display recent logs.
* Updated documentation to include logging feature.

= 1.5.0 =
* Secured CSV exports by storing files in a non-public directory (wp-content/zlf-exports/) and serving them via a PHP script with admin authentication.
* Added .htaccess to block direct access to export files.
* Updated documentation to reflect secure CSV export.

= 1.4.0 =
* Replaced sequential submission IDs with random redirect keys in redirect URLs to prevent guessing (security enhancement).
* Updated database schema to include redirect_key column (already applied by user).
* Updated documentation to reflect random redirect keys.

= 1.3.0 =
* Added security feature to limit submissions per email within the token validity period.
* Added "Max Submissions per Email" setting (default: 1).
* Updated documentation to include submission limit feature.

= 1.2.0 =
* Added token validation with customizable validity period (in minutes) via settings.
* Fixed "unable to find site" issue by using a redirect endpoint instead of appending token to Zoom URL.
* Updated documentation for token validation and link handling.

= 1.1.0 =
* Added database table to store email, IP address, device, and token.
* Added CSV export functionality for submission data.
* Added option to delete all submission data.
* Updated documentation to include new features.

= 1.0.0 =
* Initial release