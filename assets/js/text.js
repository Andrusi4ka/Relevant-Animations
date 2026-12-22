/**
 * Relevant Animations: the text animations (window.relevantAnimationsText,
 * used by assets/js/animate.js through prepare / play / rewind / release).
 *
 * - Cut ("words", "letters", "lines"): each text of the element is cut into
 *   a span per word (and per letter), its links and bold kept around them.
 *   Each piece waits its number × "One after another" (--rlan-i); "lines":
 *   the words of one line share a number, so the lines rise one by one.
 *   Played once, the words are put back as plain text.
 * - Counter: each number of the text counts up from 0, keeping how it was
 *   written (1 250, 3,5…); at the end the text is again exactly as it was.
 * - Underline: the element's content goes into one span whose line is drawn.
 *
 * Only text nodes are read and written (createElement, textContent): no
 * HTML from the page is ever parsed again.
 */
( function () {
	'use strict';

	var SKIP = /^(SCRIPT|STYLE|TEXTAREA|NOSCRIPT|SVG|SELECT|OPTION)$/i;
	var NUMBER = /\d{1,3}(?:[ \u00a0\u202f,.]\d{3})+(?:[.,]\d+)?|\d+(?:[.,]\d+)?/g;
	var EASE = {
		linear: function ( p ) {
			return p;
		},
		'ease-out': function ( p ) {
			return 1 - ( 1 - p ) * ( 1 - p );
		},
		'ease-in-out': function ( p ) {
			return p < 0.5 ? 2 * p * p : 1 - Math.pow( -2 * p + 2, 2 ) / 2;
		},
		smooth: function ( p ) {
			return 1 - Math.pow( 1 - p, 4 );
		},
		back: function ( p ) {
			return 1 + 2.70158 * Math.pow( p - 1, 3 ) + 1.70158 * Math.pow( p - 1, 2 );
		}
	};

	function inSkipped( node, root ) {
		for ( var parent = node.parentNode; parent && parent !== root; parent = parent.parentNode ) {
			if ( SKIP.test( parent.nodeName ) ) {
				return true;
			}
		}
		return false;
	}

	function textNodes( root ) {
		var walker = document.createTreeWalker( root, NodeFilter.SHOW_TEXT );
		var found = [];
		while ( walker.nextNode() ) {
			if ( /\S/.test( walker.currentNode.nodeValue ) && ! inSkipped( walker.currentNode, root ) ) {
				found.push( walker.currentNode );
			}
		}
		return found;
	}

	function span( className, text ) {
		var element = document.createElement( 'span' );
		element.className = className;
		if ( undefined !== text ) {
			element.textContent = text;
		}
		return element;
	}

	function word( text, mode ) {
		var box;
		if ( 'letters' === mode ) {
			box = span( 'rlan-word' );
			Array.from( text ).forEach( function ( letter ) {
				box.appendChild( span( 'rlan-piece', letter ) );
			} );
			return box;
		}
		if ( 'lines' === mode ) {
			box = span( 'rlan-word rlan-mask' );
			box.appendChild( span( 'rlan-piece', text ) );
			return box;
		}
		return span( 'rlan-word rlan-piece', text );
	}

	function cutNode( node, mode ) {
		var pieces = document.createDocumentFragment();
		node.nodeValue.split( /(\s+)/ ).forEach( function ( part ) {
			if ( part ) {
				pieces.appendChild( /^\s+$/.test( part ) ? document.createTextNode( part ) : word( part, mode ) );
			}
		} );
		node.parentNode.replaceChild( pieces, node );
	}

	// The pieces' numbers; for lines, one number per line. Returns how many.
	function number( element, mode ) {
		var pieces = element.querySelectorAll( '.rlan-piece' );
		var line = -1;
		var top = null;
		Array.prototype.forEach.call( pieces, function ( piece, index ) {
			var at = index;
			if ( 'lines' === mode ) {
				var y = Math.round( piece.parentNode.offsetTop );
				if ( y !== top ) {
					top = y;
					line++;
				}
				at = line;
			}
			piece.style.setProperty( '--rlan-i', String( at ) );
		} );
		return 'lines' === mode ? line + 1 : pieces.length;
	}

	function cut( element, mode ) {
		textNodes( element ).forEach( function ( node ) {
			cutNode( node, mode );
		} );
		return number( element, mode );
	}

	// Back to plain text: each word as one text node again.
	function join( element ) {
		Array.prototype.forEach.call( element.querySelectorAll( '.rlan-word' ), function ( box ) {
			box.parentNode.replaceChild( document.createTextNode( box.textContent ), box );
		} );
		element.normalize();
	}

	function parse( written ) {
		var separators = written.match( /[ \u00a0\u202f,.]/g ) || [];
		var last = separators.length ? written.lastIndexOf( separators[ separators.length - 1 ] ) : -1;
		var decimals = last !== -1 && written.length - last - 1 !== 3 ? written.length - last - 1 : 0;
		var point = decimals ? written.charAt( last ) : '';
		var group = separators.length > ( decimals ? 1 : 0 ) ? separators[ 0 ] : '';
		var digits = decimals ? written.slice( 0, last ).replace( /\D/g, '' ) + '.' + written.slice( last + 1 ) : written.replace( /\D/g, '' );
		return { value: parseFloat( digits ), decimals: decimals, point: point, group: group };
	}

	function format( value, number ) {
		var parts = value.toFixed( number.decimals ).split( '.' );
		var whole = number.group ? parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, number.group ) : parts[ 0 ];
		return parts[ 1 ] ? whole + number.point + parts[ 1 ] : whole;
	}

	// Each text node with numbers: its pieces of text and its numbers.
	function counters( element ) {
		return textNodes( element ).filter( function ( node ) {
			NUMBER.lastIndex = 0;
			return NUMBER.test( node.nodeValue );
		} ).map( function ( node ) {
			var written = node.nodeValue;
			var numbers = ( written.match( NUMBER ) || [] ).map( parse );
			return { node: node, written: written, texts: written.split( NUMBER ), numbers: numbers };
		} );
	}

	function show( counter, progress ) {
		var text = counter.texts[ 0 ];
		counter.numbers.forEach( function ( number, index ) {
			text += format( number.value * progress, number ) + counter.texts[ index + 1 ];
		} );
		counter.node.nodeValue = text;
	}

	function count( element, rule, wait ) {
		var list = element.rlanCounters || [];
		var ease = EASE[ rule.easingName ] || EASE.smooth;
		var begin = null;
		function frame( now ) {
			// Started again (or taken off) meanwhile: this round is over.
			if ( element.rlanCounters !== list ) {
				return;
			}
			begin = null === begin ? now : begin;
			var progress = Math.min( 1, ( now - begin ) / rule.duration );
			list.forEach( function ( counter ) {
				if ( progress < 1 ) {
					show( counter, ease( progress ) );
				} else {
					counter.node.nodeValue = counter.written;
				}
			} );
			if ( progress < 1 && element.classList.contains( 'rlan-in' ) ) {
				window.requestAnimationFrame( frame );
			}
		}
		window.setTimeout( function () {
			window.requestAnimationFrame( frame );
		}, wait );
	}

	function underline( element ) {
		var line = span( 'rlan-underline' );
		while ( element.firstChild ) {
			line.appendChild( element.firstChild );
		}
		element.appendChild( line );
	}

	// The underline's wrapper taken off again (the preview plays it more than once).
	function unwrapUnderline( element ) {
		var line = element.querySelector( ':scope > .rlan-underline' );
		if ( ! line ) {
			return;
		}
		while ( line.firstChild ) {
			element.insertBefore( line.firstChild, line );
		}
		element.removeChild( line );
	}

	window.relevantAnimationsText = {
		// At the start; returns how much longer than one piece it takes (ms).
		prepare: function ( element, rule ) {
			element.style.setProperty( '--rlan-stagger', rule.stagger + 'ms' );
			if ( rule.split ) {
				return ( Math.max( 1, cut( element, rule.split ) ) - 1 ) * rule.stagger;
			}
			if ( 'counter' === rule.animation ) {
				element.rlanCounters = counters( element );
				element.rlanCounters.forEach( function ( counter ) {
					show( counter, 0 );
				} );
			} else if ( 'underline' === rule.animation ) {
				underline( element );
			}
			return 0;
		},
		play: function ( element, rule, wait ) {
			if ( 'counter' === rule.animation ) {
				count( element, rule, wait );
			}
		},
		rewind: function ( element, rule ) {
			if ( 'counter' === rule.animation ) {
				( element.rlanCounters || [] ).forEach( function ( counter ) {
					show( counter, 0 );
				} );
			}
		},
		release: function ( element, rule ) {
			if ( rule.split ) {
				join( element );
			}
			unwrapUnderline( element );
			// Whatever frame the count reached: the text exactly as written.
			( element.rlanCounters || [] ).forEach( function ( counter ) {
				counter.node.nodeValue = counter.written;
			} );
			element.rlanCounters = null;
		}
	};
}() );
