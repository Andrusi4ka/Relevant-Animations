/**
 * Relevant Animations: the sections of an element's settings
 * (views/editor-settings.php), as Relevant Slider's menu.
 *
 * - The menu opens one section at a time; the one open is kept for the
 *   next element and the next visit.
 * - A card with no field shown (rule-edit.js hides them by the animation)
 *   is not drawn; a section with no card is not in the menu.
 * - A section with something to fix (a selector the site cannot use, no
 *   device) is marked in the menu.
 * - The element type's buttons set its hidden field and say it changed.
 * - window.relevantAnimationsSections: for the editor (editor.js).
 */
( function () {
	'use strict';

	var OPEN_KEY = 'relevantAnimationsSection';

	function all( selector, root ) {
		return Array.prototype.slice.call( ( root || document ).querySelectorAll( selector ) );
	}

	// Hidden by its fields (rule-edit.js), up to its card: not by a closed
	// section, nor by the settings hidden while no element is chosen.
	function shown( element ) {
		for ( ; element && ! element.classList.contains( 'rlan-card' ); element = element.parentElement ) {
			if ( element.hidden ) {
				return false;
			}
		}
		return true;
	}

	function cardShown( card ) {
		var rows = all( '.rlan-row', card );
		return ! card.hidden && ( card.querySelector( '.rlan-card__note' ) !== null || rows.some( shown ) );
	}

	function sections() {
		return all( '.rlan-section' );
	}

	function item( key ) {
		return document.querySelector( '.rlan-sections__item[data-section="' + key + '"]' );
	}

	function remembered() {
		try {
			return window.localStorage.getItem( OPEN_KEY ) || '';
		} catch ( error ) {
			return '';
		}
	}

	function open( key ) {
		sections().forEach( function ( section ) {
			var here = section.getAttribute( 'data-section' ) === key;
			section.hidden = ! here;
			item( section.getAttribute( 'data-section' ) ).setAttribute( 'aria-pressed', here ? 'true' : 'false' );
		} );
		try {
			window.localStorage.setItem( OPEN_KEY, key );
		} catch ( error ) {}
	}

	function syncTypes() {
		var value = document.getElementById( 'rlan-type' ).value;
		all( '.rlan-types [data-type]' ).forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', button.getAttribute( 'data-type' ) === value ? 'true' : 'false' );
		} );
	}

	// The cards, the menu and its marks as the fields now are.
	function update() {
		var first = '';
		var openOne = '';
		syncTypes();
		sections().forEach( function ( section ) {
			var key = section.getAttribute( 'data-section' );
			var cards = all( '.rlan-card', section );
			cards.forEach( function ( card ) {
				card.classList.toggle( 'is-empty', ! cardShown( card ) );
			} );
			var any = cards.some( cardShown );
			item( key ).hidden = ! any;
			item( key ).classList.toggle( 'has-problem', all( '.rlan-field-error', section ).some( function ( box ) {
				return ! box.hidden;
			} ) );
			first = first || ( any ? key : '' );
			openOne = ! section.hidden && any ? key : openOne;
		} );
		if ( ! openOne && first ) {
			open( item( remembered() ) && ! item( remembered() ).hidden ? remembered() : first );
		}
	}

	// The first section with something to fix, open.
	function openProblem() {
		var marked = document.querySelector( '.rlan-sections__item.has-problem:not([hidden])' );
		if ( marked ) {
			open( marked.getAttribute( 'data-section' ) );
		}
	}

	function chooseType( button ) {
		var field = document.getElementById( 'rlan-type' );
		if ( field.value === button.getAttribute( 'data-type' ) ) {
			return;
		}
		field.value = button.getAttribute( 'data-type' );
		field.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}

	window.relevantAnimationsSections = { update: update, open: open, openProblem: openProblem };

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.querySelector( '.rlan-edit__form' );
		if ( ! form || ! document.querySelector( '.rlan-sections' ) ) {
			return;
		}
		all( '.rlan-sections__item' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				open( button.getAttribute( 'data-section' ) );
			} );
		} );
		all( '.rlan-types [data-type]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				chooseType( button );
			} );
		} );
		// After rule-edit.js has shown or hidden the rows.
		form.addEventListener( 'input', update );
		form.addEventListener( 'change', update );
		open( remembered() || 'element' );
		update();
	} );
}() );
