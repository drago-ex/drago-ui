<?php declare(strict_types=1);

namespace Drago\UI\Backend;

use Nette\Application\UI\Control;
use Nette\Application\UI\Template;
use Nette\Bridges\ApplicationLatte\Template as LatteTemplate;
use Nette\Localization\Translator;


/**
 * Base of the components; their templates get the translator of the presenter, which TranslatorAdapter
 * sets only to the template of the presenter.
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


	/** Translates the message, or returns it unchanged without a translator. */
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
