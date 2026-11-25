<?php declare(strict_types=1);

/**
 * Test: widgets @dialog-modal, @dialog-offcanvas and @dialog-dismiss
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A modal has a header with the title and the close button', function () {
	$dom = render("{embed '@dialog-modal.latte', id: 'edit'}
		{block title}Edit{/block}
		<p n:block=\"body\">Body</p>
	{/embed}");

	Assert::true($dom->has('div#edit.modal.fade[data-bs-backdrop=static][aria-labelledby=edit-label]'));
	Assert::same('Edit', (string) $dom->find('.modal-dialog-centered .modal-header h2#edit-label.modal-title.h5')[0]);
	Assert::true($dom->has('.modal-header button.btn-close[data-bs-dismiss=modal][aria-label="[Close]"]'));
	Assert::true($dom->has('.modal-body > p'));
	Assert::false($dom->has('.modal-footer'));
	Assert::false($dom->has('.modal-status'));
});


test('An empty body is left out, a footer is shown', function () {
	$dom = render("{embed '@dialog-modal.latte', id: 'edit'}
		{block title}Edit{/block}
		<button n:block=\"footer\" class=\"btn\">Save</button>
	{/embed}");

	Assert::false($dom->has('.modal-body'));
	Assert::true($dom->has('.modal-content > .modal-footer > button.btn'));
});


test('A confirmation has the icon and the line of its theme', function () {
	$dom = render("{embed '@dialog-modal.latte', id: 'delete', theme: 'danger', confirm: true}
		{block title}Delete?{/block}
	{/embed}");

	Assert::true($dom->has('.modal-dialog.modal-dialog-centered.modal-confirm.theme-danger'));
	Assert::true($dom->has('.modal-content > .modal-status'));
	Assert::true($dom->has('.modal-body > i.bi-exclamation-triangle.modal-confirm-icon'));
	Assert::same('Delete?', (string) $dom->find('.modal-body > h2#delete-label')[0]);
	Assert::false($dom->has('.modal-header'));
});


test('A confirmation takes its own icon, without a theme a question', function () {
	$own = render("{embed '@dialog-modal.latte', id: 'a', confirm: true, icon: 'bi bi-trash'}{/embed}");
	Assert::true($own->has('i.bi-trash.modal-confirm-icon'));

	$plain = render("{embed '@dialog-modal.latte', id: 'b', confirm: true}{/embed}");
	Assert::true($plain->has('i.bi-question-circle.modal-confirm-icon'));
	Assert::false($plain->has('.modal-status'));
});


test('An offcanvas has its width, the header block and the close button', function () {
	$dom = render("{embed '@dialog-offcanvas.latte', id: 'comments', size: '48rem'}
		{block title}Comments{/block}
		<div n:block=\"header\" class=\"btn-group\">Tabs</div>
		<p n:block=\"body\">Body</p>
	{/embed}");

	$offcanvas = $dom->find('div#comments.offcanvas.offcanvas-end[data-bs-backdrop=static]')[0];
	Assert::same('--bs-offcanvas-width: 48rem', (string) $offcanvas['style']);
	Assert::true($dom->has('.offcanvas-header > h2#comments-label + div.btn-group + button.btn-close[data-bs-dismiss=offcanvas]'));
	Assert::true($dom->has('.offcanvas-body > p'));
});


test('An offcanvas without a body leaves it out', function () {
	$dom = render("{embed '@dialog-offcanvas.latte', id: 'x'}{block title}X{/block}{/embed}");

	Assert::false($dom->has('.offcanvas-body'));
	Assert::contains('--bs-offcanvas-width: 61rem', (string) $dom->find('.offcanvas')[0]['style']);
});


test('A dismiss button closes what its type says', function () {
	$dom = render("{import '@dialog-dismiss.latte'}
		{include dismiss-button, type: 'modal', label: 'Cancel'}
		{include dismiss-button, type: 'offcanvas', class: 'btn btn-link'}");

	$buttons = $dom->find('button');
	Assert::same('modal', (string) $buttons[0]['data-bs-dismiss']);
	Assert::same('btn btn-secondary', (string) $buttons[0]['class']);
	Assert::same('[Cancel]', trim((string) $buttons[0]));
	Assert::same('offcanvas', (string) $buttons[1]['data-bs-dismiss']);
	Assert::same('btn btn-link', (string) $buttons[1]['class']);
	Assert::same('[Close]', trim((string) $buttons[1]));
});
