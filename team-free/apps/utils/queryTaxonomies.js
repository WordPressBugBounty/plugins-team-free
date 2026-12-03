import { __ } from '@wordpress/i18n';

// Department + Designation only — Location, Language and Gender are Pro (MemberQuery::QUERY_TAXONOMIES).
export const TAXONOMY_TYPES = [
	{ value: 'sptp_group', label: __('Department', 'team-free') },
	{ value: 'sptp_designation', label: __('Designation', 'team-free') },
];

// Shown disabled with the `(Pro)` tag so Free users see what the Pro query builder adds.
export const PRO_TAXONOMY_TYPES = [
	{ value: 'sptp_location', label: __('Location', 'team-free') },
	{ value: 'sptp_language', label: __('Language', 'team-free') },
	{ value: 'sptp_gender', label: __('Gender', 'team-free') },
];

export const taxonomyLabel = (type) =>
	[...TAXONOMY_TYPES, ...PRO_TAXONOMY_TYPES].find((item) => item.value === type)?.label || '';

// Blocks saved before the multi-taxonomy builder only hold Department ids in `selectedGroups`.
export const isFreeTaxonomy = (type) => TAXONOMY_TYPES.some((item) => item.value === type);

// Mirrors MemberQuery::build_args_from_attributes(): the legacy Department ids are used
// when no saved row can narrow the query in Free (empty, or only Pro-taxonomy rows).
export const effectiveTaxonomyRows = ({ taxonomies, selectedGroups }) => {
	if (
		Array.isArray(taxonomies) &&
		taxonomies.length &&
		(activeTaxonomyRows(taxonomies).some((row) => isFreeTaxonomy(row.type)) ||
			!(Array.isArray(selectedGroups) && selectedGroups.length))
	) {
		return taxonomies;
	}
	if (Array.isArray(selectedGroups) && selectedGroups.length) {
		return [{ id: 'legacy-group', type: 'sptp_group', value: selectedGroups, operator: 'IN' }];
	}
	return [];
};

// Rows that actually narrow the query — the server skips the rest.
export const activeTaxonomyRows = (rows) =>
	rows.filter((row) => row?.type && Array.isArray(row.value) && row.value.length);

// REST payload for /members and /member-options; '' when nothing narrows the query.
export const taxonomyRowsParam = (rows) => {
	const active = activeTaxonomyRows(rows).map(({ type, value, operator }) => ({
		type,
		value,
		operator: operator || 'IN',
	}));
	return active.length ? JSON.stringify(active) : '';
};

export const nextRowId = (rows) => {
	const used = new Set(rows.map((row) => row.id));
	let index = rows.length + 1;
	while (used.has(`tax-${index}`)) {
		index += 1;
	}
	return `tax-${index}`;
};
