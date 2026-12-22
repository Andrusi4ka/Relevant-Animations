/**
 * Relevant Animations: Parallax for images (window.relevantAnimationsParallax,
 * called by assets/js/animate.js for a rule of the kind "scroll").
 *
 * The picture is made bigger by "strength" and moves up and down inside its
 * own box as the page scrolls, slower than the page: higher in its box while
 * the box is low in the window, lower once it has gone up. What would stick out of the
 * box is cut off (clip-path), so the box never shows a gap and the layout
 * stays as it was. Only the pictures in or near the window are moved, once a
 * frame at most. Returns a function that stops it.
 */
( function () {
	'use strict';

	function clamp( value ) {
		return Math.min( 1, Math.max( 0, value ) );
	}

	function Parallax( elements, rule ) {
		var scale = 1 + rule.strength / 100;
		var side = ( 1 - 1 / scale ) / 2 * 100;
		var shown = [];
		var waiting = false;

		// The box as the layout has it, without our move and size.
		function layoutBox( element ) {
			var rect = element.getBoundingClientRect();
			var height = rect.height / scale;
			var shift = element.rlanShift || 0;
			return { top: rect.top + rect.height / 2 - shift - height / 2, height: height };
		}

		function place( element ) {
			var box = layoutBox( element );
			var screen = window.innerHeight;
			// 0: the box's top at the window's bottom; 1: its bottom at the window's top.
			var progress = clamp( ( screen - box.top ) / ( screen + box.height ) );
			var shift = ( progress - 0.5 ) * ( scale - 1 ) * box.height;
			var cut = box.height ? shift / ( scale * box.height ) * 100 : 0;
			element.rlanShift = shift;
			element.style.setProperty( 'scale', String( scale ) );
			element.style.setProperty( 'translate', '0 ' + shift.toFixed( 2 ) + 'px' );
			element.style.setProperty( 'clip-path', 'inset(' + ( side - cut ).toFixed( 3 ) + '% ' + side.toFixed( 3 ) + '% ' + ( side + cut ).toFixed( 3 ) + '% ' + side.toFixed( 3 ) + '%)' );
		}

		function update() {
			waiting = false;
			shown.forEach( place );
		}

		function soon() {
			if ( ! waiting ) {
				waiting = true;
				window.requestAnimationFrame( update );
			}
		}

		function track( entries ) {
			entries.forEach( function ( entry ) {
				var at = shown.indexOf( entry.target );
				if ( entry.isIntersecting && at === -1 ) {
					shown.push( entry.target );
				} else if ( ! entry.isIntersecting && at !== -1 ) {
					shown.splice( at, 1 );
				}
			} );
			soon();
		}

		var observer = null;
		if ( ! ( 'IntersectionObserver' in window ) ) {
			shown = elements.slice();
		} else {
			observer = new IntersectionObserver( track, { rootMargin: '20% 0px 20% 0px' } );
			elements.forEach( function ( element ) {
				observer.observe( element );
			} );
		}
		window.addEventListener( 'scroll', soon, { passive: true } );
		window.addEventListener( 'resize', soon );
		elements.forEach( place );

		// Taken off: the pictures as the theme made them (the rule's preview starts it again).
		return function stop() {
			if ( observer ) {
				observer.disconnect();
			}
			window.removeEventListener( 'scroll', soon );
			window.removeEventListener( 'resize', soon );
			shown = [];
			elements.forEach( function ( element ) {
				[ 'scale', 'translate', 'clip-path' ].forEach( function ( name ) {
					element.style.removeProperty( name );
				} );
				element.rlanShift = 0;
			} );
		};
	}

	window.relevantAnimationsParallax = Parallax;
}() );
