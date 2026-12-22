/**
 * Relevant Animations on the site: plays the rules of the page
 * (window.relevantAnimationsConfig, from Relevant_Animations_Frontend).
 *
 * For each rule on this device: find its elements (or their children),
 * put each one at the animation's start (data-rlan, timing in --rlan-*
 * variables, assets/css/animate.css), then add rlan-in when it comes into
 * view or as the page opens. Several elements that start together go one
 * after another ("stagger"). Played once, an animation that brings the
 * element in (kind "enter") takes all of it off again and leaves the element
 * as the theme made it (data-rlan-done); one that ends elsewhere ("keep": Ken
 * Burns) stays there. With "Repeat" it goes back to its start whenever it
 * leaves the window. Parallax ("scroll") has no start: it follows the
 * scroll (assets/js/parallax.js). Text rules hand the element to
 * assets/js/text.js at each step (cut into words, count up, underline).
 *
 * Nothing moves for visitors who asked their system for less motion. An
 * element is taken by the first rule that finds it. An element the theme
 * animates too (or inside one it animates: config.theme) is left to the
 * theme when the rule says "skip"; who may change the rules hears of it in
 * the console. No libraries.
 *
 * window.relevantAnimations.show() / .clear(): the same animations for the
 * rule form's preview (assets/js/preview.js) and the picker's "Try here".
 */
