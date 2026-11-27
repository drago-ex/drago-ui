<?php declare(strict_types=1);

/**
 * Test: widget @table
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A table has its caption, head and body', function () {
	$dom = render("{embed '@table.latte', id: 'orders', caption: 'Orders'}
		<tr n:block=\"head\"><th>Name</th></tr>
		<tr n:block=\"body\"><td>Tom</td></tr>
	{/embed}");

	Assert::true(
		$dom->has('div.table-responsive[tabindex="0"][role=region][aria-label="[Orders]"] > table#orders.table.align-middle.table-hover.mb-0.caption-top'),
	);
	Assert::same('[Orders]', (string) $dom->find('caption')[0]);
	Assert::true($dom->has('thead > tr > th'));
	Assert::true($dom->has('tbody > tr > td'));
});


test('Without a caption and head they are left out', function () {
	$dom = render("{embed '@table.latte'}<tr n:block=\"body\"><td>Tom</td></tr>{/embed}");

	Assert::same('table align-middle table-hover mb-0', (string) $dom->find('table')[0]['class']);
	Assert::false(isset($dom->find('.table-responsive')[0]['role']));
	Assert::false(isset($dom->find('table')[0]['id']));
	Assert::false($dom->has('caption'));
	Assert::false($dom->has('thead'));
});
