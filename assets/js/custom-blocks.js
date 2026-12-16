/* global acf, jQuery */
( function ( $ ) {
	$( document ).ready( function () {
		if ( typeof acf === 'undefined' ) {
			return;
		}

		acf.add_filter( 'select2_ajax_data', function ( data, args, $input ) {
			if (
				! data.field_key ||
				! data.field_key.includes( 'taxonomy_list_items' )
			) {
				return data;
			}

			// Add selected taxonomy type to request for the current block.
			// The taxonomy field is a sibling of this terms field; a page-wide
			// lookup would return the first block on the page instead.
			let $taxonomy =
				$input && $input.length
					? $input
							.closest( '.acf-field' )
							.siblings( '.acf-field[data-name=taxonomies_list]' )
							.first()
					: $();

			if ( ! $taxonomy.length ) {
				$taxonomy = $( 'div[data-name=taxonomies_list]' );
			}

			data.taxonomy_selected = acf.getField( $taxonomy ).val();

			return data;
		} );
	} );
} )( jQuery );
