<?php
/**
 * Card 1 inner padding — 4.0.0 → 4.1.0 compatibility.
 *
 * Card 1's text area lost its static 20px side / 24px bottom inset in 4.1.0 (only
 * the 20px top remains; Inner Padding now controls the rest). A default is never
 * written into saved markup, so a 4.0.0 card-1 Grid / Carousel that never set
 * Inner Padding would silently lose that inset on update. These helpers pin the
 * old sides onto those blocks. Used by the 4.1.0 database updater and the Ready
 * Patterns REST route.
 *
 * Port of Smart Team Pro's class of the same name: same blocks, same value, same
 * skip rules, so whichever plugin migrates first, the other finds the attribute
 * set and leaves the block alone. A Pro design (card-6, overlay-N, …) is never
 * touched, so re-activating Pro restores it byte for byte.
 *
 * @package team-free
 * @since 4.1.0
 */

namespace ShapedPlugin\WPTeam\Blocks\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Card 1 inner padding attribute migration.
 */
class CardPaddingCompat {

	/**
	 * Layout blocks whose empty `cardDesign` resolves to card-1.
	 */
	const BLOCKS = array( 'sptp/grid', 'sptp/carousel' );

	/**
	 * Card 1's 4.0.0 text inset as a `cardInnerPadding` value: 20px sides, 24px
	 * bottom. Top stays unset — its fallback (20px, cancelled by a leading photo)
	 * is unchanged. Also what Pro_Gate::style_attributes() reads for a Pro design
	 * rendered as card-1, which must not be migrated.
	 *
	 * @return array
	 */
	public static function legacy_inset() {
		return array(
			'device'    => array(
				'Desktop' => array(
					'top'    => '',
					'right'  => 20,
					'bottom' => 24,
					'left'   => 20,
				),
				'Tablet'  => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				),
				'Mobile'  => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				),
			),
			'unit'      => array(
				'Desktop' => 'px',
				'Tablet'  => 'px',
				'Mobile'  => 'px',
			),
			'allChange' => false,
		);
	}

	/**
	 * Migrate one block's attributes.
	 *
	 * @param array $attrs Decoded block attributes.
	 * @return array|null Updated attributes, or null when nothing changes.
	 */
	public static function migrate_attributes( $attrs ) {
		$design = $attrs['cardDesign'] ?? '';
		if ( ( '' !== $design && 'card-1' !== $design ) || isset( $attrs['cardInnerPadding'] ) ) {
			return null;
		}
		$attrs['cardInnerPadding'] = self::legacy_inset();
		return $attrs;
	}

	/**
	 * Migrate every card-1 Grid / Carousel block comment in serialized markup.
	 *
	 * @param string $content Serialized block markup.
	 * @return string Markup, unchanged when nothing needed migrating.
	 */
	public static function migrate_content( $content ) {
		if ( ! is_string( $content ) ) {
			return $content;
		}
		if ( false === strpos( $content, '<!-- wp:sptp/grid' ) && false === strpos( $content, '<!-- wp:sptp/carousel' ) ) {
			return $content;
		}

		// `carousel(?![\w-])` keeps sptp/carousel-3d out.
		$migrated = preg_replace_callback(
			'/<!-- wp:(sptp\/(?:grid|carousel)(?![\w-]))(?: (\{.*?\}))?(\s+\/?-->)/s',
			static function ( $m ) {
				$attrs = array();
				if ( '' !== $m[2] ) {
					$attrs = json_decode( $m[2], true );
					if ( ! is_array( $attrs ) ) {
						return $m[0];
					}
				}
				if ( null === self::migrate_attributes( $attrs ) ) {
					return $m[0];
				}
				// Splice the one key in and keep every other byte: decoding to a PHP
				// array and re-encoding would turn `{}` into `[]` (which the editor
				// rejects for an object attribute) and `1.0` into `1`.
				$added = '"cardInnerPadding":' . serialize_block_attributes( self::legacy_inset() );
				if ( '' === $m[2] ) {
					$json = '{' . $added . '}';
				} else {
					$body = rtrim( substr( $m[2], 0, -1 ) );
					$json = $body . ( '{' === $body ? '' : ',' ) . $added . '}';
				}
				return '<!-- wp:' . $m[1] . ' ' . $json . $m[3];
			},
			$content
		);

		return null === $migrated ? $content : $migrated;
	}
}
