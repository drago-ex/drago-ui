<?php declare(strict_types=1);

namespace Drago\UI\Backend\Dashboard;

use Drago\UI\Backend\Access\Destination;


/** Number on the dashboard with a link to its page. */
final readonly class StatTile
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 */
	public function __construct(
		public string $label,
		string $link,
		/** @var int|string number, or a formatted one ("$28,100") */
		public int|string $value,
		/** @var string Bootstrap Icons class (bi-newspaper) */
		public string $icon = 'bi-bar-chart',
		/** @var string primary, success, warning, danger or info */
		public string $theme = 'primary',
		public int $order = 100,
	) {
		$this->destination = new Destination($link);
	}
}
