<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\Accessory\Search\Search;
use App\Presentation\Backend\Accessory\Search\SearchProvider;
use App\Presentation\Backend\Accessory\Search\SearchResult;


/**
 * A sample of what a feature package finds: articles by their title and category. The articles are fixed here;
 * a package asks its repository, e.g. WHERE title LIKE ?.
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
