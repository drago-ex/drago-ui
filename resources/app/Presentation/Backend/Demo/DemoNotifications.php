<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\Accessory\Notification\Notification;
use App\Presentation\Backend\Accessory\Notification\NotificationProvider;


/**
 * A sample of what a feature package tells the user: two notifications with the number of a menu item too, one only
 * in the bell. The counts are fixed here; a package counts them, e.g. the comments waiting for approval.
 */
final class DemoNotifications implements NotificationProvider
{
	public function getNotifications(): array
	{
		return [
			new Notification('Articles waiting for review', 'Backend:Demo:default', 3, item: 'blog.articles'),
			new Notification('Comments waiting for approval', 'Backend:Demo:comments', 5, item: 'comments'),
			new Notification('Categories without articles', 'Backend:Demo:categories', 2),
		];
	}
}
