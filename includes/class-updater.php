<?php
/**
 * GitHub Updater for Spaces WordPress
 *
 * Wraps the SilverAssist WP GitHub Updater library and configures it
 * for the spacesglobal/spaces-wordpress repository.
 *
 * @package SpacesWordPress
 */

namespace SpacesWordPress;

use SilverAssist\WpGithubUpdater\Updater as GithubUpdater;
use SilverAssist\WpGithubUpdater\UpdaterConfig;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class Updater
 *
 * Initialises automatic plugin updates from GitHub releases.
 */
class Updater {

    /**
     * @var GithubUpdater
     */
    private GithubUpdater $updater;

    /**
     * Updater constructor.
     *
     * @param string $plugin_file Absolute path to the main plugin file (__FILE__).
     */
    public function __construct(string $plugin_file) {
        $config = new UpdaterConfig(
            $plugin_file,
            'spacesglobal/spaces-wordpress',
            [
                'plugin_name'        => 'Spaces WordPress',
                'plugin_description' => 'Integrates Spaces social network features into WordPress, including login and sharing functionality.',
                'plugin_author'      => 'Spaces',
                'plugin_homepage'    => 'https://github.com/spacesglobal/spaces-wordpress',
                'requires_wordpress' => '6.0',
                'requires_php'       => '7.4',
                // GitHub release asset must be named: spaces-wordpress-{version}.zip
                // e.g. spaces-wordpress-1.0.1.zip
                'asset_pattern'      => 'spaces-wordpress-{version}.zip',
                'cache_duration'     => 12 * 3600,
                'ajax_action'        => 'spaces_wordpress_check_version',
                'ajax_nonce'         => 'spaces_wordpress_version_nonce',
                'text_domain'        => 'spaces-wordpress',
            ]
        );

        $this->updater = new GithubUpdater($config);
    }
}
