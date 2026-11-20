<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory;

use Nette\Application\UI\Control;
use Nette\Application\UI\Template;
use Nette\Bridges\ApplicationLatte\Template as LatteTemplate;
use Nette\Localization\Translator;


/**
 * The base of the components of the administration (sidebar, breadcrumb, toasts, search, menu editor): their
 * templates translate with the translator of the presenter (TranslatorAdapter of drago-ex/translator gives it only to
 * the template of the presenter).
 */
abstract class BaseControl extends Control
{
	protected function createTemplate(?string $class = null): Template
	{
		$template = parent::createTemplate($class);
		$translator = $this->getTranslator();
		if ($template instanceof LatteTemplate && $translator !== null) {
			$template->setTranslator($translator);
		}

		return $template;
	}


	/** A text translated like in the template, as it is without a translator. */
	protected function translate(string $message): string
	{
		return (string) ($this->getTranslator()?->translate($message) ?? $message);
	}


	private function getTranslator(): ?Translator
	{
		$presenter = $this->getPresenter();
		$translator = method_exists($presenter, 'getTranslator') ? $presenter->getTranslator() : null;
		return $translator instanceof Translator ? $translator : null;
	}
}
