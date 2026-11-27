<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;


/** Series of a chart, the values in the order of its labels. */
final readonly class Series
{
	public function __construct(
		public string $name,
		/** @var list<int|float|null> null is a missing value */
		public array $data,
		/** @var int|string|null 1–4 or "muted", the next color when null */
		public int|string|null $color = null,
	) {
	}
}
