<?php
/**
 * Plugin Name: Spaces WordPress
 * Plugin URI: https://github.com/spacesglobal/spaces-wordpress
 * Description: Integrates Spaces social network features into WordPress, including login and sharing functionality.
 * Version: 1.0.0
 * Author: Spaces
 * Author URI: https://spacesone.com/?utm_source=wordpress&utm_medium=spaces_wordpress&utm_campaign=author
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: spaces-wordpress
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define plugin constants
 */
define('SPACES_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SPACES_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SPACES_API_URL', 'https://spacesone.com');
define('SPACES_VERSION', '1.0.0');

/**
 * Composer Autoloader
 */
if (file_exists(SPACES_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once SPACES_PLUGIN_DIR . 'vendor/autoload.php';
}

/**
 * Bootstrap the GitHub updater on init
 */
add_action('init', function () {
    if (class_exists('SilverAssist\\WpGithubUpdater\\Updater')) {
        require_once SPACES_PLUGIN_DIR . 'includes/class-updater.php';
        new SpacesWordPress\Updater(__FILE__);
    }
});

