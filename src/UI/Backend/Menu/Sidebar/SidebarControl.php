<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Sidebar;

use Drago\Application\UI\ExtraControl;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\MenuNode;
use Nette\Application\UI\InvalidLinkException;


/**
 * Menu in the sidebar. The counts are in the snippet area `badges`, so they can be redrawn without the links.
 *
 * @property-read SidebarControlTemplate $template
 */
class SidebarControl extends ExtraControl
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


	/** @throws InvalidLinkException */
	public function isCurrent(MenuNode $node): bool
	{
		return $this->menu->isCurrent($this->getPresenter(), $node);
	}
}
