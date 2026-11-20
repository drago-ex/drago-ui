<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Dashboard;


/** One series of a chart: its name and its values, in the order of the labels of the chart. */
final readonly class Series
{
	/**
	 * @param string $name translation key or text, in the legend and the tooltip
	 * @param list<int|float|null> $data null is a missing value (the line ends there)
	 * @param int|string|null $color 1–4 or "muted" of compostrap, the next color without one
	 */
	public function __construct(
		public string $name,
		public array $data,
		public int|string|null $color = null,
	) {
	}
}
