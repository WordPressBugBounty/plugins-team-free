<?php
/**
 * 3D Carousel block — Pro-only, fallback shim.
 *
 * The 3D / panorama carousel and its overlay cards are a Smart Team Pro
 * feature (CLAUDE.md Rule 8). The block stays registered with its real
 * `attributes.php` (Rule 2) and renders through the
 * Carousel block (the overlay-N design normalizes to card-1) — see
 * Includes\Pro_Layout_Fallback_Block and Pro_Gate::BLOCK_FALLBACK.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

namespace ShapedPlugin\WPTeam\Blocks\Types\Carousel_3d;

use ShapedPlugin\WPTeam\Blocks\Includes\Pro_Layout_Fallback_Block;

defined( 'ABSPATH' ) || exit;

/**
 * Class Carousel_3d
 */
class Carousel_3d extends Pro_Layout_Fallback_Block {

	/**
	 * Block slug.
	 */
	const SLUG = 'carousel-3d';
}
