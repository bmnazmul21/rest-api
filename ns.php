<?php
/**
 * Plugin Name: Parent Message Manager
 */

class Parent_Message_Manager {

    public function __construct() {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'settings']);
        add_action('rest_api_init', [$this, 'api']);
    }

    public function menu() {
        add_menu_page(
            'Message Control',
            'Message Control',
            'manage_options',
            'msg-control',
            [$this, 'page']
        );
    }

    public function settings() {
        register_setting('msg_group', 'custom_message');
    }

    public function page() {
        ?>
        <div class="wrap">
            <h2>Update Message</h2>
            <form method="post" action="options.php">
                <?php settings_fields('msg_group'); ?>
                <input type="text" name="custom_message"
                value="<?php echo esc_attr(get_option('custom_message')); ?>"
                style="width:300px;">
                <button type="submit">Save</button>
            </form>
        </div>
        <?php
    }

    public function api() {
        register_rest_route('myplugin/v1', '/message', [
            'methods' => 'GET',
            'callback' => [$this, 'get_message'],
            'permission_callback' => '__return_true'
        ]);
    }

    public function get_message() {
        return [
            'message' => get_option('custom_message', 'Default Message')
        ];
    }
}

new Parent_Message_Manager();