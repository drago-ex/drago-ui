<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Sidebar;

use App\Presentation\Backend\Accessory\Menu\MenuSection;
use Nette\Bridges\ApplicationLatte\Template;


class SidebarControlTemplate extends Template
{
	public SidebarControl $control;

	/** @var list<MenuSection> */
	public array $sections;
}
