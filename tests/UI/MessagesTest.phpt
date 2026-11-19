<?php declare(strict_types=1);

/**
 * Test: widgets flash-message and toast
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


$flashes = [
	(object) ['message' => 'Saved.', 'type' => 'success'],
	(object) ['message' => 'Failed.', 'type' => 'danger'],
];


test('Flash messages are alerts with the color and the icon of their type', function () use ($flashes) {
	$dom = render('{include widget("flash-message"), flashes: $flashes}', ['flashes' => $flashes]);

	Assert::true($dom->has('div.alert.alert-success.alert-dismissible.mt-2[role=status] i.bi-check-circle'));
	Assert::true($dom->has('div.alert.alert-danger[role=alert] i.bi-exclamation-triangle'));
	Assert::same('[Saved.]', (string) $dom->find('.alert-success span')[0]);
	Assert::true($dom->has('.alert-success .btn-close[data-bs-dismiss=alert]'));
});


test('Flash messages without the close button, the icon and the margin', function () use ($flashes) {
	$dom = render(
		'{include widget("flash-message"), flashes: $flashes, dismissible: false, icon: false, class: false}',
		['flashes' => $flashes],
	);

	Assert::true($dom->has('div.alert.alert-success[class="alert alert-success"]'));
	Assert::false($dom->has('.btn-close'));
	Assert::false($dom->has('i'));
});


test('Toasts are toast-status in a region with the line and the icon of their type', function () use ($flashes) {
	$dom = render('{include widget(toast), flashes: $flashes}', ['flashes' => $flashes]);

	Assert::true($dom->has('div.toast-container.position-fixed.bottom-0.end-0[role=region][aria-label="[Notifications]"]'));
	Assert::true(
		$dom->has('.toast.toast-status.theme-success[role=status][aria-live=polite][data-bs-delay="3000"][data-bs-autohide=true] i.bi-check-circle'),
	);
	Assert::true($dom->has('.toast.theme-danger[role=alert][aria-live=assertive] i.bi-exclamation-octagon'));
	Assert::same('[Failed.]', (string) $dom->find('.theme-danger .toast-status-title')[0]);
});


test('Toasts have their position, delay and autohide', function () {
	$dom = render(
		'{include widget(toast), flashes: $flashes, position: top-center, delay: 5000, autohide: false}',
		['flashes' => [(object) ['message' => 'Hi', 'type' => 'info']]],
	);

	Assert::true($dom->has('.toast-container.top-0.start-50.translate-middle-x'));
	Assert::true($dom->has('.toast[data-bs-delay="5000"][data-bs-autohide=false]'));
});
