<?php declare(strict_types=1);

namespace App\Presentation\Backend;

use App\Presentation\BaseTemplate;
use Drago\UI\Backend\Notification\Notification;


class BackendTemplate extends BaseTemplate
{
	/** @var list<Notification> what waits for the user, for the bell in the navbar */
	public array $notifications = [];
}
