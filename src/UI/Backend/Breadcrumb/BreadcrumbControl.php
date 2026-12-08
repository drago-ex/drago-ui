<?php declare(strict_types=1);

namespace Drago\UI\Backend\Breadcrumb;

use Drago\Application\UI\ExtraControl;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\MenuNode;
use Nette\Application\UI\InvalidLinkException;


/**
 * Breadcrumb made from the menu. A page deeper than its menu item adds its own steps:
 * $this['breadcrumb']->add('Edit');
 *
 * @property-read BreadcrumbControlTemplate $template
 */
class BreadcrumbControl extends ExtraControl
{
	public const string Home = 'Backend:Admin:default';

	/** @var list<Crumb> */
	private array $added = [];


	public function __construct(
		private readonly Menu $menu,
	) {
	}


	/**
	 * Adds a step after the ones of the menu.
	 * @param array<string, mixed> $args
	 */
	public function add(string $label, ?string $link = null, array $args = [], bool $translate = true): static
	{
		$this->added[] = new Crumb($label, $link, $args, $translate);
		return $this;
	}


	/**
	 * @return list<Crumb>
	 * @throws InvalidLinkException
	 */
	public function getCrumbs(): array
	{
		$crumbs = [new Crumb('Dashboard', ':' . self::Home)];
		foreach ($this->findCurrent() as $node) {
			// a group has no page, it leads to its first link
			$link = $node->item->isGroup()
				? $node->children[0]->item->destination?->link
				: $node->item->destination?->link;

			if ($link !== ':' . self::Home) {
				$crumbs[] = new Crumb($node->item->label, $link);
			}
		}

		return [...$crumbs, ...$this->added];
	}


	/** @throws InvalidLinkException */
	public function render(): void
	{
		$this->template->crumbs = $this->getCrumbs();
		$this->template->render(__DIR__ . '/breadcrumb.latte');
	}


	/**
	 * Returns the current item preceded by its group.
	 * @return list<MenuNode>
	 * @throws InvalidLinkException
	 */
	private function findCurrent(): array
	{
		$presenter = $this->getPresenter();
		foreach ($this->menu->getSidebar() as $section) {
			foreach ($section->nodes as $node) {
				foreach ($node->item->isGroup() ? $node->children : [$node] as $link) {
					if ($this->menu->isCurrent($presenter, $link)) {
						return $link === $node ? [$node] : [$node, $link];
					}
				}
			}
		}

		return [];
	}
}
