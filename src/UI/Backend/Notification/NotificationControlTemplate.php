<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;

use Nette\Bridges\ApplicationLatte\Template;


class NotificationControlTemplate extends Template
{
	/** @var list<Notification> */
	public array $notifications;
}
