<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Notification;


/**
 * Implemented by every package that tells the user what waits for them (comments to approve, new orders). The class
 * is all it takes: 8.conf.neon searches the app for the implementations, like the MenuProviders.
 */
interface NotificationProvider
{
	/**
	 * Called once a request, only for the administration; a notification with the count zero is not shown.
	 * @return list<Notification>
	 */
	public function getNotifications(): array;
}
