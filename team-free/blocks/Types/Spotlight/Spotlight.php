<?php
/**
 * Spotlight block — Pro-only, fallback shim.
 *
 * The spotlight panel/popup layout is a Smart Team Pro feature (CLAUDE.md Rule 8). The block stays
 * registered with its real `attributes.php` (Rule 2) and renders through the
 * Grid block (the `spotlight` design normalizes to card-1) — see
 * Includes\Pro_Layout_Fallback_Block and Pro_Gate::BLOCK_FALLBACK.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

namespace ShapedPlugin\WPTeam\Blocks\Types\Spotlight;

use ShapedPlugin\WPTeam\Blocks\Includes\Pro_Layout_Fallback_Block;

defined( 'ABSPATH' ) || exit;

/**
 * Class Spotlight
 */
class Spotlight extends Pro_Layout_Fallback_Block {

	/**
	 * Block slug.
	 */
	const SLUG = 'spotlight';

	/**
	 * Member Image attributes the Pro grid thumbnail keeps its own copy of
	 * (`thumbImage…`, see thumb_key()). Schema only — attributes.php registers
	 * the copies so Pro-saved values survive (Rule 2); Free never reads them.
	 */
	const IMAGE_KEYS = array(
		'imageResolution',
		'imageAspectRatio',
		'imageSize',
		'imageMasking',
		'imageMaskShape',
		'imageFlip',
		'imageLazyLoad',
		'imageRetina',
		'imageSpecialTag',
		'imageSpecialTagStyle',
		'imageSpecialTagPosition',
		'imageHoverEffect',
		'imageBlur',
		'imageBrightness',
		'imageContrast',
		'imageSaturate',
		'imageHue',
		'imageBlurHover',
		'imageBrightnessHover',
		'imageContrastHover',
		'imageSaturateHover',
		'imageHueHover',
		'imageBorderRadius',
		'imageMargin',
		'imageRadius',
		'imageTagColor',
		'imageTagBg',
		'imageTagTypography',
		'imageTagFontSize',
		'imageTagLineHeight',
		'imageTagLetterSpacing',
		'imageTagWordSpacing',
		'imageTagGlobalTypo',
	);

	/**
	 * The thumbnail's copy of a Member Image attribute: `imageSize` → `thumbImageSize`.
	 *
	 * @param string $key Member Image attribute key.
	 * @return string
	 */
	public static function thumb_key( $key ) {
		return 'thumb' . ucfirst( $key );
	}
}
