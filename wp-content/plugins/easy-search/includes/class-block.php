<?php
/**
 * Block
 *
 * Enqueue CSS/JS of all the blocks.
 *
 * @since   2.0.0
 * @package Easy_Search
 */

namespace Easy_Search;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Block {

	/**
	 * Construct
	 */
	public function __construct() {
		add_action( 'wp_footer', [ $this, 'wp_js_templates' ] );
		add_action( 'admin_footer', [ $this, 'admin_js_templates' ] );
		add_action( 'init', [ $this, 'block_assets' ] );
		add_shortcode( 'easy_search', [ $this, 'shortcode_markup' ] );
	}

	/**
	 * Admin JS templates.
	 */
	public function admin_js_templates() {
		$this->search_js_templates();
	}

	/**
	 * WP JS templates.
	 */
	public function wp_js_templates() {

		if ( ! is_singular() ) {
			return;
		}

		$post_content  = get_the_content( get_the_ID() );
		$is_block_used = strpos( $post_content, 'wp:easy-search/easy-search' );
		if ( ! $is_block_used ) {
			return;
		}

		$this->search_js_templates();
	}

	/**
	 * Search JS templates.
	 */
	public function search_js_templates() {

		// Templates data.
		?>
		<script type="text/template" id="tmpl-easy-search-items">
			<# if ( data.items.length ) {
				const n = <?php echo apply_filters( 'easy_search/limit', '65' ); ?>; #>
				<ul>
					<# for ( key in data.items ) {
						const title = data.items[ key ].title.rendered || data.items[ key ].title; 
						const link = data.items[ key ].link || data.items[ key ].url;
						const type = data.items[ key ].subtype || data.items[ key ].type;

						const short_title = (title.length > n) ? title.substr(0, n-1) + '&hellip;' : title;
						#>
						<li>
							<a href="{{ link }}">{{{ short_title }}} <span class="type {{type}}">{{type}}</span></a>
						</li>
					<# } #>
				</ul>
			<# } #>
		</script>

		<?php
		// Templates data.
		?>
		<script type="text/template" id="tmpl-easy-search-no-docs-found">
			<div class="easy-search-no-docs-found">
				<p>
					<?php esc_html_e( 'Sorry, no results found!.', 'easy-search' ); ?>
				</p>
			</div>
		</script>
		<?php
	}

	/**
	 * Enqueue Gutenberg block assets for both frontend + backend.
	 *
	 * Assets enqueued:
	 * 1. blocks.style.build.css - Frontend + Backend.
	 * 2. blocks.build.js - Backend.
	 * 3. blocks.editor.build.css - Backend.
	 *
	 * @uses {wp-blocks} for block type registration & related functions.
	 * @uses {wp-element} for WP Element abstraction — structure of blocks.
	 * @uses {wp-i18n} to internationalize the block's text.
	 * @uses {wp-editor} for WP editor styles.
	 * @since 1.0.0
	 */
	public function block_assets() {
		wp_register_style(
			'easy_search-style-css',
			EASY_SEARCH_URI . 'assets/css/style.css',
			is_admin() ? [ 'wp-editor' ] : null,
			null
		);

		wp_register_script(
			'easy_search-block-js',
			EASY_SEARCH_URI . 'assets/js/blocks.js',
			[ 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-editor' ],
			null,
			true
		);

		// Register block editor script for backend.
		wp_register_script(
			'easy_search-block-front-end-js',
			EASY_SEARCH_URI . 'assets/js/frontend.js',
			[ 'jquery', 'wp-util' ],
			null,
			true
		);

		$vars = [
			'api_url'   => rest_url() . 'wp/v2/search/',
			'reference' => 'easy-search',
		];
		wp_localize_script( 'easy_search-block-front-end-js', 'EasySearchVars', $vars );

		wp_register_style(
			'easy_search-block-editor-css',
			EASY_SEARCH_URI . 'assets/css/editor.css',
			[ 'wp-edit-blocks' ],
			null
		);

		register_block_type(
			'easy-search/easy-search',
			[
				'script'        => 'easy_search-block-front-end-js',
				'style'         => 'easy_search-style-css',
				'editor_script' => 'easy_search-block-js',
				'editor_style'  => 'easy_search-block-editor-css',
			]
		);
	}

	/**
	 * Easy Shrotcode Markup
	 *
	 * @param  $atts  Shortcode attributes.
	 * @since 1.1.0
	 * @return mixed
	 */
	public function shortcode_markup( $atts = [] ) {
		wp_enqueue_style( 'easy_search-style-css' );
		wp_enqueue_script( 'easy_search-block-front-end-js' );

		$atts = shortcode_atts(
			[
				'placeholder' => __( 'Search..', 'easy-search' ),
				'subtype'     => '',
			],
			$atts
		);
		ob_start();
		?>
		<div class="easy-search">
			<div class="easy-search-input-wrap">
				<input type="text" data-subtype="<?php echo esc_html( $atts['subtype'] ); ?>" class="easy-search-input" placeholder="<?php echo esc_html( $atts['placeholder'] ); ?>" />
				<span class="easy-search-spinner"></span>
				<span class="easy-search-close"></span>
			</div>
			<div class="easy-search-result"></div>
		</div>
		<?php
		$this->search_js_templates();
		return ob_get_clean();
	}

}
