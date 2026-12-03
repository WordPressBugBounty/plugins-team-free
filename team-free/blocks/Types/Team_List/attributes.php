<?php
/**
 * Block-specific attributes for the List block.
 *
 * Reuses the shared member-card schema; the overrides below are List Style
 * One's look (Figma "List") plus the layout's own controls. The other two
 * styles' values arrive through the style picker's preset patch
 * (apps/blocks/team-list/styles.js). Merged with CommonAttributes::get()
 * inside AbstractBlock::load_attributes().
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

use ShapedPlugin\WPTeam\Blocks\Includes\Utils\Att_Utils;

defined( 'ABSPATH' ) || exit;

$sptp_list_attributes = require dirname( __DIR__, 2 ) . '/Attributes/member-card-attributes.php';

return array_merge(
	$sptp_list_attributes,
	array(
		// list-1 | list-2 | list-3 — chosen in Display Settings → Choose Card Design.
		'cardDesign'         => Att_Utils::select_field( 'list-1' ),
		'imagePosition'      => Att_Utils::button_group( 'left' ),
		// Zig Zag Orientation is Pro: registered (Rule 2), never read in Free.
		'zigZag'             => Att_Utils::boolean( false ),
		'verticalGap'        => Att_Utils::range_control( 38, 'px' ),
		'contentAlignment'   => Att_Utils::button_group( 'left' ),
		'contentPosition'    => Att_Utils::button_group( 'center' ),
		'imageAspectRatio'   => Att_Utils::select_field( '1-1' ),
		'imageSize'          => Att_Utils::width_height( 282, '', 'px', 'px' ),
		'imageBorderRadius'  => Att_Utils::spacing( 4, 4, 4, 4, 'px', true ),
		'nameFontSize'       => Att_Utils::single_responsive( 20, '', '', 'px' ),
		'roleFontSize'       => Att_Utils::single_responsive( 15, '', '', 'px' ),
		'bioFontSize'        => Att_Utils::single_responsive( 15, '', '', 'px' ),
		// Outlined icon chips (Figma) live in Custom Styling, so switching it off
		// falls back to the style's brand-colored circles — as the Thumbnails Slider.
		'socialIconStyle'      => Att_Utils::select_field( 'style-3' ),
		'socialIconSize'       => Att_Utils::single_responsive( 15, 15, 15, 'px' ),
		'socialIconAreaSize'   => Att_Utils::single_responsive( 38, 38, 38, 'px' ),
		'socialItemGap'        => Att_Utils::single_responsive( 10, 10, 10, 'px' ),
		'socialIconColor'      => Att_Utils::string( '#1E1E1E' ),
		'socialIconColorHover' => Att_Utils::string( '' ),
		'socialBgColor'        => Att_Utils::string( 'transparent' ),
		'socialBgColorHover'   => Att_Utils::string( '' ),
		'socialBorder'         => Att_Utils::border( 'solid', '#DDDDDD', '#DDDDDD' ),
		'socialBorderHover'    => Att_Utils::border( 'solid', '#DDDDDD', '#DDDDDD' ),

		// --- Team-group addon toggles (same as Grid) -----------------------------
		// Ajax Pagination is free; Live Frontend Filter and Ajax Search are Pro
		// (locked toggles, never written — a Pro-saved value is kept as is).
		'ajaxPagination'     => Att_Utils::boolean( false ),
		'liveFrontendFilter' => Att_Utils::boolean( false ),
		'ajaxSearch'         => Att_Utils::boolean( false ),
	)
);
