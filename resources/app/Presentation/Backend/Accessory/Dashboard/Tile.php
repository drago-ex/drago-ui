<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Dashboard;

use App\Presentation\Backend\Accessory\Access\Destination;


/** A number in the welcome box of the dashboard (stat-tile of compostrap), a link to its page. */
final readonly class Tile
{
	public Destination $destination;


	/**
	 * @param string $label translation key or text
	 * @param string $link presenter destination; the user who may not open it does not see the tile
	 * @param int|string $value the number, or a formatted one ("$28,100")
	 * @param string $icon Bootstrap Icons class without `bi` (`bi-newspaper`)
	 * @param string $theme color of compostrap: primary, success, warning, danger, info
	 * @param int $order lower first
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
