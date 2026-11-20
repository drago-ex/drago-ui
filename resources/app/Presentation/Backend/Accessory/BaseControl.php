<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory;

use Nette\Application\UI\Control;
use Nette\Application\UI\Template;
use Nette\Bridges\ApplicationLatte\Template as LatteTemplate;
use Nette\Localization\Translator;


/**
 * The base of the components of the administration (sidebar, breadcrumb, toasts, menu editor): their templates
 * translate with the translator of the presenter (TranslatorAdapter of drago-ex/translator gives it only to the
 * template of the presenter).
 */
abstract class BaseControl extends Control
{
	protected function createTemplate(?string $class = null): Template
	{
		$template = parent::createTemplate($class);
		$presenter = $this->getPresenter();
		$translator = method_exists($presenter, 'getTranslator') ? $presenter->getTranslator() : null;
		if ($template instanceof LatteTemplate && $translator instanceof Translator) {
			$template->setTranslator($translator);
		}

		return $template;
	}
}
