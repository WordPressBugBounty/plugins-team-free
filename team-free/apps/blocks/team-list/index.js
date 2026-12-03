import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

import buildBlockTransforms from '../shared/transforms/blockTransforms';
import Edit from './edit.jsx';
import save from './save.jsx';
import './style.scss';
import './editor.scss';
import { TeamListIcon } from './icons';

// Inserter hover preview (Figma 774:79155).
const PREVIEW_IMAGE = `${
	window.sptpBlocksEditor?.blocksUrl || ''
}assets/images/preview/team-list.svg`;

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

registerBlockType('sptp/team-list', {
	apiVersion: 3,
	title: __('List', 'team-free'),
	description: __('Display team members vertically in a clean stacked list.', 'team-free'),
	category: 'sptp',
	icon: <TeamListIcon />,
	keywords: [__('team', 'team-free'), __('list', 'team-free'), __('rows', 'team-free')],
	supports: {
		align: ['wide', 'full'],
		html: false,
	},
	example: {
		attributes: {
			isPreview: true,
		},
	},
	transforms: buildBlockTransforms('sptp/team-list'),
	edit: (props) => (props.attributes.isPreview ? <PreviewWrapper /> : <Edit {...props} />),
	save,
});
