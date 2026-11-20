<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Dashboard;

use App\Presentation\Backend\Accessory\Access\Destination;
use Closure;


/**
 * A chart of compostrap (module chart, Chart.js) in a box of the dashboard: the template prints its data as
 * <canvas data-chart="{…}">, the colors, the font and the dark theme come from compostrap.
 */
final readonly class Chart
{
	public Destination $destination;


	/**
	 * @param string $title translation key or text, a link to its page
	 * @param string $link presenter destination; the user who may not open it does not see the chart
	 * @param string $type area, line, bar, bar-horizontal (ranked bars) or sparkline
	 * @param list<string> $labels of the values (days, categories)
	 * @param list<Series> $series
	 * @param string|null $subtitle translation key or text under the title
	 * @param bool $wide 8 of 12 columns, else 4
	 * @param array<string, mixed>|null $format options of Intl.NumberFormat for the values
	 * @param int $order lower first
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
	 * The value of data-chart, the names of the series translated.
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
