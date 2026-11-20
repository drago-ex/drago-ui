<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Breadcrumb;

use App\Presentation\Backend\Accessory\Menu\Menu;
use App\Presentation\Backend\Accessory\Menu\MenuControl;
use App\Presentation\Backend\Accessory\Menu\MenuNode;


/**
 * The breadcrumb of compostrap in the navbar, made from the menu: the dashboard, the group and the item of the
 * current page, in the administrator's order of the menu. A page deeper than its item (the edit of an article) adds
 * its own steps:
 *
 *     $this['breadcrumb']->add('Edit');
 *     $this['breadcrumb']->add($article->title, translate: false);
 *
 * The last step is the current page, without a link.
 * @property-read BreadcrumbControlTemplate $template
 */
class BreadcrumbControl extends MenuControl
{
	/** the first step, the dashboard */
	public const string Home = 'Backend:Admin:default';

	/** @var list<Crumb> */
	private array $added = [];


	public function __construct(
		private readonly Menu $menu,
	) {
	}


	/**
	 * A step after the ones of the menu.
	 * @param array<string, mixed> $args of the link
	 */
	public function add(string $label, ?string $link = null, array $args = [], bool $translate = true): static
	{
		$this->added[] = new Crumb($label, $link, $args, $translate);
		return $this;
	}


	/** @return list<Crumb> */
	public function getCrumbs(): array
	{
		$crumbs = [new Crumb('Dashboard', ':' . self::Home)];
		foreach ($this->findCurrent() as $node) {
			// a group leads to its first link, like the breadcrumb of the demo of compostrap
			$link = $node->item->isGroup()
				? $node->children[0]->item->destination?->link
				: $node->item->destination?->link;

			if ($link !== ':' . self::Home) {
				$crumbs[] = new Crumb($node->item->label, $link);
			}
		}

		return [...$crumbs, ...$this->added];
	}


	public function render(): void
	{
		$this->template->crumbs = $this->getCrumbs();
		$this->template->render(__DIR__ . '/breadcrumb.latte');
	}


	/**
	 * The item of the current page in the sidebar of the user, with its group before it.
	 * @return list<MenuNode>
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
