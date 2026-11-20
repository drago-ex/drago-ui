<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Sidebar;

use App\Presentation\Backend\Accessory\Menu\Menu;
use App\Presentation\Backend\Accessory\Menu\MenuControl;
use App\Presentation\Backend\Accessory\Menu\MenuNode;


/**
 * The menu of the sidebar from the MenuProviders of the packages, in the order of the administrator. Its numbers
 * are snippets of the area `badges`, so BackendPresenter redraws only them after an AJAX request and the links keep
 * their scripts; the whole menu is the snippet `menu` (after the menu editor saves).
 * @property-read SidebarControlTemplate $template
 */
class SidebarControl extends MenuControl
{
	public function __construct(
		private readonly Menu $menu,
	) {
	}


	public function render(): void
	{
		$this->template->sections = $this->menu->getSidebar();
		$this->template->render(__DIR__ . '/sidebar.latte');
	}


	/** Whether the page of the item is the current one; a group when one of its links is. */
	public function isCurrent(MenuNode $node): bool
	{
		return $this->menu->isCurrent($this->getPresenter(), $node);
	}
}
