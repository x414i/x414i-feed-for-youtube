( function() {
	function initPreview() {
		var container = document.getElementById( 'x414iyf_preview_container' );
		var card = document.getElementById( 'x414iyf_preview_card' );
		var title = document.getElementById( 'x414iyf_preview_title' );
		var date = document.getElementById( 'x414iyf_preview_date' );
		var icon = document.getElementById( 'x414iyf_preview_icon' );

		var inputGapDesktop = document.getElementById( 'x414iyf_gap_desktop' );
		var inputRadius = document.getElementById( 'x414iyf_border_radius' );
		var inputTitleSize = document.getElementById( 'x414iyf_title_size' );
		var inputTitleWeight = document.getElementById( 'x414iyf_title_weight' );
		var inputTitleColor = document.getElementById( 'x414iyf_title_color' );
		var inputDateColor = document.getElementById( 'x414iyf_date_color' );
		var inputCardBg = document.getElementById( 'x414iyf_card_bg' );
		var inputContentBg = document.getElementById( 'x414iyf_content_bg' );
		var inputIconColor = document.getElementById( 'x414iyf_icon_color' );
		var inputIconBg = document.getElementById( 'x414iyf_icon_bg' );
		var selectTemplate = document.getElementById( 'x414iyf_template' );
		var inputFontFamily = document.getElementById( 'x414iyf_font_family' );
		var inputPadding = document.getElementById( 'x414iyf_padding' );
		var inputMaxWidth = document.getElementById( 'x414iyf_max_width' );
		var toggleTitle = document.getElementById( 'x414iyf_show_title' );
		var toggleDate = document.getElementById( 'x414iyf_show_date' );
		var toggleIcon = document.getElementById( 'x414iyf_show_icon' );

		if ( ! container ) {
			return;
		}

		function updateProperty( element, property, value ) {
			if ( element ) {
				element.style.setProperty( property, value );
			}
		}

		if ( inputGapDesktop ) {
			inputGapDesktop.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-gap-desk', event.target.value + 'px' );
			} );
		}

		if ( inputRadius ) {
			inputRadius.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-radius', event.target.value + 'px' );
			} );
		}

		if ( inputTitleSize ) {
			inputTitleSize.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-title-size', event.target.value + 'px' );
			} );
		}

		if ( inputTitleWeight ) {
			inputTitleWeight.addEventListener( 'change', function( event ) {
				updateProperty( container, '--ytb-title-weight', event.target.value );
			} );
		}

		if ( inputTitleColor ) {
			inputTitleColor.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-title-color', event.target.value );
			} );
		}

		if ( inputDateColor ) {
			inputDateColor.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-date-color', event.target.value );
			} );
		}

		if ( inputCardBg ) {
			inputCardBg.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-card-bg', event.target.value );
			} );
		}

		if ( inputContentBg ) {
			inputContentBg.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-content-bg', event.target.value );
			} );
		}

		if ( inputIconColor ) {
			inputIconColor.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-icon-color', event.target.value );
			} );
		}

		if ( inputIconBg ) {
			inputIconBg.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-icon-bg', event.target.value );
			} );
		}

		if ( selectTemplate ) {
			selectTemplate.addEventListener( 'change', function( event ) {
				container.className = 'x414iyf-template-' + event.target.value;
			} );
		}

		if ( inputFontFamily ) {
			inputFontFamily.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-font-family', event.target.value );
			} );
		}

		if ( inputPadding ) {
			inputPadding.addEventListener( 'input', function( event ) {
				updateProperty( container, '--ytb-padding', event.target.value );
			} );
		}

		if ( inputMaxWidth ) {
			inputMaxWidth.addEventListener( 'input', function( event ) {
				container.style.maxWidth = event.target.value;
			} );
		}

		if ( toggleTitle && title ) {
			toggleTitle.addEventListener( 'change', function( event ) {
				title.style.display = event.target.checked ? 'block' : 'none';
			} );
		}

		if ( toggleDate && date ) {
			toggleDate.addEventListener( 'change', function( event ) {
				date.style.display = event.target.checked ? 'block' : 'none';
			} );
		}

		if ( toggleIcon && icon ) {
			toggleIcon.addEventListener( 'change', function( event ) {
				icon.style.display = event.target.checked ? 'flex' : 'none';
			} );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initPreview );
	} else {
		initPreview();
	}
} )();
