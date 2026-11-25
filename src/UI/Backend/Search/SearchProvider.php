<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;


/**
 * Adds a group of results to the search; implementations in the app are registered automatically.
 */
interface SearchProvider
{
	/** Returns the title of the group. */
	public function getTitle(): string;


	/**
	 * Returns at most $limit results for the normalized query.
	 * @return list<SearchResult>
	 */
	public function search(string $query, int $limit): array;
}
