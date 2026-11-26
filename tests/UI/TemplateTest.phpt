<?php declare(strict_types=1);

/**
 * Test: every template compiles
 */

use Latte\Loaders\FileLoader;
use Nette\Utils\Finder;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('Every template copied into the project compiles: the widgets, the layout and its parts, the pages', function () {
	// the layout has {asset} of nette/assets, which is not among the dev dependencies
	$files = Finder::findFiles('*.latte')->from(PresentationDir)->exclude('@layout.latte')->collect();
	Assert::true(count($files) > 0);

	$latte = createLatte();
	foreach ($files as $file) {
		$name = strtr($file->getRelativePathname(), '\\', '/');
		Assert::noError(fn() => $latte->compile($name));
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
