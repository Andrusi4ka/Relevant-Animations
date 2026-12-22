<?php
/**
 * A rule's Pages: a drop-down with boxes, "All of the site" first, then the
 * site's pages, with a search (assets/js/pages-field.js). None ticked: the
 * rule works everywhere. Sent as rule[pages][].
 *
 * @package Relevant_Animations
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Relevant_Animations_Pages_Field {

	// The most pages listed.
	const MAX = 500;

	/**
	 * The site's pages, in their order, each under its parent.
	 *
	 * @return array [ [ 'id' => int, 'title' => string, 'depth' => int ], … ]
	 */
	public static function pages() {
		$found = get_pages(
			array(
				'post_status' => 'publish,private,draft',
				'sort_column' => 'menu_order,post_title',
				'number'      => self::MAX,
			)
		);
		$list  = array();
		foreach ( $found as $page ) {
			$list[] = array(
				'id'    => (int) $page->ID,
				'title' => self::title( $page ),
				'depth' => count( get_post_ancestors( $page ) ),
			);
		}
		return $list;
	}

	/**
	 * @param WP_Post $page A page.
	 * @return string Its title, with its status when it is not published.
	 */
	public static function title( $page ) {
		$title  = '' !== trim( $page->post_title ) ? $page->post_title : __( '(no title)', 'relevant-animations' );
		$status = get_post_status_object( $page->post_status );
		if ( 'publish' !== $page->post_status && $status ) {
			$title .= ' — ' . $status->label;
		}
		return $title;
	}

	/**
	 * What the rule's pages are, in a few words (the list of rules).
	 *
	 * @param int[] $pages Page IDs.
	 * @return string
	 */
	public static function summary( $pages ) {
		if ( ! $pages ) {
			return __( 'All of the site', 'relevant-animations' );
		}
		$page = 1 === count( $pages ) ? get_post( $pages[0] ) : null;
		if ( $page ) {
			return self::title( $page );
		}
		/* translators: %d: how many pages. */
		return sprintf( _n( '%d page', '%d pages', count( $pages ), 'relevant-animations' ), count( $pages ) );
	}

	/**
	 * The field.
	 *
	 * @param int[] $value The pages ticked now.
	 * @return string
	 */
	public static function render( $value ) {
		$all = __( 'All of the site', 'relevant-animations' );
		return sprintf(
			'<div class="rlan-pages" data-all="%1$s" data-many="%2$s"><input type="hidden" name="%3$s" value=""><button type="button" class="rlan-pages__toggle" id="rlan-pages" aria-expanded="false" aria-controls="rlan-pages-panel"><span class="rlan-pages__summary">%4$s</span></button><div class="rlan-pages__panel" id="rlan-pages-panel" hidden><input type="search" class="rlan-pages__search" placeholder="%5$s" aria-label="%5$s" data-relevant-animations-ignore><label class="rlan-pages__item rlan-pages__item--all"><input type="checkbox" class="rlan-pages__all"%6$s> <span>%4$s</span></label><ul class="rlan-pages__list">%7$s</ul><p class="rlan-pages__none" hidden>%8$s</p></div></div>',
			esc_attr( $all ),
			/* translators: %d: how many pages are ticked. */
			esc_attr__( '%d pages', 'relevant-animations' ),
			esc_attr( Relevant_Animations_Fields::name( 'pages' ) . '[]' ),
			esc_html( $all ),
			esc_attr__( 'Search pages', 'relevant-animations' ),
			checked( empty( $value ), true, false ),
			self::items( $value ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in items().
			esc_html__( 'No pages found.', 'relevant-animations' )
		);
	}

	/**
	 * @param int[] $value The pages ticked now.
	 * @return string The list's items.
	 */
	private static function items( $value ) {
		$name  = Relevant_Animations_Fields::name( 'pages' ) . '[]';
		$items = '';
		foreach ( self::pages() as $page ) {
			$items .= sprintf(
				'<li class="rlan-pages__item" style="padding-left:%1$dpx"><label><input type="checkbox" name="%2$s" value="%3$d"%4$s> <span>%5$s</span></label></li>',
				8 + 16 * min( 5, $page['depth'] ),
				esc_attr( $name ),
				$page['id'],
				checked( in_array( $page['id'], $value, true ), true, false ),
				esc_html( $page['title'] )
			);
		}
		return $items;
	}
}
