<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Notification;

use App\Presentation\Backend\Accessory\Access\Destination;


/** What waits for the user: a line of the bell in the navbar and, with `item`, the number of a menu item. */
final readonly class Notification
{
	public Destination $destination;


	/**
	 * @param string $label translation key or text of the line in the bell ("Comments waiting for approval")
	 * @param string $link presenter destination of the page where it waits; the user who may not open it gets nothing
	 * @param int $count how many wait, zero shows nothing
	 * @param string|null $item key of the menu item that shows the count too (a group sums its links)
	 */
	public function __construct(
		public string $label,
		string $link,
		public int $count,
		public ?string $item = null,
	) {
		$this->destination = new Destination($link);
	}
}
