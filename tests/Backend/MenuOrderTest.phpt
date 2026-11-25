<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Menu\Storage\MenuOrder
 */

use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Menu\Storage\MenuOrderException;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('The order is read from JSON and written back', function () {
	$json = '{"version": 1, "order": {"content": [{"id": "blog", "children": ["blog.articles"]}, {"id": "comments"}]}}';
	$order = MenuOrder::fromJson($json);

	Assert::same('blog', $order->sections['content'][0]->id);
	Assert::same(['blog.articles'], $order->sections['content'][0]->children);
	Assert::same([], $order->sections['content'][1]->children);
	Assert::same([
		'version' => 1,
		'order' => ['content' => [['id' => 'blog', 'children' => ['blog.articles']], ['id' => 'comments']]],
	], $order->toArray());
	Assert::equal($order, MenuOrder::fromJson($order->toJson()));
});


test('The browser sends the links of a group as objects', function () {
	$order = MenuOrder::fromArray(['order' => ['content' => [['id' => 'blog', 'children' => [['id' => 'blog.articles']]]]]]);

	Assert::same(['blog.articles'], $order->sections['content'][0]->children);
});


test('An invalid order is refused', function () {
	$invalid = [
		'{' => 'The order is not valid JSON',
		'"x"' => 'The order is not an object.',
		'{"version": 2}' => 'Unknown version of the order.',
		'{"order": {"content": {"id": "a"}}}' => "'order' is not a list.",
		'{"order": {"content": ["a"]}}' => 'An item of the order is not an object.',
		'{"order": {"content": [{"id": "1a"}]}}' => "Invalid key '1a'.",
		'{"order": {"content": [{"id": 5}]}}' => 'Invalid key type.',
		'{"order": {"content": [{"id": "a"}, {"id": "a"}]}}' => "Item 'a' is twice in the order.",
		'{"order": {"content": [{"id": "a", "children": [{"id": "b", "children": ["c"]}]}]}}' => 'The menu has at most two levels.',
	];

	foreach ($invalid as $json => $message) {
		Assert::exception(fn() => MenuOrder::fromJson($json), MenuOrderException::class, $message . '%A?%');
	}
});
