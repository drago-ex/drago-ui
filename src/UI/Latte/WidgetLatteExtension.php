<?php declare(strict_types=1);

namespace Dragon\UI\Latte;

use Latte\Extension;
use Latte\RuntimeException;


/** The templates of drago-ui for {embed} in the templates of the project, registered by WidgetLatteExtension. */
final class WidgetLatteExtension extends Extension
{
	public function getFunctions(): array
	{
		return [
			'widget' => $this->getTemplate(...),
		];
	}


	/** The path of a template of bs-ui (src/widget/<name>.latte). */
	public function getTemplate(string $name): string
	{
		$file = preg_match('#^[a-z][a-z-]*$#D', $name)
			? realpath(dirname(__DIR__) . '/widget/' . $name . '.latte')
			: false;
		if ($file === false) {
			throw new RuntimeException("Widget has no template '$name'.");
		}

		return $file;
	}
}
