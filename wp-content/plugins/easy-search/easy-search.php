<?php
/**
 * Easy Search Plugin.
 *
 * @package      Easy_Search
 * @copyright    Copyright (C) 2014-2023, Surror - dev@surror.com
 * @link         https://surror.com
 * @since        1.2.0
 *
 * @wordpress-plugin
 * Plugin Name:       Easy Search
 * Version:           1.2.3
 * Plugin URI:        https://surror.com/easy-search/
 * Description:       Zero configuration search box Gutenberg block. 🚀
 * Author:            Surror
 * Author URI:        https://surror.com/
 * License:           GPL v3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:       easy-search
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

/**
 * Easy_Search class.
*
* @class Main class of the plugin.
*/
final class Easy_Search {

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	public $version = '1.2.3';

	/**
	 * The single instance of the class.
	 *
	 * @var Easy_Search
	 */
	protected static $instance = null;

	/**
	 * Retrieve main Easy_Search instance.
	 *
	 * Ensure only one instance is loaded or can be loaded.
	 *
	 * @see easy_search()
	 * @return Easy_Search
	 */
	public static function get() {
		if ( is_null( self::$instance ) && ! ( self::$instance instanceof Easy_Search ) ) {
			self::$instance = new Easy_Search();
			self::$instance->setup();
		}

		return self::$instance;
	}

	/**
	 * Instantiate the plugin.
	 */
	private function setup() {
		// Define plugin constants.
		$this->define_constants();

		// Include required files.
		$this->includes();

		// Instantiate classes.
		$this->instantiate();

		// Loaded action.
		do_action( 'easy_search/loaded' );
	}

	/**
	 * Define the plugin constants.
	 */
	private function define_constants() {
		define( 'EASY_SEARCH_VERSION', $this->version );
		define( 'EASY_SEARCH_FILE', __FILE__ );
		define( 'EASY_SEARCH_BASE', plugin_basename( EASY_SEARCH_FILE ) );
		define( 'EASY_SEARCH_DIR', plugin_dir_path( EASY_SEARCH_FILE ) );
		define( 'EASY_SEARCH_URI', plugins_url( '/', EASY_SEARCH_FILE ) );
	}

	/**
	 * Include the required files.
	 */
	private function includes() {
		include dirname( __FILE__ ) . '/vendor/autoload.php';
	}

	/**
	 * Instantiate classes.
	 */
	private function instantiate() {
		new \Easy_Search\Block();
		new \Easy_Search\Surror\Dashboard();
	}

}

/**
 * Returns the main instance of FAL to prevent the need to use globals.
 *
 * @return easy_search
 */
function easy_search() {
	return Easy_Search::get();
}

// Start it.
easy_search();
