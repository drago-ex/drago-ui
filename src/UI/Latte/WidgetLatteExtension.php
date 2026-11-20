<?php declare(strict_types=1);

namespace Drago\UI\Latte;

use Latte\Extension;
use Latte\Runtime\Template;
use Latte\RuntimeException;


/** Functions widget() and field() for the widgets copied into the project. */
final class WidgetLatteExtension extends Extension
{
	/** @param string $directory folder of the widgets in the project, e.g. %appDir%/Presentation/Accessory/Widget */
	public function __construct(
		private readonly string $directory,
	) {
	}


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


	/** The path of a widget template (<directory>/<name>.latte). */
	public function getTemplate(string $name): string
	{
		$file = preg_match('#^[a-z][a-z-]*$#D', $name)
			? realpath($this->directory . '/' . $name . '.latte')
			: false;
		if ($file === false) {
			throw new RuntimeException("Widget has no template '$name' in $this->directory.");
		}

		return $file;
	}
}
