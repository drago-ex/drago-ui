<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;


final readonly class SearchGroup
{
	/** @param list<SearchResult> $results */
	public function __construct(
		public string $title,
		public array $results,
	) {
	}
}
