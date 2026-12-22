/**
 * Relevant Animations: the rule form's window for picking an element
 * (views/picker-modal.php). "Pick on the page" opens a page of the site in
 * it — the home page or one the rule is for — with Relevant_Animations_Picker's
 * nonce; assets/js/picker.js on that page says what was clicked.
 *
 * The selector can be changed by hand, made "all like it" or "only this
 * one", tried with the rule as it is in the form ("Try here", the preview's
 * rule) and put into the form ("Use this"). Messages only with that page:
 * its window and the site's address (relevantAnimationsPickerData.site).
 */
( function () {
	'use strict';

	var data = window.relevantAnimationsPickerData || { texts: {} };
	var parts = {};
	var timer = null;

	function part( name ) {
		return document.getElementById( 'rlan-picker-' + name );
	}

	function send( message ) {
		if ( parts.frame.contentWindow ) {
			message.rlan = 'picker';
			parts.frame.contentWindow.postMessage( message, data.site );
		}
	}

	function pageUrl( id ) {
		var url = new URL( data.base );
		if ( id ) {
			url.searchParams.set( 'page_id', id );
		}
		url.searchParams.set( data.param, data.nonce );
		return url.href;
	}

	// The home page, and the pages the rule is for.
	function fillPages() {
		var select = part( 'page' );
		select.textContent = '';
		select.appendChild( new Option( data.texts.home, '' ) );
		document.querySelectorAll( '.rlan-pages__list input:checked' ).forEach( function ( box ) {
			select.appendChild( new Option( box.parentNode.textContent.trim(), box.value ) );
		} );
		select.selectedIndex = select.options.length > 1 ? 1 : 0;
	}

	function showCount( count ) {
		var texts = data.texts;
		var said = texts.many.replace( '%d', String( count ) );
		if ( count < 0 ) {
			said = texts.bad;
		} else if ( 0 === count ) {
			said = parts.selector.value.trim() ? texts.none : texts.hint;
		} else if ( 1 === count ) {
			said = texts.one;
		}
		parts.count.textContent = said;
		parts.try.disabled = count < 1;
		parts.use.disabled = count < 0 || ! parts.selector.value.trim();
	}

	function mode() {
		var ticked = document.querySelector( 'input[name="rlan-picker-mode"]:checked' );
		return ticked ? ticked.value : 'all';
	}

	// Some of them the theme animates too: what the rule will do with them.
	function showTheme( message ) {
		var box = part( 'theme' );
		var themed = Number( message.themed ) || 0;
		var choice = document.getElementById( 'rlan-theme' );
		var text = choice && 'anyway' === choice.value ? data.texts.both : data.texts.skip;
		box.hidden = themed < 1;
		box.textContent = themed < 1 ? '' : text.replace( '%1$s', String( themed ) ).replace( '%2$s', String( message.count ) ).replace( '%3$s', ( message.names || [] ).join( ', ' ) );
	}

	function onMessage( event ) {
		var message = event.data || {};
		if ( event.source !== parts.frame.contentWindow || event.origin !== data.site || 'picker' !== message.rlan ) {
			return;
		}
		if ( 'ready' === message.type ) {
			send( { type: 'mode', mode: mode() } );
			send( { type: 'selector', selector: parts.selector.value.trim() } );
		} else if ( 'picked' === message.type ) {
			parts.selector.value = String( message.selector || '' );
			showCount( Number( message.count ) );
			showTheme( message );
		} else if ( 'count' === message.type ) {
			showCount( Number( message.count ) );
			showTheme( message );
		} else if ( 'close' === message.type ) {
			parts.dialog.close();
		}
	}

	function open() {
		fillPages();
		parts.selector.value = document.getElementById( 'rlan-selector' ).value.trim();
		showCount( 0 );
		showTheme( {} );
		parts.dialog.showModal();
		parts.frame.src = pageUrl( part( 'page' ).value );
	}

	function use() {
		var field = document.getElementById( 'rlan-selector' );
		field.value = parts.selector.value.trim();
		// The form's own checks and "unsaved changes" hear of it.
		field.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		field.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		parts.dialog.close();
		field.focus();
	}

	function typed() {
		window.clearTimeout( timer );
		timer = window.setTimeout( function () {
			send( { type: 'selector', selector: parts.selector.value.trim() } );
		}, 250 );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var button = document.getElementById( 'rlan-pick' );
		parts = { dialog: document.getElementById( 'rlan-picker' ), frame: part( 'frame' ), selector: part( 'selector' ), count: part( 'count' ), try: part( 'try' ), use: part( 'use' ) };
		if ( ! button || ! parts.dialog || ! parts.dialog.showModal ) {
			if ( button ) {
				button.hidden = true;
			}
			return;
		}
		button.addEventListener( 'click', open );
		part( 'close' ).addEventListener( 'click', function () {
			parts.dialog.close();
		} );
		part( 'page' ).addEventListener( 'change', function () {
			parts.frame.src = pageUrl( this.value );
		} );
		parts.selector.addEventListener( 'input', typed );
		document.querySelectorAll( 'input[name="rlan-picker-mode"]' ).forEach( function ( radio ) {
			radio.addEventListener( 'change', function () {
				send( { type: 'mode', mode: mode() } );
			} );
		} );
		parts.try.addEventListener( 'click', function () {
			send( { type: 'try', rule: window.relevantAnimationsFormRule() } );
		} );
		parts.use.addEventListener( 'click', use );
		parts.dialog.addEventListener( 'close', function () {
			parts.frame.src = 'about:blank';
		} );
		window.addEventListener( 'message', onMessage );
	} );
}() );
