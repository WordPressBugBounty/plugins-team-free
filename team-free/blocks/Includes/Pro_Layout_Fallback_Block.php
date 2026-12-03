<?php
/**
 * Shared renderer for the Pro-only layout blocks (3D Carousel, Alternating
 * Grid, Spotlight, Thumbnails Slider).
 *
 * Their layouts are Pro features (CLAUDE.md Rule 8: no Pro feature logic ships
 * in Free). Each stays registered with its real `attributes.php` (Rule 2) so a
 * page built in Pro never shows an invalid-block warning once Pro is removed,
 * and renders through the free layout Pro_Gate::BLOCK_FALLBACK names — its own
 * card design normalizes to card-1 there (docs/pro-free-separation.md §4,
 * "renders through its free stand-in"). Their dynamic CSS is routed to the
 * same stand-in in DynamicCssGenerator.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Includes
 */

namespace ShapedPlugin\WPTeam\Blocks\Includes;

defined( 'ABSPATH' ) || exit;

/**
 * Class Pro_Layout_Fallback_Block.
 */
abstract class Pro_Layout_Fallback_Block extends AbstractBlock {

	/**
	 * The block slug (e.g. 'spotlight'); set by each Pro layout.
	 */
	const SLUG = '';

	/**
	 * Set block properties — the stand-in's assets, so its markup is styled.
	 *
	 * @return void
	 */
	protected function set_block_properties() {
		$this->block_name     = static::SLUG;
		$this->editor_scripts = array( 'sptp-blocks-editor' );
		$this->editor_styles  = array( 'sptp-blocks-editor' );
		$this->styles         = array( 'sptp-blocks-style', 'sp_team_fontawesome', 'sp_team_fontello' );
		$this->is_dynamic     = true;
	}

	/**
	 * The attributes the stand-in renders with — a Pro layout whose own controls
	 * do not ship (e.g. the Thumbnails Slider's thumbnail navigation) adjusts
	 * them so the stand-in still works. In memory only: the saved attributes are
	 * never touched (Rule 3).
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	protected function stand_in_attributes( $attributes ) {
		return $attributes;
	}

	/**
	 * Render through the stand-in's renderer (Pro_Gate::BLOCK_FALLBACK).
	 *
	 * @param array          $attributes Block attributes.
	 * @param string         $content    Inner block content.
	 * @param \WP_Block|null $block      Block instance.
	 * @return string
	 */
	public function render_block( $attributes, $content = '', $block = null ) {
		// Pro's editor always assigns a uniqueId. One without it was inserted in
		// Free (crown-marked in the Smart Team inserter section), where the canvas
		// shows only the upsell — so it renders nothing, as that notice promises,
		// instead of a layout nobody designed.
		if ( empty( $attributes['uniqueId'] ) ) {
			return '';
		}

		$stand_in = Pro_Gate::block_fallback( $this->namespace . '/' . $this->block_name );
		$stand_in = is_string( $stand_in ) ? Blocks_Register::instance()->get_block( substr( $stand_in, strpos( $stand_in, '/' ) + 1 ) ) : null;
		if ( ! $stand_in ) {
			return '';
		}

		// A Grid stand-in keeps paging with its sibling Ajax Pagination (free):
		// MemberLayoutBlock::inject_ajax_per_page() and Member_Ajax resolve the
		// Alternating Grid and Spotlight like a Grid.
		return $stand_in->render_block( $this->stand_in_attributes( $attributes ), $content, $block );
	}
}
