<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Editor;

use Drago\UI\Backend\Menu\MenuSection;
use Nette\Bridges\ApplicationLatte\Template;


class MenuEditorControlTemplate extends Template
{
	/** @var list<MenuSection> */
	public array $sections;
}
