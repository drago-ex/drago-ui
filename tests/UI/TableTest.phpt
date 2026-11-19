<?php declare(strict_types=1);

/**
 * Test: widget table
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A table is responsive with hover and its rows, without an empty head and foot', function () {
	$dom = render(
		'{embed widget(table)}{block body}<tr n:foreach="$rows as $row"><td>{$row}</td></tr>{/block}{/embed}',
		['rows' => ['a', 'b']],
	);

	Assert::true($dom->has('div.table-responsive > table.table.align-middle.table-hover'));
	Assert::count(2, $dom->find('tbody tr'));
	Assert::false($dom->has('thead'));
	Assert::false($dom->has('tfoot'));
});


test('A table has its caption, look, head and foot', function () {
	$dom = render('{embed widget(table), id: orders, caption: Orders, responsive: lg, hover: false, striped: true, borders: all, small: true, theme: dark, headTheme: light}
		<tr n:block="head"><th>Name</th></tr>
		{block body}<tr><td>x</td></tr>{/block}
		<tr n:block="foot"><td>Total</td></tr>
	{/embed}');

	Assert::true(
		$dom->has('div.table-responsive-lg > table#orders.table-striped.table-bordered.table-sm.table-dark.caption-top:not(.table-hover)'),
	);
	Assert::same('[Orders]', (string) $dom->find('caption')[0]);
	Assert::true($dom->has('thead.table-light th'));
	Assert::true($dom->has('tfoot td'));
});


test('A table without the wrapper and the lines', function () {
	$dom = render('{embed widget(table), responsive: false, borders: false}{block body}{/block}{/embed}');
	Assert::false($dom->has('.table-responsive'));
	Assert::true($dom->has('table.table-borderless'));
});
