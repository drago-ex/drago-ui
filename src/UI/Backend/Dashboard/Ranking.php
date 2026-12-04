<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Destination;


/** Ranking on the dashboard: labels with their values and a bar of each against the first. */
final readonly class Ranking
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 */
	public function __construct(
		public string $title,
		string $link,
		/** @var list<RankingItem> in their order, the first one the largest */
		public array $items,
		public ?string $subtitle = null,
		/** @var string shown without items */
		public string $empty = 'Nothing here yet.',
		/** @var bool 8 of 12 columns, else 4 */
		public bool $wide = false,
		public int $order = 100,
	) {
		$this->destination = new Destination($link);
	}


	/** Returns the largest value, the full width of the bars; 1 without items, so nothing divides by zero. */
	public function getMax(): int
	{
		return max([1, ...array_map(fn(RankingItem $item): int => (int) $item->value, $this->items)]);
	}
}
