<?php declare(strict_types=1);

namespace App\Presentation\Backend;

use App\Presentation\Backend\Accessory\Notification\Notification;
use App\Presentation\BaseTemplate;


class BackendTemplate extends BaseTemplate
{
	/** @var list<Notification> what waits for the user, for the bell in the navbar */
	public array $notifications = [];
}
