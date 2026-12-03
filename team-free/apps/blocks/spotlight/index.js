/**
 * Spotlight — Pro-only block registration.
 *
 * Registered (its real attribute schema comes from blocks/Types/Spotlight/
 * attributes.php) so a page built in Pro never shows an invalid-block warning
 * once Pro is removed, but carries none of the block's real edit UI — the
 * canvas gate in inserterVisibility.js (editor.BlockEdit) always shows the Pro
 * notice (shared/proBlockNotice.jsx) instead (CLAUDE.md Rule 8; see
 * blocks/Types/Spotlight/Spotlight.php for the frontend fallback to Grid).
 * The inserter lists it last in the Smart Team section with a crown chip
 * (Pro_Gate::PRO_INSERTER_BLOCKS); its hover preview is the static image blocks/assets/images/preview/spotlight.svg.
 */

import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import { SpotlightIcon } from './icons';

// Inserter hover preview (Figma 774:104786) — a static file, fetched only on hover.
const PREVIEW_IMAGE = `${window.sptpBlocksEditor?.blocksUrl || ''}assets/images/preview/spotlight.svg`;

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

registerBlockType('sptp/spotlight', {
	apiVersion: 3,
	title: __('Spotlight', 'team-free'),
	description: __(
		'Display a featured team member alongside a grid of selectable profiles.',
		'team-free'
	),
	category: 'sptp',
	icon: <SpotlightIcon />,
	keywords: [__('team', 'team-free'), __('spotlight', 'team-free'), __('featured', 'team-free')],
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
