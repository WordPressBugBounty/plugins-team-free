<?php
/**
 * Isotope layout.
 *
 * @package team-free
 * @subpackage team-free\Frontend\templates
 * @since 2.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use ShapedPlugin\WPTeam\Frontend\Helper;

?>
<div id="<?php echo esc_attr( 'sptp-' . $generator_id ); ?>" class="sp-team sptp-section <?php echo 'sptp-' . esc_html( $page_link_type ); ?> <?php echo esc_attr( $position ); ?>">
	<?php
	Helper::sptp_section_title( $main_section_title, $generator_id, $settings );
	if ( ! empty( $filter_members ) ) {
		?>

		<?php Helper::sptp_preloader( $preloader ); ?>
	
		<div id="<?php echo esc_attr( 'sptp-isotope-filter-buttons-' . $generator_id ); ?>" class="sptp-isotope-filter-buttons">
			<button type="button" data-filter="*" class="active"><?php esc_html_e( 'All', 'team-free' ); ?></button>
			<?php
			// Only the departments of the members shown here: a button for any
			// other department (an empty one, or one the Taxonomies filter left
			// out) would filter the grid down to nothing.
			$sptp_group_terms = get_terms(
				array(
					'taxonomy'   => 'sptp_group',
					'hide_empty' => false,
					'object_ids' => wp_list_pluck( $filter_members, 'ID' ),
				)
			);

			if ( ! empty( $sptp_group_terms ) && ! is_wp_error( $sptp_group_terms ) ) {
				foreach ( $sptp_group_terms as $sptp_group_term ) {
					?>
					<button type="button" data-filter="<?php echo esc_attr( '.sptp-group-' . sanitize_html_class( $sptp_group_term->slug ) ); ?>"><?php echo esc_html( $sptp_group_term->name ); ?></button>
					<?php
				}
			}
			?>
		</div>

		<?php
		// Paged in the browser (see partials/settings.php): before the script
		// runs, only the requested page shows, so the grid does not jump.
		$sptp_isotope_per_page = isset( $sptp_isotope_per_page ) ? absint( $sptp_isotope_per_page ) : 0;
		$sptp_isotope_page     = max( 1, isset( $sptp_paged ) ? absint( $sptp_paged ) : 1 );
		if ( $sptp_isotope_per_page && ( $sptp_isotope_page - 1 ) * $sptp_isotope_per_page >= count( $filter_members ) ) {
			$sptp_isotope_page = 1;
		}
		$sptp_isotope_index = 0;
		?>
		<div class="sptp-isotope sptp-row"<?php echo $sptp_isotope_per_page ? ' data-per-page="' . esc_attr( $sptp_isotope_per_page ) . '" data-page="' . esc_attr( $sptp_isotope_page ) . '"' : ''; ?>>
			<?php

			// Loop through the members.
			foreach ( $filter_members as $key => $member ) {

				// Get taxonomy terms for this member.
				$sptp_group_terms = get_the_terms( $member->ID, 'sptp_group' );

				// Build classes from term slugs.
				$term_classes = '';
				if ( ! is_wp_error( $sptp_group_terms ) && ! empty( $sptp_group_terms ) ) {
					foreach ( $sptp_group_terms as $sptp_group_term ) {
						$term_classes .= ' sptp-group-' . sanitize_html_class( $sptp_group_term->slug );
					}
				}

				$sptp_paged_out = $sptp_isotope_per_page && (int) floor( $sptp_isotope_index / $sptp_isotope_per_page ) + 1 !== $sptp_isotope_page;
				if ( $sptp_paged_out ) {
					$term_classes .= ' sptp-isotope-paged-out';
				}
				++$sptp_isotope_index;

				// A card on another page loads its photo only once that page is
				// shown. Added here, not in member/image.php: that markup is cached
				// per member and shared by every page.
				ob_start();
				include Helper::sptp_locate_template( 'member.php' );
				$sptp_member_html = ob_get_clean();
				if ( $sptp_paged_out ) {
					$sptp_member_html = preg_replace( '/<img(?![^>]*\sloading=)(?=[\s>\/])/i', '<img loading="lazy"', $sptp_member_html );
				}
				?>

				<div class="sp-team-item <?php echo esc_attr( $responsive_classes . $term_classes ); ?>">
					<?php echo $sptp_member_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the member templates. ?>
				</div>

				<?php
			}
			?>
		</div> <!-- end row -->

		<?php

		if ( $sptp_isotope_per_page ) {
			// Filled by the script with the pages of the active filter.
			?>
			<div class="sptp-col-md-1">
				<div class="sptp-post-pagination sptp-isotope-pagination" style="text-align: <?php echo esc_attr( $pagination_alignment ); ?>;" data-prev-label="<?php esc_attr_e( 'Previous page', 'team-free' ); ?>" data-next-label="<?php esc_attr_e( 'Next page', 'team-free' ); ?>"></div>
			</div>
			<?php
		} else {
			// Pagination links.
			include Helper::sptp_locate_template( 'pagination.php' );
		}

		wp_reset_postdata();

		?>
	<?php } ?>
</div>
