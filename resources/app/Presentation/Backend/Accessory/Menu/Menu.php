<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;

use App\Presentation\Backend\Accessory\Access\Access;
use App\Presentation\Backend\Accessory\Menu\Storage\MenuLayout;
use App\Presentation\Backend\Accessory\Menu\Storage\MenuStorage;
use App\Presentation\Backend\Accessory\Notification\Notifications;
use Nette\Application\UI\InvalidLinkException;
use Nette\Application\UI\Presenter;


/**
 * The menu of the administration: the items of all MenuProviders in the administrator's order (MenuStorage). The
 * editor gets all of it (getTree), the sidebar only what the user may open (getSidebar). Sections are listed in
 * `backend.menu.sections` (key => label, in the default order); a section nobody lists comes last, labeled by its key.
 * The numbers of the items come from the notifications that name their keys.
 */
final class Menu
{
	/** @var array{items: array<string, MenuItem>, parents: array<string, string>, shared: array<string, true>}|null */
	private ?array $collected = null;

	private ?MenuLayout $layout = null;
	private bool $layoutLoaded = false;

	/** @var list<MenuSection>|null */
	private ?array $tree = null;

	/** @var list<MenuSection>|null */
	private ?array $sidebar = null;


	/**
	 * @param list<MenuProvider> $providers
	 * @param array<string, string> $sectionLabels section key => label, in the default order of the sidebar
	 */
	public function __construct(
		private readonly array $providers,
		private readonly array $sectionLabels,
		private readonly MenuStorage $storage,
		private readonly Access $access,
		private readonly Notifications $notifications,
	) {
	}


	/**
	 * Every section and item in the administrator's order; for the editor.
	 * @return list<MenuSection>
	 */
	public function getTree(): array
	{
		['items' => $items, 'parents' => $parents] = $this->collect();
		return $this->tree ??= MenuTree::build($this->sectionLabels, $items, $parents, $this->getLayout());
	}


	/**
	 * What the sidebar shows: no links the user may not open, no group without a link left and no section without an
	 * item; with the numbers of the notifications.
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


	private function getLayout(): ?MenuLayout
	{
		if (!$this->layoutLoaded) {
			$this->layout = $this->storage->load();
			$this->layoutLoaded = true;
		}

		return $this->layout;
	}


	public function save(MenuLayout $layout): void
	{
		$this->storage->save($layout);
		$this->setLayout($layout);
	}


	/** Whether the user may open the link of the item: its `allow`, else the presenter and the action of the link. */
	public function isAllowed(MenuItem $item): bool
	{
		return $this->access->isAllowed($item->destination, $item->allow);
	}


	/**
	 * Whether the page of the item is the current one; a group when one of its links is. A link is current on every
	 * page of its presenter (its edit and detail pages too), unless more links lead to the same presenter: then each
	 * only on its own action, or all of them would be marked. A link to a presenter that does not exist (a package
	 * removed, a typo in its provider) is never current instead of breaking every page of the administration.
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
		try {
			return $presenter->isLinkCurrent($shared ? $destination->link : $destination->getPresenterPattern());
		} catch (InvalidLinkException) {
			return false;
		}
	}


	private function setLayout(MenuLayout $layout): void
	{
		$this->layout = $layout;
		$this->layoutLoaded = true;
		$this->tree = $this->sidebar = null;
	}


	/**
	 * The items of the providers by their keys in their default order, the links of a group with it; a key given
	 * twice keeps the last item (a project replaces an item of a package); the presenters more links lead to.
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

		// stable: items of the same order keep the order of their providers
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

		return new MenuNode($node->item, $children, badge: $sum ?: null);
	}


	/** The number of the item from the notifications, null for none. */
	private function count(MenuItem $item): ?int
	{
		return $this->notifications->getCounts()[$item->key] ?? null;
	}
}
