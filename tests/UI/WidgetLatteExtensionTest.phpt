<?php declare(strict_types=1);

/**
 * Test: function widget()
 */

use Drago\UI\Latte\WidgetLatteExtension;
use Latte\RuntimeException;
use Nette\Forms\Form;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('widget() returns the path of a widget template', function () {
	$extension = new WidgetLatteExtension(WidgetDir);
	Assert::same(realpath(__DIR__ . '/../../src/UI/Widget/lang-switch.latte'), $extension->getTemplate('lang-switch'));
});


test('widget() refuses a name that is not a widget', function () {
	$extension = new WidgetLatteExtension(WidgetDir);
	foreach (['nope', 'Modal', '../modal', 'modal.latte', ''] as $name) {
		Assert::exception(fn() => $extension->getTemplate($name), RuntimeException::class, "Widget has no template '$name' in " . WidgetDir . '.');
	}
});


test('Every widget compiles', function () {
	$latte = createLatte('');
	foreach (glob(__DIR__ . '/../../src/UI/Widget/*.latte') as $file) {
		Assert::noError(fn() => $latte->compile($file));
	}
});

