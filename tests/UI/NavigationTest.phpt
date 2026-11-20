<?php declare(strict_types=1);

/**
 * Test: widgets dropdown, tabs and lang-switch
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A dropdown has its button and items', function () {
	$dom = render('{embed widget(dropdown), name: Actions, icon: "bi bi-gear", align: end}
		{block menu}
			{include item, name: Edit, link: "edit"}
			{include divider}
			{include item, name: Delete, link: "delete!"}
		{/block}
	{/embed}');

	Assert::true($dom->has('div.dropdown > button.btn.btn-secondary.dropdown-toggle[data-bs-toggle=dropdown][aria-expanded=false]'));
	Assert::true($dom->has('button i.bi-gear'));
	Assert::contains('[Actions]', (string) $dom->find('button')[0]);
	Assert::true($dom->has('ul.dropdown-menu.dropdown-menu-end a.dropdown-item[href="/edit"]'));
	Assert::true($dom->has('hr.dropdown-divider'));
	Assert::same('[Delete]', (string) $dom->find('a[href="/delete!"]')[0]);
});


test('Tabs are a segmented group with a pane per key', function () {
	$dom = render('{embed widget(tabs), id: product, tabs: [form: Product, variants: Variants]}
		<p n:block="form">Form</p>
		{block variants}List{/block}
	{/embed}');

	Assert::true($dom->has('div.btn-group.btn-group-segmented[role=tablist]'));
	Assert::true($dom->has('button#product-form-tab.btn.active[data-bs-toggle=pill][data-bs-target="#product-form"][aria-selected=true]'));
	Assert::same('[Variants]', trim((string) $dom->find('#product-variants-tab')[0]));
	Assert::true($dom->has('div#product-form.tab-pane.fade.show.active[aria-labelledby=product-form-tab] p'));
	Assert::true($dom->has('div#product-variants.tab-pane:not(.active)'));
});


test('Tabs have their active tab', function () {
	$dom = render('{embed widget(tabs), id: t, tabs: [a: A, b: B], active: b}{block a}a{/block}{block b}b{/block}{/embed}');
	Assert::true($dom->has('#t-b-tab.active[aria-selected=true]'));
	Assert::true($dom->has('#t-b.show.active'));
	Assert::false($dom->has('#t-a.active'));
});


test('Language links mark the current language and keep their names', function () {
	$dom = render('{import widget("lang-switch")}{include lang-switch, lang: cs, name: Čeština, class: nav-link}{include lang-switch, lang: en, name: English}');
	Assert::true($dom->has('a.nav-link.active[href="/this?lang=cs"][hreflang=cs][lang=cs][aria-current=page]'));
	Assert::same('Čeština', (string) $dom->find('a[lang=cs]')[0]);
	Assert::false($dom->has('a[lang=en][aria-current]'));

	$dom = render('{import widget("lang-switch")}<ul>{include lang-switch-item, lang: cs, name: Čeština}{include lang-switch-item, lang: en, name: English}</ul>');
	Assert::true($dom->has('li a.dropdown-item.active[lang=cs] i.bi-check-lg:not(.invisible)'));
	Assert::true($dom->has('li a.dropdown-item[lang=en] i.bi-check-lg.invisible'));
});
