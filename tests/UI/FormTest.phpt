<?php declare(strict_types=1);

/**
 * Test: widgets form, tom-select and dismiss-button
 */

use Nette\Forms\Form;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


function createForm(): Form
{
	$form = new Form('article');
	$form->addText('title', 'Title')->setOption('description', 'Shown in the list.');
	$form->addInteger('price', 'Price');
	$form->addInteger('quantity', 'Quantity');
	$form->addSelect('category', 'Category', [1 => 'News']);
	$form->addTextArea('perex', 'Perex');
	$form->addCheckbox('active', 'Active');
	$form->addRadioList('state', 'State', ['draft' => 'Draft', 'published' => 'Published']);
	$form->addPassword('password', 'Password');
	$form->addMultiSelect('labels', 'Labels', ['a' => 'A']);
	$form->addSubmit('send', 'Save');
	return $form;
}


test('A form has its classes, its errors and its fields in columns', function () {
	$form = createForm();
	$form->addError('Something is wrong.');

	$dom = render('{embed widget(form), name: article, class: ajax, najaHistory: off}
		{block form}
			{include input, name: title, columns: 6}
			{include input, type: select, name: category, size: lg}
			{include input, type: textarea, name: perex, rows: 5}
			{include submit, name: send}
		{/block}
	{/embed}', [], ['article' => $form]);

	Assert::true($dom->has('form#frm-article.row.g-3.ajax[data-naja-history=off]'));
	Assert::same('Something is wrong.', (string) $dom->find('.col-12 ul.alert-danger[role=alert] li')[0]);
	Assert::true(
		$dom->has('div.col-md-6.form-error > label.form-label[for=frm-article-title] + input.form-control#frm-article-title + div.form-text'),
	);
	Assert::same('[Shown in the list.]', (string) $dom->find('.form-text')[0]);
	Assert::true($dom->has('select.form-select.form-select-lg'));
	Assert::true($dom->has('textarea.form-control[rows="5"]'));
	Assert::true($dom->has('input[type=submit].btn.btn-primary[data-btn-submit]'));
});


test('A form without the grid has no errors without errors', function () {
	$dom = render('{embed widget(form), name: article, grid: false}{block form}{/block}{/embed}', [], ['article' => createForm()]);
	Assert::true($dom->has('form[id=frm-article]:not([class])'));
	Assert::false($dom->has('.alert'));
});


test('Fields with an adornment, number buttons, a switch, a list and a password', function () {
	$dom = render('{embed widget(form), name: article}
		{block form}
			{include input, name: price, adorn: Kč, adornEnd: true}
			{include input, name: quantity, buttons: true, size: sm}
			{include checkbox, name: active, switch: true, small: true}
			{include radioList, name: state, inline: true}
			{include password, name: password}
		{/block}
	{/embed}', [], ['article' => createForm()]);

	Assert::true($dom->has('label.form-control.form-adorn.form-adorn-end > span.form-adorn-text + input.form-ghost'));
	Assert::true(
		$dom->has('div.number-input.number-input-sm > button[data-number-input=down] + input.form-control + button[data-number-input=up]'),
	);
	Assert::true($dom->has('div.form-check.form-switch.form-check-sm > input.form-check-input[role=switch]'));
	Assert::same('[State]', (string) $dom->find('fieldset legend')[0]);
	Assert::count(2, $dom->find('fieldset div.form-check.form-check-inline input[type=radio]'));
	Assert::true($dom->has('div.password-toggle > input[type=password].form-control + button.password-toggle-btn[data-password-toggle]'));
});


test('An adornment with an icon', function () {
	$dom = render(
		'{embed widget(form), name: article}{block form}{include input, name: title, adorn: bi-search}{/block}{/embed}',
		[],
		['article' => createForm()],
	);
	Assert::true($dom->has('label.form-adorn:not(.form-adorn-end) span.form-adorn-icon i.bi.bi-search'));
});


test('Tom Select and the dismiss button in a form', function () {
	$dom = render('{embed widget(form), name: article}
		{import widget("tom-select")}
		{import widget("dismiss-button")}
		{block form}
			{include tom-select, name: labels, locked: true}
			{include dismiss-button, type: modal, label: Cancel}
			{include dismiss-button, type: offcanvas, class: "btn btn-link", target: panel}
		{/block}
	{/embed}', [], ['article' => createForm()]);

	Assert::true($dom->has('select.form-select.select-tom[multiple][data-locked]'));
	Assert::true($dom->has('button.btn.btn-secondary[data-bs-dismiss=modal]'));
	Assert::contains('[Cancel]', (string) $dom->find('[data-bs-dismiss=modal]')[0]);
	Assert::true($dom->has('button.btn-link[data-bs-dismiss=offcanvas][data-bs-target="#panel"]'));
});
