<?php
/**
 * Class: Username Filter
 *
 * Username Filter for search extension.
 *
 * @since 1.0.0
 * @package wsal
 * @subpackage search
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WSAL_AS_Filters_UserNameFilter' ) ) :

	/**
	 * Class WSAL_AS_Filters_UserFilter
	 *
	 * @package wsal
	 * @subpackage search
	 */
	class WSAL_AS_Filters_UserNameFilter extends WSAL_AS_Filters_AbstractUserAttributeFilter {

		/**
		 * Method: Get Name.
		 */
		public function get_name() {
			return esc_html__( 'User', 'wp-security-audit-log' );
		}

		/**
		 * Method: Get Prefixes.
		 */
		public function get_prefixes() {
			return array(
				'username',
			);
		}

		/**
		 * Method: Get Widgets.
		 */
		public function get_widgets() {
			return array( new WSAL_AS_Filters_UserNameWidget( $this, 'username', 'Username' ) );
		}

		/**
		 * Retrieves users matching the provided username filters.
		 *
		 * @param array $value - Username filter values.
		 *
		 * @return WP_User[] $users - Matching WordPress users.
		 *
		 * @since 4.4.0
		 * @since 5.6.7 - Prepared wildcard queries and escaped literal LIKE metacharacters.
		 */
		protected function get_users_for_lookup( $value ) {
			$users = array();

			global $wpdb;

			$sql = '';

			if ( is_array( $value ) ) {
				foreach ( $value as $search ) {
					if ( false !== strpos( $search, '*' ) ) {
						$search = str_replace( '*', '%', $wpdb->esc_like( $search ) );
						$sql    = $wpdb->prepare( ' user_login LIKE %s OR user_nicename LIKE %s', $search, $search );
					}
				}
			}

			if ( ! empty( $sql ) ) {
				$query = 'SELECT user_login FROM ' . $wpdb->users . ' WHERE ' . $sql;

				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared -- Direct lookup must remain fresh; WHERE values are prepared and the table name is trusted.
				$results = $wpdb->get_results( $query, ARRAY_A );
				if ( ! empty( $results ) ) {
					$value = array();
					foreach ( $results as $row ) {
						$value[] = $row['user_login'];
					}
				}
			}

			foreach ( $value as $username ) {
				$user = \get_user_by( 'login', $username );
				if ( ! $user ) {
					$user = \get_user_by( 'slug', $username );
				}

				if ( $user instanceof WP_User ) {
					array_push( $users, $user );
				}
			}

			return $users;
		}
	}

endif;
