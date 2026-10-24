( function( $ ) {

	$( document ).ready( function() {

		scriptData.validators = {};

		// Current wizard step.
		var currentStep = 1;
		var wizardSave = jQuery( '#wizard-save' );
		var wizardNext = jQuery( '#wizard-next' );
		var wizardCancel = jQuery( '#wizard-cancel' );
		var configSaveBtn = '';

		if ( '' !== scriptData.mirror ) {
			configSaveBtn = jQuery( '#submit' );
		}

		// initialize the dialog
		function initializeWizard( wizardId, wizardTitle ) {
			$( wizardId ).dialog({
				title: wizardTitle,
				dialogClass: 'wp-dialog',
				autoOpen: false,
				draggable: false,
				width: 750,
				modal: true,
				resizable: false,
				closeOnEscape: true,
				position: {
					my: 'center',
					at: 'center',
					of: window
				},
				open: function() {

					// close dialog by clicking the overlay behind it
					$( '.ui-widget-overlay' ).bind( 'click', function() {
						$( wizardId ).dialog( 'close' );
					});

					wizardCancel.bind( 'click', function() {
						$( wizardId ).dialog( 'close' );
					});
				},
				create: function() {
					// style fix for WordPress admin
					$( '.ui-dialog-titlebar-close' ).addClass( 'ui-button' );
				}
			});
		}

		function bindWizardBtn( btnId, wizardId ) {
			$( btnId ).click( function( e ) {
				e.preventDefault();
				$( wizardId ).dialog( 'open' );
				resetConnectionWizard();
				loadNextWizardStep( currentStep );
			});
		}

		initializeWizard( '#wsal-mirroring-wizard', scriptData.mirrorTitle ); // Mirroring Wizard.
		bindWizardBtn( '#wsal-create-mirror', '#wsal-mirroring-wizard' );

		// Edit Mirror screen
		if ( scriptData.mirror ) {
			$( '#wsal-mirroring-wizard' ).dialog( 'open' );
			resetConnectionWizard();
			loadNextWizardStep( currentStep );
		}

		/**
		 * Reset Connection Wizard Contents.
		 */
		function resetConnectionWizard() {
			currentStep = 1;
			jQuery( '#content-step-1' ).addClass( 'hide' );
			jQuery( '#content-step-2' ).addClass( 'hide' );
			jQuery( '#content-step-3' ).addClass( 'hide' );
			jQuery( '#wizard-save' ).addClass( 'hide' );
			jQuery( '#wizard-next' ).addClass( 'hide' );
			jQuery( '#wizard-cancel' ).addClass( 'hide' );
			jQuery( '.steps > li' ).removeClass( 'is-active' );

			if ( '' !== scriptData.mirror ) {
				configSaveBtn.removeAttr( 'disabled' ); // Remove configure save btn disabled attribute.
			} else {
				wizardNext.removeAttr( 'disabled' ); // Remove wizard next btn disabled attribute.
			}

			$( 'span.error' ).hide();
			validateEventCodeFilter();
		}

		/**
		 * Load Next Mirroring Wizard Step.
		 *
		 * @param {integer} currentStep – Current step number.
		 */
		function loadNextWizardStep( currentStep ) {
			var previousStep = currentStep - 1;

			jQuery( '#step-' + previousStep ).removeClass( 'is-active' );
			jQuery( '#content-step-' + previousStep ).addClass( 'hide' );
			jQuery( '#step-' + currentStep ).addClass( 'is-active' );
			jQuery( '#content-step-' + currentStep ).removeClass( 'hide' );

			if ( 1 === currentStep ) {
				wizardNext.removeClass( 'hide' );
				wizardCancel.removeClass( 'hide' );
			} else if ( 3 === currentStep ) {
				wizardNext.addClass( 'hide' );
				wizardSave.removeClass( 'hide' );
			}

		}

		wizardNext.click( function( e ) {
			var detailInputs   = '';
			e.preventDefault();

			if ( 1 === currentStep ) {
				detailInputs = jQuery( '#mirror-name' );

				const mirrorConnection = jQuery( '#mirror-connection' );
				const tagsInput = jQuery( '#tags' );
				const tagsVisible = jQuery( '#mirroring-tags' ).is( ':visible' );

				if ( checkInputForError( detailInputs ) || checkInputForError( mirrorConnection ) ) {
					return;
				}

				// Validate tag format when the field is visible and has a value.
				if ( tagsVisible && '' !== tagsInput.val() ) {
					const tagPattern = /^[a-z\d_-]+$/i;

					if ( ! tagPattern.test( tagsInput.val() ) ) {
						showErrors( tagsInput[0] );

						return;
					}
				}

				currentStep += 1;
				loadNextWizardStep( currentStep );
			} else {
				currentStep += 1;
				loadNextWizardStep( currentStep );
			}
		});

		/**
		 * Check Input for Error.
		 *
		 * @param {element} detailInput - Wizard HTML Element.
		 */
		function checkInputForError( detailInput ) {
			if ( '' === detailInput.val() || null === detailInput.val() ) {
				detailInput.addClass( 'error' );
				detailInput.change( function() {
					if ( '' !== jQuery( this ).val() && jQuery( this ).hasClass( 'error' ) ) {
						jQuery( this ).removeClass( 'error' );
					}
				});
				return true;
			}
			return false;
		}

		/**
		 * Validate the include-only event filter, optionally showing its warning.
		 *
		 * @param {boolean} showWarning - Whether to display an invalid selection warning.
		 * @return {boolean} Whether the event filter can be saved.
		 */
		function validateEventCodeFilter( showWarning = false ) {
			const eventCodesSelect = $( '#mirror-select-event-codes' );
			const selectedEventCodes = eventCodesSelect.val() || [];
			const isInvalid = $( '#mirror-filter-event-codes' ).prop( 'checked' ) && 0 === selectedEventCodes.length;
			const isWarningVisible = showWarning && isInvalid;

			$( '#wsal-mirror-event-codes-warning' ).prop( 'hidden', ! isWarningVisible );
			eventCodesSelect.attr( 'aria-invalid', isWarningVisible ? 'true' : 'false' );
			eventCodesSelect.next( '.select2-container' ).find( '.select2-selection' ).attr({
				'aria-describedby': 'wsal-mirror-event-codes-warning',
				'aria-invalid': isWarningVisible ? 'true' : 'false'
			});

			return ! isInvalid;
		}

		/**
		 * Initialize mirroring selects and synchronize their filter radios.
		 *
		 * @param {string} selectId - Select element selector.
		 * @param {string} optionId - Associated filter radio selector.
		 * @param {string} placeholderText - Select placeholder text.
		 * @param {string} allOptionId - Radio selector to restore when the active filter is cleared.
		 */
		function initializeEventSelect2( selectId, optionId, placeholderText, allOptionId = '' ) {
			if ( 'function' !== typeof $.fn.select2 ) {
				return;
			}

			const selectElement = $( selectId );
			const optionElement = $( optionId );
			const wizardElement = selectElement.closest( '#wsal-mirroring-wizard' );

			selectElement.select2({
				placeholder: placeholderText,
				allowClear: true,
				width: '600px',
				containerCssClass: 's24wp-wrapper',
				dropdownCssClass: 'wsal-mirroring-dropdown',
				dropdownParent: wizardElement.length ? wizardElement : $( document.body )
			})
				.on( 'change', () => {
					if ( ! optionElement.length ) {
						return;
					}

					const selectedValues = selectElement.val() || [];

					if ( 0 < selectedValues.length ) {
						optionElement.prop( 'checked', true );
					} else if ( allOptionId && optionElement.prop( 'checked' ) ) {
						$( allOptionId ).prop( 'checked', true );
					}
				});

			// Select2 sits inside a radio label; only value changes should switch filters.
			selectElement.next( '.select2-container' ).on( 'click', ( event ) => {
				event.preventDefault();
			});
		}
		initializeEventSelect2( '#mirror-select-event-codes', '#mirror-filter-event-codes', scriptData.eventsPlaceholder );
		initializeEventSelect2( '#mirror-select-except-codes', '#mirror-filter-except-codes', scriptData.eventsPlaceholder, '#mirror-filter-all' );
		initializeEventSelect2( '#mirror-select-severities', '', scriptData.severitiesPlaceholder );
		initializeEventSelect2( '#mirror-select-site-ids', '#mirror-site-filter-only-sites', scriptData.sitesPlaceholder, '#mirror-site-filter-all' );
		initializeEventSelect2( '#mirror-select-except-site-ids', '#mirror-site-filter-except-sites', scriptData.sitesPlaceholder, '#mirror-site-filter-all' );

		const mirrorForm = $( '#mirror-select-event-codes' ).closest( 'form' );

		mirrorForm.on( 'change', 'input[name="mirror[filter]"], #mirror-select-event-codes, #mirror-select-except-codes', () => {
			validateEventCodeFilter( ! $( '#wsal-mirror-event-codes-warning' ).prop( 'hidden' ) );
		});
		mirrorForm.on( 'submit', ( event ) => {
			if ( ! validateEventCodeFilter( true ) ) {
				event.preventDefault();
				$( '#mirror-filter-event-codes' ).trigger( 'focus' );
			}
		});

		validateEventCodeFilter();

		/**
		 * Toggle mirror state.
		 */
		jQuery( '.wsal-mirror-toggle' ).click( function( event ) {
			var mirrorName = '';
			var toggleNonce = '';
			var toggleBtn = '';
			var mirrorState = '';
			event.preventDefault();

			toggleBtn = jQuery( this );
			mirrorName = toggleBtn.data( 'mirror' );
			toggleNonce = toggleBtn.data( 'nonce' );
			mirrorState = toggleBtn.data( 'state' );

			if ( 'Enable' === toggleBtn.text() ) {
				toggleBtn.text( scriptData.enabling );
			} else {
				toggleBtn.text( scriptData.disabling );
			}

			// Ajax request to test connection.
			jQuery.ajax({
				type: 'POST',
				url: scriptData.ajaxURL,
				async: true,
				dataType: 'json',
				data: {
					action: 'wsal_toggle_mirror_state',
					nonce: toggleNonce,
					mirror: mirrorName,
					state: mirrorState
				},
				success: function( data ) {
					if ( data.success ) {
						toggleBtn.text( data.button );
						toggleBtn.data( 'state', data.state );
					} else {
						console.log( data.message );
					}
				},
				error: function( xhr, textStatus, error ) {
					toggleBtn.val( 'Failed!' );
					console.log( xhr.statusText );
					console.log( textStatus );
					console.log( error );
				}
			});
		});

		/**
		 * Delete Mirror.
		 */
		jQuery( '.wsal-mirror-delete' ).click( function( event ) {
			var mirrorName = '';
			var deleteMirrorNonce = '';
			var deleteMirrorBtn = '';
			event.preventDefault();

			// Delete confirmation.
			if ( ! confirm( scriptData.confirmDelMirror ) ) {
				return;
			}

			deleteMirrorBtn = jQuery( this );
			deleteMirrorBtn.text( scriptData.deleting );
			mirrorName = deleteMirrorBtn.data( 'mirror' );
			deleteMirrorNonce = deleteMirrorBtn.data( 'nonce' );

			// Ajax request to delete mirror.
			jQuery.ajax({
				type: 'POST',
				url: scriptData.ajaxURL,
				async: true,
				dataType: 'json',
				data: {
					action: 'wsal_delete_mirror',
					nonce: deleteMirrorNonce,
					mirror: mirrorName
				},
				success: function( data ) {
					if ( data.success ) {
						location.reload();
					} else {
						console.log( data.message );
					}
				},
				error: function( xhr, textStatus, error ) {
					deleteMirrorBtn.val( 'Failed!' );
					console.log( xhr.statusText );
					console.log( textStatus );
					console.log( error );
				}
			});
		});

		/**
		 * Run Mirror Manually.
		 */
		jQuery( '.wsal-mirror-run-now' ).click( function( event ) {
			var mirrorRunBtn = jQuery( this );
			mirrorRunBtn.html( scriptData.mirrorInProgress );
			mirrorRunBtn.attr( 'disabled', true );
			event.preventDefault();

			// Ajax request to run mirror manually.
			jQuery.ajax({
				type: 'POST',
				url: ajaxurl,
				async: true,
				dataType: 'json',
				data: {
					action: 'wsal_run_mirror',
					wpnonce: mirrorRunBtn.data( 'nonce' ),
					mirror: mirrorRunBtn.data( 'mirror' )
				},
				success: function( data ) {
					if ( data.success ) {
						mirrorRunBtn.html( scriptData.mirrorComplete );
					} else {
						mirrorRunBtn.html( scriptData.mirrorFailed );
						console.log( data.message );
					}
				},
				error: function( xhr, textStatus, error ) {
					mirrorRunBtn.html( scriptData.mirrorFailed );
					console.log( xhr.statusText );
					console.log( textStatus );
					console.log( error );
				}
			});
		});

		$('input[data-required="yes"]').on('change keyup paste', function () {
			if (this.value.length === 0 ) {
				showErrors(this);
			} else {
			  hideErrors(this);
      }
		});

		// Mirror name pattern detection.
		$( '#mirror-name' ).on( 'change keyup paste', function() {
			matchNamePattern( this, 'mirror' );
		});

		// Mirror tag pattern detection.
		$( '#tags' ).on( 'change keyup paste', function() {
			const tagValue = $( this ).val();

			if ( '' === tagValue ) {
				hideErrors( this );
				return;
			}

			scriptData.validators.validateRegExp( this, /^[a-z\d_-]+$/i );
		});

		function hideErrors(inputStr) {
			var inputError = $( inputStr ).parent().find( 'span.error' );

			// Hide error.
			inputError.hide();

			if ( '' !== scriptData.mirror ) {
				configSaveBtn.removeAttr( 'disabled' ); // Remove configure save btn disabled attribute.
			} else {
				wizardNext.removeAttr( 'disabled' ); // Remove wizard next btn disabled attribute.
			}
		}

		function showErrors( inputStr ) {
			var inputError = $( inputStr ).parent().find( 'span.error' );

			inputError.show();
			if ( '' !== scriptData.connection || '' !== scriptData.mirror ) {
				configSaveBtn.attr( 'disabled', 'disabled' );
			} else {
				wizardNext.attr( 'disabled', 'disabled' );
			}
		}

		scriptData.validators.validateRegExp = function(inputStr, strPattern, partialMatchAllowed = false ) {

			hideErrors(inputStr);

			var searchName = $( inputStr ).val();
			var matches = searchName.match(strPattern);
			if ( matches !== null ) {
				if (partialMatchAllowed) {
					return;
				}

				if (matches[0] === searchName) {
					return;
				}
			}

			showErrors(inputStr);
		}

		/**
		 * Wizard Name Pattern Match.
		 *
		 * @param {element} wizardNameInput - Wizard Name Element.
		 * @param {string}  nameType        - Wizard Type.
		 */
		function matchNamePattern( wizardNameInput, nameType ) {
			var searchName = $( wizardNameInput ).val();
			var wizardNameError = $( wizardNameInput ).parent().find( 'span.error' );
			var nameLength = searchName.length;
			var namePattern = /^[a-z\d\_]+$/i; // Upper and lower case alphabets, numbers, and underscore allowed.

			// Hide wizard name error.
			wizardNameError.hide();

			// Configure connection/mirror view.
			if ( '' !== scriptData.mirror ) {
				configSaveBtn.removeAttr( 'disabled' );
			} else {
					wizardNext.removeAttr( 'disabled' ); // Remove wizard next btn disabled attribute.
			}

			if (typeof excludeNames !== 'undefined' && excludeNames.length) {
				if (excludeNames.includes(searchName)) {
					if ( '' !== scriptData.mirror ) {
						configSaveBtn.attr( 'disabled', 'disabled' );
					} else {
						wizardNext.attr( 'disabled', 'disabled' );
					}
					wizardNameError.show();
				}
			}

			if ( ( nameLength && ! namePattern.test( searchName ) ) || 25 < nameLength ) {
				wizardNameError.show();

				// Configure mirror view.
				if ( '' !== scriptData.mirror ) {
					configSaveBtn.attr( 'disabled', 'disabled' );
				} else {
					// Wizard mirror view.
					if ( 'mirror' === nameType ) {
						wizardNext.attr( 'disabled', 'disabled' );
					}
				}
			}
			if (!nameLength) {
				configSaveBtn.attr( 'disabled', 'disabled' );
				wizardNameError.show();
			}
		}
	});
}( jQuery ) );
