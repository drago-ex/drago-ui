<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;


/**
 * Adds tiles, charts and rankings to the dashboard; implementations in the app are registered automatically.
 */
interface DashboardProvider
{
	/** @return list<StatTile|Chart|Ranking> */
	function getWidgets(): array;
}
