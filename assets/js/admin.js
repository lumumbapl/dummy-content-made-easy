/**
 * Dummy Content Made Easy: admin screens.
 */
( function () {
	'use strict';

	const { url, nonces, i18n } = window.dcme;
	const $ = ( id ) => document.getElementById( id );
	const fill = ( text, ...values ) => values.reduce( ( out, value, i ) => out.replace( '%' + ( i + 1 ) + '$s', value ).replace( '%s', value ), text );
	const leaveWarning = ( event ) => event.preventDefault();
	let jobs = 0;
	const busy = ( on ) => {
		jobs += on ? 1 : -1;
		window[ jobs ? 'addEventListener' : 'removeEventListener' ]( 'beforeunload', leaveWarning );
	};

	/** Send one request. Rejects with an Error that carries the number of items created so far. */
	async function request( action, type, fields ) {
		const body = fields instanceof FormData ? fields : new FormData();
		if ( ! ( fields instanceof FormData ) ) {
			Object.entries( fields ).forEach( ( [ key, value ] ) => body.set( key, value ) );
		}
		body.set( 'action', 'dcme_' + action );
		body.set( 'type', type );
		body.set( 'nonce', nonces[ action + '_' + type ] );

		let json;
		try {
			const response = await fetch( url, { method: 'POST', body, credentials: 'same-origin' } );
			json = await response.json();
		} catch ( e ) {
			throw new Error( i18n.error );
		}
		if ( ! json || ! json.success ) {
			const error = new Error( ( json && json.data && json.data.message ) || i18n.error );
			error.created = ( json && json.data && json.data.created ) || 0;
			throw error;
		}
		return json.data;
	}

	/* Tabs: every panel is already on the page. The URL follows the open tab, so a reload comes back to it. */
	const tabs = [ ...document.querySelectorAll( '.dcme-tab' ) ];
	const addresses = {}; // Last address per tab, to keep its search, sorting and page number.

	/** Scroll the tab bar, not the page, so the open tab is visible on small screens. */
	const reveal = ( tab ) => {
		tab.parentNode.scrollLeft = tab.offsetLeft - ( tab.parentNode.clientWidth - tab.offsetWidth ) / 2;
	};
	const current = tabs.find( ( tab ) => tab.classList.contains( 'is-active' ) );
	if ( current ) {
		reveal( current );
	}

	function openTab( key, focus ) {
		const from = tabs.find( ( tab ) => tab.classList.contains( 'is-active' ) );
		const to = tabs.find( ( tab ) => tab.dataset.tab === key );
		if ( ! to || to === from ) {
			return;
		}
		addresses[ from.dataset.tab ] = window.location.href;
		tabs.forEach( ( tab ) => {
			const on = tab === to;
			tab.classList.toggle( 'is-active', on );
			tab.setAttribute( 'aria-selected', on );
			tab.tabIndex = on ? 0 : -1;
		} );
		document.querySelectorAll( '[data-panel]' ).forEach( ( panel ) => {
			panel.hidden = panel.dataset.panel !== key;
		} );
		window.history.replaceState( null, '', addresses[ key ] || to.href );
		reveal( to );
		if ( focus ) {
			to.focus();
		}
	}

	const plainClick = ( event ) => event.button === 0 && ! event.metaKey && ! event.ctrlKey && ! event.shiftKey && ! event.altKey;
	tabs.forEach( ( tab, index ) => {
		tab.addEventListener( 'click', ( event ) => {
			if ( plainClick( event ) ) {
				event.preventDefault();
				openTab( tab.dataset.tab );
			}
		} );
		tab.addEventListener( 'keydown', ( event ) => {
			const last = tabs.length - 1;
			const next = { ArrowRight: index === last ? 0 : index + 1, ArrowLeft: index ? index - 1 : last, Home: 0, End: last }[ event.key ];
			if ( next !== undefined ) {
				event.preventDefault();
				openTab( tabs[ next ].dataset.tab, true );
			}
		} );
	} );

	/* Thumbnails: grid or list. The choice is remembered in this browser. */
	const thumbs = document.querySelector( '.dcme-thumbs' );
	let view = '';

	function applyView() {
		if ( ! thumbs || ! view ) {
			return;
		}
		thumbs.classList.toggle( 'is-list', view === 'list' );
		thumbs.classList.toggle( 'is-grid', view === 'grid' );
		thumbs.querySelectorAll( '[data-view]' ).forEach( ( link ) => {
			if ( link.dataset.view === view ) {
				link.setAttribute( 'aria-current', 'true' );
			} else {
				link.removeAttribute( 'aria-current' );
			}
		} );
		thumbs.querySelector( 'input[name="view"]' ).value = view;
		const address = new URL( window.location.href );
		address.searchParams.set( 'view', view );
		window.history.replaceState( null, '', address );
	}

	if ( thumbs ) {
		view = new URLSearchParams( window.location.search ).get( 'view' );
		if ( ! view ) {
			try {
				view = window.localStorage.getItem( 'dcme-view' );
			} catch ( error ) {
				view = '';
			}
		}
		view = view === 'list' ? 'list' : 'grid';
		applyView();
		thumbs.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( '[data-view]' );
			if ( ! link || ! plainClick( event ) ) {
				return;
			}
			event.preventDefault();
			view = link.dataset.view;
			applyView();
			try {
				window.localStorage.setItem( 'dcme-view', view );
			} catch ( error ) {} // Private browsing: the address still remembers it.
		} );
	}

	/** Load a search, sort or page link into its own panel instead of reloading the page. */
	async function refresh( panel, address ) {
		panel.setAttribute( 'aria-busy', 'true' );
		try {
			const response = await fetch( address, { credentials: 'same-origin' } );
			const fresh = new DOMParser().parseFromString( await response.text(), 'text/html' ).getElementById( panel.id );
			if ( ! response.ok || ! fresh ) {
				throw new Error();
			}
			panel.replaceChildren( ...fresh.childNodes );
			if ( panel.hidden ) {
				addresses[ panel.dataset.panel ] = address;
			} else {
				window.history.replaceState( null, '', address );
			}
			applyView(); // After the address change, because the link may carry the previous view.
			panel.removeAttribute( 'aria-busy' );
		} catch ( error ) {
			window.location.assign( address ); // Fall back to a normal page load.
		}
	}

	document.querySelectorAll( '.dcme-panel' ).forEach( ( panel ) => {
		panel.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( '.dcme-table th a, .dcme-pagination a, [data-open-tab]' );
			if ( ! link || ! plainClick( event ) ) {
				return;
			}
			event.preventDefault();
			if ( link.dataset.openTab ) {
				openTab( link.dataset.openTab, true );
			} else {
				refresh( panel, link.href );
			}
		} );
		panel.addEventListener( 'submit', ( event ) => {
			if ( event.target.closest( '.dcme-toolbar' ) ) {
				event.preventDefault();
				refresh( panel, event.target.action.split( '?' )[ 0 ] + '?' + new URLSearchParams( new FormData( event.target ) ) );
			}
		} );
	} );

	/** Refresh a card after generating (dashboard counts or sidebar links), without reloading the page. */
	async function updateCard( id ) {
		const card = $( id );
		try {
			const page = await ( await fetch( window.location.href, { credentials: 'same-origin' } ) ).text();
			card.replaceWith( new DOMParser().parseFromString( page, 'text/html' ).getElementById( id ) );
		} catch ( error ) {} // The card is correct after the next page load anyway.
	}

	/* Generate forms */
	document.querySelectorAll( '.dcme-generate' ).forEach( ( form ) => {
		const submit = form.querySelector( '[type="submit"]' );
		const stop = form.querySelector( '.dcme-stop' );
		const progress = form.querySelector( '.dcme-progress' );
		const bar = progress.querySelector( '.dcme-progress__bar span' );
		const label = progress.querySelector( '.dcme-progress__text' );
		const result = form.querySelector( '.dcme-result' );
		let stopped = false;

		stop.addEventListener( 'click', () => {
			stopped = true;
			stop.disabled = true;
		} );

		form.addEventListener( 'submit', async ( event ) => {
			event.preventDefault();
			if ( submit.disabled ) {
				return;
			}
			// A tab form is one step. A Quick start set is a list of steps.
			const set = form.querySelector( '[data-steps]:checked' );
			const steps = ( set ? JSON.parse( set.dataset.steps ) : [ { type: form.dataset.type, count: new FormData( form ).get( 'count' ) } ] ).map( ( step ) => {
				const fields = set ? new FormData() : new FormData( form );
				if ( set ) {
					Object.entries( step ).forEach( ( [ key, value ] ) => fields.set( key, value ) );
				}
				return { type: step.type, count: Math.min( 1000, Math.max( 1, parseInt( step.count, 10 ) || 1 ) ), fields };
			} );
			const total = steps.reduce( ( sum, step ) => sum + step.count, 0 );
			let made = 0;
			let failure = '';
			const show = () => {
				bar.style.width = ( made / total ) * 100 + '%';
				label.textContent = fill( i18n.progress, made, total );
			};

			stopped = false;
			submit.disabled = true;
			stop.disabled = false;
			stop.hidden = progress.hidden = false;
			result.hidden = true;
			busy( true );
			show();

			for ( const step of steps ) {
				let left = step.count;
				while ( left > 0 && ! stopped && ! failure ) {
					let created = 0;
					step.fields.set( 'remaining', left );
					try {
						created = ( await request( 'generate', step.type, step.fields ) ).created;
					} catch ( error ) {
						created = error.created || 0;
						failure = error.message;
					}
					made += created;
					left -= created;
					show();
				}
			}

			busy( false );
			submit.disabled = false;
			stop.hidden = progress.hidden = true;
			result.classList.toggle( 'is-error', !! failure );
			result.querySelector( 'span' ).textContent = failure
				? failure + ( made ? ' ' + fill( i18n.stopped, made ) : '' )
				: fill( made < total ? i18n.stopped : i18n.created, made );
			result.querySelector( 'a' ).hidden = ! made;
			result.hidden = false;
			if ( made ) {
				updateCard( set ? 'dcme-counts' : 'dcme-see' );
			}
		} );
	} );

	/* Help: copy the site details */
	const copy = $( 'dcme-copy' );
	if ( copy ) {
		const text = copy.textContent;
		copy.addEventListener( 'click', async () => {
			const details = $( 'dcme-system' );
			try {
				await navigator.clipboard.writeText( details.value );
			} catch ( error ) { // Sites without HTTPS have no clipboard access.
				details.select();
				document.execCommand( 'copy' );
			}
			copy.textContent = copy.dataset.done;
			setTimeout( () => {
				copy.textContent = text;
			}, 2000 );
		} );
	}

	const samePrice = $( 'dcme-products-same_price' );
	if ( samePrice ) {
		const sync = () => {
			$( 'dcme-price-row' ).hidden = ! samePrice.checked;
			$( 'dcme-price' ).disabled = ! samePrice.checked;
		};
		samePrice.addEventListener( 'change', sync );
		sync();
	}

	/* Comments: choose the post */
	const where = $( 'dcme-where' );
	if ( where ) {
		const search = $( 'dcme-post-search' );
		const list = $( 'dcme-post' );
		let timer = 0;
		let latest = 0;
		const sync = () => {
			const one = where.value === 'one';
			$( 'dcme-post-row' ).hidden = ! one;
			list.disabled = ! one;
		};
		where.addEventListener( 'change', sync );
		sync();

		search.addEventListener( 'keydown', ( event ) => event.key === 'Enter' && event.preventDefault() );
		search.addEventListener( 'input', () => {
			clearTimeout( timer );
			timer = setTimeout( async () => {
				const ticket = ++latest;
				let found = [];
				try {
					found = await request( 'find', 'comments', { search: search.value } );
				} catch ( error ) {
					found = [];
				}
				if ( ticket !== latest ) {
					return; // A newer search is on its way.
				}
				list.replaceChildren( ...( found.length ? found : [ { id: '', label: i18n.none } ] ).map( ( item ) => new Option( item.label, item.id ) ) );
			}, 300 );
		} );
	}

	/* Delete dialog */
	const modal = $( 'dcme-modal' );
	const cancel = $( 'dcme-modal-cancel' );
	const confirm = $( 'dcme-modal-confirm' );
	const close = $( 'dcme-modal-close' );
	const status = modal.querySelector( '.dcme-modal__status' );
	let opener = null;
	let running = false;

	function open( button ) {
		opener = button;
		$( 'dcme-modal-title' ).textContent = button.dataset.title;
		modal.querySelector( '.dcme-modal__users' ).hidden = button.dataset.users !== '1';
		modal.hidden = false;
		cancel.focus();
	}

	function dismiss() {
		if ( running ) {
			return;
		}
		if ( ! close.hidden ) {
			// Something was deleted: reload without the ?confirm shortcut so the counts are fresh.
			const next = new URL( window.location.href );
			[ 'confirm', 'paged', 's' ].forEach( ( key ) => next.searchParams.delete( key ) );
			window.location.replace( next );
			return;
		}
		modal.hidden = true;
		opener.focus();
	}

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '.dcme-delete' ); // Delegated, because lists are replaced while browsing.
		if ( button ) {
			open( button );
		}
	} );
	cancel.addEventListener( 'click', dismiss );
	close.addEventListener( 'click', dismiss );
	modal.addEventListener( 'click', ( event ) => event.target === modal && dismiss() );
	modal.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' ) {
			dismiss();
		}
		if ( event.key === 'Tab' ) {
			const items = [ ...modal.querySelectorAll( 'button' ) ].filter( ( item ) => ! item.hidden && ! item.disabled );
			const edge = event.shiftKey ? items[ 0 ] : items[ items.length - 1 ];
			if ( ! items.length || document.activeElement === edge ) {
				event.preventDefault();
				if ( items.length ) {
					( event.shiftKey ? items[ items.length - 1 ] : items[ 0 ] ).focus();
				}
			}
		}
	} );

	confirm.addEventListener( 'click', async () => {
		let deleted = 0;
		let kept = 0;
		let failure = '';
		running = true;
		busy( true );
		cancel.disabled = confirm.disabled = true;
		status.hidden = false;
		status.textContent = fill( i18n.deleting, 0 );

		try {
			for ( const type of opener.dataset.types.split( ',' ) ) {
				let batch = { cursor: 0, done: false };
				while ( ! batch.done ) {
					batch = await request( 'delete', type, { cursor: batch.cursor } );
					deleted += batch.deleted;
					kept += batch.kept;
					status.textContent = fill( i18n.deleting, deleted );
				}
			}
		} catch ( error ) {
			failure = error.message;
		}

		running = false;
		busy( false );
		$( 'dcme-modal-text' ).hidden = true;
		status.classList.toggle( 'is-error', !! failure );
		status.textContent = [ failure || fill( i18n.deleted, deleted ), kept ? fill( i18n.kept, kept ) : '' ].filter( Boolean ).join( ' ' );
		cancel.hidden = confirm.hidden = true;
		close.hidden = false;
		close.focus();
	} );

	/* Toolbar shortcuts open the matching dialog, but never delete on their own. */
	const wanted = new URLSearchParams( window.location.search ).get( 'confirm' );
	const target = wanted && /^[a-z]+$/.test( wanted ) ? $( 'dcme-delete-' + wanted ) : null;
	if ( wanted ) {
		const clean = new URL( window.location.href );
		clean.searchParams.delete( 'confirm' );
		window.history.replaceState( null, '', clean ); // A reload must not ask again.
	}
	if ( target && ! target.disabled ) {
		open( target );
	}
}() );
