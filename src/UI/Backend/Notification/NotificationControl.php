<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;

use Drago\UI\Backend\BaseControl;


/**
 * Bell in the navbar with what waits for the user, in the snippet `bell`.
 *
 * @property-read NotificationControlTemplate $template
 */
class NotificationControl extends BaseControl
{
	public function __construct(
		private readonly Notifications $notifications,
	) {
	}


	public function render(): void
	{
		$this->template->notifications = $this->notifications->getNotifications();
		$this->template->render(__DIR__ . '/notifications.latte');
	}
}
