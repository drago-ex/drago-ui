<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Menu\Storage\FileMenuStorage
 */

use Drago\UI\Backend\Menu\Storage\FileMenuStorage;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Menu\Storage\MenuOrderException;
use Nette\Utils\FileSystem;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


$file = sys_get_temp_dir() . '/drago-ui-menu-' . getmypid() . '.json';
FileSystem::delete($file);


test('Without a file there is no order', function () use ($file) {
	Assert::null((new FileMenuStorage($file))->load());
});


test('A saved order is loaded back, no temporary file is left', function () use ($file) {
	$storage = new FileMenuStorage($file);
	$order = MenuOrder::fromArray(['order' => ['content' => [['id' => 'blog', 'children' => ['blog.articles']]]]]);
	$storage->save($order);

	Assert::equal($order, $storage->load());
	Assert::same([], glob($file . '.*.tmp'));
});


test('A broken file throws', function () use ($file) {
	FileSystem::write($file, '{broken');
	Assert::exception(fn() => (new FileMenuStorage($file))->load(), MenuOrderException::class);
});


FileSystem::delete($file);
