<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;

use Drago\UI\Backend\Access\Destination;


/** What waits for the user, also shown as the count of a menu item. */
final readonly class Notification
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination
	 */
	public function __construct(
		public string $label,
		string $link,
		/** @var int zero shows nothing */
		public int $count,
		/** @var ?string key of the menu item showing the count */
		public ?string $item = null,
	) {
		$this->destination = new Destination($link);
	}
}
