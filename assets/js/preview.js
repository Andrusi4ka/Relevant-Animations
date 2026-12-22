/**
 * Relevant Animations: a rule's live preview (views/rule-preview.php).
 *
 * Makes a rule of the form as it is now, the way the site gets it
 * (Relevant_Animations_Frontend::for_script(), with the behaviours from
 * window.relevantAnimationsPreviewData), and plays it with the site's own
 * animate.js on a sample of the element type: at the first sight of the
 * preview, after each change of the animation's settings, and on
 * "Play again". window.relevantAnimationsFormRule() gives the same rule to
 * the picker's "Try here" (assets/js/picker-modal.js).
 */
( function () {
	'use strict';

	var data = window.relevantAnimationsPreviewData || { behaviours: {}, easings: {} };
	// The fields that change how it plays; the others (selector, pages…) do not.
	var SETTINGS = [ 'type', 'children', 'animation', 'distance', 'strength', 'duration', 'delay', 'easing', 'stagger' ];
	var playing = [];
	var timer = null;

	function field( name ) {
		return document.getElementById( 'rlan-' + name );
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
		var rule = formRule();
		var sample = document.querySelector( '[data-rlan-sample="' + rule.type + '"]' );
		window.relevantAnimations.clear( playing );
		document.querySelectorAll( '[data-rlan-sample]' ).forEach( function ( each ) {
			each.hidden = each !== sample;
		} );
		playing = sample ? targets( sample, rule ) : [];
		document.getElementById( 'rlan-preview-scroll' ).hidden = 'scroll' !== rule.kind;
		document.getElementById( 'rlan-preview-empty' ).hidden = playing.length > 0;
		window.relevantAnimations.show( playing, rule );
	}

	function soon() {
		window.clearTimeout( timer );
		timer = window.setTimeout( play, 300 );
	}

	function onChange( event ) {
		var name = event.target && event.target.id ? event.target.id.replace( /^rlan-/, '' ) : '';
		if ( SETTINGS.indexOf( name ) !== -1 ) {
			soon();
		}
	}

	// The first time it comes into view: played for someone to see it.
	function playWhenSeen( preview ) {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			play();
			return;
		}
		var observer = new IntersectionObserver( function ( entries ) {
			if ( entries[ 0 ].isIntersecting ) {
				observer.disconnect();
				play();
			}
		}, { threshold: 0.3 } );
		observer.observe( preview );
	}

	window.relevantAnimationsFormRule = formRule;

	document.addEventListener( 'DOMContentLoaded', function () {
		var preview = document.getElementById( 'rlan-preview' );
		var form = document.querySelector( '.rlan-edit__form' );
		if ( ! preview || ! form || ! window.relevantAnimations ) {
			return;
		}
		// The type's own sample at once, played or not yet.
		document.querySelectorAll( '[data-rlan-sample]' ).forEach( function ( sample ) {
			sample.hidden = sample.getAttribute( 'data-rlan-sample' ) !== field( 'type' ).value;
		} );
		document.getElementById( 'rlan-preview-calm' ).hidden = ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		form.addEventListener( 'change', onChange );
		form.addEventListener( 'input', onChange );
		document.getElementById( 'rlan-preview-play' ).addEventListener( 'click', play );
		playWhenSeen( preview );
	} );
}() );
