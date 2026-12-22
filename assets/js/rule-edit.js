/**
 * Relevant Animations: a rule's form.
 *
 * - A part with data-rlan-show shows only while every field it names has
 *   one of its values; one with data-rlan-hide hides while any has
 *   (Relevant_Animations_Fields::when(): Distance for the moves, Strength
 *   for the zooms, no timing and no Start for Parallax…).
 * - Another element type puts its own animations in the list.
 * - The selector is checked as it is typed: what the server would not keep
 *   (the same characters as Relevant_Animations_Sanitize::selector()), or
 *   what the browser cannot read, is said under the field and stops saving.
 * - With no device ticked, saving stops too.
 * - The Save box's arrow folds it, as WordPress's boxes.
 * - window.relevantAnimationsForm: for the editor (assets/js/editor.js),
 *   which fills these fields with the element chosen and checks them all.
 */
( function () {
	'use strict';

	var texts = window.relevantAnimationsEdit || {};
	var NOT_ALLOWED = /[<{};@\\]/;

	function field( name ) {
		return document.getElementById( 'rlan-' + name );
	}

	// "animation=fade zoom-in|trigger=view": does every field have one of its values?
	function matches( condition, all ) {
		var parts = condition.split( '|' );
		var hits = parts.filter( function ( part ) {
			var pair = part.split( '=' );
			var control = field( pair[ 0 ] );
			return control && pair[ 1 ].split( ' ' ).indexOf( control.value ) !== -1;
		} );
		return all ? hits.length === parts.length : hits.length > 0;
	}

	function showRows() {
		document.querySelectorAll( '[data-rlan-show], [data-rlan-hide]' ).forEach( function ( row ) {
			var show = row.getAttribute( 'data-rlan-show' );
			var hide = row.getAttribute( 'data-rlan-hide' );
			row.hidden = ( show && ! matches( show, true ) ) || ( hide && matches( hide, false ) );
		} );
	}

	// Another element type: its own animations in the list, the same one kept if it has it.
	function fillAnimations() {
		var select = field( 'animation' );
		var all = JSON.parse( select.parentNode.getAttribute( 'data-rlan-animations' ) );
		var choices = all[ field( 'type' ).value ] || {};
		var keep = select.value;
		select.textContent = '';
		Object.keys( choices ).forEach( function ( key ) {
			var option = document.createElement( 'option' );
			option.value = key;
			option.textContent = choices[ key ];
			select.appendChild( option );
		} );
		if ( choices[ keep ] ) {
			select.value = keep;
		}
	}

	function say( id, text ) {
		var box = document.getElementById( id );
		box.textContent = text || '';
		box.hidden = ! text;
	}

	function selectorProblem( value ) {
		value = value.trim();
		if ( '' === value ) {
			return '';
		}
		if ( NOT_ALLOWED.test( value ) ) {
			return texts.notAllowed;
		}
		try {
			document.createDocumentFragment().querySelector( value );
		} catch ( error ) {
			return texts.badSelector;
		}
		return '';
	}

	function checkSelector() {
		var input = field( 'selector' );
		var problem = selectorProblem( input.value );
		say( 'rlan-selector-error', problem );
		input.setCustomValidity( problem );
		return ! problem;
	}

	function checkDevices() {
		var ticked = document.querySelectorAll( '#rlan-devices input:checked' ).length > 0;
		say( 'rlan-devices-error', ticked ? '' : texts.noDevice );
		return ticked;
	}

	function foldable( box ) {
		var button = box.querySelector( '.handlediv' );
		button.addEventListener( 'click', function () {
			var open = box.classList.toggle( 'closed' ) === false;
			button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	}

	window.relevantAnimationsForm = {
		// The fields filled with another element: its list of animations, its rows, its checks.
		refresh: function ( animation ) {
			fillAnimations();
			if ( animation ) {
				field( 'animation' ).value = animation;
			}
			showRows();
			checkSelector();
			checkDevices();
		},
		// What is wrong with a selector, '' when nothing; an empty one too.
		problem: function ( value ) {
			return String( value || '' ).trim() ? selectorProblem( value ) : texts.noSelector;
		}
	};

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.querySelector( '.rlan-edit__form' );
		if ( ! form ) {
			return;
		}
		field( 'type' ).addEventListener( 'change', fillAnimations );
		form.addEventListener( 'change', showRows );
		if ( document.getElementById( 'rlan-save' ) ) {
			foldable( document.getElementById( 'rlan-save' ) );
		}
		field( 'selector' ).addEventListener( 'input', checkSelector );
		field( 'devices' ).addEventListener( 'change', checkDevices );
		showRows();
	} );
}() );
