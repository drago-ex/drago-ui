<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;


/**
 * Tells the user what waits for them; implementations in the app are registered automatically.
 */
interface NotificationProvider
{
	/**
	 * Called once per request of the administration.
	 * @return list<Notification>
	 */
	public function getNotifications(): array;
}
