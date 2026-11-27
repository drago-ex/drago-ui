<?php declare(strict_types=1);

/**
 * Test: widgets @nav-dropdown and @nav-tabs, the language switch of the navbar
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A dropdown has a button with the icon and a menu of items', function () {
	$dom = render("{embed '@nav-dropdown.latte', name: 'Actions', icon: 'bi bi-gear', align: 'end'}
		{block menu}
			{include item, name: 'Edit', link: 'edit'}
			{include divider}
			{include item, name: 'Delete', link: 'delete!'}
		{/block}
	{/embed}");

	Assert::true($dom->has('.dropdown > button.dropdown-toggle[data-bs-toggle=dropdown] > i.bi-gear'));
	Assert::contains('[Actions]', (string) $dom->find('button')[0]);
	Assert::true($dom->has('ul.dropdown-menu.dropdown-menu-end'));

	$links = $dom->find('a.dropdown-item');
	Assert::same('/edit', (string) $links[0]['href']);
	Assert::same('[Edit]', (string) $links[0]);
	Assert::same('/delete!', (string) $links[1]['href']);
	Assert::true($dom->has('li > hr.dropdown-divider'));
});


test('A dropdown without align and icon', function () {
	$dom = render("{embed '@nav-dropdown.latte', name: 'Menu'}{/embed}");

	Assert::same('dropdown-menu', (string) $dom->find('ul')[0]['class']);
	Assert::false($dom->has('button i'));
});


test('The first tab is active by default', function () {
	$dom = render("{embed '@nav-tabs.latte', id: 'product', tabs: [form: 'Product', photos: 'Photos']}
		{block form}Form{/block}
		{block photos}Photos{/block}
	{/embed}");

	$tabs = $dom->find('[role=tablist] > button[role=tab]');
	Assert::count(2, $tabs);
	Assert::same('product-form-tab', (string) $tabs[0]['id']);
	Assert::same('#product-form', (string) $tabs[0]['data-bs-target']);
	Assert::same('true', (string) $tabs[0]['aria-selected']);
	Assert::same('false', (string) $tabs[1]['aria-selected']);
	Assert::same('[Product]', trim((string) $tabs[0]));
	Assert::true($dom->has('button#product-form-tab.active'));
	Assert::false($dom->has('button#product-photos-tab.active'));

	Assert::same('Form', trim((string) $dom->find('#product-form.tab-pane.show.active[aria-labelledby=product-form-tab]')[0]));
	Assert::true($dom->has('#product-photos.tab-pane'));
	Assert::false($dom->has('#product-photos.active'));
});


test('The active tab is chosen by its key', function () {
	$dom = render("{embed '@nav-tabs.latte', id: 'p', tabs: [a: 'A', b: 'B'], active: 'b'}
		{block a}A{/block}
		{block b}B{/block}
	{/embed}");

	Assert::true($dom->has('button#p-b-tab.active'));
	Assert::true($dom->has('#p-b.show.active'));
	Assert::false($dom->has('#p-a.active'));
});


test('The button shows the current language, the dropdown lists all', function () {
	$dom = render("{include '../../Backend/@navbar-lang.latte', lang: 'cs', languages: ['cs' => 'Čeština', 'en' => 'English']}");

	Assert::true($dom->has('div.dropdown > button.navbar-icon[data-bs-toggle=dropdown] > i.bi-translate'));
	Assert::same('CS', (string) $dom->find('button .navbar-icon-text')[0]);
	Assert::same('[Language]', (string) $dom->find('ul.dropdown-menu.dropdown-menu-end h6.dropdown-header')[0]);
	Assert::count(2, $dom->find('ul.dropdown-menu > li > a.dropdown-item'));
});


test('The current language is marked, the names are not translated', function () {
	$dom = render("{include '../../Backend/@navbar-lang.latte', lang: 'cs', languages: ['cs' => 'Čeština', 'en' => 'English']}");

	$links = $dom->find('a.dropdown-item');
	Assert::same('/this?lang=cs', (string) $links[0]['href']);
	Assert::same('cs', (string) $links[0]['hreflang']);
	Assert::same('page', (string) $links[0]['aria-current']);
	Assert::true($dom->has('a.dropdown-item.active[lang=cs]'));
	Assert::same('Čeština', (string) $dom->find('a[lang=cs] span.me-auto')[0]);
	Assert::same('CS', (string) $dom->find('a[lang=cs] span.small')[0]);

	Assert::false(isset($links[1]['aria-current']));
	Assert::true($dom->has('a[lang=en] i.bi-check-lg.invisible'));
	Assert::false($dom->has('a[lang=cs] i.invisible'));
});
