<?php declare(strict_types=1);

namespace App\Presentation;

use Drago\Application\UI\ExtraTemplate;


/** Stub of the base template of Drago Project, so the IDE and PHPStan know what resources/app extends. */
abstract class BaseTemplate extends ExtraTemplate
{
	/** Current language, set by TranslatorAdapter before rendering. */
	public string $lang;
}
