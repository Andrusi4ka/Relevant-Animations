/**
 * Relevant Animations: the editor's tiles put in another order by their
 * handle (editor.js draws them). With a mouse or a finger (pointer
 * events): the tile follows, the others make room as it passes them; let
 * go, and the editor is told where from and where to. From the keyboard:
 * the arrows on a handle (with Alt or without) move its tile one place.
 *
 * window.relevantAnimationsDrag.attach( list, move ): move( from, to ).
 */
( function () {
	'use strict';

	var BACK = [ 'ArrowLeft', 'ArrowUp' ];
	var ON = [ 'ArrowRight', 'ArrowDown' ];

	function tiles( list ) {
		return Array.prototype.slice.call( list.children );
	}

	// The tile under the pointer, not the one dragged (it lets pointers through).
	function tileAt( list, x, y ) {
		var under = document.elementFromPoint( x, y );
		var tile = under && under.closest( '.rlan-tile' );
		return tile && tile.parentNode === list ? tile : null;
	}

	function follow( drag, event ) {
		var item = drag.item;
		var left = drag.left + event.clientX - drag.x;
		var top = drag.top + event.clientY - drag.y;
		item.style.translate = ( left - item.offsetLeft ) + 'px ' + ( top - item.offsetTop ) + 'px';
	}

	// Past another tile: the dragged one takes its place, the others move up.
	function makeRoom( drag, event ) {
		var over = tileAt( drag.list, event.clientX, event.clientY );
		var all = tiles( drag.list );
		if ( ! over || over === drag.item ) {
			return;
		}
		if ( all.indexOf( over ) > all.indexOf( drag.item ) ) {
			drag.list.insertBefore( drag.item, over.nextSibling );
		} else {
			drag.list.insertBefore( drag.item, over );
		}
	}

	function start( list, move, event ) {
		var item = event.target.closest( '.rlan-tile' );
		var drag = { list: list, item: item, from: tiles( list ).indexOf( item ), x: event.clientX, y: event.clientY, left: item.offsetLeft, top: item.offsetTop };
		// Followed on the document: the tile dragged lets pointers through, so
		// its handle cannot keep them.
		event.preventDefault();
		item.classList.add( 'is-dragging' );
		list.classList.add( 'is-sorting' );
		function onMove( moved ) {
			if ( moved.pointerId !== event.pointerId ) {
				return;
			}
			makeRoom( drag, moved );
			follow( drag, moved );
		}
		function onEnd() {
			var to = tiles( list ).indexOf( item );
			document.removeEventListener( 'pointermove', onMove );
			document.removeEventListener( 'pointerup', onEnd );
			document.removeEventListener( 'pointercancel', onEnd );
			item.classList.remove( 'is-dragging' );
			list.classList.remove( 'is-sorting' );
			item.style.translate = '';
			if ( to !== drag.from ) {
				move( drag.from, to );
			}
		}
		document.addEventListener( 'pointermove', onMove );
		document.addEventListener( 'pointerup', onEnd );
		document.addEventListener( 'pointercancel', onEnd );
	}

	function onKey( list, move, event ) {
		var step = BACK.indexOf( event.key ) !== -1 ? -1 : ( ON.indexOf( event.key ) !== -1 ? 1 : 0 );
		var from = tiles( list ).indexOf( event.target.closest( '.rlan-tile' ) );
		if ( ! step || from + step < 0 || from + step >= tiles( list ).length ) {
			return;
		}
		event.preventDefault();
		move( from, from + step );
	}

	window.relevantAnimationsDrag = {
		attach: function ( list, move ) {
			list.addEventListener( 'pointerdown', function ( event ) {
				if ( event.target.closest( '.rlan-tile__handle' ) && 0 === event.button ) {
					start( list, move, event );
				}
			} );
			list.addEventListener( 'keydown', function ( event ) {
				if ( event.target.closest( '.rlan-tile__handle' ) ) {
					onKey( list, move, event );
				}
			} );
		}
	};
}() );
