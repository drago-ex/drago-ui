<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Sidebar;

use Drago\UI\Backend\Menu\MenuSection;
use Nette\Bridges\ApplicationLatte\Template;


class SidebarControlTemplate extends Template
{
	public SidebarControl $control;

	/** @var list<MenuSection> */
	public array $sections;
}
