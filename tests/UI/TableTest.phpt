<?php declare(strict_types=1);

/**
 * Test: widget table
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A table is responsive with hover and its rows, without an empty head', function () {
	$dom = render(
		'{embed widget(table)}{block body}<tr n:foreach="$rows as $row"><td>{$row}</td></tr>{/block}{/embed}',
		['rows' => ['a', 'b']],
	);

	Assert::true($dom->has('div.table-responsive > table.table.align-middle.table-hover:not(.caption-top)'));
	Assert::count(2, $dom->find('tbody tr'));
	Assert::false($dom->has('thead'));
	Assert::false($dom->has('caption'));
});


test('A table has its id, caption and head', function () {
	$dom = render('{embed widget(table), id: orders, caption: Orders}
		<tr n:block="head"><th>Name</th></tr>
		{block body}<tr><td>x</td></tr>{/block}
	{/embed}');

	Assert::true($dom->has('table#orders.caption-top'));
	Assert::same('[Orders]', (string) $dom->find('caption')[0]);
	Assert::true($dom->has('thead th'));
});
