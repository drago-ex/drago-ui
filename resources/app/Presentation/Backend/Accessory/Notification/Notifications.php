<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Notification;

use App\Presentation\Backend\Accessory\Access\Access;


/**
 * The notifications of all NotificationProviders, for the bell in the navbar and the numbers of the menu: only those
 * with a count and a page the user may open.
 */
final class Notifications
{
	/** @var list<Notification>|null */
	private ?array $notifications = null;


	/** @param list<NotificationProvider> $providers */
	public function __construct(
		private readonly array $providers,
		private readonly Access $access,
	) {
	}


	/** @return list<Notification> */
	public function getNotifications(): array
	{
		if ($this->notifications === null) {
			$this->notifications = [];
			foreach ($this->providers as $provider) {
				foreach ($provider->getNotifications() as $notification) {
					if ($notification->count > 0 && $this->access->isAllowed($notification->destination)) {
						$this->notifications[] = $notification;
					}
				}
			}
		}

		return $this->notifications;
	}


	/**
	 * The counts by the keys of the menu items they name.
	 * @return array<string, int>
	 */
	public function getCounts(): array
	{
		$counts = [];
		foreach ($this->getNotifications() as $notification) {
			if ($notification->item !== null) {
				$counts[$notification->item] = ($counts[$notification->item] ?? 0) + $notification->count;
			}
		}

		return $counts;
	}
}
