<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\Accessory\Dashboard\Chart;
use App\Presentation\Backend\Accessory\Dashboard\DashboardProvider;
use App\Presentation\Backend\Accessory\Dashboard\Series;
use App\Presentation\Backend\Accessory\Dashboard\Tile;


/**
 * A sample of what a feature package shows on the dashboard: two tiles and two charts. The numbers are fixed here;
 * a package counts them, e.g. the comments of each day.
 */
final class DemoDashboard implements DashboardProvider
{
	public function getWidgets(): array
	{
		$days = array_map(fn(int $day): string => "$day. 11.", range(7, 20));

		return [
			new Tile('Articles', 'Backend:Demo:default', 25, 'bi-newspaper', 'primary', order: 10),
			new Tile('Comments to approve', 'Backend:Demo:comments', 5, 'bi-chat-left-text', 'warning', order: 20),
			new Chart(
				title: 'Comments per day',
				link: 'Backend:Demo:comments',
				type: 'bar',
				labels: $days,
				series: [new Series('Comments', [4, 7, 3, 9, 6, 2, 1, 8, 5, 11, 7, 6, 3, 5])],
				subtitle: 'The last 14 days.',
				wide: true,
				order: 10,
			),
			new Chart(
				title: 'Articles by category',
				link: 'Backend:Demo:categories',
				type: 'bar-horizontal',
				labels: ['News', 'Tips', 'Releases', 'Events'],
				series: [new Series('Articles', [12, 7, 4, 2])],
				subtitle: 'The largest first.',
				order: 20,
			),
		];
	}
}
