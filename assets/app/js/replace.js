( function ( $ ) {
	'use strict';

	var data = window.htc_data || {};

	function list( value ) {
		return Array.isArray( value ) ? value : [];
	}

	function replaceTag( element, tag ) {
		var fresh;

		if ( ! element.parentNode || element.tagName.toLowerCase() === tag ) {
			return;
		}

		fresh = document.createElement( tag );
		Array.prototype.slice.call( element.attributes ).forEach( function ( attribute ) {
			fresh.setAttributeNode( attribute.cloneNode() );
		} );

		// Move the children instead of copying them, so their events keep working.
		while ( element.firstChild ) {
			fresh.appendChild( element.firstChild );
		}
		element.parentNode.replaceChild( fresh, element );
	}

	function replaceClass( oldClass, newClass ) {
		var oldNames = oldClass.split( ' ' );

		Array.prototype.slice.call( document.getElementsByClassName( oldClass ) ).forEach( function ( element ) {
			var names = element.getAttribute( 'class' ).split( /\s+/ ).map( function ( name ) {
				var position = oldNames.indexOf( name );

				return -1 === position ? name : ( 0 === position ? newClass : '' );
			} );

			element.setAttribute( 'class', names.filter( Boolean ).join( ' ' ) );
		} );
	}

	// A mistake in one rule must not stop the others.
	function run( rule, callback ) {
		try {
			callback( rule );
		} catch ( error ) {
			if ( window.console ) {
				window.console.warn( 'HTML Tag and Class Replace: this rule could not run.', rule, error );
			}
		}
	}

	$( function () {
		list( data.html_tag_replace ).forEach( function ( item ) {
			run( item, function ( rule ) {
				if ( rule.html_old_tag && /^[a-z][a-z0-9-]*$/i.test( rule.html_new_tag ) ) {
					$( document ).find( rule.html_old_tag ).each( function () {
						replaceTag( this, rule.html_new_tag.toLowerCase() );
					} );
				}
			} );
		} );

		list( data.html_class_replace ).forEach( function ( item ) {
			run( item, function ( rule ) {
				if ( rule.html_old_class ) {
					replaceClass( rule.html_old_class, rule.html_new_class || '' );
				}
			} );
		} );
	} );
}( window.jQuery ) );
