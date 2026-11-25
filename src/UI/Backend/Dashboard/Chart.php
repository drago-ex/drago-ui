<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Closure;
use Drago\UI\Backend\Access\Destination;


/**
 * Chart on the dashboard.
 */
final readonly class Chart
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 * @param string $type area, line, bar, bar-horizontal or sparkline
	 * @param list<string> $labels
	 * @param list<Series> $series
	 * @param bool $wide 8 of 12 columns, else 4
	 * @param ?array<string, mixed> $format options of Intl.NumberFormat
	 */
	public function __construct(
		public string $title,
		string $link,
		public string $type,
		public array $labels,
		public array $series,
		public ?string $subtitle = null,
		public bool $wide = false,
		public ?array $format = null,
		public int $order = 100,
	) {
		$this->destination = new Destination($link);
	}


	/**
	 * Returns the value of data-chart with translated series names.
	 * @param Closure(string): string $translate
	 * @return array<string, mixed>
	 */
	public function toData(Closure $translate): array
	{
		$series = array_map(
			fn(Series $series): array => array_filter(
				['name' => $translate($series->name), 'data' => $series->data, 'color' => $series->color],
				fn(mixed $value): bool => $value !== null,
			),
			$this->series,
		);

		return array_filter(
			['type' => $this->type, 'labels' => $this->labels, 'series' => $series, 'format' => $this->format],
			fn(mixed $value): bool => $value !== null,
		);
	}
}
