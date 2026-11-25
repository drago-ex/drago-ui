<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use Drago\UI\Backend\Search\Search;
use Drago\UI\Backend\Search\SearchProvider;
use Drago\UI\Backend\Search\SearchResult;


/**
 * Sample of a SearchProvider over fixed articles; a real one asks its repository.
 */
final class DemoSearch implements SearchProvider
{
	/** title => [category, state] */
	private const array Articles = [
		'First steps with the new administration' => ['News', 'Published'],
		'How to write a good article' => ['Tips', 'Draft'],
		'Release notes of October' => ['Releases', 'Published'],
		'Comments are open' => ['News', 'Waiting'],
	];


	public function getTitle(): string
	{
		return 'Articles';
	}


	public function search(string $query, int $limit): array
	{
		$results = [];
		foreach (self::Articles as $title => [$category, $state]) {
			if (Search::matches($query, $title, $category)) {
				$results[] = new SearchResult(
					$title,
					'Backend:Demo:default',
					detail: "$category · $state",
					icon: 'bi-journal-text',
					theme: 'primary',
				);
			}
		}

		return array_slice($results, 0, $limit);
	}
}
