<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use Drago\UI\Backend\Dashboard\Chart;
use Drago\UI\Backend\Dashboard\DashboardProvider;
use Drago\UI\Backend\Dashboard\Series;
use Drago\UI\Backend\Dashboard\StatTile;


/**
 * Sample of a DashboardProvider with fixed numbers.
 */
final class DemoDashboard implements DashboardProvider
{
	public function getWidgets(): array
	{
		$days = array_map(fn(int $day): string => "$day. 11.", range(7, 20));

		return [
			new StatTile('Articles', 'Backend:Demo:default', 25, 'bi-newspaper', 'primary', order: 10),
			new StatTile('Comments to approve', 'Backend:Demo:comments', 5, 'bi-chat-left-text', 'warning', order: 20),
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
