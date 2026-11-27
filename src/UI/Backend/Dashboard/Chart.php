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
	 */
	public function __construct(
		public string $title,
		string $link,
		/** @var string area, line, bar, bar-horizontal or sparkline */
		public string $type,
		/** @var list<string> */
		public array $labels,
		/** @var list<Series> */
		public array $series,
		public ?string $subtitle = null,
		/** @var bool 8 of 12 columns, else 4 */
		public bool $wide = false,
		/** @var ?array<string, mixed> options of Intl.NumberFormat */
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
