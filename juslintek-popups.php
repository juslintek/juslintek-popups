<?php
/**
 * Plugin Name: Juslintek Popups
 * Plugin URI: https://github.com/juslintek/juslintek-popups
 * Description: Conversion popups and slide-ins with exit-intent, timed, scroll, and click triggers, page targeting, cookie frequency caps, and an accessible modal.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-popups
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_POPUPS_VERSION', '1.0.0');
define('JUSLINTEK_POPUPS_FILE', __FILE__);
define('JUSLINTEK_POPUPS_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_POPUPS_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('init', [\Juslintek\Popups\PopupPostType::class, 'register']);
add_action('add_meta_boxes', [\Juslintek\Popups\MetaBox::class, 'register']);
add_action('save_post_' . \Juslintek\Popups\PopupPostType::POST_TYPE, [\Juslintek\Popups\MetaBox::class, 'save'], 10, 2);

add_action('wp_enqueue_scripts', [\Juslintek\Popups\Renderer::class, 'enqueue']);
add_action('wp_footer', [\Juslintek\Popups\Renderer::class, 'render']);

add_action('admin_menu', [\Juslintek\Popups\Settings::class, 'register_menu']);
add_action('admin_init', [\Juslintek\Popups\Settings::class, 'register_settings']);

add_action('plugins_loaded', function () {
    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-popups', \Juslintek\Popups\CLI\PopupCommand::class);
    }
});
