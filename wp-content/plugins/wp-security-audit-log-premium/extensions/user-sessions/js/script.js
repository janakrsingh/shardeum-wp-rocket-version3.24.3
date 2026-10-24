/**
 * Users Sessions Management Script.
 *
 */
jQuery(document).ready(function () {
	jQuery("h2:first").after('<div id="msg-busy-page"></div>');

	// Tab handling code.
	jQuery('#wsal-tabs>a').click(function () {
		jQuery('#wsal-tabs>a').removeClass('nav-tab-active');
		jQuery('div.wsal-tab').hide();
		jQuery(jQuery(this).addClass('nav-tab-active').attr('href')).show();
	});

	// Show relevant tab.
	var hashlink = jQuery('#wsal-tabs>a[href="' + location.hash + '"]');
	if (hashlink.length) {
		hashlink.click();
	} else {
		jQuery('#wsal-tabs>a:first').click();
	}

	jQuery('form input[type=checkbox]').not( '.bulk-checkbox' ).unbind('change').change(function () {
		var current = this.name + 'Emails';
		if (jQuery(this).is(':checked')) {
			jQuery('#' + current).prop('required', true);
		} else {
			jQuery('#' + current).removeProp('required');
		}
	});

	/**
	 * Destroy Session.
	 *
	 * @since 3.1
	 */
	jQuery('.wsal_destroy_session').click(function (event) {
		event.preventDefault();

		if ( window.confirm( script_data.sessionWarning ) == false ) {
			return;
		}

		jQuery(this).text( script_data.loggingOut );
		jQuery(this).attr('disabled', 'disabled');
		var session_data = {
			action: jQuery(this).data('action'),
			user_id: jQuery(this).data('user-id'),
			token: jQuery(this).data('token'),
			wpnonce: jQuery(this).data('wpnonce'),
		}

		WsalDestroySession(jQuery(this), session_data);
	});

	// Select option on focus.
	jQuery('#multi-sessions-limit').focus(function (event) {
		jQuery('#allow-limited').attr('checked', 'checked');
	});
	jQuery('#session_override_pass').focus(function (event) {
		jQuery('#with_warning').attr('checked', 'checked');
	});

	/**
	 * Sessions Blocked Option.
	 *
	 * @since 3.1.4
	 */
	var session_blocked = jQuery('#wsal_blocked_session_override fieldset');
	jQuery('input[name=MultiSessions]').change(function (event) {
		var checked = jQuery(this).val();
		if (checked === '1') {
			session_blocked.removeAttr('disabled');
		} else {
			session_blocked.attr('disabled', 'disabled');
		}
	});

	jQuery( '.wsal_fetch_users_event_data' ).bind( 'click', function() {
		wsal_get_users_session_event_data( this );
	} );


	// watch for main checkbox changes to determine enabled/disabled states.
	jQuery( '#policies_enabled ,#policies_inherited, #exclude_role' )
		.change(
			function() {

				var settingsContainer = jQuery( '#sessions-policy-settings' );
				var disabled          = wsal_should_sessions_inputs_be_disabled();

				// add/remove the wrapper class.
				if ( true === disabled ) {
					jQuery( settingsContainer ).addClass( 'disabled' );
				} else {
					jQuery( settingsContainer ).removeClass( 'disabled' );
				}

				// put the inputs intop either enabled/disabled state.
				jQuery( settingsContainer )
					.find( 'input, select, textarea' )
					.each(
						function() {
							jQuery( this ).prop( 'disabled', disabled );
						}
					);

			}
		);
	// trigger a chance on these items on dom Ready so inputs are put to correct
	// state on load.
	jQuery( '#policies_enabled, #policies_inherited, #exclude_role' ).change();
	
	// Terminate all sessions found within a search query.
	jQuery( document ).on( 'click', '.terminate-session-for-query', function ( event ) {
		event.preventDefault();

		if ( window.confirm( script_data.sessionWarning ) == false ) {
			return;
		}

		var userData = jQuery( this ).data( 'users-to-terminate' );
		var progressSpan = '<strong class="terminate-count" data-termination-current-count="' + userData.length + '">' + userData.length + '</strong>';
		jQuery( '.terminate-query-progress' ).html( script_data.remainingSessions + ' ' + progressSpan );		

		jQuery.each( userData, function( key, value ) {
			var session_data = {
				action: 'destroy_session',
				user_id: value[0],
				token:   value[1],
				wpnonce: value[2],
			}
			WsalDestroySession(jQuery(this), session_data);
		}); 
		
	} );

	jQuery( '#wsal_show_multiple_sessions_only' ).on( 'change', function() {
		var nonce = jQuery( this ).data( nonce );
		var enabled = jQuery(this)[0].checked;
		wsal_ajax_show_multiple_sessions_only( nonce, enabled );
	});

	// Bulk actions.
	jQuery( document ).on( 'click', '#do-session-bulk-action', function ( event ) {
		event.preventDefault();

		var Action  = jQuery( '#bulk-action-selector-top' ).val();
		var UserIDs = [];
		jQuery( '.bulk-checkbox:checked').each(function( index ) {
			UserIDs.push( jQuery( this ).attr('id') );
		});

		if ( UserIDs.length > 0 && Action == 'terminate-sessions' ) {

			if ( window.confirm( script_data.sessionWarning ) == false ) {
				return;
			}

			jQuery( UserIDs ).each(function( index, value ) {
				var session_data = {
					action: 'destroy_session',
					user_id: jQuery( '.bulk-checkbox[id="'+value+'"]' ).val(),
					token: value,
					wpnonce: jQuery( '.bulk-checkbox[id="'+value+'"]' ).data( 'bulk-destroy-nonce' ),
				}

			    WsalDestroySession( jQuery(this), session_data );
			});

		} else if ( UserIDs.length > 0 && Action == 'retrieve-events' ) {
			var session_ids = [];
			var nonce  = jQuery( 'option[value="'+ Action +'"]' ).data( 'nonce' );

			jQuery( UserIDs ).each(function( index ) {
				session_ids.push({
					session: jQuery( '.bulk-checkbox[value="'+UserIDs[index]+'"]' ).closest( 'tr' ).attr( 'id' ), 
					user: jQuery.trim( jQuery( '.bulk-checkbox[value="'+UserIDs[index]+'"]' ).closest( 'tr' ).find( '.wsal_session_user' ).data( 'login' ) )
				});
			});
			wsal_ajax_fetch_session_event_data( nonce, session_ids, 10, 0 );
		}

		// Small timeout as if feel way to abrupt otherwise.
		setTimeout(function(){
			jQuery( '.bulk-checkbox:checked').each(function( index ) {
				jQuery(this).prop("checked", false); 
			});
			jQuery( '.session-bulk-check' ).prop("checked", false);
			jQuery('#bulk-action-selector-top').prop('selectedIndex',0);
		}, 200);
	});

    jQuery( '.session-bulk-check' ).change(function() {
		var Checked = this.checked;
        if(this.checked) {
            jQuery(this).prop("checked", true); 
		}
		jQuery( '.bulk-checkbox').each(function( index ) {
			jQuery(this).prop( "checked", Checked ); 
		});
        jQuery( '.session-bulk-check' ).val(this.checked);        
    });
});

