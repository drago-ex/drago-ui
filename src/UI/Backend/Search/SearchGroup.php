<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;


final readonly class SearchGroup
{
	public function __construct(
		public string $title,
		/** @var list<SearchResult> */
		public array $results,
	) {
	}
}
