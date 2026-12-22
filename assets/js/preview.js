/**
 * Relevant Animations: a rule's live preview (views/rule-preview.php), beside
 * the settings as in Relevant Slider.
 *
 * The preview's page (views/preview-frame.php, the site's animation files)
 * is drawn in an iframe at the chosen device's screen size, inside the
 * device's drawing, and scaled down to the column. The rule of the form as
 * it is now, made the way the site gets it (Relevant_Animations_Frontend::
 * for_script(), the behaviours from window.relevantAnimationsPreviewData),
 * plays on the sample of its element type: once the page is there, after
 * each change of the animation's settings, on another device and on
 * "Play again" — unless the rule is not for that device (Devices).
 * window.relevantAnimationsFormRule() gives the same rule to the picker's
 * "Try here" (assets/js/picker-modal.js).
 */
( function () {
	'use strict';

	var data = window.relevantAnimationsPreviewData || { behaviours: {}, easings: {}, sizes: {}, drawings: {} };
	var DEVICE_KEY = 'relevantAnimationsPreviewDevice';
	// The fields that change how it plays; the others (selector, pages…) do not.
	var SETTINGS = [ 'type', 'children', 'theme', 'animation', 'distance', 'strength', 'duration', 'delay', 'easing', 'stagger' ];
	var state = { device: 'desktop', ready: false, playing: [], timer: null };

	function field( name ) {
		return document.getElementById( 'rlan-' + name );
	}

	function part( name ) {
		return document.getElementById( 'rlan-preview-' + name );
	}

	// A number field as the server keeps it: within its bounds.
	function number( name ) {
		var input = field( name );
		var value = parseInt( input.value, 10 );
		var min = parseInt( input.min, 10 );
		var max = parseInt( input.max, 10 );
		value = isNaN( value ) ? min || 0 : value;
		return Math.min( isNaN( max ) ? value : max, Math.max( isNaN( min ) ? value : min, value ) );
	}

	function formRule() {
		var type = field( 'type' ).value;
		var animation = field( 'animation' ).value;
		var behaviour = ( data.behaviours[ type ] || {} )[ animation ] || { kind: 'enter', fades: true, split: '' };
		var easing = field( 'easing' ).value;
		return {
			id: 'preview',
			selector: field( 'selector' ).value,
			type: type,
			animation: animation,
			kind: behaviour.kind,
			split: behaviour.split,
			fades: behaviour.fades,
			distance: number( 'distance' ),
			strength: number( 'strength' ),
			duration: number( 'duration' ),
			delay: number( 'delay' ),
			easing: data.easings[ easing ] || 'ease-out',
			easingName: easing,
			stagger: number( 'stagger' ),
			children: field( 'children' ).checked,
			theme: field( 'theme' ).value,
			trigger: 'load',
			repeat: false,
			threshold: 0,
			devices: [ 'all' ]
		};
	}

	function frame() {
		return part( 'frame' );
	}

	// Is the rule for the device shown (its box in Devices ticked)?
	function forThisDevice() {
		var box = document.querySelector( '#rlan-devices input[value="' + state.device + '"]' );
		return ! box || box.checked;
	}

	// The sample's elements the rule would take: those its selector finds, or what is inside them.
	function targets( sample, rule ) {
		var found = Array.prototype.slice.call( sample.querySelectorAll( '[data-rlan-target]' ) );
		if ( ! rule.children ) {
			return found;
		}
		return found.reduce( function ( all, element ) {
			return all.concat( Array.prototype.slice.call( element.children ) );
		}, [] );
	}

	function play() {
		var page = frame().contentWindow;
		if ( ! state.ready || ! page || ! page.relevantAnimations ) {
			return;
		}
		var rule = formRule();
		var doc = page.document;
		var sample = doc.querySelector( '[data-rlan-sample="' + rule.type + '"]' );
		page.relevantAnimations.clear( state.playing );
		doc.querySelectorAll( '[data-rlan-sample]' ).forEach( function ( each ) {
			each.hidden = each !== sample;
		} );
		doc.querySelector( '.rlan-frame' ).classList.toggle( 'is-scroll', 'scroll' === rule.kind );
		state.playing = sample && forThisDevice() ? targets( sample, rule ) : [];
		part( 'off' ).hidden = forThisDevice();
		part( 'scroll' ).hidden = 'scroll' !== rule.kind || ! forThisDevice();
		part( 'empty' ).hidden = ! sample || ! forThisDevice() || state.playing.length > 0;
		page.relevantAnimations.show( state.playing, rule );
		if ( 'scroll' === rule.kind && sample ) {
			sample.scrollIntoView( { block: 'center' } );
		}
	}

	function soon() {
		window.clearTimeout( state.timer );
		state.timer = window.setTimeout( play, 300 );
	}

	function onChange( event ) {
		var target = event.target || {};
		var name = target.id ? target.id.replace( /^rlan-/, '' ) : '';
		if ( SETTINGS.indexOf( name ) !== -1 || ( target.closest && target.closest( '#rlan-devices' ) ) ) {
			soon();
		}
	}

	// The device's place and size: px of the screen per unit of its drawing.
	function placing( device ) {
		var size = data.sizes[ device ];
		var drawing = data.drawings[ device ];
		var unit = size[ 0 ] / drawing.screen[ 2 ];
		return { size: size, drawing: drawing, unit: unit, outer: [ drawing.width * unit, drawing.height * unit ] };
	}

	// Drawn at the device's size, scaled down: all of it in the column and in the window.
	function fit() {
		var place = placing( state.device );
		var stage = part( 'stage' );
		var image = document.querySelector( '.rlan-preview__device[data-device="' + state.device + '"]' );
		// Stuck below the admin bar: the bar, its padding and the notes above it.
		var room = Math.max( 300, window.innerHeight - 150 );
		var scale = Math.min( 1, stage.clientWidth / place.outer[ 0 ], room / place.outer[ 1 ] );
		var left = Math.max( 0, ( stage.clientWidth - place.outer[ 0 ] * scale ) / 2 );
		var style = frame().style;
		style.width = place.size[ 0 ] + 'px';
		style.height = place.size[ 1 ] + 'px';
		style.transform = 'scale(' + scale + ')';
		style.left = ( left + place.drawing.screen[ 0 ] * place.unit * scale ) + 'px';
		style.top = ( place.drawing.screen[ 1 ] * place.unit * scale ) + 'px';
		style.borderRadius = ( place.drawing.radius * place.unit ) + 'px';
		document.querySelectorAll( '.rlan-preview__device' ).forEach( function ( each ) {
			each.hidden = each !== image;
		} );
		image.style.left = left + 'px';
		image.style.width = ( place.outer[ 0 ] * scale ) + 'px';
		image.style.height = ( place.outer[ 1 ] * scale ) + 'px';
		document.getElementById( 'rlan-preview' ).classList.add( 'rlan-preview--device' );
		stage.style.height = Math.ceil( place.outer[ 1 ] * scale ) + 'px';
	}

	function choose( device ) {
		if ( ! data.sizes[ device ] ) {
			return;
		}
		state.device = device;
		try {
			window.localStorage.setItem( DEVICE_KEY, device );
		} catch ( error ) {}
		document.querySelectorAll( '.rlan-segmented__btn[data-device]' ).forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', button.getAttribute( 'data-device' ) === device ? 'true' : 'false' );
		} );
		fit();
		play();
	}

	function lastDevice() {
		try {
			return window.localStorage.getItem( DEVICE_KEY ) || 'desktop';
		} catch ( error ) {
			return 'desktop';
		}
	}

	window.relevantAnimationsFormRule = formRule;
	// The editor, when another element is chosen.
	window.relevantAnimationsPreview = { play: soon };

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.querySelector( '.rlan-edit__form' );
		if ( ! document.getElementById( 'rlan-preview' ) || ! form ) {
			return;
		}
		part( 'calm' ).hidden = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		form.addEventListener( 'change', onChange );
		form.addEventListener( 'input', onChange );
		part( 'play' ).addEventListener( 'click', play );
		document.querySelectorAll( '.rlan-segmented__btn[data-device]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				choose( button.getAttribute( 'data-device' ) );
			} );
		} );
		window.addEventListener( 'resize', fit );
		// Its column shown (an element chosen) or narrower or wider: drawn again.
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( fit ).observe( part( 'stage' ) );
		}
		frame().addEventListener( 'load', function () {
			state.ready = true;
			play();
		} );
		choose( lastDevice() );
		// Loaded before this ran: no load event to come.
		if ( frame().contentDocument && 'complete' === frame().contentDocument.readyState && frame().contentWindow.relevantAnimations ) {
			state.ready = true;
			play();
		}
	} );
}() );
