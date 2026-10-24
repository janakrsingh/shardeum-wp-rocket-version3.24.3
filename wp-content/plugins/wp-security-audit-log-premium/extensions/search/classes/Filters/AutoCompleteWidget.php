<?php
/**
 * Class: Autocomplete Widget
 *
 * Autocomplete Widget for search extension.
 *
 * @since 1.0.0
 * @package wsal
 * @subpackage search
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class WSAL_AS_Filters_AutoCompleteWidget
 *
 * @package wsal
 * @subpackage search
 */
class WSAL_AS_Filters_AutoCompleteWidget extends WSAL_AS_Filters_AbstractWidget {

	/**
	 * User query.
	 *
	 * @var string
	 */
	public $user_query = '';

	/**
	 * Loaded data.
	 *
	 * @var array
	 */
	protected $loaded_data = array();

	/**
	 * Add values to the loaded data.
	 *
	 * @param string       $nice   Nicely formatted value.
	 * @param string|array $tokens Tokens.
	 */
	public function add( $nice, $tokens ) {
		if ( is_string( $tokens ) ) {
			$tokens = array( $tokens );
		}
		$this->loaded_data[] = array(
			'value'  => $nice,
			'tokens' => array_unique( $tokens ),
		);
	}

	/**
	 * Handles AJAX call to load data.
	 *
	 * @return void - JSON response is sent and the request is terminated.
	 *
	 * @since 2.7.0
	 * @since 5.6.7 - Sanitized the search query and changed the response to use wp_send_json().
	 */
	public function handle_ajax() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Verified by WSAL_SearchExtension::admin_ajax_widget() before dispatch.
		$this->user_query = \sanitize_text_field( \wp_unslash( $_GET['search'] ?? '' ) );
		$this->load_data( true );
		\wp_send_json( $this->loaded_data );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function render_field() {
		?>
		<input type="text" autocomplete="off"
			class="<?php echo esc_attr( $this->get_safe_name() ); ?>"
			id="<?php echo esc_attr( $this->id ); ?>"
			name="<?php echo esc_attr( $this->id ); ?>"
			data-prefix="<?php echo esc_attr( $this->prefix ); ?>"
			data-filter="<?php echo esc_attr( $this->filter->get_safe_name() ); ?>"
		/>
		<?php
	}

	/**
	 * Prints the autocomplete widget footer script.
	 *
	 * @return void - Autocomplete widget behavior is printed.
	 *
	 * @since 2.7.0
	 * @since 5.6.7 - Added a nonce and URL encoding to autocomplete AJAX requests.
	 */
	public function static_footer() {
		?>
		<script type="text/javascript">
		window.addEventListener( 'load', () => {
			if ( undefined !== window.WsalAs ) {
				window.WsalAs.Attach( () => {
					jQuery( 'input.<?php echo \esc_js( $this->get_safe_name() ); ?>' ).each( function() {
						const autocompleteController = jQuery( this );
						if ( ! autocompleteController.attr( 'data-asac-bound' ) ) {
							autocompleteController.attr( 'data-asac-bound', '1' );
							const filterName = autocompleteController.attr( 'data-filter' );
							const widgetName = <?php echo \wp_json_encode( $this->get_safe_name() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON-encoded class name used as a JavaScript string. ?>;
							const autocompleteSource = new Bloodhound( {
								datumTokenizer: ( datum ) => Bloodhound.tokenizers.whitespace( datum.value ),
								queryTokenizer: Bloodhound.tokenizers.whitespace,
								limit: 5,
								prefetch: WsalAs.AjaxUrl
									+ '?action=' + WsalAs.AjaxAction
									+ '&_ajax_nonce=<?php echo \esc_js( \wp_create_nonce( 'wsal-search-widget' ) ); ?>'
									+ '&filter=' + encodeURIComponent( filterName )
									+ '&widget=' + encodeURIComponent( widgetName )
									+ '&search=' + '%QUERY'
							} );

							autocompleteSource.initialize();

							autocompleteController.typeahead( null, {
								hint: true,
								highlight: true,
								displayKey: 'value',
								source: autocompleteSource.ttAdapter()
							} )
							.on( 'typeahead:selected', function() {
								const selectedInput = jQuery( this );
								if ( selectedInput.val() ) {
									WsalAs.AddFilter( `${selectedInput.attr( 'data-prefix' )}:${selectedInput.val()}` );
									selectedInput.val( '' );
								}
							} );
						}
					} );
				} );
			}
		} );
		</script>
		<?php
	}
}
