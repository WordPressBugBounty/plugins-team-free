<?php
/**
 * Block-specific attributes for the Alternating Grid block.
 *
 * Reuses the shared member-card schema; the overrides below are the one fixed
 * `alternating` card design's look (Figma "Alternating Grid") plus the layout's
 * own controls. Merged with CommonAttributes::get() inside
 * AbstractBlock::load_attributes().
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

use ShapedPlugin\WPTeam\Blocks\Includes\Utils\Att_Utils;

defined( 'ABSPATH' ) || exit;

$sptp_alt_attributes = require dirname( __DIR__, 2 ) . '/Attributes/member-card-attributes.php';

// The design's stock card: social icons right under the name/role, then the
// bio, then the email + mobile rows (shown).
$sptp_alt_rows = array();
foreach ( $sptp_alt_attributes['cardElements']['default'] as $sptp_alt_row ) {
	if ( in_array( $sptp_alt_row['value'], array( 'email', 'mobile' ), true ) ) {
		$sptp_alt_row['show'] = true;
	}
	$sptp_alt_rows[ $sptp_alt_row['value'] ] = $sptp_alt_row;
}
$sptp_alt_first = array();
foreach ( array( 'image', 'name', 'role', 'social', 'bio' ) as $sptp_alt_key ) {
	$sptp_alt_first[ $sptp_alt_key ] = $sptp_alt_rows[ $sptp_alt_key ];
}
$sptp_alt_attributes['cardElements']['default'] = array_values( $sptp_alt_first + $sptp_alt_rows );

return array_merge(
	$sptp_alt_attributes,
	array(
		// The block has exactly one card design — never shown in the UI.
		'cardDesign'         => Att_Utils::select_field( 'alternating' ),
		'columns'            => Att_Utils::single_responsive( 2, 1, 1, '' ),
		'contentAlignment'   => Att_Utils::button_group( 'left' ),
		'imageAspectRatio'   => Att_Utils::select_field( '3-4' ),
		'imageBorderRadius'  => Att_Utils::spacing( 0, 0, 0, 0, 'px', true ),
		'cardBg'             => Att_Utils::background( 'bgColor', '#E1F1EC' ),
		'nameFontSize'       => Att_Utils::single_responsive( 20, '', '', 'px' ),
		'roleFontSize'       => Att_Utils::single_responsive( 15, '', '', 'px' ),
		'bioFontSize'        => Att_Utils::single_responsive( 16, '', '', 'px' ),
		'metaTextColor'      => Att_Utils::string( '#2f2f2f' ),
		'metaIconColor'      => Att_Utils::string( '#2f2f2f' ),
		'socialIconStyle'    => Att_Utils::select_field( 'style-1' ),
		'socialIconSize'     => Att_Utils::single_responsive( 20, 20, 20, 'px' ),
		'socialIconAreaSize' => Att_Utils::single_responsive( 24, 24, 24, 'px' ),
		'socialItemGap'      => Att_Utils::single_responsive( 4, 4, 4, 'px' ),

		// --- Indicator (the arrow on the content panel, pointing at the photo) ---
		'showIndicator'      => Att_Utils::boolean( true ),
		'indicatorPosition'  => Att_Utils::single_responsive( 50, '', '', '%' ),

		// --- Team-group addon toggles (same as Grid) -----------------------------
		'ajaxPagination'     => Att_Utils::boolean( false ),
		'liveFrontendFilter' => Att_Utils::boolean( false ),
		'ajaxSearch'         => Att_Utils::boolean( false ),
	)
);
