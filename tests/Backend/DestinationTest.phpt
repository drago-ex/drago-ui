<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Access\Destination
 */

use Drago\UI\Backend\Access\Destination;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A destination is split into the resource and the privilege', function () {
	$destination = new Destination('Backend:Blog:categories');

	Assert::same('Backend:Blog', $destination->resource);
	Assert::same('categories', $destination->action);
	Assert::same(':Backend:Blog:categories', $destination->link);
	Assert::same(':Backend:Blog:*', $destination->getPresenterPattern());
});


test('An empty action is default, the leading colon is optional', function () {
	$destination = new Destination(':Backend:Blog:');

	Assert::same('Backend:Blog', $destination->resource);
	Assert::same('default', $destination->action);
	Assert::same(':Backend:Blog:default', $destination->link);
});


test('The privilege of the page default is view, other actions keep their name', function () {
	Assert::same('view', (new Destination(':Backend:Blog:'))->privilege);
	Assert::same('view', (new Destination('Backend:Blog:default'))->privilege);
	Assert::same('users', (new Destination('Backend:Permission:users'))->privilege);
});
