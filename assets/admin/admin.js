( function () {
	'use strict';

	document.querySelectorAll( '.htcreplace-card[data-next]' ).forEach( function ( card ) {
		var rows = card.querySelector( '.htcreplace-rows' );
		var template = card.querySelector( 'template' );
		var add = card.querySelector( '.htcreplace-add' );
		var next = parseInt( card.dataset.next, 10 );

		add.addEventListener( 'click', function () {
			rows.insertAdjacentHTML( 'beforeend', template.innerHTML.replace( /__INDEX__/g, next ) );
			next += 1;
			rows.lastElementChild.querySelector( 'input' ).focus();
		} );

		rows.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '.htcreplace-remove' );

			if ( button ) {
				button.closest( '.htcreplace-row' ).remove();
				add.focus();
			}
		} );
	} );
}() );
