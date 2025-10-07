<?php
if (!defined('ABSPATH')) {
    exit;
}

class ZLF_Form {
    public function __construct() {
        add_action('wp_ajax_zlf_submit_form', [$this, 'handle_form_submission']);
        add_action('wp_ajax_nopriv_zlf_submit_form', [$this, 'handle_form_submission']);
    }
    
    public function handle_form_submission() {
        check_ajax_referer('zlf_nonce', 'nonce');
        
        // Sanitize input
        $email = sanitize_email($_POST['email']);
        $captcha_response = sanitize_text_field($_POST['captcha_response']);
        
        // Validate input
        if (!is_email($email)) {
            wp_send_json_error(['message' => 'Invalid email address']);
        }
        
        // Verify captcha
        $captcha_type = get_option('zlf_captcha_type', 'recaptcha');
        if (!$this->verify_captcha($captcha_response, $captcha_type)) {
            wp_send_json_error(['message' => 'Captcha verification failed']);
        }
        
        // Check submission limit for email and IP
        $max_submissions = get_option('zlf_max_submissions', 1); // Default to 1
        $ip_max_submissions = get_option('zlf_ip_max_submissions', 5); // Default to 5
        $validity_minutes = get_option('zlf_token_validity', 60); // Default 60 minutes
        $limit_check = $this->check_submission_limit($email, $max_submissions, $ip_max_submissions, $validity_minutes);
        if ($limit_check !== true) {
            global $wpdb;
            $wpdb->insert(
                $wpdb->prefix . 'zlf_logs',
                [
                    'event' => $limit_check === 'email_limit' ? 'submission_limit_exceeded' : 'ip_limit_exceeded',
                    'email' => $email,
                    'ip_address' => $this->get_client_ip(),
                    'created_at' => current_time('mysql')
                ],
                ['%s', '%s', '%s', '%s']
            );
            wp_send_json_error(['message' => $limit_check === 'email_limit' ? 'Too many submissions from this email. Please wait and try again.' : 'Too many submissions from this IP. Please wait and try again.']);
        }
        
        // Get client data
        $ip_address = $this->get_client_ip();
        $device = $this->get_client_device();
        $token = $this->generate_token();
        
        // Save submission data and get ID
        $submission_id = $this->save_submission($email, $ip_address, $device, $token);
        
        // Get redirect_key for the submission
        global $wpdb;
        $table_name = $wpdb->prefix . 'zlf_submissions';
        $redirect_key = $wpdb->get_var($wpdb->prepare("SELECT redirect_key FROM $table_name WHERE id = %d", $submission_id));
        
        // Get Zoom link from settings
        $zoom_base_url = get_option('zlf_zoom_link', '');
        if (empty($zoom_base_url)) {
            wp_send_json_error(['message' => 'Zoom link not configured']);
        }
        
        // Generate redirect URL with redirect_key
        $redirect_url = home_url("/zlf-redirect/$redirect_key");
        
        wp_send_json_success([
            'zoom_link' => esc_url($redirect_url),
            'message' => 'Zoom link generated successfully'
        ]);
    }
    
    private function check_submission_limit($email, $max_submissions, $ip_max_submissions, $validity_minutes) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'zlf_submissions';
        $ip_address = $this->get_client_ip();
        
        // Check email-based limit
        $email_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE email = %s AND created_at >= %s",
            $email,
            date('Y-m-d H:i:s', current_time('timestamp') - ($validity_minutes * 60))
        ));
        if ($email_count >= $max_submissions) {
            return 'email_limit';
        }
        
        // Check IP-based limit
        $ip_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE ip_address = %s AND created_at >= %s",
            $ip_address,
            date('Y-m-d H:i:s', current_time('timestamp') - ($validity_minutes * 60))
        ));
        if ($ip_count >= $ip_max_submissions) {
            return 'ip_limit';
        }
        
        return true;
    }
    
    private function verify_captcha($response, $type) {
        if ($type === 'recaptcha') {
            $secret_key = get_option('zlf_recaptcha_secret_key', '');
            $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
            
            $response = wp_remote_post($verify_url, [
                'body' => [
                    'secret' => $secret_key,
                    'response' => $response,
                    'remoteip' => $_SERVER['REMOTE_ADDR']
                ]
            ]);
            
            if (is_wp_error($response)) {
                return false;
            }
            
            $result = json_decode(wp_remote_retrieve_body($response));
            return isset($result->success) && $result->success;
        }
        
        return false;
    }
    
    private function generate_token() {
        $time = time();
        $secret = wp_generate_password(32, false);
        return hash_hmac('sha256', $time, $secret);
    }
    
    private function get_client_ip() {
        $ip = $_SERVER['REMOTE_ADDR'];
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        return sanitize_text_field($ip);
    }
    
    private function get_client_device() {
        $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'Unknown';
        return sanitize_text_field($user_agent);
    }
    
    private function save_submission($email, $ip_address, $device, $token) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'zlf_submissions';
        
        $redirect_key = wp_generate_password(32, false);
        $wpdb->insert(
            $table_name,
            [
                'email' => $email,
                'ip_address' => $ip_address,
                'device' => $device,
                'token' => $token,
                'created_at' => current_time('mysql'),
                'redirect_key' => $redirect_key
            ],
            ['%s', '%s', '%s', '%s', '%s', '%s']
        );
        
        return $wpdb->insert_id;
    }
}
?>