<?php declare(strict_types=1);

/**
 * Test: widgets @msg-flash and @msg-toast
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


/** @return list<stdClass> */
function flashes(): array
{
	return [
		(object) ['type' => 'success', 'message' => 'Saved'],
		(object) ['type' => 'danger', 'message' => 'Failed'],
		(object) ['type' => 'custom', 'message' => 'Other'],
	];
}


test('A flash message is an alert with the icon of its type', function () {
	$dom = render("{include '@msg-flash.latte', flashes: \$flashes}", ['flashes' => flashes()]);

	$alerts = $dom->find('div.alert.alert-dismissible');
	Assert::count(3, $alerts);
	Assert::true($dom->has('div.alert.alert-success[role=status] > i.bi-check-circle'));
	Assert::same('[Saved]', (string) $dom->find('.alert-success > span')[0]);
	Assert::true($dom->has('.alert-success > button.btn-close[data-bs-dismiss=alert]'));
	Assert::true($dom->has('div.alert.alert-danger[role=alert] > i.bi-exclamation-triangle'));
	Assert::true($dom->has('div.alert-custom[role=status] > i.bi-info-circle'));
});


test('A success toast hides, an error stays and is announced at once', function () {
	$dom = render("{include '@msg-toast.latte', flashes: \$flashes}", ['flashes' => flashes()]);

	Assert::false($dom->has('.toast-container'));
	Assert::count(3, $dom->find('div.toast'));

	$success = $dom->find('.toast.toast-status.theme-success')[0];
	Assert::same('status', (string) $success['role']);
	Assert::same('polite', (string) $success['aria-live']);
	Assert::same('true', (string) $success['data-bs-autohide']);
	Assert::same('3000', (string) $success['data-bs-delay']);
	Assert::same('[Saved]', trim((string) $dom->find('.theme-success .toast-status-title')[0]));
	Assert::true($dom->has('.theme-success > i.bi-check-circle.toast-status-icon'));
	Assert::true($dom->has('.theme-success > button.btn-close[data-bs-dismiss=toast]'));

	$danger = $dom->find('.toast.theme-danger')[0];
	Assert::same('alert', (string) $danger['role']);
	Assert::same('assertive', (string) $danger['aria-live']);
	Assert::same('false', (string) $danger['data-bs-autohide']);
	Assert::true($dom->has('.theme-danger > i.bi-exclamation-octagon.toast-status-icon'));
});


test('A message in HTML is printed as it is, not translated', function () {
	$flash = (object) ['type' => 'info', 'message' => Nette\Utils\Html::el('b', 'Bold')];
	$dom = render("{include '@msg-toast.latte', flashes: \$flashes}", ['flashes' => [$flash]]);
	Assert::same('Bold', (string) $dom->find('.toast-status-title > b')[0]);

	$dom = render("{include '@msg-flash.latte', flashes: \$flashes}", ['flashes' => [$flash]]);
	Assert::same('Bold', (string) $dom->find('.alert > span > b')[0]);
});
