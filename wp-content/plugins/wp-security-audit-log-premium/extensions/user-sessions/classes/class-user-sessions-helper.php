<?php
/**
 * Class WSAL_UserSessions_Helpers.
 *
 * @package wsal
 */

declare(strict_types=1);

namespace WSAL\Helpers;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\WSAL\Helpers\User_Sessions_Helper' ) ) {
	/**
	 * Helper class for various functionalities in the user sessions extension.
	 *
	 * @package wsal
	 */
	class User_Sessions_Helper {
		/**
		 * Base transient key for the user sessions auto-refresh cache.
		 *
		 * @var string
		 */
		private const AUTO_REFRESH_CACHE_KEY = 'wsal_usersessions_cache_sum';

		/**
		 * Hashes the given session token.
		 *
		 * NOTE: This is how core session manager does it.
		 *
		 * @param string $token Session token to hash.
		 * @return string A hash of the session token (a verifier).
		 */
		public static function hash_token( $token ) {
			// If ext/hash is not present, use sha1() instead.
			if ( function_exists( 'hash' ) ) {
				return hash( 'sha256', $token );
			} else {
				return sha1( $token );
			}
		}

		/**
		 * Gets the auto-refresh cache key for a selected site view.
		 *
		 * @param int $site_id - Selected site view ID. Network-wide is -1 and single-site is 0.
		 *
		 * @return string $cache_key - Scoped auto-refresh cache key.
		 *
		 * @since 5.6.7
		 */
		public static function get_auto_refresh_cache_key( int $site_id ): string {
			return self::AUTO_REFRESH_CACHE_KEY . '_' . $site_id;
		}

		/**
		 * Updates the selected view's session cache and detects session changes.
		 *
		 * @param array $sessions - Sessions loaded for the selected site view.
		 * @param int   $site_id - Selected site view ID. Network-wide is -1 and single-site is 0.
		 *
		 * @return bool $refresh - True when an existing cache differs from the current sessions.
		 *
		 * @since 5.6.7
		 */
		public static function update_auto_refresh_cache( array $sessions, int $site_id ): bool {
			$transient_key             = self::get_auto_refresh_cache_key( $site_id );
			$current_sessions_hash     = md5( \wp_json_encode( $sessions ) );
			$stored_sessions_cache_key = WP_Helper::get_transient( $transient_key );
			$refresh                   = false !== $stored_sessions_cache_key && $current_sessions_hash !== $stored_sessions_cache_key;

			WP_Helper::set_transient( $transient_key, $current_sessions_hash, 3 * \MINUTE_IN_SECONDS );

			return $refresh;
		}

		/**
		 * Checks if the option to cleanup core sessions is enabled.
		 *
		 * @method is_core_session_cleanup_enabled
		 *
		 * @since  4.1.0
		 *
		 * @return boolean
		 */
		public static function is_core_session_cleanup_enabled() {
			return Settings_Helper::get_option_value( 'wsal_usersessions_core_cleanup_cron_enabled', true );
		}

		/**
		 * Checks if the option to realtime session clean is enabled.
		 *
		 * @method is_core_cleanup_cron_enabled
		 *
		 * @since 5.2.1
		 *
		 * @return boolean
		 */
		public static function is_usersessions_real_time_cleanup_enabled() {
			return Settings_Helper::get_option_value( 'usersessions_real_time_cleanup_enabled', false );
		}

		/**
		 * Gets the default message shown when a session is blocked.
		 *
		 * @return string $message - Default blocked session message.
		 *
		 * @since 5.6.7
		 */
		public static function get_default_blocked_session_message(): string {
			return \__( 'ERROR: Your session was blocked with the <a href="https://en-gb.wordpress.org/plugins/wp-security-audit-log" target="_blank">WP Activity Log plugin</a> because there is already another user logged in with the same username. Please contact the site administrator for more information.', 'wp-security-audit-log' );
		}

		/**
		 * Resolves a saved blocked session message.
		 *
		 * @param mixed $message - Saved blocked session message.
		 *
		 * @return string $message - Saved message or the default message.
		 *
		 * @since 5.6.7
		 */
		public static function get_blocked_session_message( $message = '' ): string {
			if ( ! is_string( $message ) || '' === $message ) {
				return self::get_default_blocked_session_message();
			}

			return $message;
		}

		/**
		 * Gets the effective sessions policy for one role.
		 *
		 * @param string $role - Role slug to check.
		 *
		 * @return array - Effective role policy, or an empty array when none applies.
		 *
		 * @since 5.6.7
		 */
		private static function get_effective_role_sessions_policy( $role ): array {
			$role_policy = Settings_Helper::get_option_value( "wsal_usersessions_policy_{$role}", array() );
			if ( ! empty( $role_policy ) ) {
				$role_policy = array_merge( self::get_policy_defaults(), $role_policy );

				if ( $role_policy['policies_disabled'] ) {
					return array();
				}

				if ( false === $role_policy['policies_inherited'] ) {
					return $role_policy;
				}
			}

			if ( ! Settings_Helper::get_option_value( 'wsal_usersessions_policies_enabled', false ) ) {
				return array();
			}

			return self::get_master_sessions_policy();
		}

		/**
		 * Gets the maximum number of simultaneous sessions allowed by a policy.
		 *
		 * @param array $policy - Sessions policy.
		 *
		 * @return int - Maximum session count.
		 *
		 * @since 5.6.7
		 */
		private static function get_policy_session_limit( array $policy ): int {
			$type = $policy['multisessions']['type'] ?? '';
			if ( 'single' === $type || 'newest' === $type ) {
				return 1;
			}

			if ( 'allow-limited' === $type ) {
				return max( 1, (int) ( $policy['multisessions']['limit'] ?? 1 ) );
			}

			return PHP_INT_MAX;
		}

		/**
		 * Gets the priority of policies with equal session limits.
		 *
		 * @param array $policy - Sessions policy.
		 *
		 * @return int - Policy priority.
		 *
		 * @since 5.6.7
		 */
		private static function get_policy_type_priority( array $policy ): int {
			$priorities = array(
				'allow-limited' => 1,
				'newest'        => 2,
				'single'        => 3,
			);

			$type = $policy['multisessions']['type'] ?? '';

			return $priorities[ $type ] ?? 0;
		}

		/**
		 * Merges two effective policies using the strictest setting for each restriction.
		 *
		 * @param array $policy - Resolved policy.
		 * @param array $candidate - Additional role policy.
		 *
		 * @return array $policy - Strictest combined policy.
		 *
		 * @since 5.6.7
		 */
		private static function merge_sessions_policies( array $policy, array $candidate ): array {
			$policy_limit                  = self::get_policy_session_limit( $policy );
			$candidate_limit               = self::get_policy_session_limit( $candidate );
			$candidate_has_lower_limit     = $candidate_limit < $policy_limit;
			$candidate_has_higher_priority = $candidate_limit === $policy_limit && self::get_policy_type_priority( $candidate ) > self::get_policy_type_priority( $policy );

			if ( $candidate_has_lower_limit || $candidate_has_higher_priority ) {
				$policy['multisessions']          = $candidate['multisessions'];
				$policy['sessions_error_message'] = $candidate['sessions_error_message'];
			}

			$candidate_idle_enabled = ! empty( $candidate['auto_terminate']['enabled'] );
			$policy_idle_enabled    = ! empty( $policy['auto_terminate']['enabled'] );
			$candidate_idle_hours   = max( 1, (int) ( $candidate['auto_terminate']['max_hours'] ?? 1 ) );
			$policy_idle_hours      = max( 1, (int) ( $policy['auto_terminate']['max_hours'] ?? 1 ) );

			if ( $candidate_idle_enabled && ( ! $policy_idle_enabled || $candidate_idle_hours < $policy_idle_hours ) ) {
				$policy['auto_terminate'] = $candidate['auto_terminate'];
			}

			return $policy;
		}

		/**
		 * Gets the strictest effective sessions policy across all user roles.
		 *
		 * @param string|string[] $roles - Role slugs to check.
		 *
		 * @return array - Effective policy, or an empty array when none applies.
		 *
		 * @since 5.6.7
		 */
		public static function get_effective_sessions_policy( $roles = array() ): array {
			if ( ! is_array( $roles ) ) {
				$roles = array( $roles );
			}
			if ( empty( $roles ) ) {
				$roles = array( '' );
			}

			$policy = array();
			foreach ( array_unique( $roles ) as $role ) {
				$role_policy = self::get_effective_role_sessions_policy( (string) $role );
				if ( empty( $role_policy ) ) {
					continue;
				}

				$policy = empty( $policy ) ? $role_policy : self::merge_sessions_policies( $policy, $role_policy );
			}

			return $policy;
		}

		/**
		 * Checks whether the sessions policy for one or more roles is effective.
		 *
		 * @param string|string[] $roles - Role slugs to check.
		 *
		 * @return bool - True when at least one role policy should be enforced.
		 *
		 * @since 5.6.7
		 */
		public static function is_role_sessions_policy_enabled( $roles = array() ) {
			return ! empty( self::get_effective_sessions_policy( $roles ) );
		}

		/**
		 * Checks whether idle session cleanup is enabled by any effective policy.
		 *
		 * @return bool - True when idle session cleanup should run.
		 *
		 * @since 4.1.0
		 * @since 5.6.7 - Checks explicit role policies when the master policy is disabled.
		 */
		public static function is_idle_session_cleanup_enabled() {
			$policy = self::get_effective_sessions_policy( array_values( WP_Helper::get_roles() ) );

			return ! empty( $policy['auto_terminate']['enabled'] );
		}

		/**
		 * Gets the master user sessions policy.
		 *
		 * @method get_master_sessions_policy
		 * @since  4.1.0
		 * @return array
		 */
		public static function get_master_sessions_policy() {
			$defaults = self::get_policy_defaults();
			$policy   = Settings_Helper::get_option_value( 'wsal_usersessions_policy', array() );

			// merge defaults with any retrieved policy options.
			$policy = array_merge( $defaults, $policy );
			return $policy;
		}

		/**
		 * Gets a sessions policy for a given role type. Returns the master policy
		 * when a role based one does not exist.
		 *
		 * @method get_role_sessions_policy
		 * @since  4.1.0
		 * @param  string $role a role to try get policy for.
		 * @return array
		 */
		public static function get_role_sessions_policy( $role = '' ) {
			$defaults = self::get_policy_defaults();
			if ( is_array( $role ) ) {
				$role = $role[0];
			}
			$policy = Settings_Helper::get_option_value( "wsal_usersessions_policy_{$role}" );
			// if we didn't get a policy for the role get the master policy.
			if ( ! $policy ) {
				$policy = Settings_Helper::get_option_value( 'wsal_usersessions_policy', array() );
			}
			// merge defaults with any retrieved policy options.
			$policy = array_merge( $defaults, $policy );
			return $policy;
		}

		/**
		 * Returns an array of policy defaults to use.
		 *
		 * @method get_policy_defaults
		 * @since  4.1.0
		 * @return array
		 */
		public static function get_policy_defaults() {
			return array(
				'policies_enabled'       => false,
				'policies_disabled'      => false,
				'policies_inherited'     => true,
				'multisessions'          => array(
					'type'  => 'single',
					'limit' => 3,
				),
				'sessions_error_message' => self::get_default_blocked_session_message(),
				'auto_terminate'         => array(
					'enabled'   => false,
					'max_hours' => 1,
				),
			);
		}

		/**
		 * Gets a session ID by hashing the users logged in cookie.
		 *
		 * @method get_session_id_from_logged_in_user_cookie
		 * @since  4.1.0
		 * @return string
		 */
		public static function get_session_id_from_logged_in_user_cookie() {
			$session_id = '';
			$token      = \wp_get_session_token();
			if ( ! empty( $token ) ) {
				$session_id = self::hash_token( $token );
			}
			return $session_id;
		}
	}
}
