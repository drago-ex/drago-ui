<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use Drago\UI\Backend\Notification\Notification;
use Drago\UI\Backend\Notification\NotificationProvider;


/**
 * Sample of a NotificationProvider with fixed counts.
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
