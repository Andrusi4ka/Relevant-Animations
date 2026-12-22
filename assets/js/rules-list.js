/**
 * Relevant Animations: ask before a rule is deleted (the list of rules and
 * a rule's form).
 */
( function () {
	'use strict';

	var texts = window.relevantAnimationsList || {};

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest && event.target.closest( '.rlan-delete' );
		if ( link && ! window.confirm( texts.confirm ) ) {
			event.preventDefault();
		}
	} );
}() );
