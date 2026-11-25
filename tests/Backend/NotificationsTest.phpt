<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Notification\Notifications
 */

use Drago\UI\Backend\Notification\Notification;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('Only the notifications with a count and a page the user may open', function () {
	$notifications = createNotifications([
		new Notification('Articles to review', 'Backend:Blog:default', 3, item: 'blog'),
		new Notification('Drafts', 'Backend:Blog:drafts', 0, item: 'blog'),
		new Notification('Comments', 'Backend:Blog:comments', 2, item: 'blog'),
		new Notification('Hidden', 'Backend:Secret:default', 1),
	], createUser('Backend:Blog'));

	$labels = array_map(fn(Notification $notification) => $notification->label, $notifications->getNotifications());
	Assert::same(['Articles to review', 'Comments'], $labels);
	Assert::same(['blog' => 5], $notifications->getCounts());
});
