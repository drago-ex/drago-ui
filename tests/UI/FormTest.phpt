<?php declare(strict_types=1);

/**
 * Test: widgets @form, @form-password and @form-tom-select
 */

use Nette\Forms\Form;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


function createForm(): Form
{
	$form = new Form('article');
	$form->addText('title', 'Title');
	$form->addSelect('category', 'Category', ['news' => 'News']);
	$form->addTextArea('perex', 'Perex');
	$form->addCheckbox('published', 'Published');
	$form->addCheckboxList('tags', 'Tags', ['a' => 'A', 'b' => 'B']);
	$form->addRadioList('state', 'State', ['draft' => 'Draft', 'done' => 'Done']);
	$form->addPassword('password', 'Password');
	$form->addMultiSelect('authors', 'Authors', ['tom' => 'Tom']);
	$form->addSubmit('send', 'Send');
	return $form;
}


$page = "{embed '@form.latte', name: 'article', class: 'ajax', najaHistory: 'off'}
	{import '@form-password.latte'}
	{import '@form-tom-select.latte'}
	{block form}
		{include input, name: 'title', columns: 6}
		{include input, name: 'category', type: 'select'}
		{include input, name: 'perex', type: 'textarea', rows: 5}
		{include checkbox, name: 'published', switch: true}
		{include checkboxList, control: \$form[tags], label: 'Tags'}
		{include radioList, control: \$form[state]}
		{include password, name: 'password'}
		{include tom-select, name: 'authors', locked: true}
		{include submit, name: 'send'}
	{/block}
{/embed}";


test('The form gets the grid, its class and the Naja history', function () use ($page) {
	$dom = render($page, forms: ['article' => createForm()]);

	$form = $dom->find('form')[0];
	Assert::same('row g-3 ajax', (string) $form['class']);
	Assert::same('off', (string) $form['data-naja-history']);
	Assert::false($dom->has('.alert-danger'));
});


test('The errors of the form are shown at the top', function () use ($page) {
	$form = createForm();
	$form->addError('Not saved');
	$dom = render($page, forms: ['article' => $form]);

	Assert::same('[Not saved]', (string) $dom->find('form > div.col-12 > ul.alert.alert-danger[role=alert] > li')[0]);
});


test('An input stands in its column with the class of its type', function () use ($page) {
	$dom = render($page, forms: ['article' => createForm()]);

	Assert::true($dom->has('div.col-md-6.form-error > label.form-label.fw-semibold[for=frm-article-title] + input.form-control[name=title]'));
	Assert::true($dom->has('div.col-md-12.form-error > select.form-select[name=category]'));
	Assert::same('5', (string) $dom->find('textarea.form-control[name=perex]')[0]['rows']);
	Assert::false(isset($dom->find('input[name=title]')[0]['rows']));
});


test('A switch, the lists, the password and Tom Select', function () use ($page) {
	$dom = render($page, forms: ['article' => createForm()]);

	Assert::true($dom->has('div.form-check.form-switch > input.form-check-input[name=published][role=switch]'));
	Assert::same('[Tags]', (string) $dom->find('div.form-label.fw-semibold')[0]);
	Assert::count(2, $dom->find('div.form-check > input.form-check-input[name="tags[]"]'));
	Assert::count(2, $dom->find('div.form-check > input.form-check-input[name=state]'));
	Assert::true($dom->has('div.password-toggle > input.form-control[name=password] + button.password-toggle-btn[data-password-toggle]'));
	Assert::true($dom->has('select.form-select.select-tom[name="authors[]"][data-locked]'));
	Assert::true($dom->has('input[type=submit][name=send].btn.btn-primary[data-btn-submit]'));
});


test('Without the grid the form has only its class', function () {
	$dom = render("{embed '@form.latte', name: 'article', grid: false}{/embed}", forms: ['article' => createForm()]);

	Assert::false(isset($dom->find('form')[0]['class']));
	Assert::false(isset($dom->find('form')[0]['data-naja-history']));
});
