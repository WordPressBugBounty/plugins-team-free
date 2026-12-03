/**
 * List — the three card designs and the per-design look the style picker
 * swaps in. List Style One holds the registered defaults
 * (blocks/Types/Team_List/attributes.php).
 */

export const DESIGNS = ['list-1', 'list-2', 'list-3'];

// Twin of Team_List::resolve_design().
export const resolveDesign = (cardDesign) =>
	DESIGNS.includes(cardDesign) ? cardDesign : DESIGNS[0];

const single = (desktop, tablet, mobile, unit) => ({
	device: { Desktop: desktop, Tablet: tablet, Mobile: mobile },
	unit: { Desktop: unit, Tablet: unit, Mobile: unit },
});

// Same shape as Att_Utils::width_height() — one width on every device.
const size = (width) => {
	const device = { width, height: '' };
	const unit = { width: 'px', height: 'px' };
	return {
		device: { Desktop: device, Tablet: device, Mobile: device },
		unit: { Desktop: unit, Tablet: unit, Mobile: unit },
	};
};

const radius = (value, unit) => ({
	value: { top: value, right: value, bottom: value, left: value },
	unit,
	allChange: true,
});

// Figma "List Style One/Two/Three".
export const STYLE_PRESETS = {
	'list-1': {
		imageSize: size(282),
		imageBorderRadius: radius(4, 'px'),
		verticalGap: { value: 38, unit: 'px' },
		roleFontSize: single(15, '', '', 'px'),
		bioFontSize: single(15, '', '', 'px'),
		socialItemGap: single(10, 10, 10, 'px'),
	},
	'list-2': {
		imageSize: size(218),
		imageBorderRadius: radius(50, '%'),
		verticalGap: { value: 24, unit: 'px' },
		roleFontSize: single(15, '', '', 'px'),
		bioFontSize: single(15, '', '', 'px'),
		socialItemGap: single(10, 10, 10, 'px'),
	},
	'list-3': {
		imageSize: size(80),
		imageBorderRadius: radius(50, '%'),
		verticalGap: { value: 24, unit: 'px' },
		roleFontSize: single(16, '', '', 'px'),
		bioFontSize: single(16, '', '', 'px'),
		socialItemGap: single(4, 4, 4, 'px'),
	},
};

const same = (a, b) => JSON.stringify(a ?? null) === JSON.stringify(b ?? null);

/**
 * The attribute patch for switching design: every preset value the user has
 * not customized (it still holds the old design's value) moves to the new
 * design's; customized values are kept.
 *
 * @param {Object} attributes Current block attributes.
 * @param {string} next       list-1 | list-2 | list-3.
 * @return {Object} Attributes to set.
 */
export const designSwitchPatch = (attributes, next) => {
	const from = STYLE_PRESETS[resolveDesign(attributes.cardDesign)];
	const to = STYLE_PRESETS[next];
	if (!to) {
		return {};
	}
	const patch = { cardDesign: next };
	Object.keys(to).forEach((key) => {
		if (same(attributes[key], from[key])) {
			patch[key] = to[key];
		}
	});
	return patch;
};
