import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import MultipleSelect from '../multipleSelect/multipleSelect';
import SPToggleGroupControl from '../toggleGroupControl/toggleGroupControl';
import SelectField from '../selectField/selectField';
import useTaxonomyTerms from '../../hooks/useTaxonomyTerms';
import {
	PRO_TAXONOMY_TYPES,
	TAXONOMY_TYPES,
	effectiveTaxonomyRows,
	isFreeTaxonomy,
	nextRowId,
	taxonomyLabel,
} from '../../utils/queryTaxonomies';
import './editor.scss';

const OPERATORS = [
	{ label: __('IN', 'team-free'), value: 'IN' },
	{ label: __('AND', 'team-free'), value: 'AND' },
	{ label: __('NOT IN', 'team-free'), value: 'NOT IN' },
];

const RELATIONS = [
	{ label: __('AND', 'team-free'), value: 'AND' },
	{ label: __('OR', 'team-free'), value: 'OR' },
];

const Chevron = ({ open }) => (
	<svg width="10" height="10" viewBox="0 0 10 10" fill="none" aria-hidden="true">
		<path
			d={open ? 'M1 3.5 5 7.5l4-4' : 'M3.5 1 7.5 5l-4 4'}
			stroke="currentColor"
			strokeWidth="1.4"
			strokeLinecap="round"
			strokeLinejoin="round"
		/>
	</svg>
);

const TaxonomyRow = ({ row, rows, open, onToggle, onChange, onRemove }) => {
	const terms = useTaxonomyTerms(row.type);
	// A row a Pro block saved on Location / Language / Gender: kept as stored, never queried in Free.
	const isProRow = !!row.type && !isFreeTaxonomy(row.type);
	const usedElsewhere = new Set(
		rows.filter((other) => other.id !== row.id).map((other) => other.type)
	);
	const typeItems = [
		{ label: __('Select Taxonomy', 'team-free'), value: '', disabled: true },
		...TAXONOMY_TYPES.map((item) => ({ ...item, disabled: usedElsewhere.has(item.value) })),
		...PRO_TAXONOMY_TYPES.map((item) => ({
			...item,
			label: `${item.label} (${__('Pro', 'team-free')})`,
			disabled: true,
		})),
	];

	return (
		<div className={`sp-smart-team-query-tax__row${open ? ' is-open' : ''}`}>
			<div className="sp-smart-team-query-tax__head">
				<button
					type="button"
					className="sp-smart-team-query-tax__toggle"
					aria-expanded={open && !isProRow}
					disabled={isProRow}
					onClick={onToggle}
				>
					<Chevron open={open} />
					<span>
						{isProRow
							? `${taxonomyLabel(row.type) || __('Pro Taxonomy', 'team-free')} (${__('Pro', 'team-free')})`
							: taxonomyLabel(row.type) || __('New Taxonomy', 'team-free')}
					</span>
				</button>
				<button
					type="button"
					className="sp-smart-team-query-tax__remove"
					aria-label={__('Remove taxonomy', 'team-free')}
					onClick={onRemove}
				>
					×
				</button>
			</div>
			{open && !isProRow && (
				<div className="sp-smart-team-query-tax__body">
					<SelectField
						label={__('Taxonomy Type', 'team-free')}
						attributes={row.type || ''}
						onChange={(type) => onChange({ type, value: [] })}
						items={typeItems}
					/>
					<MultipleSelect
						label={__('Terms', 'team-free')}
						attributes={row.value}
						attributesKey="value"
						setAttributes={onChange}
						items={terms}
					/>
					<SPToggleGroupControl
						label={__('Operator', 'team-free')}
						attributes={row.operator || 'IN'}
						attributesKey="operator"
						setAttributes={onChange}
						items={OPERATORS}
					/>
				</div>
			)}
		</div>
	);
};

const QueryTaxonomies = ({ attributes, setAttributes }) => {
	const savedRows = effectiveTaxonomyRows(attributes);
	// An empty builder shows one blank row ready to fill — it is saved on first edit.
	const rows = savedRows.length
		? savedRows
		: [{ id: nextRowId(savedRows), type: '', value: [], operator: 'IN' }];
	const [openId, setOpenId] = useState(savedRows.length ? null : rows[0].id);

	// First edit moves a pre-4.1 Department selection into the rows.
	const save = (nextRows) => setAttributes({ taxonomies: nextRows, selectedGroups: [] });

	const updateRow = (id, patch) =>
		save(rows.map((row) => (row.id === id ? { ...row, ...patch } : row)));

	const addRow = () => {
		const id = nextRowId(rows);
		save([...rows, { id, type: '', value: [], operator: 'IN' }]);
		setOpenId(id);
	};

	return (
		<div className="sp-smart-team-query-tax sp-smart-team-component-mb">
			<p className="sp-smart-team-component-title">{__('Taxonomy', 'team-free')}</p>
			{rows.map((row) => (
				<TaxonomyRow
					key={row.id}
					row={row}
					rows={rows}
					open={openId === row.id}
					onToggle={() => setOpenId(openId === row.id ? null : row.id)}
					onChange={(patch) => updateRow(row.id, patch)}
					onRemove={() => {
						const remaining = savedRows.filter((other) => other.id !== row.id);
						save(remaining);
						if (!remaining.length) {
							setOpenId(nextRowId(remaining));
						}
					}}
				/>
			))}
			{rows.filter((row) => !row.type || isFreeTaxonomy(row.type)).length <
				TAXONOMY_TYPES.length && (
				<button type="button" className="sp-smart-team-query-tax__add" onClick={addRow}>
					+ {__('Add New', 'team-free')}
				</button>
			)}
			{rows.length > 1 && (
				<SPToggleGroupControl
					label={__('Relation', 'team-free')}
					attributes={attributes.taxRelation || 'AND'}
					attributesKey="taxRelation"
					setAttributes={setAttributes}
					items={RELATIONS}
				/>
			)}
		</div>
	);
};

export default QueryTaxonomies;
