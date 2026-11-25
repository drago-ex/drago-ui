<?php declare(strict_types=1);

namespace App\Presentation;

use Nette\Application\UI\Control;
use Nette\Application\UI\Presenter;
use Nette\Bridges\ApplicationLatte\Template;
use Nette\Security\User;
use stdClass;


/**
 * Stub of the base template of Drago Project (ExtraTemplate of drago-ex/application with the language).
 */
abstract class BaseTemplate extends Template
{
	public Presenter $presenter;
	public Control $control;
	public User $user;
	public string $baseUrl;
	public string $basePath;
	public string $lang;

	/** @var array<int, stdClass> */
	public array $flashes = [];
}
