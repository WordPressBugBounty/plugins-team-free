<?php
/**
 * Thumbnails Slider block — Pro-only, fallback shim.
 *
 * The thumbnail-navigated slider is a Smart Team Pro feature (CLAUDE.md Rule 8). The block stays
 * registered with its real `attributes.php` (Rule 2) and renders through the
 * Carousel block (the `thumbs` design normalizes to card-1) — see
 * Includes\Pro_Layout_Fallback_Block and Pro_Gate::BLOCK_FALLBACK.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

namespace ShapedPlugin\WPTeam\Blocks\Types\Thumbnails_Slider;

use ShapedPlugin\WPTeam\Blocks\Includes\Pro_Layout_Fallback_Block;

defined( 'ABSPATH' ) || exit;

/**
 * Class Thumbnails_Slider
 */
class Thumbnails_Slider extends Pro_Layout_Fallback_Block {

	/**
	 * Block slug.
	 */
	const SLUG = 'thumbnails-slider';

	/**
	 * Its navigation is the thumbnail strip (Pro), and its photo lives there
	 * too, so the Carousel stand-in shows arrows, dots and the card photo —
	 * otherwise one text-only card with no way to move on. In memory only.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	protected function stand_in_attributes( $attributes ) {
		$attributes['enableNavigationArrow'] = true;
		$attributes['enablePaginationDots']  = true;

		$rows      = isset( $attributes['cardElements'] ) && is_array( $attributes['cardElements'] ) ? $attributes['cardElements'] : array();
		$has_image = false;
		foreach ( $rows as $index => $row ) {
			if ( is_array( $row ) && 'image' === ( $row['value'] ?? '' ) ) {
				$rows[ $index ]['show'] = true;
				$has_image              = true;
			}
		}
		if ( ! $has_image ) {
			array_unshift(
				$rows,
				array(
					'id'    => 'image',
					'value' => 'image',
					'show'  => true,
				)
			);
		}
		$attributes['cardElements'] = $rows;

		return $attributes;
	}
}
