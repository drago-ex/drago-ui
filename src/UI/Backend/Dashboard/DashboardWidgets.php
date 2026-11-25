<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Access;


/**
 * Tiles and charts of all DashboardProviders the user may open.
 */
final class DashboardWidgets
{
	/** @var array{tiles: list<StatTile>, charts: list<Chart>}|null */
	private ?array $widgets = null;


	/** @param list<DashboardProvider> $providers */
	public function __construct(
		private readonly array $providers,
		private readonly Access $access,
	) {
	}


	/** @return list<StatTile> */
	public function getTiles(): array
	{
		return $this->collect()['tiles'];
	}


	/** @return list<Chart> */
	public function getCharts(): array
	{
		return $this->collect()['charts'];
	}


	/** @return array{tiles: list<StatTile>, charts: list<Chart>} */
	private function collect(): array
	{
		if ($this->widgets !== null) {
			return $this->widgets;
		}

		$tiles = $charts = [];
		foreach ($this->providers as $provider) {
			foreach ($provider->getWidgets() as $widget) {
				if (!$this->access->isAllowed($widget->destination)) {
					continue;
				} elseif ($widget instanceof StatTile) {
					$tiles[] = $widget;
				} else {
					$charts[] = $widget;
				}
			}
		}

		// usort is stable, widgets of the same order keep the order of their providers
		usort($tiles, fn(StatTile $a, StatTile $b): int => $a->order <=> $b->order);
		usort($charts, fn(Chart $a, Chart $b): int => $a->order <=> $b->order);
		return $this->widgets = ['tiles' => $tiles, 'charts' => $charts];
	}
}
