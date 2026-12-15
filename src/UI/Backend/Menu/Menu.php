<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;

use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Access\Destination;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Menu\Storage\MenuStorage;
use Drago\UI\Backend\Notification\Notifications;
use Nette\Application\UI\InvalidLinkException;
use Nette\Application\UI\Presenter;
use function count;


/**
 * Menu of the administration: items of all MenuProviders in the order saved by the administrator.
 */
final class Menu
{
	/** @var array{items: array<string, MenuItem>, parents: array<string, string>, shared: array<string, true>}|null */
	private ?array $collected = null;

	private ?MenuOrder $order = null;
	private bool $orderLoaded = false;

	/** @var list<MenuSection>|null */
	private ?array $tree = null;

	/** @var list<MenuSection>|null */
	private ?array $sidebar = null;


	public function __construct(
		/** @var list<MenuProvider> */
		private readonly array $providers,
		/** @var array<string, string> key => label */
		private readonly array $sectionLabels,
		private readonly MenuStorage $storage,
		private readonly Access $access,
		private readonly Notifications $notifications,
	) {
	}


	/**
	 * Returns all sections and items, including links the user may not open.
	 * @return list<MenuSection>
	 */
	public function getTree(): array
	{
		['items' => $items, 'parents' => $parents] = $this->collect();
		return $this->tree ??= MenuArranger::build($this->sectionLabels, $items, $parents, $this->getOrder());
	}


	/**
	 * Returns only what the user may open, without empty groups and sections, with the notification counts; a group
	 * with one such link stands as that link.
	 * @return list<MenuSection>
	 */
	public function getSidebar(): array
	{
		if ($this->sidebar !== null) {
			return $this->sidebar;
		}

		$sections = [];
		foreach ($this->getTree() as $section) {
			$nodes = [];
			foreach ($section->nodes as $node) {
				$node = $this->visible($node);
				if ($node !== null) {
					$nodes[] = $node;
				}
			}

			if ($nodes !== []) {
				$sections[] = $section->withNodes($nodes);
			}
		}

		return $this->sidebar = $sections;
	}


	public function save(MenuOrder $order): void
	{
		$this->storage->save($order);
		$this->setOrder($order);
	}


	public function isAllowed(MenuItem $item): bool
	{
		return $this->access->isAllowed($item->destination, $item->allow);
	}


	/**
	 * Checks whether the item leads to the current page. A link is current on every action of its presenter,
	 * unless more links lead to the same presenter; then only on its own action. It is current on its pages too.
	 * @throws InvalidLinkException
	 */
	public function isCurrent(Presenter $presenter, MenuNode $node): bool
	{
		if ($node->item->isGroup()) {
			foreach ($node->children as $child) {
				if ($this->isCurrent($presenter, $child)) {
					return true;
				}
			}

			return false;
		}

		$destination = $node->item->destination;
		if ($destination === null) {
			return false;
		}

		$shared = isset($this->collect()['shared'][$destination->resource]);
		if ($presenter->isLinkCurrent($shared ? $destination->link : $destination->getPresenterPattern())) {
			return true;
		}

		foreach ($node->item->pages as $page) {
			if ($presenter->isLinkCurrent($page->link)) {
				return true;
			}
		}

		return false;
	}


	private function getOrder(): ?MenuOrder
	{
		if (!$this->orderLoaded) {
			$this->order = $this->storage->load();
			$this->orderLoaded = true;
		}

		return $this->order;
	}


	private function setOrder(MenuOrder $order): void
	{
		$this->order = $order;
		$this->orderLoaded = true;
		$this->tree = $this->sidebar = null;
	}


	/**
	 * Collects the items by key; a later item replaces an earlier one with the same key.
	 * @return array{items: array<string, MenuItem>, parents: array<string, string>, shared: array<string, true>}
	 */
	private function collect(): array
	{
		if ($this->collected !== null) {
			return $this->collected;
		}

		$items = $parents = [];
		$add = function (MenuItem $item, ?string $parent) use (&$items, &$parents): void {
			$items[$item->key] = $item;
			unset($parents[$item->key]);
			if ($parent !== null) {
				$parents[$item->key] = $parent;
			}
		};

		$sorted = [];
		foreach ($this->providers as $provider) {
			array_push($sorted, ...$provider->getItems());
		}

		// usort is stable, items of the same order keep the order of their providers
		usort($sorted, fn(MenuItem $a, MenuItem $b): int => $a->order <=> $b->order);
		foreach ($sorted as $item) {
			$add($item, null);
			$children = $item->children;
			usort($children, fn(MenuItem $a, MenuItem $b): int => $a->order <=> $b->order);
			foreach ($children as $child) {
				// a group holds links, not groups
				if (!$child->isGroup()) {
					$add($child, $item->key);
				}
			}
		}

		$links = [];
		foreach ($items as $item) {
			$resource = $item->destination?->resource;
			if ($resource !== null) {
				$links[$resource] = ($links[$resource] ?? 0) + 1;
			}
		}

		$shared = array_fill_keys(array_keys(array_filter($links, fn(int $count): bool => $count > 1)), true);
		return $this->collected = ['items' => $items, 'parents' => $parents, 'shared' => $shared];
	}


	private function visible(MenuNode $node): ?MenuNode
	{
		if (!$node->item->isGroup()) {
			return $this->isAllowed($node->item)
				? new MenuNode($node->item, badge: $this->count($node->item))
				: null;
		}

		$children = [];
		foreach ($node->children as $child) {
			$child = $this->visible($child);
			if ($child !== null) {
				$children[] = $child;
			}
		}

		if ($children === []) {
			return null;
		}

		$sum = $this->count($node->item) ?? 0;
		foreach ($children as $child) {
			$sum += $child->badge ?? 0;
		}

		// a group with one link the user may open is that link under the key, the label and the icon of the group: a
		// submenu of one item is only one more click (a role sees one page of a module whose other pages are for admins)
		if (count($children) === 1) {
			$link = $children[0]->item;
			$item = new MenuItem(
				$node->item->key,
				$node->item->label,
				$link->destination?->link,
				icon: $node->item->icon ?? $link->icon,
				section: $node->item->section,
				order: $node->item->order,
				allow: $link->allow,
				pages: array_map(fn(Destination $page): string => $page->link, $link->pages),
			);
			return new MenuNode($item, badge: $sum ?: null);
		}

		return new MenuNode($node->item, $children, badge: $sum ?: null);
	}


	private function count(MenuItem $item): ?int
	{
		return $this->notifications->getCounts()[$item->key] ?? null;
	}
}
