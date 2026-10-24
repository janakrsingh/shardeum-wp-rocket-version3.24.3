<?php
/**
 * Filter: Post Name Filter
 *
 * Post Name filter for search.
 *
 * @since 3.2.3
 * @package wsal
 * @subpackage search
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use WSAL\Entities\Metadata_Entity;
use WSAL\Entities\Occurrences_Entity;

if ( ! class_exists( 'WSAL_AS_Filters_PostNameFilter' ) ) :

	/**
	 * WSAL_AS_Filters_PostNameFilter.
	 *
	 * Post name filter class.
	 */
	class WSAL_AS_Filters_PostNameFilter extends WSAL_AS_Filters_AbstractFilter {

		/**
		 * {@inheritDoc}
		 */
		public function get_name() {
			return esc_html__( 'Post Name' );
		}

		/**
		 * {@inheritDoc}
		 */
		public function get_prefixes() {
			return array(
				'postname',
			);
		}

		/**
		 * Determines whether the post-name filter is applicable.
		 *
		 * @param mixed $query - Search query value.
		 *
		 * @return bool - The post-name filter is always applicable.
		 *
		 * @since 3.2.3
		 */
		public function is_applicable( $query ) {
			return true;
		}

		/**
		 * {@inheritDoc}
		 */
		public function get_widgets() {
			return array( new WSAL_AS_Filters_PostNameWidget( $this, 'postname', esc_html__( 'Post Name', 'wp-security-audit-log' ) ) );
		}

		/**
		 * Adds post-name search conditions to the occurrence query.
		 *
		 * @param array  $query  - Occurrence query parameters.
		 * @param string $prefix - Post-name filter prefix.
		 * @param array  $value  - Post-name filter values.
		 *
		 * @throws Exception - When the filter prefix is unsupported.
		 *
		 * @return void - Nothing is returned.
		 *
		 * @since 3.2.3
		 * @since 5.6.7 - Prepared every post-name value and escaped literal LIKE metacharacters.
		 */
		public function modify_query( &$query, $prefix, $value ) {

			// Tables.
			$table_meta = Metadata_Entity::get_table_name(); // Metadata.
			$table_occ  = Occurrences_Entity::get_table_name(); // Occurrences.

			// Post name search condition.
			$sql   = "$table_occ.id IN ( SELECT occurrence_id FROM $table_meta as meta WHERE meta.name='PostTitle' AND ( (meta.value LIKE %s) > 0 ) )";
			$value = array_map( array( $this, 'add_string_wildcards' ), $value );

			// Check prefix.
			switch ( $prefix ) {
				case 'postname':
					$query['AND']['OR'][] = array( $sql => $value );
					break;
				default:
					// phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- Prefix is an internal filter identifier.
					throw new Exception( 'Unsupported filter "' . $prefix . '".' );
			}
		}

		/**
		 * Modify post name values to include MySQL wildcards.
		 *
		 * @param string $search_value - Searched post name.
		 *
		 * @return string $search_value - Escaped post name surrounded by SQL wildcards.
		 *
		 * @since 3.2.3
		 * @since 5.6.7 - Escaped literal LIKE metacharacters before adding wildcards.
		 */
		private function add_string_wildcards( $search_value ) {
			global $wpdb;

			return '%' . $wpdb->esc_like( $search_value ) . '%';
		}
	}

endif;
