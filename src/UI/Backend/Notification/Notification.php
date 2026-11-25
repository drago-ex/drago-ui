<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;

use Drago\UI\Backend\Access\Destination;


/** What waits for the user, also shown as the count of a menu item. */
final readonly class Notification
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 * @param int $count zero shows nothing
	 * @param ?string $item key of the menu item showing the count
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
