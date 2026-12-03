<?php
/**
 * Get database updated to 4.1.0
 *
 * Card 1 lost its static 20px side / 24px bottom text inset (the new Inner
 * Padding control took it over), so card-1 Grid / Carousel blocks that never
 * set it get the old inset pinned (`CardPaddingCompat`) and render exactly as
 * in 4.0.0. Card 2 only gained the Inner Padding control — its default is
 * unchanged, so it needs no migration.
 *
 * Carousel pagination colors changed meaning for Numbers (and Pro's Fraction /
 * Scrollbar), as in Pro: `PaginationCompat` rewrites a 4.0.0 carousel so it renders
 * exactly as before. Pro's `Carousel3dCompat` (3D Carousel rotation) is not run —
 * that change is not in Free. A block Pro already migrated has its
 * attributes set and is left alone, and vice versa. Pro designs
 * (card-4…11, overlay-N, the 3D Carousel) are never written to — they keep the
 * old inset at render time through Pro_Gate::style_attributes().
 *
 * Runs over post content (incl. templates, synced patterns, saved templates)
 * and block widgets. Idempotent: already-migrated blocks are left alone.
 *
 * @package team-free
 * @subpackage team-free/src/Admin/update
 * @since 4.1.0
 */

use ShapedPlugin\WPTeam\Blocks\Includes\CardPaddingCompat;
use ShapedPlugin\WPTeam\Blocks\Includes\PaginationCompat;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Update version.
 */
update_option( 'sp_wp_team_version', '4.1.0' );
update_option( 'sp_wp_team_db_version', '4.1.0' );

global $wpdb;

// One bounded read: only rows that hold a Grid or Carousel block comment.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery
$sptp_rows = $wpdb->get_results(
	"SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type <> 'revision' AND ( post_content LIKE '%<!-- wp:sptp/carousel%' OR post_content LIKE '%<!-- wp:sptp/grid%' )"
);

$sptp_migrate = static function ( $content ) {
	$content = PaginationCompat::migrate_content( $content );
	return CardPaddingCompat::migrate_content( $content );
};

foreach ( (array) $sptp_rows as $sptp_row ) {
	$sptp_content = $sptp_migrate( $sptp_row->post_content );

	if ( $sptp_content !== $sptp_row->post_content ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update( $wpdb->posts, array( 'post_content' => $sptp_content ), array( 'ID' => $sptp_row->ID ) );
		clean_post_cache( $sptp_row->ID );
	}
}

// Block widgets live in an option, not wp_posts.
$sptp_widgets = get_option( 'widget_block' );
if ( is_array( $sptp_widgets ) ) {
	$sptp_widgets_changed = false;
	foreach ( $sptp_widgets as $sptp_key => $sptp_widget ) {
		if ( ! is_array( $sptp_widget ) || ! isset( $sptp_widget['content'] ) || ! is_string( $sptp_widget['content'] ) ) {
			continue;
		}
		$sptp_content = $sptp_migrate( $sptp_widget['content'] );
		if ( $sptp_content !== $sptp_widget['content'] ) {
			$sptp_widgets[ $sptp_key ]['content'] = $sptp_content;
			$sptp_widgets_changed                 = true;
		}
	}
	if ( $sptp_widgets_changed ) {
		update_option( 'widget_block', $sptp_widgets );
	}
}
