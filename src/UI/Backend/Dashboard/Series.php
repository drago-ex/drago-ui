<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;


/** Series of a chart, the values in the order of its labels. */
final readonly class Series
{
	/**
	 * @param list<int|float|null> $data null is a missing value
	 * @param int|string|null $color 1–4 or "muted", the next color when null
	 */
	public function __construct(
		public string $name,
		public array $data,
		public int|string|null $color = null,
	) {
	}
}
