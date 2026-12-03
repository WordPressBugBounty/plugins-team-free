/**
 * useTaxonomyTerms — { value, label }[] term options for one member taxonomy.
 * Cached per taxonomy for the editor session so rows don't refetch on every toggle.
 */

import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { decodeEntities } from '@wordpress/html-entities';
import { addQueryArgs } from '@wordpress/url';
import { isFreeTaxonomy } from '../utils/queryTaxonomies';

const cache = {};

const useTaxonomyTerms = (taxonomy) => {
	const [terms, setTerms] = useState(cache[taxonomy] || []);

	useEffect(() => {
		let isMounted = true;

		// A Pro taxonomy (Location / Language / Gender) has no term list in Free — never
		// let the route's Department fallback answer for it.
		if (!taxonomy || !isFreeTaxonomy(taxonomy)) {
			setTerms([]);
			return undefined;
		}
		if (cache[taxonomy]) {
			setTerms(cache[taxonomy]);
			return undefined;
		}

		apiFetch({ path: addQueryArgs('/sptp/v1/groups', { taxonomy }) })
			.catch(() => [])
			.then((data) => {
				// Term names arrive HTML-encoded (`&amp;`) and JSX would print them literally.
				const list = Array.isArray(data)
					? data.map((term) => ({ ...term, label: decodeEntities(term.label) }))
					: [];
				cache[taxonomy] = list;
				if (isMounted) {
					setTerms(list);
				}
			});

		return () => {
			isMounted = false;
		};
	}, [taxonomy]);

	return terms;
};

export default useTaxonomyTerms;
