<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;


/** The results of one provider, or of the pages of the menu, under their title. */
final readonly class SearchGroup
{
	/**
	 * @param string $title translation key or text
	 * @param list<SearchResult> $results
	 */
	public function __construct(
		public string $title,
		public array $results,
	) {
	}
}
