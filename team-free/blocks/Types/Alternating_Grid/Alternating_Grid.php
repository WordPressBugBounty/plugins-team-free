<?php
/**
 * Alternating Grid block — Pro-only, fallback shim.
 *
 * The alternating image/content grid is a Smart Team Pro feature (CLAUDE.md Rule 8). The block stays
 * registered with its real `attributes.php` (Rule 2) and renders through the
 * Grid block (the `alternating` design normalizes to card-1) — see
 * Includes\Pro_Layout_Fallback_Block and Pro_Gate::BLOCK_FALLBACK.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

namespace ShapedPlugin\WPTeam\Blocks\Types\Alternating_Grid;

use ShapedPlugin\WPTeam\Blocks\Includes\Pro_Layout_Fallback_Block;

defined( 'ABSPATH' ) || exit;

/**
 * Class Alternating_Grid
 */
class Alternating_Grid extends Pro_Layout_Fallback_Block {

	/**
	 * Block slug.
	 */
	const SLUG = 'alternating-grid';
}
