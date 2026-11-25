<?php declare(strict_types=1);

/**
 * Test: every template compiles
 */

use Latte\Loaders\FileLoader;
use Nette\Utils\Finder;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('Every widget compiles', function () {
	$files = Finder::findFiles('*.latte')->from(WidgetDir)->collect();
	Assert::true(count($files) > 0);

	$latte = createLatte();
	foreach ($files as $file) {
		Assert::noError(fn() => $latte->compile($file->getRelativePathname()));
	}
});


test('Every template of the components compiles', function () {
	$files = Finder::findFiles('*.latte')->from(ComponentDir)->collect();
	Assert::true(count($files) > 0);

	$latte = createLatte();
	$latte->setLoader(new FileLoader);
	foreach ($files as $file) {
		Assert::noError(fn() => $latte->compile($file->getPathname()));
	}
});
