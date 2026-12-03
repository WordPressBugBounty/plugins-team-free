/**
 * Ready Patterns — per-block sidebar icons.
 *
 * Only the top-level layout blocks are library categories (see
 * `constants.js`'s CATEGORY_SLUGS) — every other `sptp/*` block is a child
 * inserted inside one of them, never its own category.
 */

import { GridIcon } from '../../grid/icons';
import { CarouselIcon } from '../../carousel/icons';
import { Carousel3dIcon } from '../../carousel-3d/icons';
import { AlternatingGridIcon } from '../../alternating-grid/icons';
import { ThumbnailsSliderIcon } from '../../thumbnails-slider/icons';

export const CATEGORY_ICONS = {
	grid: GridIcon,
	carousel: CarouselIcon,
	'carousel-3d': Carousel3dIcon,
	'alternating-grid': AlternatingGridIcon,
	'thumbnails-slider': ThumbnailsSliderIcon,
};
