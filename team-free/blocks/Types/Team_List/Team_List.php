<?php
/**
 * List block — server-rendered.
 *
 * Team members stacked one per row in one of three list card designs
 * (list-1 / list-2 / list-3, all free), rendered by MemberLayoutBlock. Image
 * Position is a root modifier class read by team-list/style.scss. Zig Zag
 * Orientation is Pro: `zigZag` stays registered (Rule 2) but is never read, so
 * a Pro-saved list renders with every photo on the Image Position side. The
 * wrapper keeps the Grid's `sp-smart-team-grid` / `__items` / `__cell` classes
 * so the Ajax Pagination runtime drives it unchanged. Markup twin of
 * apps/blocks/team-list/edit.jsx. Port of Smart Team Pro's block.
 *
 * @package ShapedPlugin\WPTeam\Blocks\Types
 */

namespace ShapedPlugin\WPTeam\Blocks\Types\Team_List;

use ShapedPlugin\WPTeam\Blocks\Includes\MemberLayoutBlock;

defined( 'ABSPATH' ) || exit;

/**
 * Class Team_List
 */
class Team_List extends MemberLayoutBlock {

	/**
	 * The block's card designs; the first is the fallback.
	 */
	const DESIGNS = array( 'list-1', 'list-2', 'list-3' );

	/**
	 * Set block properties.
	 *
	 * @return void
	 */
	protected function set_block_properties() {
		$this->block_name      = 'team-list';
		$this->editor_scripts  = array( 'sptp-blocks-editor' );
		$this->editor_styles   = array( 'sptp-blocks-editor' );
		$this->styles          = array( 'sptp-blocks-style', 'sp_team_fontawesome', 'sp_team_fontello' );
		$this->is_dynamic      = true;
		$this->card_cell_class = 'sp-smart-team-grid__cell';
	}

	/**
	 * The card design to render (twin of resolveDesign in styles.js).
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function resolve_design( $attributes ) {
		$design = $attributes['cardDesign'] ?? '';
		return in_array( $design, self::DESIGNS, true ) ? $design : self::DESIGNS[0];
	}

	/**
	 * Root classes shared by both renderers (twin of rootClasses in edit.jsx).
	 * No `--zigzag` class: Zig Zag Orientation is Pro.
	 *
	 * @param array $attributes Block attributes.
	 * @return array<int, string>
	 */
	public static function root_classes( $attributes ) {
		return array_values(
			array_filter(
				array(
					'sp-smart-team-grid',
					'sp-smart-team-list',
					'sp-smart-team-list--' . self::resolve_design( $attributes ),
					'right' === ( $attributes['imagePosition'] ?? 'left' ) ? 'sp-smart-team-list--image-right' : '',
				)
			)
		);
	}

	/**
	 * Later Ajax Pagination pages — the same design resolution as render_block().
	 *
	 * @param array     $attributes Block attributes.
	 * @param \WP_Query $query      Member query.
	 * @return string
	 */
	public function render_members_html( $attributes, $query ) {
		$attributes['cardDesign'] = self::resolve_design( $attributes );
		return parent::render_members_html( $attributes, $query );
	}

	/**
	 * Render the block on the frontend (markup twin of edit.jsx).
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $content    Inner block content.
	 * @param mixed  $block      Block instance.
	 * @return string Rendered HTML output.
	 */
	public function render_block( $attributes, $content = '', $block = null ) {
		$unique_id   = isset( $attributes['uniqueId'] ) ? $attributes['uniqueId'] : '';
		$extra_class = isset( $attributes['additionalCssClass'] ) ? $attributes['additionalCssClass'] : '';
		$align       = isset( $attributes['align'] ) ? $attributes['align'] : '';

		// A value smuggled into saved markup never renders another layout's design.
		$attributes['cardDesign'] = self::resolve_design( $attributes );

		$settings = $this->prepare_render_settings( $attributes );

		list( $query, $total_members, $post_limit ) = $this->query_first_page( $attributes );

		$classes = array_merge(
			self::root_classes( $attributes ),
			array_filter( array( '' !== $align ? 'align' . $align : '', $extra_class ) )
		);

		ob_start();
		?>
		<div
			<?php
			if ( $unique_id ) :
				?>
				id="<?php echo esc_attr( $unique_id ); ?>"<?php endif; ?>
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-post-id="<?php echo esc_attr( get_the_ID() ); ?>"
			<?php // The ajax lookup recovers the block's saved attributes by this uniqueId. ?>
			data-unique-id="<?php echo esc_attr( $unique_id ); ?>"
			data-total-members="<?php echo esc_attr( $total_members ); ?>"
			data-limit="<?php echo esc_attr( $post_limit ); ?>"
			<?php echo $this->details_root_attrs( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in details_root_attrs(). ?>
		>
			<?php if ( ! $query->have_posts() ) : ?>
				<p class="sp-smart-team-grid__empty"><?php echo esc_html__( 'No team members found.', 'team-free' ); ?></p>
			<?php else : ?>
				<div class="sp-smart-team-grid__items">
					<?php echo $this->render_cards_html( $settings, $query ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in render_card(). ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}
}
