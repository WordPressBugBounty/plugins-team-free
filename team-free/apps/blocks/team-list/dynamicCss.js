/**
 * List — client-side dynamic CSS generator.
 *
 * Twin of blocks/Includes/Styles/Team_List.php. The shared card rules live in
 * ../shared/cardDynamicCss; this file adds the row gap and, for list-2, the
 * photo width its panel overlap (list-2) / photo-block width (list-3) is derived from. Image Position is a
 * root class handled by style.scss (Zig Zag is Pro, never rendered).
 */

import { buildDynamicCss, cardImageWidth } from '../shared/cardDynamicCss';

const layoutResponsiveCss = (attributes, deviceType) => {
	const { uniqueId, verticalGap, cardDesign } = attributes;
	const base = `#${uniqueId}`;
	const rules = [];

	if (deviceType === 'Desktop') {
		const gap = verticalGap?.value ?? '';
		if (gap !== '' && gap !== null) {
			rules.push({
				selector: `${base} .sp-smart-team-grid__items`,
				styles: { 'row-gap': `${gap}${verticalGap?.unit ?? 'px'}` },
			});
		}
	}

	if (cardDesign === 'list-2' || cardDesign === 'list-3') {
		const photo = cardImageWidth(attributes, deviceType);
		if (photo !== '') {
			rules.push({
				selector: `${base} .sp-smart-team-card`,
				styles: { '--sptp-list-photo': photo },
			});
		}
	}

	return rules;
};

const dynamicCss = (attributes) =>
	buildDynamicCss(attributes, (device) => layoutResponsiveCss(attributes, device));

export default dynamicCss;
