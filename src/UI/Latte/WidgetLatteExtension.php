<?php declare(strict_types=1);

namespace Drago\UI\Latte;

use Latte\Extension;
use Latte\Runtime\Template;
use Latte\RuntimeException;
use function dirname;


/** Functions widget() and field() for the widgets of drago-ui in the templates of the project. */
final class WidgetLatteExtension extends Extension
{
	public function getFunctions(): array
	{
		return [
			'widget' => $this->getTemplate(...),
			'field' => $this->getField(...),
		];
	}


	/** The control of the rendered form, for the fields of the form widget. */
	public function getField(Template $template, string $name): object
	{
		return $template->global->forms->get($name);
	}


	/** The path of a widget template (src/UI/Widget/<name>.latte). */
	public function getTemplate(string $name): string
	{
		$file = preg_match('#^[a-z][a-z-]*$#D', $name)
			? realpath(dirname(__DIR__) . '/Widget/' . $name . '.latte')
			: false;
		if ($file === false) {
			throw new RuntimeException("Widget has no template '$name'.");
		}

		return $file;
	}
}
