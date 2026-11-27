<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;

use Drago\UI\Backend\Access\Destination;


/** Found item; the title and the detail are data, not translated. */
final readonly class SearchResult
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 */
	public function __construct(
		public string $title,
		string $link,
		/** @var array<string, mixed> */
		public array $args = [],
		public ?string $detail = null,
		/** @var ?string Bootstrap Icons class (bi-journal-text) */
		public ?string $icon = null,
		/** @var ?string primary, success, warning, danger or info */
		public ?string $theme = null,
	) {
		$this->destination = new Destination($link);
	}
}