function Refresh() {
	location.reload();
}

function WsalSsasChange(value) {
	jQuery('#wsal-cbid').val(value);
	jQuery('#sessionsForm').submit();
}

var validateEmail = function (value) {
	return /^[a-zA-Z0-9.!#$%&'*+\/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/.test(value);
};

jQuery('form').submit(function () {
	var res = true;

	jQuery(".emailsAlert").each(function () {
		var emailStr = jQuery(this).val().trim();
		if (emailStr != "") {
			var emails = emailStr.split(/[;,]+/);
			for (var i in emails) {
				var email = jQuery.trim(emails[i]);
				if (!validateEmail(email)) {
					jQuery(this).addClass("error");
					res = false;
				} else {
					jQuery(this).removeClass("error");
				}
			}
		}
	})
	return res;
});

/**
 * Automatically refreshes the sessions page.
 *
 * @param {string} sessionDataJson - JSON information string about sessions.
 *
 * @return {void}
 *
 * @since 4.1.0
 * @since 5.6.7 - Restored auto-refresh and localized the refresh notice.
 */
function SessionAutoRefresh( sessionDataJson ) {
	const sessionData = jQuery.parseJSON( sessionDataJson );

	const blogId = sessionData.blog_id;
	const nonce = sessionData.session_nonce;

	const checkSessions = () => {
		let isPageBusy = false;

		// Try to detect user activity on the page via mouse movement.
		jQuery( 'body' ).mousemove(
			() => {
				isPageBusy = true;
			}
		);

		jQuery.ajax( {
			type: 'POST',
			url: ajaxurl,
			async: true,
			data: {
				action: 'wsal_usersession_auto_refresh',
				blog_id: blogId,
				session_nonce: nonce,
			},
			success: ( response ) => {
				// Check whether the response requests a refresh.
				if ( response && response.data.refresh ) {
					// Refresh immediately when the page is not busy.
					if ( ! isPageBusy ) {
						window.location.reload();
					} else {
						// Page is busy show a notice that sessions changed.
						const notice = jQuery( '#msg-busy-page' ).empty().addClass( 'updated' );
						const message = jQuery( '<p>' ).text( wp.i18n.__( 'New session. Please press', 'wp-security-audit-log' ) );
						const refreshLink = jQuery( '<a>', {
							href: '#',
							class: 'wsal-refresh-sessions',
							text: wp.i18n.__( 'Refresh', 'wp-security-audit-log' ),
						} );

						message.append( ' ', refreshLink );
						notice.append( message );

						refreshLink.on( 'click', ( event ) => {
							event.preventDefault();
							Refresh();
						} );
					}
				}
			},
		} );
	};
	checkSessions(); // Refresh once the page loads.
	setInterval( checkSessions, 60000 ); // Then refresh sessions every 60 seconds.
}

/**
 * Destroy Individual Session.
 *
 * @since 3.1
 */
function WsalDestroySession(btn, session_data) {
	if (!session_data) {
		return false;
	}

	jQuery.ajax({
		type: 'POST',
		url: ajaxurl,
		async: true,
		dataType: 'json',
		data: {
			action: session_data.action,
			user_id: session_data.user_id,
			token: session_data.token,
			nonce: session_data.wpnonce,
		},
		success: function (response) {
			if (!response.success) {
				console.log(response.message);
			} else {
				if ( jQuery( '.terminate-count' ).length ) {
					// Track count if terminating several at once.
					var countElement = jQuery( '.terminate-count' );
					var currentCount = countElement.data( 'termination-current-count' );
					var currentCount = currentCount - 1;

					countElement.data( 'termination-current-count', currentCount );
					countElement.text( currentCount );

					if ( currentCount == 0 ) {
						window.location.search = window.location.search.replace(/[?&]keyword=[^&]+/, '') + "&sessions-terminated=true";

						// window.location.search += "&sessions-terminated=true";
					}

				} else {
					btn.text( script_data.refreshing );
					Refresh();
				}
			}
		},
		error: function (xhr, textStatus, error) {
			console.log(xhr.statusText);
			console.log(textStatus);
			console.log(error);
		}
	});
}

/**
 * Terminate all sessions.
 *
 * @param {integer} security - Security nonce.
 */
function terminate_all_sessions( security, sessions_deleted = 0 ) {
	var progress = jQuery( '#wsal-termination-progress' );

	jQuery.ajax( {
		type: 'POST',
		url: ajaxurl,
		async: true,
		dataType: 'json',
		data: {
			action: 'wsal_terminate_all_sessions',
			nonce: security,
			sessions_deleted: sessions_deleted
		},
		success: function( response ) {
			if ( response.success ) {
				var sessions_deleted_total = response.sessions_deleted;
				progress.append('<p>' + sessions_deleted_total + ' ' + script_data.sessionsTerminated + '</p>')

				var process_completed = ( response.completed && 'yes' === response.completed );
				if ( !process_completed ) {
					terminate_all_sessions(security, sessions_deleted_total)
				} else {
					progress.append('<p>' + script_data.refreshing + '</p>')
					jQuery(window).off('beforeunload')

					setTimeout(function () {
						var url = window.location.href
						url = url.replace(/[\?&]terminate=[^&]+/, '').replace(/^&/, '?')
						url = url.replace(/[\?&]terminate_security=[^&]+/, '').replace(/^&/, '?')
						window.location.href = url
					}, 1000)
				}
			} else {
				console.log( response.message );
			}
		},
		error: function( xhr, textStatus, error ) {
			console.log(xhr.statusText);
			console.log(textStatus);
			console.log(error);
		}
	});
}

/**
 * Terminate all sessions but the admin.
 *
 * @param {integer} security - Security nonce.
 */
function terminate_all_sessions_but_mine( security, sessions_deleted = 0 ) {
	var progress = jQuery( '#wsal-termination-progress' );

	jQuery.ajax( {
		type: 'POST',
		url: ajaxurl,
		async: true,
		dataType: 'json',
		data: {
			action: 'wsal_terminate_all_sessions_but_mine',
			nonce: security,
			sessions_deleted: sessions_deleted
		},
		success: function( response ) {
			if ( response.success ) {
				var sessions_deleted_total = response.sessions_deleted;
				progress.append('<p>' + sessions_deleted_total + ' ' + script_data.sessionsTerminatedNoMine + '</p>')

				var process_completed = ( response.completed && 'yes' === response.completed );
				if ( !process_completed ) {
					terminate_all_sessions_but_mine(security, sessions_deleted_total)
				} else {
					progress.append('<p>' + script_data.refreshing + '</p>')
					jQuery(window).off('beforeunload')

					setTimeout(function () {
						var url = window.location.href
						url = url.replace(/[\?&]terminate=[^&]+/, '').replace(/^&/, '?')
						url = url.replace(/[\?&]terminate_security=[^&]+/, '').replace(/^&/, '?')
						window.location.href = url
					}, 1000)
				}
			} else {
				console.log( response.message );
			}
		},
		error: function( xhr, textStatus, error ) {
			console.log(xhr.statusText);
			console.log(textStatus);
			console.log(error);
		}
	});
}

/**
 * Updates the session event data fetch controls.
 *
 * @param {string} buttonLabel Button label.
 * @param {boolean} isDisabled Whether the button is disabled.
 * @param {boolean} isLoading Whether the spinner is active.
 *
 * @return {void}
 *
 * @since 5.6.7
 */
function wsal_set_session_event_data_fetch_state( buttonLabel, isDisabled, isLoading ) {
	jQuery( '.wsal_fetch_users_event_data' ).text( buttonLabel ).prop( 'disabled', isDisabled );
	jQuery( '.fetch-progress-spinner' ).toggleClass( 'is-active', isLoading );
}

/**
 * Click handler that initiates event data fetching.
 *
 * Gets 10 at a time and loops till all data is fetched.
 *
 * @param {HTMLElement} button Button that initiated the request.
 *
 * @return {void}
 *
 * @since 4.1.0
 * @since 5.6.7 - Restores the fetch controls when event retrieval fails.
 */
function wsal_get_users_session_event_data( button ) {
	const nonce = jQuery( button ).data( 'nonce' );
	const sessionIdentifiers = jQuery( '.username.column-username' )
		.map(
			function() {
				return {
					user: jQuery.trim( jQuery( this ).find( '.wsal_session_user' ).data( 'login' ) ),
					session: jQuery.trim( jQuery( this ).find( '.user_session_id' ).text() ),
				};
			}
		).get();

	wsal_set_session_event_data_fetch_state( script_data.fetchEventStrings.buttonRunning, true, true );

	const requestLimit = 10;
	const requestStep = 0;
	wsal_ajax_fetch_session_event_data( nonce, sessionIdentifiers, requestLimit, requestStep );
}

/**
 * Fetches session event data and updates the page.
 *
 * @param {string} nonce Request nonce.
 * @param {Array} sessionIdentifiers Session identifiers to retrieve.
 * @param {number} requestLimit Number of sessions per request.
 * @param {number} requestStep Current request step.
 *
 * @return {void}
 *
 * @since 4.1.0
 * @since 5.6.7 - Restores the fetch controls when a request or update fails.
 */
function wsal_ajax_fetch_session_event_data( nonce, sessionIdentifiers, requestLimit, requestStep ) {
	jQuery.ajax(
		{
			type: 'POST',
			url: ajaxurl,
			async: true,
			dataType: 'json',
			data: {
				action: 'wsal_fetch_session_event_data_chunk',
				nonce: nonce,
				sessions: sessionIdentifiers,
				limit: requestLimit,
				step: requestStep,
			},
			success: ( response ) => {
				if ( ! response || ! response.success ) {
					console.error( response );
					wsal_set_session_event_data_fetch_state( script_data.fetchEventStrings.buttonDefault, false, false );
					return;
				}

				if ( response.data && response.data.data ) {
					try {
						wsal_update_session_event_data_in_page( response.data.data );
					} catch ( error ) {
						console.error( error );
						wsal_set_session_event_data_fetch_state( script_data.fetchEventStrings.buttonDefault, false, false );
						return;
					}
				}

				if ( response.data && response.data.step ) {
					wsal_ajax_fetch_session_event_data( nonce, sessionIdentifiers, requestLimit, response.data.step );
				} else {
					wsal_set_session_event_data_fetch_state( script_data.fetchEventStrings.buttonFinished, true, false );
				}
			},
			error: ( request, textStatus, errorThrown ) => {
				console.error( request.statusText );
				console.error( textStatus );
				console.error( errorThrown );
				wsal_set_session_event_data_fetch_state( script_data.fetchEventStrings.buttonDefault, false, false );
			},
		}
	);
}

function wsal_ajax_show_multiple_sessions_only( nonce, enabled ) {
	jQuery( '.show_multiple_sessions_label' ).text( script_data.refreshingScreenString );
	jQuery.ajax(
		{
			type: 'POST',
			url: ajaxurl,
			async: true,
			dataType: 'json',
			data: {
				action: 'wsal_show_multiple_sessions_only',
				nonce: nonce,
				enabled: enabled
			},
			success: function( response ) {
				console.log( response );
				if ( response.success ) {
					location.reload();
				} else {
					console.log( response );
				}
			},
			error: function( xhr, textStatus, error ) {
				console.log(xhr.statusText);
				console.log(textStatus);
				console.log(error);
			}
		}
	);
}

/**
 * Updates displayed session rows with their latest event data.
 *
 * @param {Object} sessionEventData Event data keyed by session ID.
 *
 * @return {void}
 *
 * @since 4.1.0
 * @since 5.6.7 - Replaced HTML string insertion with safe DOM construction.
 */
function wsal_update_session_event_data_in_page( sessionEventData ) {
	Object.keys( sessionEventData ).forEach( ( sessionIdentifier ) => {
		const eventData = sessionEventData[ sessionIdentifier ];
		const sessionRow = jQuery( document.getElementById( sessionIdentifier ) );
		const eventPlaceholder = sessionRow.find( 'td.alert.column-alert .fetch_placeholder' );
		const objectName = String( eventData.object ?? '' );
		const eventType = String( eventData.event_type ?? '' );
		const detailsFragment = document.createDocumentFragment();

		sessionRow.find( 'td.ip.column-ip .fetch_placeholder' ).text( eventData.client_ip ?? '' );

		detailsFragment.appendChild( document.createTextNode( `${script_data.fetchEventStrings.idString}${eventData.event_id ?? ''}` ) );
		detailsFragment.appendChild( document.createElement( 'br' ) );
		detailsFragment.appendChild(
			document.createTextNode(
				`${script_data.fetchEventStrings.objectString}${objectName.charAt( 0 ).toUpperCase()}${objectName.slice( 1 )}`
			)
		);
		detailsFragment.appendChild( document.createElement( 'br' ) );
		detailsFragment.appendChild(
			document.createTextNode(
				`${script_data.fetchEventStrings.eventTypeString}${eventType.charAt( 0 ).toUpperCase()}${eventType.slice( 1 )}`
			)
		);
		detailsFragment.appendChild( document.createElement( 'br' ) );

		eventPlaceholder.after( detailsFragment ).remove();
	} );
}

/**
 * Determine if the inputs on the sessions settings page should be disabled or
 * not based on state of the switches/checkboxes.
 *
 * @method wsal_should_sessions_inputs_be_disabled
 * @since  4.1.0
 * @return bool
 */
function wsal_should_sessions_inputs_be_disabled() {
	var disabled = false;
	// determine if one of the checkboxes is in the state to disable
	// the other inputs.
	var masterSwitch  = jQuery( '#policies_enabled' ).prop( 'checked' ); // false = disable inputs.
	var inheritSwitch = jQuery( '#policies_inherited' ).prop( 'checked' ); // false = disable inputs.
	var excludeSwtich = jQuery( '#exclude_role' ).prop( 'checked' ); // true = disable inputs.
	if ( false === masterSwitch || true === inheritSwitch || true === excludeSwtich ) {
		// one of the checboxes disables inputs.
		disabled = true;
	}
	return disabled;
}
