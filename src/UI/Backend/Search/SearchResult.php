<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;

use Drago\UI\Backend\Access\Destination;


/** Found item; the title and the detail are data, not translated. */
final readonly class SearchResult
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 * @param array<string, mixed> $args
	 * @param ?string $icon Bootstrap Icons class (bi-journal-text)
	 * @param ?string $theme primary, success, warning, danger or info
	 */
	public function __construct(
		public string $title,
		string $link,
		public array $args = [],
		public ?string $detail = null,
		public ?string $icon = null,
		public ?string $theme = null,
	) {
		$this->destination = new Destination($link);
	}
}
