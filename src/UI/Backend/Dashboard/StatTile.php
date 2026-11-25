<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Destination;


/** Number on the dashboard with a link to its page. */
final readonly class StatTile
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 * @param int|string $value number, or a formatted one ("$28,100")
	 * @param string $icon Bootstrap Icons class (bi-newspaper)
	 * @param string $theme primary, success, warning, danger or info
	 */
	public function __construct(
		public string $label,
		string $link,
		public int|string $value,
		public string $icon = 'bi-bar-chart',
		public string $theme = 'primary',
		public int $order = 100,
	) {
		$this->destination = new Destination($link);
	}
}
