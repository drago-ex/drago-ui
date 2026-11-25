<?php declare(strict_types=1);

namespace Drago\UI\Backend\Notification;


interface NotificationControlFactory
{
	public function create(): NotificationControl;
}
