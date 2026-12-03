/**
 * Thumbnails Slider — Pro-only block registration.
 *
 * Registered (its real attribute schema comes from blocks/Types/Thumbnails_Slider/
 * attributes.php) so a page built in Pro never shows an invalid-block warning
 * once Pro is removed, but carries none of the block's real edit UI — the
 * canvas gate in inserterVisibility.js (editor.BlockEdit) always shows the Pro
 * notice (shared/proBlockNotice.jsx) instead (CLAUDE.md Rule 8; see
 * blocks/Types/Thumbnails_Slider/Thumbnails_Slider.php for the frontend fallback to Carousel).
 * The inserter lists it last in the Smart Team section with a crown chip
 * (Pro_Gate::PRO_INSERTER_BLOCKS); its hover preview is the static image blocks/assets/images/preview/thumbnails-slider.svg.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { ThumbnailsSliderIcon } from './icons';

const PREVIEW_IMAGE = `${window.sptpBlocksEditor?.blocksUrl || ''}assets/images/preview/thumbnails-slider.svg`;

function PreviewWrapper() {
	const blockProps = useBlockProps();
	return (
		<div {...blockProps}>
			<img
				src={PREVIEW_IMAGE}
				width={236}
				height={158}
				alt=""
				style={{ display: 'block', width: '100%', height: 'auto' }}
			/>
		</div>
	);
}

registerBlockType('sptp/thumbnails-slider', {
	apiVersion: 3,
	title: __('Thumbnails Slider', 'team-free'),
	description: __('Display team member details with thumbnail-based navigation.', 'team-free'),
	category: 'sptp',
	icon: <ThumbnailsSliderIcon />,
	keywords: [
		__('team', 'team-free'),
		__('thumbnails', 'team-free'),
		__('slider', 'team-free'),
		__('carousel', 'team-free'),
	],
	supports: {
		align: ['wide', 'full'],
		html: false,
	},
	example: {
		attributes: {
			isPreview: true,
		},
	},
	edit: (props) => (props.attributes.isPreview ? <PreviewWrapper /> : null),
	save: () => null,
});
