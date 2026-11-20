<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Dashboard;

use App\Presentation\Backend\Accessory\Access\Access;
use Throwable;
use Tracy\Debugger;
use Tracy\ILogger;


/**
 * The widgets of all DashboardProviders: the tiles and the charts the user may open, each sorted by its order. A
 * provider that fails (e.g. its table does not exist yet) is logged and left out, so the dashboard still works.
 */
final class Dashboard
{
	/** @var array{tiles: list<Tile>, charts: list<Chart>}|null */
	private ?array $widgets = null;


	/** @param list<DashboardProvider> $providers */
	public function __construct(
		private readonly array $providers,
		private readonly Access $access,
	) {
	}


	/** @return list<Tile> */
	public function getTiles(): array
	{
		return $this->collect()['tiles'];
	}


	/** @return list<Chart> */
	public function getCharts(): array
	{
		return $this->collect()['charts'];
	}


	/** @return array{tiles: list<Tile>, charts: list<Chart>} */
	private function collect(): array
	{
		if ($this->widgets !== null) {
			return $this->widgets;
		}

		$tiles = $charts = [];
		foreach ($this->providers as $provider) {
			try {
				$widgets = $provider->getWidgets();
			} catch (Throwable $e) {
				Debugger::log($e, ILogger::EXCEPTION);
				continue;
			}

			foreach ($widgets as $widget) {
				if (!$this->access->isAllowed($widget->destination)) {
					continue;
				} elseif ($widget instanceof Tile) {
					$tiles[] = $widget;
				} else {
					$charts[] = $widget;
				}
			}
		}

		// stable: widgets of the same order keep the order of their providers
		usort($tiles, fn(Tile $a, Tile $b): int => $a->order <=> $b->order);
		usort($charts, fn(Chart $a, Chart $b): int => $a->order <=> $b->order);
		return $this->widgets = ['tiles' => $tiles, 'charts' => $charts];
	}
}
