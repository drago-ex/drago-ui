<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Sidebar;


interface SidebarControlFactory
{
	public function create(): SidebarControl;
}
