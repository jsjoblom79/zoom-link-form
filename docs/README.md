# Zoom Link Form Plugin Documentation

## Overview
The Zoom Link Form plugin allows WordPress users to create a form that collects an email address, verifies it with a captcha, and generates a secure Zoom link with a time-based token. The plugin stores submission data (email, IP address, device, token, and timestamp), supports token validation with a customizable validity period, limits submissions per email and IP, uses random redirect keys for enhanced security, provides secure CSV export with admin authentication, logs security events for monitoring, validates reCAPTCHA keys, enforces strict Zoom URL validation, and allows deleting stored data.

## Installation
1. Download the plugin zip file.
2. In your WordPress admin panel, navigate to **Plugins > Add New > Upload Plugin**.
3. Upload the zip file and click **Install Now**.
4. Activate the plugin from the **Plugins** menu.
5. Configure the plugin settings under **Settings > Zoom Link Form**.

## Configuration
1. **Zoom Link**: Enter a valid Zoom meeting URL (e.g., `https://us02web.zoom.us/j/12345678901`). Invalid URLs will be rejected.
2. **Captcha Type**: Select the captcha type (currently supports Google reCAPTCHA).
3. **reCAPTCHA Keys**: Obtain a site key and secret key from [Google reCAPTCHA](https://www.google.com/recaptcha) and enter them in the settings. Both keys are required for the form to render.
4. **Token Validity (Minutes)**: Set the duration (in minutes) for which the Zoom link is valid (default: 60 minutes).
5. **Max Submissions per Email**: Set the maximum number of submissions allowed per email within the validity period (default: 1).
6. **Max Submissions per IP**: Set the maximum number of submissions allowed per IP address within the validity period (default: 5).
7. **Custom CSS**: Enable custom CSS and add your styles to override the default form appearance.

## Usage
1. Add the shortcode `[zlf_form]` to any page or post to display the form.
2. Optionally, customize the form's appearance by adding a custom class: `[zlf_form class="your-custom-class"]`.
3. Users submit their email and complete the captcha to receive a Zoom link (e.g., `yourdomain.com/zlf-redirect/abcd1234...`).
4. Clicking the link redirects to the Zoom meeting if the token is valid; otherwise, an error is displayed.
5. Users are limited to the configured number of submissions per email and IP within the validity period.

## Data Management
- **Storage**: Each form submission stores the email, IP address, device (user agent), token, timestamp, and a random redirect key in the `wp_zlf_submissions` table.
- **Token Validation**: Links are valid for the duration set in "Token Validity (Minutes)". Expired or invalid links display an error.
- **Submission Limits**: Users are restricted to the number of submissions set in "Max Submissions per Email" and "Max Submissions per IP" within the validity period.
- **Export**: In **Settings > Zoom Link Form**, click "Export Submissions as CSV" to download a CSV file containing all submission data. Exports are stored securely and require admin authentication to download.
- **Delete**: Click "Delete All Submission Data" to clear the submissions table (requires confirmation).
- **Security Logs**: View recent security events (e.g., submission limit violations, invalid redirects) in the "Security Logs" section of the settings page.

## Styling
- The plugin includes default styles in `assets/css/zlf-styles.css`.
- Enable custom CSS in the settings to add your own styles, which will be applied site-wide.
- Alternatively, use the shortcode's `class` attribute to apply page-specific styles.

## Troubleshooting
- **Form not displaying**: Ensure the shortcode is correctly placed, the plugin is activated, and reCAPTCHA keys are configured.
- **Captcha errors**: Verify that the reCAPTCHA keys are correct and the site is accessible to Google's servers.
- **Zoom link errors**: Ensure a valid Zoom URL is entered in the settings (e.g., `https://us02web.zoom.us/j/12345678901`). Invalid URLs will trigger an error in the settings.
- **Expired link**: Check the "Token Validity (Minutes)" setting and ensure the link is accessed within the validity period.
- **Submission limit errors**: Verify the "Max Submissions per Email" and "Max Submissions per IP" settings and wait until the validity period expires to submit again.
- **Redirect errors**: Ensure permalinks are flushed (Settings > Permalinks > Save Changes) and the redirect key is valid.
- **Export/Delete issues**: Ensure you have admin permissions and check the PHP error log for issues. Verify you are logged in as an admin when downloading CSV exports.
- **Log issues**: Check the `wp_zlf_logs` table for entries and ensure the database user has write permissions.

## Support
For issues or feature requests, contact the plugin developer through the WordPress plugin repository or the xAI support page.