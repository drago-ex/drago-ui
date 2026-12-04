<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Destination;


/** Line of a ranking; the label is data, not translated. */
final readonly class RankingItem
{
	/** the page of the item, null for the page of the ranking */
	public ?Destination $destination;


	/**
	 * @param string|null $link presenter destination, the page of the ranking without one
	 * @param array<string, mixed> $args arguments of the link (['id' => 5])
	 */
	public function __construct(
		public string $label,
		public int|string $value,
		?string $link = null,
		public array $args = [],
	) {
		$this->destination = $link !== null ? new Destination($link) : null;
	}
}
