/**
 * useQueryOptions — fetches the option lists for the Query Builder's Exclude Members select.
 *
 * Returns `{ value, label }[]` for members from the block
 * REST route. Editor-only; nonce auto-supplied by apiFetch in wp-admin.
 *
 * Pass `taxonomies` (the JSON string from taxonomyRowsParam()) and `relation` to
 * scope the member list to the Query Builder's taxonomy rows — so Exclude
 * Members only lists members within them. Refetches whenever either changes.
 */

import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { decodeEntities } from '@wordpress/html-entities';
import { addQueryArgs } from '@wordpress/url';

const useQueryOptions = (taxonomies = '', relation = 'AND') => {
	const [memberOptions, setMemberOptions] = useState([]);

	useEffect(() => {
		let isMounted = true;

		const path = taxonomies
			? addQueryArgs('/sptp/v1/member-options', { taxonomies, tax_relation: relation })
			: '/sptp/v1/member-options';

		apiFetch({ path })
			.catch(() => [])
			.then((members) => {
				if (isMounted) {
					// get_the_title() is HTML-encoded (`&amp;`, `&#8217;`) and JSX would print it literally.
					setMemberOptions(
						Array.isArray(members)
							? members.map((member) => ({
									...member,
									label: decodeEntities(member.label),
								}))
							: []
					);
				}
			});

		return () => {
			isMounted = false;
		};
	}, [taxonomies, relation]);

	return { memberOptions };
};

export default useQueryOptions;
