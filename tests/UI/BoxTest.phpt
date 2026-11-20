<?php declare(strict_types=1);

/**
 * Test: widget box
 */

use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('A box has a header with the title, subtitle and buttons', function () {
	$dom = render('{embed widget(box)}
		{block title}{_Settings}{/block}
		{block subtitle}About the website{/block}
		<a n:block="buttons" class="btn btn-primary btn-sm">Add</a>
		<p n:block="content">Body</p>
	{/embed}');

	Assert::true($dom->has('div.content-box.mb-3 > header.pb-2.border-bottom.mb-4 > div > h1.h5.mb-1'));
	Assert::same('[Settings]', trim((string) $dom->find('h1')[0]));
	Assert::true($dom->has('header p.small.text-body-secondary'));
	Assert::true($dom->has('header > div.d-flex.gap-2 > a.btn'));
	Assert::true($dom->has('div.content-box > header + p'));
});


test('Without the title, subtitle and buttons the header is left out', function () {
	$dom = render('{embed widget(box)}{block title} {/block}<p n:block="content">Body</p>{/embed}');

	Assert::false($dom->has('header'));
	Assert::true($dom->has('div.content-box.mb-3 > p'));
});


test('Only the title leaves out the subtitle and the buttons', function () {
	$dom = render('{embed widget(box)}{block title}Tom & Jerry <small>2</small>{/block}{/embed}');

	Assert::same('Tom & Jerry', trim((string) $dom->find('header h1')[0]));
	Assert::same('2', (string) $dom->find('h1 > small')[0]);
	Assert::false($dom->has('header p'));
	Assert::false($dom->has('header div.gap-2'));
});
