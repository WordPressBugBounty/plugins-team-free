<?php
/**
 * Block-specific attributes for the Spotlight block.
 *
 * Reuses the shared member-card schema for the details card; the overrides
 * below are Spotlight Style One's look (Figma "Spotlight", 2981:203805) plus
 * the layout's own controls. Style Two's values arrive through the style
 * picker's preset patch (apps/blocks/spotlight/styles.js). Merged with
 * CommonAttributes::get() inside AbstractBlock::load_attributes().
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

use ShapedPlugin\WPTeam\Blocks\Includes\Utils\Att_Utils;
use ShapedPlugin\WPTeam\Blocks\Types\Spotlight\Spotlight;

defined( 'ABSPATH' ) || exit;

$sptp_spotlight_attributes = require dirname( __DIR__, 2 ) . '/Attributes/member-card-attributes.php';

$sptp_spotlight_attributes = array_merge(
	$sptp_spotlight_attributes,
	array(
		// The details card has one fixed design; the layout style is spotlightStyle.
		'cardDesign'          => Att_Utils::select_field( 'spotlight' ),
		// style-one = details panel beside the avatars | style-two = popup over the avatar.
		'spotlightStyle'      => Att_Utils::select_field( 'style-one' ),
		'spotlightPosition'   => Att_Utils::button_group( 'right' ),
		'popupTrigger'        => Att_Utils::button_group( 'click' ),
		'limit'               => Att_Utils::number( 12 ),
		'columns'             => Att_Utils::single_responsive( 4, 3, 3, '' ),
		'horizontalGap'       => Att_Utils::range_control( 24, 'px' ),
		'verticalGap'         => Att_Utils::range_control( 24, 'px' ),
		'spotlightGap'        => Att_Utils::range_control( 80, 'px' ),
		'spotlightWidth'      => Att_Utils::single_responsive( 33, '', '', '%' ),
		'popupWidth'          => Att_Utils::single_responsive( 380, '', '', 'px' ),
		'alignItems'          => Att_Utils::select_field( 'start' ),
		// Legacy (no control): the Active Border Color fallback for blocks saved before it.
		'activeRingColor'     => Att_Utils::string( '#2B5F47' ),
		// Thumbnail ring — Normal on every avatar, Hover on the hovered / active / open one.
		'thumbBorderWidth'       => Att_Utils::range_control( '', 'px' ),
		'thumbBorderColor'       => Att_Utils::string( '' ),
		'thumbActiveBorderWidth' => Att_Utils::range_control( '', 'px' ),
		'thumbActiveBorderColor' => Att_Utils::string( '' ),
		'cardElements'        => Att_Utils::sortable_list(
			array(
				array( 'image', 'Photo/Image', true ),
				array( 'name', 'Member Name', true ),
				array( 'role', 'Position/Job Title', true ),
				array( 'bio', 'Short Bio', true ),
				array( 'skills', 'Skills', true ),
				array( 'email', 'Email Address', true ),
				array( 'mobile', 'Mobile (personal)', false ),
				array( 'phone', 'Phone (business)', true ),
				array( 'location', 'Location', false ),
				array( 'website', 'Website', false ),
				array( 'experience', 'Year of Experience', false ),
				array( 'language', 'Language', false ),
				array( 'gender', 'Gender', false ),
				array( 'custom', 'Custom Info', false ),
				array( 'social', 'Social Profiles', false ),
			)
		),
		'readMoreButton'      => Att_Utils::boolean( true ),
		'readMoreTypography'  => Att_Utils::typography( '', '', '', '', 'underline' ),
		'contentAlignment'    => Att_Utils::button_group( 'left' ),
		'skillsDisplayStyle'  => Att_Utils::button_group( 'button' ),
		'imageAspectRatio'    => Att_Utils::select_field( '1-1' ),
		'imageBorderRadius'   => Att_Utils::spacing( 50, 50, 50, 50, '%', true ),
		// Details photo size for the Custom ratio; other ratios keep style.scss's 364px.
		'imageSize'           => Att_Utils::width_height( 364, '', 'px', 'px' ),
		'nameColor'           => Att_Utils::string( '#2F2F2F' ),
		'nameFontSize'        => Att_Utils::single_responsive( 24, '', '', 'px' ),
		'roleFontSize'        => Att_Utils::single_responsive( 16, '', '', 'px' ),
		'bioColor'            => Att_Utils::string( '#2F2F2F' ),
		'bioFontSize'         => Att_Utils::single_responsive( 16, '', '', 'px' ),
		'metaTextColor'       => Att_Utils::string( '#2F2F2F' ),
		'metaIconColor'       => Att_Utils::string( '#2F2F2F' ),

		// --- Team-group addon toggles (same as Grid) -----------------------------
		'ajaxPagination'      => Att_Utils::boolean( false ),
		'liveFrontendFilter'  => Att_Utils::boolean( false ),
		'ajaxSearch'          => Att_Utils::boolean( false ),
	)
);

// Member Image → Thumbnail: the grid avatar's own copy of every image setting,
// starting from the details photo's values (Spotlight::thumb_key()).
foreach ( Spotlight::IMAGE_KEYS as $sptp_image_key ) {
	if ( isset( $sptp_spotlight_attributes[ $sptp_image_key ] ) ) {
		$sptp_spotlight_attributes[ Spotlight::thumb_key( $sptp_image_key ) ] = $sptp_spotlight_attributes[ $sptp_image_key ];
	}
}
// The thumbnail fills its grid column.
$sptp_spotlight_attributes['thumbImageSize'] = Att_Utils::width_height( 100, '', '%', 'px' );

return $sptp_spotlight_attributes;
