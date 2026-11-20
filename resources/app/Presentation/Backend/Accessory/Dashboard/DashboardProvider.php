<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Dashboard;


/**
 * Implemented by every package that shows its numbers on the dashboard: tiles with a number and charts. The class is
 * all it takes: 8.conf.neon searches the app for the implementations, like the MenuProviders.
 */
interface DashboardProvider
{
	/**
	 * Called only when the dashboard is drawn.
	 * @return list<Tile|Chart>
	 */
	public function getWidgets(): array;
}
