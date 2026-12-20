/* Ember & Salt: live table times and menu filtering. */
( function () {
	'use strict';
	var d = document;

	/* Menu: one column when a single section is chosen. */
	d.addEventListener( 'click', function ( e ) {
		var tab = e.target.closest( '.ember-menu [data-tab]' );
		if ( tab ) {
			tab.closest( '.ember-menu' ).classList.toggle( 'is-filtered', tab.getAttribute( 'data-tab' ) !== 'all' );
		}
	} );

	/* Reservations: reload free times whenever the date or party size changes. */
	d.querySelectorAll( '[data-ember-res]' ).forEach( function ( form ) {
		var date = form.querySelector( '[name=date]' );
		var party = form.querySelector( '[name=party]' );
		var box = form.querySelector( '[data-slots]' );
		var note = form.querySelector( '[data-slots-note]' );
		var req = 0;
		var load = function () {
			if ( ! date.value ) { return; }
			var mine = ++req;
			var chosen = ( form.querySelector( '[name=time]:checked' ) || {} ).value;
			box.classList.add( 'is-loading' );
			window.cw.get( 'slots', { date: date.value, party: party.value } ).then( function ( res ) {
				if ( mine !== req ) { return; }
				box.classList.remove( 'is-loading' );
				box.innerHTML = '';
				( res.slots || [] ).forEach( function ( s ) {
					var label = d.createElement( 'label' );
					label.className = 'ember-slot' + ( s.ok ? '' : ' is-off' );
					var input = d.createElement( 'input' );
					input.type = 'radio'; input.name = 'time'; input.value = s.time;
					input.disabled = ! s.ok;
					if ( s.ok && s.time === chosen ) { input.checked = true; }
					var span = d.createElement( 'span' );
					span.textContent = s.label;
					label.appendChild( input ); label.appendChild( span );
					if ( ! s.ok ) { label.title = s.left > 0 ? 'Not enough seats for your party' : 'Fully booked'; }
					box.appendChild( label );
				} );
				note.textContent = res.reason || ( res.message || '' );
			} ).catch( function () {
				box.classList.remove( 'is-loading' );
				note.textContent = 'We couldn’t load times just now. Please try again or call us.';
			} );
		};
		date.addEventListener( 'change', load );
		party.addEventListener( 'change', load );
		/* If someone else took the time first, refresh the list. */
		var field = form.querySelector( '[data-field=time]' );
		if ( field && window.MutationObserver ) {
			new MutationObserver( function ( list ) {
				list.forEach( function ( m ) {
					if ( m.target === field && field.classList.contains( 'has-error' ) && ( m.oldValue || '' ).indexOf( 'has-error' ) === -1 ) { load(); }
				} );
			} ).observe( field, { attributes: true, attributeFilter: [ 'class' ], attributeOldValue: true } );
		}
	} );
}() );
