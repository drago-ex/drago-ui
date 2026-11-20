<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;


/**
 * Results of a package in the search of the administration (articles, products, orders). The class is all it takes:
 * 8.conf.neon searches the app for the implementations, like the MenuProviders. Its results stand in a group under
 * its title; only those the user may open are shown.
 */
interface SearchProvider
{
	/** The title of the group, translation key or text. */
	public function getTitle(): string;


	/**
	 * At most $limit results for the text the user typed (trimmed, at least Search::MinLength characters).
	 * @return list<SearchResult>
	 */
	public function search(string $query, int $limit): array;
}
