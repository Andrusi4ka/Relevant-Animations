/**
 * Relevant Animations: a rule's Pages (Relevant_Animations_Pages_Field). A
 * button that opens a list of boxes: "All of the site" first, then the site's
 * pages, with a search. Ticking a page unticks "All of the site"; ticking "All of
 * the site", or unticking the last page, unticks the pages. The button says
 * what is chosen. Esc or a click outside closes it. window.relevantAnimationsPages
 * sets and reads the pages ticked (the editor, for the element chosen).
 */
( function () {
	'use strict';

	function Field( root ) {
		var toggle = root.querySelector( '.rlan-pages__toggle' );
		var panel = root.querySelector( '.rlan-pages__panel' );
		var search = root.querySelector( '.rlan-pages__search' );
		var all = root.querySelector( '.rlan-pages__all' );
		var none = root.querySelector( '.rlan-pages__none' );
		var boxes = Array.prototype.slice.call( root.querySelectorAll( '.rlan-pages__list input' ) );

		function ticked() {
			return boxes.filter( function ( box ) {
				return box.checked;
			} );
		}

		function summary() {
			var chosen = ticked();
			var text = root.getAttribute( 'data-all' );
			if ( chosen.length === 1 ) {
				text = chosen[ 0 ].parentNode.textContent.trim();
			} else if ( chosen.length > 1 ) {
				text = root.getAttribute( 'data-many' ).replace( '%d', chosen.length );
			}
			root.querySelector( '.rlan-pages__summary' ).textContent = text;
			all.checked = ! chosen.length;
		}

		function open( yes ) {
			panel.hidden = ! yes;
			toggle.setAttribute( 'aria-expanded', yes ? 'true' : 'false' );
			if ( yes ) {
				search.focus();
			}
		}

		function filter() {
			var words = search.value.trim().toLowerCase();
			var shown = 0;
			boxes.forEach( function ( box ) {
				var item = box.closest( '.rlan-pages__item' );
				item.hidden = !! words && item.textContent.toLowerCase().indexOf( words ) === -1;
				shown += item.hidden ? 0 : 1;
			} );
			none.hidden = shown > 0;
		}

		toggle.addEventListener( 'click', function () {
			open( panel.hidden );
		} );
		search.addEventListener( 'input', filter );
		all.addEventListener( 'change', function () {
			if ( all.checked ) {
				boxes.forEach( function ( box ) {
					box.checked = false;
				} );
			}
			summary();
		} );
		boxes.forEach( function ( box ) {
			box.addEventListener( 'change', summary );
		} );
		document.addEventListener( 'click', function ( event ) {
			if ( ! panel.hidden && ! root.contains( event.target ) ) {
				open( false );
			}
		} );
		root.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && ! panel.hidden ) {
				event.preventDefault();
				open( false );
				toggle.focus();
			}
		} );
		summary();

		window.relevantAnimationsPages = {
			set: function ( ids ) {
				boxes.forEach( function ( box ) {
					box.checked = ids.indexOf( parseInt( box.value, 10 ) ) !== -1;
				} );
				summary();
			},
			get: function () {
				return ticked().map( function ( box ) {
					return parseInt( box.value, 10 );
				} );
			}
		};
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '.rlan-pages' ).forEach( Field );
	} );
}() );
