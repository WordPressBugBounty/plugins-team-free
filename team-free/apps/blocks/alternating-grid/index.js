/**
 * Alternating Grid — Pro-only block registration.
 *
 * Registered (its real attribute schema comes from blocks/Types/Alternating_Grid/
 * attributes.php) so a page built in Pro never shows an invalid-block warning
 * once Pro is removed, but carries none of the block's real edit UI — the
 * canvas gate in inserterVisibility.js (editor.BlockEdit) always shows the Pro
 * notice (shared/proBlockNotice.jsx) instead (CLAUDE.md Rule 8; see
 * blocks/Types/Alternating_Grid/Alternating_Grid.php for the frontend fallback to Grid).
 * The inserter lists it last in the Smart Team section with a crown chip
 * (Pro_Gate::PRO_INSERTER_BLOCKS); its hover preview is the static image blocks/assets/images/preview/alternating-grid.svg.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { AlternatingGridIcon } from './icons';

// Inserter hover preview (Figma 774:38280) — a static file, fetched only on hover.
const PREVIEW_IMAGE = `${window.sptpBlocksEditor?.blocksUrl || ''}assets/images/preview/alternating-grid.svg`;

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

registerBlockType('sptp/alternating-grid', {
	apiVersion: 3,
	title: __('Alternating Grid', 'team-free'),
	description: __('Showcase team members in an alternating image-content grid.', 'team-free'),
	category: 'sptp',
	icon: <AlternatingGridIcon />,
	keywords: [
		__('team', 'team-free'),
		__('alternating', 'team-free'),
		__('zigzag', 'team-free'),
		__('grid', 'team-free'),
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
