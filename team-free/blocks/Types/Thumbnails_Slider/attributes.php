<?php
/**
 * Block-specific attributes for the Thumbnails Slider block.
 *
 * Starts from the Carousel schema (shared card set + slider/nav attributes) and
 * overrides it with the fixed `thumbs` card's Style One look (Figma "Thumbnails
 * Slider"). The member photo moves out of the card into the thumbnail rail, so
 * the Member Image attributes (resolution, ratio, size, filters, radius) style
 * the thumbnails. Style Two/Three values are applied by the editor's style
 * switch (apps/blocks/thumbnails-slider/styles.js). Merged with
 * CommonAttributes::get() inside AbstractBlock::load_attributes().
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

use ShapedPlugin\WPTeam\Blocks\Includes\Utils\Att_Utils;

defined( 'ABSPATH' ) || exit;

$sptp_ts_attributes = require dirname( __DIR__ ) . '/Carousel/attributes.php';

// The photo is the thumbnail, never a card element; skills ride as an inline row.
$sptp_ts_rows = array();
foreach ( $sptp_ts_attributes['cardElements']['default'] as $sptp_ts_row ) {
	if ( 'image' !== $sptp_ts_row['value'] ) {
		$sptp_ts_rows[] = $sptp_ts_row;
	}
}
$sptp_ts_attributes['cardElements']['default'] = $sptp_ts_rows;

return array_merge(
	$sptp_ts_attributes,
	array(
		// The block has exactly one card design — never shown in the UI.
		'cardDesign'             => Att_Utils::select_field( 'thumbs' ),
		'contentAlignment'       => Att_Utils::button_group( 'center' ),

		// --- Display Settings → Settings tab -----------------------------------
		// style-1 | style-2 | style-3.
		'thumbStyle'             => Att_Utils::select_field( 'style-1' ),
		// top | bottom (style-1, style-3) — left | right (style-2).
		'thumbPosition'          => Att_Utils::button_group( 'top' ),
		// Visible thumbnails — the rail width, not the slide count.
		'thumbCount'             => Att_Utils::single_responsive( 5, 5, 3, '' ),
		'thumbsContentGap'       => Att_Utils::single_responsive( 24, 20, 16, 'px' ),
		// Card notch pointing at the active thumbnail (Styles One/Two).
		'showActiveIndicator'    => Att_Utils::boolean( true ),

		// --- Thumbnails panel ---------------------------------------------------
		'thumbGap'               => Att_Utils::single_responsive( 24, 16, 12, 'px' ),
		'thumbScaleActive'       => Att_Utils::boolean( true ),
		'thumbActiveScale'       => Att_Utils::range_control( 1.5, '' ),
		// Ring on every thumbnail (Normal) and on the hovered + active one (Hover & Active).
		'thumbBorderWidth'       => Att_Utils::range_control( '', 'px' ),
		'thumbBorderColor'       => Att_Utils::string( '' ),
		'thumbActiveBorderWidth' => Att_Utils::range_control( '', 'px' ),
		'thumbActiveBorderColor' => Att_Utils::string( '' ),
		// Tint over the photo; `hover` paints the hovered and the active thumbnail.
		'thumbOverlay'           => Att_Utils::background( 'transparent', '', 'linear-gradient(180deg,rgba(0,0,0,0) 0%,rgba(0,0,0,0.45) 100%)', '' ),
		'imageResolution'        => Att_Utils::select_field( 'medium' ),
		'imageAspectRatio'       => Att_Utils::select_field( '1-1' ),
		'imageSize'              => Att_Utils::width_height( 80, '', 'px', 'px' ),
		'imageBorderRadius'      => Att_Utils::spacing( 50, 50, 50, 50, '%', true ),
		// Inactive thumbnails are grayscale; hover and the active one show color.
		'imageSaturate'          => Att_Utils::range_control( 0, '%' ),

		// --- Main slider (Slider tab) ------------------------------------------
		'columns'                => Att_Utils::single_responsive( 1, 1, 1, '' ),
		'columnGap'              => Att_Utils::single_responsive( 24, 24, 24, 'px' ),
		'enableNavigationArrow'  => Att_Utils::boolean( false ),
		'enablePaginationDots'   => Att_Utils::boolean( false ),
		// One member at a time, so a slow, deliberate change.
		'carouselSpeed'          => Att_Utils::range_control( 3000, 'ms' ),
		'adaptiveHeight'         => Att_Utils::boolean( true ),
		'pauseOnHover'           => Att_Utils::boolean( true ),

		// --- Content card (Figma: #F7FFFD panel, #B7DBCE hairline, 12px corners) -
		'cardBg'                 => Att_Utils::background( 'bgColor', '#F7FFFD' ),
		'cardBorder'             => Att_Utils::border( 'solid', '#B7DBCE', '#B7DBCE' ),
		'cardBorderHover'        => Att_Utils::border( 'solid', '#B7DBCE', '#B7DBCE' ),
		'cardBorderRadius'       => Att_Utils::spacing( 12, 12, 12, 12, 'px', true ),
		'cardPadding'            => Att_Utils::responsive_spacing( 48, 0, 48, 0, 'px', false ),
		'nameTypography'         => Att_Utils::typography( '', '600' ),
		'nameFontSize'           => Att_Utils::single_responsive( 24, '', 20, 'px' ),
		'nameLineHeight'         => Att_Utils::single_responsive( 1.3, '', '', '' ),
		'roleFontSize'           => Att_Utils::single_responsive( 16, '', '', 'px' ),
		'bioFontSize'            => Att_Utils::single_responsive( 16, '', 15, 'px' ),
		'bioLineHeight'          => Att_Utils::single_responsive( 1.6, '', '', '' ),
		// Skills read as one "Skills: PHP, JavaScript" line (style.scss adds the label + commas).
		'skillsDisplayStyle'     => Att_Utils::button_group( 'button' ),
		'skillsItemGap'          => Att_Utils::single_responsive( 8, 8, 8, 'px' ),
		'skillButtonColor'       => Att_Utils::string( '#2F2F2F' ),
		'skillButtonBorder'      => Att_Utils::border( 'none', '#dcdcdc', '#dcdcdc' ),
		'skillButtonPadding'     => Att_Utils::responsive_spacing( 0, 0, 0, 0, 'px', true ),
		'skillButtonTypography'  => Att_Utils::typography( '', '400' ),
		'skillButtonFontSize'    => Att_Utils::single_responsive( 14, '', '', 'px' ),
		'socialIconStyle'        => Att_Utils::select_field( 'style-3' ),
		'socialIconSize'         => Att_Utils::single_responsive( 15, 15, 15, 'px' ),
		'socialIconAreaSize'     => Att_Utils::single_responsive( 38, 38, 36, 'px' ),
		'socialItemGap'          => Att_Utils::single_responsive( 10, 10, 8, 'px' ),
		'socialIconPosition'     => Att_Utils::select_field( 'content' ),
		'socialIconColor'        => Att_Utils::string( '#1E1E1E' ),
		'socialIconColorHover'   => Att_Utils::string( '' ),
		'socialBgColor'          => Att_Utils::string( 'transparent' ),
		'socialBgColorHover'     => Att_Utils::string( '' ),
		'socialBorder'           => Att_Utils::border( 'solid', '#DDDDDD', '#DDDDDD' ),
		'socialBorderHover'      => Att_Utils::border( 'solid', '#DDDDDD', '#DDDDDD' ),
	)
);
