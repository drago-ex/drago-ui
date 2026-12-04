<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Access;


/**
 * Tiles, charts and rankings of all DashboardProviders the user may open.
 */
final class DashboardWidgets
{
	/** @var array{tiles: list<StatTile>, boxes: list<Chart|Ranking>}|null */
	private ?array $widgets = null;


	public function __construct(
		/** @var list<DashboardProvider> */
		private readonly array $providers,
		private readonly Access $access,
	) {
	}


	/** @return list<StatTile> */
	public function getTiles(): array
	{
		return $this->collect()['tiles'];
	}


	/** @return list<Chart|Ranking> the boxes under the tiles, charts and rankings in one order */
	public function getBoxes(): array
	{
		return $this->collect()['boxes'];
	}


	/** @return array{tiles: list<StatTile>, boxes: list<Chart|Ranking>} */
	private function collect(): array
	{
		if ($this->widgets !== null) {
			return $this->widgets;
		}

		$tiles = $boxes = [];
		foreach ($this->providers as $provider) {
			foreach ($provider->getWidgets() as $widget) {
				if (!$this->access->isAllowed($widget->destination)) {
					continue;
				} elseif ($widget instanceof StatTile) {
					$tiles[] = $widget;
				} else {
					$boxes[] = $widget;
				}
			}
		}

		// usort is stable, widgets of the same order keep the order of their providers
		usort($tiles, fn(StatTile $a, StatTile $b): int => $a->order <=> $b->order);
		usort($boxes, fn(Chart|Ranking $a, Chart|Ranking $b): int => $a->order <=> $b->order);
		return $this->widgets = ['tiles' => $tiles, 'boxes' => $boxes];
	}
}
