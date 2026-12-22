/**
 * Relevant Animations: the editor (views/editor.php), as Relevant Slider's.
 *
 * The elements (the site's rules, window.relevantAnimationsEditor) live in
 * the page while they are changed: a tile for each one, "Add element" for
 * a new one of a type, Duplicate for a copy, its handle to put it in
 * another place (tiles-drag.js). Choosing a tile fills the one set of
 * settings fields with that element (rule-edit.js, sections.js,
 * pages-field.js, the preview follow); what is changed there goes back
 * into it at once. "Update" sends them all, in the tiles' order, as JSON
 * (Relevant_Animations_Actions) — not while one of them has a selector
 * the site cannot use or no device: that one is chosen to be fixed.
 */
( function () {
	'use strict';

	var data = window.relevantAnimationsEditor || { rules: [], defaults: {}, animations: {}, texts: {} };
	var texts = data.texts || {};
	var CHOSEN_KEY = 'relevantAnimationsElement';
	var TEXTS = [ 'selector', 'title' ];
	var CHOICES = [ 'type', 'theme', 'easing', 'trigger' ];
	var NUMBERS = [ 'distance', 'strength', 'duration', 'delay', 'stagger', 'threshold' ];
	var SWITCHES = [ 'children', 'repeat' ];
	var state = { list: data.rules.map( copy ), current: -1 };

	function copy( rule ) {
		return JSON.parse( JSON.stringify( rule ) );
	}

	function field( name ) {
		return document.getElementById( 'rlan-' + name );
	}

	function deviceBoxes() {
		return Array.prototype.slice.call( document.querySelectorAll( '#rlan-devices input' ) );
	}

	function markDirty() {
		if ( window.relevantAnimationsUnsaved ) {
			window.relevantAnimationsUnsaved.markDirty();
		}
	}

	// The element into the fields.
	function write( rule ) {
		TEXTS.concat( CHOICES, NUMBERS ).forEach( function ( name ) {
			field( name ).value = rule[ name ];
		} );
		SWITCHES.forEach( function ( name ) {
			field( name ).checked = !! rule[ name ];
		} );
		deviceBoxes().forEach( function ( box ) {
			box.checked = rule.devices.indexOf( box.value ) !== -1;
		} );
		window.relevantAnimationsPages.set( rule.pages || [] );
		window.relevantAnimationsForm.refresh( rule.animation );
		window.relevantAnimationsSections.update();
	}

	// The fields back into the element.
	function read( rule ) {
		TEXTS.concat( CHOICES ).forEach( function ( name ) {
			rule[ name ] = field( name ).value;
		} );
		NUMBERS.forEach( function ( name ) {
			rule[ name ] = parseInt( field( name ).value, 10 ) || 0;
		} );
		SWITCHES.forEach( function ( name ) {
			rule[ name ] = field( name ).checked;
		} );
		rule.animation = field( 'animation' ).value;
		rule.devices = deviceBoxes().filter( function ( box ) {
			return box.checked;
		} ).map( function ( box ) {
			return box.value;
		} );
		rule.pages = window.relevantAnimationsPages.get();
	}

	function problem( rule ) {
		return window.relevantAnimationsForm.problem( rule.selector ) || ( rule.devices.length ? '' : 'devices' );
	}

	function nameOf( rule ) {
		return String( rule.title || '' ).trim() || String( rule.selector || '' ).trim() || texts.noSelector;
	}

	function make( tag, className, text ) {
		var element = document.createElement( tag );
		element.className = className;
		if ( undefined !== text ) {
			element.textContent = text;
		}
		return element;
	}

	function icon( name ) {
		var element = make( 'span', 'dashicons ' + name );
		element.setAttribute( 'aria-hidden', 'true' );
		return element;
	}

	// A tile's main part: its type, name, animation and devices; a click chooses it.
	function tileMain( rule, index ) {
		var main = make( 'button', 'rlan-tile__main' );
		var devices = make( 'span', 'rlan-tile__devices' );
		main.type = 'button';
		main.setAttribute( 'aria-pressed', index === state.current ? 'true' : 'false' );
		main.appendChild( icon( 'rlan-tile__type ' + ( data.icons[ rule.type ] || '' ) ) );
		// Its place: of two that find the same part of the site, the first plays.
		main.appendChild( make( 'span', 'rlan-tile__number', String( index + 1 ) ) );
		main.appendChild( make( 'span', 'rlan-tile__name', nameOf( rule ) ) );
		main.appendChild( make( 'span', 'rlan-tile__animation', ( data.animations[ rule.type ] || {} )[ rule.animation ] || '' ) );
		rule.devices.forEach( function ( device ) {
			var mark = icon( data.deviceIcons[ device ] || '' );
			mark.title = data.devices[ device ] || device;
			devices.appendChild( mark );
		} );
		main.appendChild( devices );
		main.addEventListener( 'click', function () {
			choose( index );
		} );
		return main;
	}

	function tileButton( className, label, act ) {
		var button = make( 'button', className );
		button.type = 'button';
		button.setAttribute( 'aria-label', label );
		button.title = label;
		button.addEventListener( 'click', act );
		return button;
	}

	function tile( rule, index ) {
		var item = make( 'li', 'rlan-tile' );
		var name = nameOf( rule );
		var turn = tileButton( 'rlan-switch rlan-tile__switch', texts.turn.replace( '%s', name ), function () {
			rule.enabled = ! rule.enabled;
			markDirty();
			render();
		} );
		var remove = tileButton( 'rlan-tile__delete', texts.delete.replace( '%s', name ), function () {
			removeAt( index );
		} );
		var twin = tileButton( 'rlan-tile__duplicate', texts.duplicate.replace( '%s', name ), function () {
			duplicate( index );
		} );
		// Dragged by tiles-drag.js, which tells move().
		var handle = tileButton( 'rlan-tile__handle', texts.move.replace( '%s', name ), function () {} );
		item.classList.toggle( 'is-current', index === state.current );
		item.classList.toggle( 'is-off', ! rule.enabled );
		item.classList.toggle( 'has-problem', '' !== problem( rule ) );
		turn.setAttribute( 'role', 'switch' );
		turn.setAttribute( 'aria-checked', rule.enabled ? 'true' : 'false' );
		remove.appendChild( icon( 'dashicons-trash' ) );
		twin.appendChild( icon( 'dashicons-admin-page' ) );
		handle.appendChild( icon( 'dashicons-move' ) );
		[ handle, tileMain( rule, index ), turn, twin, remove ].forEach( function ( part ) {
			item.appendChild( part );
		} );
		return item;
	}

	function render() {
		var list = document.getElementById( 'rlan-tiles' );
		var on = state.list.filter( function ( rule ) {
			return rule.enabled;
		} ).length;
		list.textContent = '';
		state.list.forEach( function ( rule, index ) {
			list.appendChild( tile( rule, index ) );
		} );
		document.getElementById( 'rlan-save-count' ).textContent = texts.count[ 1 === state.list.length ? 0 : 1 ].replace( '%1$d', state.list.length ).replace( '%2$d', on );
		document.getElementById( 'rlan-elements' ).classList.toggle( 'is-empty', ! state.list.length );
		document.getElementById( 'rlan-tiles-empty' ).hidden = state.list.length > 0;
		document.getElementById( 'rlan-settings-body' ).hidden = state.current < 0;
		document.getElementById( 'rlan-settings-empty' ).hidden = state.current >= 0;
	}

	function choose( index ) {
		state.current = index;
		try {
			window.sessionStorage.setItem( CHOSEN_KEY, String( index ) );
		} catch ( error ) {}
		if ( index >= 0 ) {
			write( state.list[ index ] );
		}
		render();
		if ( index >= 0 && window.relevantAnimationsPreview ) {
			window.relevantAnimationsPreview.play();
		}
	}

	function add( type ) {
		var rule = copy( data.defaults );
		var animations = data.animations[ type ] || {};
		rule.type = type;
		if ( ! animations[ rule.animation ] ) {
			rule.animation = Object.keys( animations )[ 0 ];
		}
		rule.id = '';
		state.list.push( rule );
		markDirty();
		choose( state.list.length - 1 );
		window.relevantAnimationsSections.open( 'element' );
		field( 'selector' ).focus();
	}

	// A copy just after it, chosen; a new id when saved.
	function duplicate( index ) {
		var rule = copy( state.list[ index ] );
		rule.id = '';
		rule.title = texts.copy.replace( '%s', nameOf( state.list[ index ] ) ).slice( 0, 100 );
		state.list.splice( index + 1, 0, rule );
		markDirty();
		choose( index + 1 );
	}

	// Another place for one; the one chosen stays chosen, the handle used keeps the focus.
	function move( from, to ) {
		var chosen = state.list[ state.current ];
		var keyboard = document.activeElement && document.activeElement.classList.contains( 'rlan-tile__handle' );
		state.list.splice( to, 0, state.list.splice( from, 1 )[ 0 ] );
		markDirty();
		choose( state.list.indexOf( chosen ) );
		if ( keyboard ) {
			document.querySelectorAll( '.rlan-tile__handle' )[ to ].focus();
		}
	}

	function removeAt( index ) {
		if ( ! window.confirm( texts.remove ) ) {
			return;
		}
		state.list.splice( index, 1 );
		markDirty();
		choose( state.list.length ? Math.min( index, state.list.length - 1 ) : -1 );
	}

	// What is typed or ticked: into the element chosen, and onto its tile.
	function onChange( event ) {
		var settings = document.getElementById( 'rlan-settings-body' );
		if ( state.current < 0 || ! settings.contains( event.target ) ) {
			return;
		}
		var rule = state.list[ state.current ];
		var before = JSON.stringify( rule );
		read( rule );
		// "change" as a field is left, after its "input": nothing new. Drawn
		// again, the tile being clicked would be gone before its click.
		if ( JSON.stringify( rule ) !== before ) {
			render();
		}
	}

	function onSubmit( event ) {
		if ( state.current >= 0 ) {
			read( state.list[ state.current ] );
		}
		var wrong = state.list.map( problem ).findIndex( function ( said ) {
			return '' !== said;
		} );
		if ( wrong !== -1 ) {
			event.preventDefault();
			event.stopImmediatePropagation();
			choose( wrong );
			window.relevantAnimationsSections.openProblem();
			if ( problem( state.list[ wrong ] ) !== 'devices' ) {
				field( 'selector' ).focus();
			}
			return;
		}
		document.getElementById( 'rlan-rules-data' ).value = JSON.stringify( state.list );
	}

	// "Add element": a window with a card for each type (views/add-modal.php).
	// Closed by a card, ×, Esc or a click beside it; a card adds its type.
	function addModal() {
		var toggle = document.getElementById( 'rlan-add' );
		var dialog = document.getElementById( 'rlan-add-modal' );
		var types = Array.prototype.slice.call( dialog.querySelectorAll( '.rlan-add-modal__type' ) );
		var chosen = '';
		toggle.addEventListener( 'click', function () {
			chosen = '';
			dialog.showModal();
			types[ 0 ].focus();
		} );
		types.forEach( function ( button, index ) {
			button.addEventListener( 'click', function () {
				chosen = button.getAttribute( 'data-type' );
				dialog.close();
			} );
			button.addEventListener( 'keydown', function ( event ) {
				var step = { ArrowLeft: -1, ArrowUp: -1, ArrowRight: 1, ArrowDown: 1 }[ event.key ];
				if ( step ) {
					event.preventDefault();
					types[ ( index + step + types.length ) % types.length ].focus();
				}
			} );
		} );
		document.getElementById( 'rlan-add-modal-close' ).addEventListener( 'click', function () {
			dialog.close();
		} );
		// Beside the window: on the dialog itself (its box fills it).
		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );
		dialog.addEventListener( 'close', function () {
			if ( chosen ) {
				add( chosen );
			} else {
				toggle.focus();
			}
		} );
	}
	function lastChosen() {
		var index = 0;
		try {
			index = parseInt( window.sessionStorage.getItem( CHOSEN_KEY ), 10 ) || 0;
		} catch ( error ) {}
		return state.list.length ? Math.min( Math.max( index, 0 ), state.list.length - 1 ) : -1;
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.querySelector( '.rlan-edit__form' );
		if ( ! form || ! document.getElementById( 'rlan-tiles' ) ) {
			return;
		}
		form.addEventListener( 'input', onChange );
		form.addEventListener( 'change', onChange );
		// Before "unsaved changes" hears of the form being sent: it may not be.
		form.addEventListener( 'submit', onSubmit, true );
		addModal();
		window.relevantAnimationsDrag.attach( document.getElementById( 'rlan-tiles' ), move );
		choose( lastChosen() );
	} );
}() );
