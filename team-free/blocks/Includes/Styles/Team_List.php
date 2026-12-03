<?php
/**
 * List dynamic CSS renderer (frontend).
 *
 * PHP twin of apps/blocks/team-list/dynamicCss.js. The shared card rules live
 * in the CardCss base; this class adds the row gap and, for list-2 / list-3,
 * the photo width the panel overlap / photo-block width is derived from. Image Position is a root
 * class handled by team-list/style.scss (Zig Zag is Pro, never rendered).
 *
 * @package ShapedPlugin\WPTeam\Blocks
 */

namespace ShapedPlugin\WPTeam\Blocks\Includes\Styles;

use ShapedPlugin\WPTeam\Blocks\Includes\Utils\Css_Helpers;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Team_List
 */
class Team_List extends CardCss {

	/**
	 * Layout rules for a single device.
	 *
	 * @param string $device Device key (Desktop|Tablet|Mobile).
	 * @return array<int, array{selector:string,styles:array<string,string>}>
	 */
	protected function layout_responsive_css( $device ) {
		$base  = '#' . $this->unique_id;
		$rules = array();

		if ( 'Desktop' === $device ) {
			$gap      = $this->attributes['verticalGap']['value'] ?? '';
			$gap_unit = $this->attributes['verticalGap']['unit'] ?? 'px';
			if ( '' !== $gap && null !== $gap ) {
				$rules[] = array(
					'selector' => $base . ' .sp-smart-team-grid__items',
					'styles'   => array( 'row-gap' => $gap . $gap_unit ),
				);
			}
		}

		if ( in_array( $this->attributes['cardDesign'] ?? '', array( 'list-2', 'list-3' ), true ) ) {
			$photo = Css_Helpers::card_image_width( $this->attributes, $device );
			if ( '' !== $photo ) {
				$rules[] = array(
					'selector' => $base . ' .sp-smart-team-card',
					'styles'   => array( '--sptp-list-photo' => $photo ),
				);
			}
		}

		return $rules;
	}
}
