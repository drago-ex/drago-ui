<?php declare(strict_types=1);

/**
 * Test: widgets form, form-* and dismiss-button
 */

use Nette\Forms\Form;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


function createForm(): Form
{
	$form = new Form('article');
	$form->addText('title', 'Title');
	$form->addInteger('price', 'Price');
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
		{import widget("form-input")}
		{block form}
			{include input, name: title, columns: 6}
			{include input, name: category, type: select}
			{include input, name: perex, type: textarea, rows: 5}
			{include input, name: price, type: range}
			{include submit, name: send}
		{/block}
	{/embed}', [], ['article' => $form]);

	Assert::true($dom->has('form#frm-article.row.g-3.ajax[data-naja-history=off]'));
	Assert::same('Something is wrong.', (string) $dom->find('.col-12 ul.alert-danger[role=alert] li')[0]);
	Assert::true($dom->has('div.col-md-6.form-error > label.form-label[for=frm-article-title] + input.form-control#frm-article-title'));
	Assert::true($dom->has('div.col-md-12 select[class=form-select]'));
	Assert::true($dom->has('textarea.form-control[rows="5"]'));
	Assert::true($dom->has('input#frm-article-price[class=form-range]'));
	Assert::false($dom->has('input#frm-article-title[rows]'));
	Assert::true($dom->has('input[type=submit].btn.btn-primary[data-btn-submit]'));
});


test('The errors of the form and of its fields stand at the top, also of a field rendered by hand', function () {
	$form = createForm();
	$form->addError('Something is wrong.');
	$form['title']->addError('Fill in the title.');

	$dom = render('{embed widget(form), name: article}{block form}{input title}{/block}{/embed}', [], ['article' => $form]);

	Assert::same(
		['Something is wrong.', 'Fill in the title.'],
		array_map(fn($li) => (string) $li, $dom->find('ul.alert-danger li')),
	);
});


test('A form without the grid has no errors without errors', function () {
	$dom = render('{embed widget(form), name: article, grid: false}{block form}{/block}{/embed}', [], ['article' => createForm()]);
	Assert::true($dom->has('form[id=frm-article]:not([class])'));
	Assert::false($dom->has('.alert'));
});


test('A switch, a list with its label and a password', function () {
	$dom = render('{embed widget(form), name: article}
		{import widget("form-check")}
		{import widget("form-password")}
		{block form}
			{include checkbox, name: active, switch: true}
			{include radioList, name: state, label: States}
			{include password, name: password}
		{/block}
	{/embed}', [], ['article' => createForm()]);

	Assert::true($dom->has('div.form-check.form-switch > input.form-check-input[role=switch]'));
	Assert::same('[States]', (string) $dom->find('div.form-label')[0]);
	Assert::count(2, $dom->find('div.form-check input[type=radio]'));
	Assert::true($dom->has('div.password-toggle > input[type=password].form-control + button.password-toggle-btn[data-password-toggle]'));
});


test('Tom Select and the dismiss button in a form', function () {
	$dom = render('{embed widget(form), name: article}
		{import widget("form-tom-select")}
		{import widget("dismiss-button")}
		{block form}
			{include tom-select, name: labels, locked: true}
			{include dismiss-button, type: modal, label: Cancel}
			{include dismiss-button, type: offcanvas, class: "btn btn-link"}
		{/block}
	{/embed}', [], ['article' => createForm()]);

	Assert::true($dom->has('select.form-select.select-tom[multiple][data-locked]'));
	Assert::true($dom->has('button.btn.btn-secondary[data-bs-dismiss=modal]'));
	Assert::contains('[Cancel]', (string) $dom->find('[data-bs-dismiss=modal]')[0]);
	Assert::true($dom->has('button[class="btn btn-link"][data-bs-dismiss=offcanvas]'));
});
