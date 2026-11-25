<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;

use Drago\UI\Backend\Access\Access;


/**
 * Notifications of all NotificationProviders with a count and a page the user may open.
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


	/** @return array<string, int> menu item key => count */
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
