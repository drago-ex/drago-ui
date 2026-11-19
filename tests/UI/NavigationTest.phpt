<?php declare(strict_types=1);

/**
 * Test: widgets dropdown, tabs and lang-switch
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A dropdown has its button and items', function () {
	$dom = render('{embed widget(dropdown), name: Actions, icon: "bi bi-gear", align: end, autoClose: outside, class: ms-1}
		{block menu}
			{include header, name: Menu}
			{include item, name: Edit, link: "edit", icon: "bi bi-pencil", active: true}
			{include divider}
			{include item, name: Delete, link: "delete!", class: text-danger, disabled: true, blank: true}
		{/block}
	{/embed}');

	Assert::true(
		$dom->has('div.dropdown.ms-1 > button.btn.btn-secondary.dropdown-toggle[data-bs-toggle=dropdown][data-bs-auto-close=outside]'),
	);
	Assert::true($dom->has('button i.bi-gear'));
	Assert::contains('[Actions]', (string) $dom->find('button')[0]);
	Assert::true($dom->has('ul.dropdown-menu.dropdown-menu-end h6.dropdown-header'));
	Assert::true($dom->has('a.dropdown-item.active[href="/edit"][aria-current=page] i.bi-pencil'));
	Assert::true($dom->has('hr.dropdown-divider'));
	Assert::true($dom->has('a.dropdown-item.disabled.text-danger[aria-disabled=true][target=_blank][rel=noopener]'));
});


test('A split dropdown has its action and a hidden name of its toggle', function () {
	$dom = render('{embed widget(dropdown), name: More, split: true, direction: dropup}<button n:block="action" class="btn">Save</button>{block menu}{/block}{/embed}');

	Assert::true($dom->has('div.btn-group.dropup > button.btn + button.dropdown-toggle-split span.visually-hidden'));
	Assert::false($dom->has('div.dropdown'));
});


test('A button of its own replaces the name and the icon', function () {
	$dom = render('{embed widget(dropdown), buttonClass: navbar-user}{block button}<span class="avatar">ZP</span>{/block}{block menu}{/block}{/embed}');
	Assert::true($dom->has('button.navbar-user[class=navbar-user] span.avatar'));
});


test('Tabs are a segmented group with a pane per key', function () {
	$dom = render('{embed widget(tabs), id: product, tabs: [form: Product, variants: Variants], label: Sections}
		{block variants-label}Variants (3){/block}
		<p n:block="form">Form</p>
		{block variants}List{/block}
	{/embed}');

	Assert::true($dom->has('div.btn-group.btn-group-segmented[role=tablist][aria-label="[Sections]"]'));
	Assert::true($dom->has('button#product-form-tab.btn.active[data-bs-toggle=pill][data-bs-target="#product-form"][aria-selected=true]'));
	Assert::same('Variants (3)', trim((string) $dom->find('#product-variants-tab')[0]));
	Assert::true($dom->has('div#product-form.tab-pane.fade.show.active[aria-labelledby=product-form-tab] p'));
	Assert::true($dom->has('div#product-variants.tab-pane:not(.active)'));
});


test('Tabs have their style, fill, active tab and parts', function () {
	$dom = render('{embed widget(tabs), id: t, tabs: [a: A, b: B], style: tabs, fill: true, active: b}{block a}a{/block}{block b}b{/block}{/embed}');
	Assert::true($dom->has('ul.nav.nav-tabs.nav-fill > li.nav-item > button.nav-link[data-bs-toggle=tab]'));
	Assert::true($dom->has('#t-b-tab.active'));
	Assert::true($dom->has('#t-b.show.active'));

	$dom = render('{embed widget(tabs), id: t, tabs: [a: A], only: nav}{/embed}');
	Assert::true($dom->has('[role=tablist]'));
	Assert::false($dom->has('.tab-content'));

	$dom = render('{embed widget(tabs), id: t, tabs: [a: A], only: panes}{block a}a{/block}{/embed}');
	Assert::false($dom->has('[role=tablist]'));
	Assert::true($dom->has('.tab-content #t-a'));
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
