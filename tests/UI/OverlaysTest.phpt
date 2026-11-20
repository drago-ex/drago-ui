<?php declare(strict_types=1);

/**
 * Test: widgets modal and offcanvas
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A modal has its id, label, title and body, and no empty footer', function () {
	$dom = render('{embed widget(modal), id: edit}{block title}Edit{/block}<p n:block="body">{$text}</p>{/embed}', ['text' => 'Body']);

	Assert::true($dom->has('div#edit.modal.fade[aria-labelledby=edit-label][data-bs-backdrop=static] > div[class=modal-dialog]'));
	Assert::same('Edit', trim((string) $dom->find('h1#edit-label.modal-title')[0]));
	Assert::true($dom->has('.modal-header .btn-close[data-bs-dismiss=modal][aria-label="[Close]"]'));
	Assert::same('Body', (string) $dom->find('.modal-body p')[0]);
	Assert::false($dom->has('.modal-footer'));
	Assert::false($dom->has('.modal-status'));
});


test('A confirmation is centered with the line and the icon of its theme', function () {
	$dom = render('{embed widget(modal), id: del, theme: danger, confirm: true}{block title}Delete?{/block}{block footer}<button>OK</button>{/block}{/embed}');

	Assert::true($dom->has('.modal-dialog.modal-dialog-centered.modal-confirm.theme-danger'));
	Assert::true($dom->has('.modal-status'));
	Assert::true($dom->has('.modal-body i.bi-exclamation-triangle.modal-confirm-icon'));
	Assert::same('Delete?', trim((string) $dom->find('h2#del-label')[0]));
	Assert::false($dom->has('.modal-header'));
	Assert::true($dom->has('.modal-footer button'));
});


test('A confirmation with an icon of its own', function () {
	$dom = render('{embed widget(modal), id: m, confirm: true, icon: "bi bi-trash"}{block title}T{/block}{/embed}');
	Assert::true($dom->has('i.bi-trash.modal-confirm-icon'));
});


test('An offcanvas has its id, width, header and body', function () {
	$dom = render('{embed widget(offcanvas), id: panel, size: "48rem"}{block title}Panel{/block}<div n:block="header" role="tablist">Tabs</div><p n:block="body">Body</p>{/embed}');

	Assert::true($dom->has('div#panel.offcanvas.offcanvas-end[aria-labelledby=panel-label][data-bs-backdrop=static]'));
	Assert::same('--bs-offcanvas-width: 48rem', (string) $dom->find('#panel')[0]['style']);
	Assert::true($dom->has('.offcanvas-header.bg-body-tertiary h2#panel-label + [role=tablist] + .btn-close[data-bs-dismiss=offcanvas]'));
	Assert::same('Body', (string) $dom->find('.offcanvas-body p')[0]);
});


test('An offcanvas has the default width and no empty body', function () {
	$dom = render('{embed widget(offcanvas), id: f}{block title}F{/block}{/embed}');

	Assert::same('--bs-offcanvas-width: 61rem', (string) $dom->find('#f')[0]['style']);
	Assert::false($dom->has('.offcanvas-body'));
});
