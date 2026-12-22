/**
 * Relevant Animations: picking an element on a page of the site, inside the
 * rule form's window (Relevant_Animations_Picker, assets/js/picker-modal.js).
 *
 * What is under the pointer lights up; a click does not follow links or
 * send forms, it picks the element: its selector — "all like it" (its tag
 * and lasting classes, with a parent's when it has none) or "only this one"
 * (an id, or the path to it) — goes to the form, and everything that
 * selector finds is outlined. The form may send a selector typed by hand
 * (outlined and counted), the other way to make it, or a rule to try on
 * those elements (animate.js). Messages only from the form's own window and
 * address (relevantAnimationsPicking.admin), and only to it.
 */
( function () {
	'use strict';

	var config = window.relevantAnimationsPicking || {};
	// Classes that come and go (states, animations, sliders) or are made per element.
	var PASSING = /^(rlan-|wd-animation|wd-parallax|wpb_animate|wpb_start_animation|animated$|animate__|elementor-invisible|is-|has-|active$|current|hover|focus|selected|open$|opened|lazy|loaded|swiper-slide-)/;
	var MAX_BOXES = 100;
	var state = { picked: null, mode: 'all', selector: '', hover: null, boxes: [], waiting: false };

	function send( message ) {
		message.rlan = 'picker';
		window.parent.postMessage( message, config.admin );
	}

	function find( selector ) {
		try {
			return Array.prototype.slice.call( document.querySelectorAll( selector ) );
		} catch ( error ) {
			return null;
		}
	}

	// Kept as it is in a selector the server takes: no escaping needed, nothing made per element.
	function lasting( name ) {
		return !! name && CSS.escape( name ) === name && ! PASSING.test( name ) && ! /\d{3,}/.test( name ) && ! /-$/.test( name );
	}

	function idOf( element ) {
		var id = element.id;
		return lasting( id ) && document.querySelectorAll( '#' + id ).length === 1 ? '#' + id : '';
	}

	function part( element ) {
		var classes = Array.prototype.filter.call( element.classList, lasting ).slice( 0, 3 );
		return element.tagName.toLowerCase() + classes.map( function ( name ) {
			return '.' + name;
		} ).join( '' );
	}

	function hasClasses( element ) {
		return part( element ).indexOf( '.' ) !== -1;
	}

	function allLikeIt( element ) {
		if ( hasClasses( element ) ) {
			return part( element );
		}
		for ( var parent = element.parentElement, up = 0; parent && parent !== document.body && up < 5; parent = parent.parentElement, up++ ) {
			if ( idOf( parent ) || hasClasses( parent ) ) {
				return ( idOf( parent ) || part( parent ) ) + ' ' + part( element );
			}
		}
		return part( element );
	}

	// Its place among the brothers of its tag, when it has some.
	function placed( element ) {
		var same = Array.prototype.filter.call( element.parentElement.children, function ( brother ) {
			return brother.tagName === element.tagName;
		} );
		return same.length > 1 ? part( element ) + ':nth-of-type(' + ( same.indexOf( element ) + 1 ) + ')' : part( element );
	}

	function onlyThisOne( element ) {
		var path = [];
		for ( var node = element; node && node !== document.body && node.parentElement; node = node.parentElement ) {
			var id = idOf( node );
			path.unshift( id || placed( node ) );
			var found = find( path.join( ' > ' ) ) || [];
			if ( id || ( found.length === 1 && found[ 0 ] === element ) ) {
				break;
			}
		}
		return path.join( ' > ' );
	}

	function box( kind ) {
		var element = document.createElement( 'div' );
		element.className = 'rlan-picker-' + kind;
		element.hidden = true;
		document.body.appendChild( element );
		return element;
	}

	function cover( element, target ) {
		var rect = target.getBoundingClientRect();
		element.style.top = rect.top + 'px';
		element.style.left = rect.left + 'px';
		element.style.width = rect.width + 'px';
		element.style.height = rect.height + 'px';
		element.hidden = false;
	}

	function outline( found ) {
		state.boxes.forEach( function ( each ) {
			each.element.remove();
		} );
		state.boxes = ( found || [] ).slice( 0, MAX_BOXES ).map( function ( target ) {
			var element = box( 'match' );
			cover( element, target );
			return { element: element, target: target };
		} );
	}

	// Who animates it too, by Relevant_Animations_Theme: a name, or ''.
	function themeOf( element ) {
		var hit = ( config.theme || [] ).filter( function ( item ) {
			try {
				return !! element.closest( item[ 0 ] );
			} catch ( error ) {
				return false;
			}
		} );
		return hit.length ? hit[ 0 ][ 1 ] : '';
	}

	// Outlined and counted: how many, how many the theme animates too, and whose.
	function mark( selector ) {
		var found = selector ? find( selector ) : [];
		var names = [];
		var themed = ( found || [] ).filter( function ( element ) {
			var name = themeOf( element );
			if ( name && names.indexOf( name ) === -1 ) {
				names.push( name );
			}
			return '' !== name;
		} );
		state.selector = selector;
		outline( found );
		return { count: null === found ? -1 : found.length, themed: themed.length, names: names };
	}

	function pick( element ) {
		state.picked = element;
		var selector = 'one' === state.mode ? onlyThisOne( element ) : allLikeIt( element );
		var result = mark( selector );
		result.type = 'picked';
		result.selector = selector;
		send( result );
	}

	function pickable( element ) {
		return element && element.nodeType === 1 && element !== document.documentElement && element !== document.body && ! /^rlan-picker-/.test( element.className );
	}

	function onPointer( event ) {
		state.hover.hidden = ! pickable( event.target );
		if ( pickable( event.target ) ) {
			cover( state.hover, event.target );
		}
	}

	function onClick( event ) {
		event.preventDefault();
		event.stopPropagation();
		if ( pickable( event.target ) ) {
			pick( event.target );
		}
	}

	function follow() {
		if ( state.waiting ) {
			return;
		}
		state.waiting = true;
		window.requestAnimationFrame( function () {
			state.waiting = false;
			state.boxes.forEach( function ( each ) {
				cover( each.element, each.target );
			} );
		} );
	}

	function tryRule( rule ) {
		var found = find( state.selector ) || [];
		if ( rule.children ) {
			found = found.reduce( function ( all, parent ) {
				return all.concat( Array.prototype.slice.call( parent.children ) );
			}, [] );
		}
		// As on the site: what the theme animates is left to it.
		if ( 'skip' === rule.theme ) {
			found = found.filter( function ( element ) {
				return '' === themeOf( element );
			} );
		}
		outline( [] );
		if ( found[ 0 ] ) {
			found[ 0 ].scrollIntoView( { block: 'center' } );
		}
		window.relevantAnimations.show( found, rule );
	}

	function onMessage( event ) {
		var message = event.data || {};
		if ( event.source !== window.parent || event.origin !== config.admin || 'picker' !== message.rlan ) {
			return;
		}
		if ( 'mode' === message.type ) {
			state.mode = 'one' === message.mode ? 'one' : 'all';
			if ( state.picked ) {
				pick( state.picked );
			}
		} else if ( 'selector' === message.type ) {
			var result = mark( String( message.selector || '' ) );
			result.type = 'count';
			send( result );
		} else if ( 'try' === message.type && message.rule && window.relevantAnimations ) {
			tryRule( message.rule );
		}
	}

	function start() {
		if ( window.parent === window || ! config.admin ) {
			return;
		}
		state.hover = box( 'hover' );
		document.documentElement.classList.add( 'rlan-picking' );
		document.addEventListener( 'mouseover', onPointer, true );
		document.addEventListener( 'click', onClick, true );
		document.addEventListener( 'submit', onClick, true );
		document.addEventListener( 'mouseleave', function () {
			state.hover.hidden = true;
		} );
		window.addEventListener( 'scroll', follow, { passive: true } );
		window.addEventListener( 'resize', follow );
		// Escape here, where the window's own key does not reach: the form closes it.
		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				send( { type: 'close' } );
			}
		} );
		window.addEventListener( 'message', onMessage );
		send( { type: 'ready' } );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
