<?php
/**
 * Carousel pagination colors — 4.0.0 → 4.1.0 compatibility.
 *
 * Color / Active Color changed meaning for the Numbers, Fraction and Scrollbar
 * styles. These helpers rewrite 4.0.0 `sptp/carousel` block attributes so they
 * render exactly as before. Used by the 4.1.0 database updater (saved content)
 * and by the Ready Patterns REST route (patterns still written for 4.0.0).
 *
 * Port of Smart Team Pro's class of the same name, same rules (a Free site can hold
 * Pro-saved Fraction / Scrollbar blocks), so whichever plugin migrates first, the
 * other finds the attributes set and leaves the block alone.
 *
 * @package team-free
 * @since 4.1.0
 */

namespace ShapedPlugin\WPTeam\Blocks\Includes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pagination attribute migration.
 */
class PaginationCompat {

	/**
	 * Migrate one carousel block's attributes.
	 *
	 * @param array $attrs Decoded block attributes.
	 * @return array|null Updated attributes, or null when nothing changes.
	 */
	public static function migrate_attributes( $attrs ) {
		$style  = $attrs['paginationStyle'] ?? 'dots';
		$color  = $attrs['paginationDotsColor'] ?? '#D9EAE0';
		$active = $attrs['paginationDotsActiveColor'] ?? '#2B5F47';

		if ( 'number' === $style ) {
			if ( isset( $attrs['paginationDotsBg'] ) || isset( $attrs['paginationDotsActiveBg'] ) ) {
				return null;
			}
			$attrs['paginationDotsBg']          = $color;
			$attrs['paginationDotsActiveBg']    = $active;
			$attrs['paginationDotsColor']       = '#1e1e1e';
			$attrs['paginationDotsActiveColor'] = '#ffffff';
			return $attrs;
		}

		if ( 'fraction' === $style ) {
			if ( isset( $attrs['paginationDotsBg'] ) ) {
				return null;
			}
			$attrs['paginationDotsColor']       = $active;
			$attrs['paginationDotsActiveColor'] = $active;
			$attrs['paginationDotsBg']          = '';
			$attrs['paginationDotsActiveBg']    = '';
			return $attrs;
		}

		if ( 'scrollbar' === $style ) {
			if ( isset( $attrs['paginationDotsColor'] ) && '#eaf0ed' === $attrs['paginationDotsColor'] ) {
				return null;
			}
			$attrs['paginationDotsColor'] = '#eaf0ed';
			return $attrs;
		}

		return null;
	}

	/**
	 * Migrate every `sptp/carousel` block comment in serialized markup.
	 *
	 * @param string $content Serialized block markup.
	 * @return string Markup, unchanged when nothing needed migrating.
	 */
	public static function migrate_content( $content ) {
		if ( false === strpos( $content, '<!-- wp:sptp/carousel ' ) ) {
			return $content;
		}

		$migrated = preg_replace_callback(
			'/<!-- wp:sptp\/carousel (\{.*?\})(\s+\/?-->)/s',
			static function ( $m ) {
				$attrs = json_decode( $m[1], true );
				if ( ! is_array( $attrs ) ) {
					return $m[0];
				}
				$next = self::migrate_attributes( $attrs );
				if ( null === $next ) {
					return $m[0];
				}
				return '<!-- wp:sptp/carousel ' . serialize_block_attributes( $next ) . $m[2];
			},
			$content
		);

		return null === $migrated ? $content : $migrated;
	}
}
