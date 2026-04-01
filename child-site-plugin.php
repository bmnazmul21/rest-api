<?php
/**
 * Plugin Name: Child Message Sync
 */

class Child_Message_Sync {

    public function __construct() {
        add_shortcode('parent_msg', [$this, 'show_parent_message']);
    }

    public function show_parent_message() {

        // 👉 Parent site API URL change করো
        $url = 'http://wp.local/wp-json/myplugin/v1/message';

        $response = wp_remote_get($url);

        if ( is_wp_error($response) ) {
            return 'Message load failed';
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        return '<div class="msg">' . esc_html($data['message'] ?? 'No message') . '</div>';
    }
}

new Child_Message_Sync();