( function () {
	'use strict';

	var config = window.relevantAnimationsConfig || { rules: [] };
	var root = document.documentElement;

	window.relevantAnimationsStarted = true;

	function onThisDevice( rule ) {
		return rule.devices.some( function ( query ) {
			return window.matchMedia( query ).matches;
		} );
	}

	function find( selector ) {
		try {
			return Array.prototype.slice.call( document.querySelectorAll( selector ) );
		} catch ( error ) {
			// Not a selector this browser reads: the rule finds nothing.
			return [];
		}
	}

	function isFree( element ) {
		return ! element.hasAttribute( 'data-rlan' ) && ! element.hasAttribute( 'data-rlan-done' );
	}

	// What the theme animates itself (Relevant_Animations_Theme): [ selector, name ] each.
	var THEME = ( config.theme || [] ).map( function ( item ) {
		return item[ 0 ];
	} ).join( ', ' );

	// The theme animates it too: it, or one of its parents.
	function themed( element ) {
		try {
			return '' !== THEME && !! element.closest( THEME );
		} catch ( error ) {
			return false;
		}
	}

	// For who may change the rules only: what a rule left to the theme.
	function report( rule, skipped ) {
		if ( config.report && skipped.length && window.console ) {
			window.console.info( 'Relevant Animations: the rule "' + rule.selector + '" skipped ' + skipped.length + ' element(s) the theme animates itself (its "When the theme animates it too" setting).', skipped );
		}
	}

	function elementsOf( rule ) {
		var found = find( rule.selector );
		if ( rule.children ) {
			found = found.reduce( function ( all, parent ) {
				return all.concat( Array.prototype.slice.call( parent.children ) );
			}, [] );
		}
		found = found.filter( isFree );
		if ( 'skip' !== rule.theme ) {
			return found;
		}
		report( rule, found.filter( themed ) );
		return found.filter( function ( element ) {
			return ! themed( element );
		} );
	}

	var VARIABLES = [ '--rlan-duration', '--rlan-easing', '--rlan-distance', '--rlan-strength', '--rlan-inset', '--rlan-delay', '--rlan-stagger' ];

	// The text animations' helper, for a text rule (null when its file is not on the page).
	function textKit( rule ) {
		return 'text' === rule.type ? window.relevantAnimationsText || null : null;
	}

	// The inset that keeps a picture grown by "strength" within its own box: a zoom inside the frame.
	function frameInset( strength ) {
		return ( ( 1 - 1 / ( 1 + strength / 100 ) ) / 2 * 100 ).toFixed( 3 ) + '%';
	}

	function prepare( element, rule ) {
		element.rlanRule = rule;
		element.rlanRound = ( element.rlanRound || 0 ) + 1;
		element.setAttribute( 'data-rlan', rule.animation );
		element.setAttribute( 'data-rlan-rule', rule.id );
		if ( rule.fades ) {
			element.setAttribute( 'data-rlan-fade', '' );
		}
		element.style.setProperty( '--rlan-strength', String( rule.strength / 100 ) );
		element.style.setProperty( '--rlan-inset', frameInset( rule.strength ) );
		element.style.setProperty( '--rlan-duration', rule.duration + 'ms' );
		element.style.setProperty( '--rlan-easing', rule.easing );
		element.style.setProperty( '--rlan-distance', rule.distance + 'px' );
		// A text cut into words takes longer: its last word starts later.
		element.rlanExtra = textKit( rule ) ? textKit( rule ).prepare( element, rule ) : 0;
	}

	// At the start at once, not by a transition to it: one layout for all of them.
	function takeStart( elements, rule ) {
		elements.forEach( function ( element ) {
			element.style.setProperty( 'transition', 'none' );
			prepare( element, rule );
		} );
		if ( elements.length ) {
			void elements[ 0 ].offsetWidth;
		}
		elements.forEach( function ( element ) {
			element.style.removeProperty( 'transition' );
		} );
	}

	// Played once: back to how the theme made it, with nothing of ours left.
	function release( element, rule ) {
		if ( textKit( rule ) ) {
			textKit( rule ).release( element, rule );
		}
		element.removeAttribute( 'data-rlan' );
		element.removeAttribute( 'data-rlan-rule' );
		element.removeAttribute( 'data-rlan-fade' );
		element.classList.remove( 'rlan-in' );
		VARIABLES.forEach( function ( name ) {
			element.style.removeProperty( name );
		} );
		element.setAttribute( 'data-rlan-done', '' );
	}

	function play( element, rule, index ) {
		var wait = rule.delay + index * rule.stagger;
		element.style.setProperty( '--rlan-delay', wait + 'ms' );
		element.classList.add( 'rlan-in' );
		if ( textKit( rule ) ) {
			textKit( rule ).play( element, rule, wait );
		}
		if ( 'enter' === rule.kind && ! rule.repeat ) {
			// A timer rather than transitionend: that one never comes when nothing changes.
			element.rlanTimer = window.setTimeout( function () {
				release( element, rule );
			}, wait + rule.duration + ( element.rlanExtra || 0 ) + 50 );
		}
	}

	function rewind( element, rule ) {
		element.style.setProperty( '--rlan-delay', '0ms' );
		element.classList.remove( 'rlan-in' );
		if ( textKit( rule ) ) {
			textKit( rule ).rewind( element, rule );
		}
	}

	function inPageOrder( a, b ) {
		return a.compareDocumentPosition( b ) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
	}

	function watch( elements, rule ) {
		var observer = new IntersectionObserver( function ( entries ) {
			var coming = [];
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					coming.push( entry.target );
				} else if ( rule.repeat ) {
					rewind( entry.target, rule );
				}
			} );
			coming.sort( inPageOrder ).forEach( function ( element, index ) {
				play( element, rule, index );
				if ( ! rule.repeat ) {
					observer.unobserve( element );
				}
			} );
		}, { rootMargin: '0px 0px -' + rule.threshold + '% 0px' } );
		elements.forEach( function ( element ) {
			observer.observe( element );
		} );
	}

	// Two frames: the start is painted before the move begins.
	function playNow( elements, rule ) {
		var rounds = elements.map( function ( element ) {
			return element.rlanRound;
		} );
		window.requestAnimationFrame( function () {
			window.requestAnimationFrame( function () {
				elements.forEach( function ( element, index ) {
					// Started again meanwhile (the preview): that newer start plays it.
					if ( element.rlanRound === rounds[ index ] ) {
						play( element, rule, index );
					}
				} );
			} );
		} );
	}

	function start( rule ) {
		if ( ! onThisDevice( rule ) ) {
			return;
		}
		var elements = elementsOf( rule );
		takeStart( elements, rule );
		if ( 'scroll' === rule.kind ) {
			if ( window.relevantAnimationsParallax ) {
				window.relevantAnimationsParallax( elements, rule );
			}
		} else if ( 'load' === rule.trigger || ! ( 'IntersectionObserver' in window ) ) {
			playNow( elements, rule );
		} else {
			watch( elements, rule );
		}
	}

	// Whatever an element did before: nothing of ours on it any more, free to be started again.
	function clear( element ) {
		window.clearTimeout( element.rlanTimer );
		if ( element.rlanRule && element.hasAttribute( 'data-rlan' ) ) {
			release( element, element.rlanRule );
		}
		element.removeAttribute( 'data-rlan-done' );
		element.rlanRule = null;
	}

	var stopScroll = null;

	// For the rule's preview and "Try here" (one at a time): play a rule on these elements now.
	window.relevantAnimations = {
		show: function ( elements, rule ) {
			window.relevantAnimations.clear( elements );
			takeStart( elements, rule );
			if ( 'scroll' !== rule.kind ) {
				playNow( elements, rule );
			} else if ( window.relevantAnimationsParallax ) {
				stopScroll = window.relevantAnimationsParallax( elements, rule );
			}
		},
		clear: function ( elements ) {
			if ( stopScroll ) {
				stopScroll();
				stopScroll = null;
			}
			elements.forEach( clear );
		}
	};

	function run() {
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			root.classList.remove( 'rlan-js' );
			return;
		}
		config.rules.forEach( start );
		// From now on the head's CSS hides nothing: an element added later just shows.
		root.classList.add( 'rlan-ready' );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', run );
	} else {
		run();
	}
}() );
