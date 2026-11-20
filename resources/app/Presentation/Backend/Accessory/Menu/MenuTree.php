<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;

use App\Presentation\Backend\Accessory\Menu\Storage\MenuLayout;
use Nette\StaticClass;


/**
 * Puts the items of the packages in the administrator's order. The rules:
 *
 * - Sections stand in the order of backend.menu.sections, then the ones an item names but nobody lists, labeled by
 *   their key.
 * - Items of the order stand where the administrator put them; a key no package offers any more is skipped. Only
 *   a group holds links and a group is never inside another group, so the menu has at most two levels whatever the
 *   order says; a link the order puts somewhere it cannot stand goes to its default place.
 * - Every other item goes to its default place, after the placed ones, by its order: into its group, else at the end
 *   of its section.
 */
final class MenuTree
{
	use StaticClass;

	/**
	 * Every section and every item, also the links the user may not open (the editor shows them).
	 * @param array<string, string> $sectionLabels key => label, in their order
	 * @param array<string, MenuItem> $items in their default order
	 * @param array<string, string> $parents key of a link => key of its default group
	 * @return list<MenuSection>
	 */
	public static function build(array $sectionLabels, array $items, array $parents, ?MenuLayout $layout): array
	{
		/** @var array<string, list<string>> $top section => item keys */
		$top = array_fill_keys(array_keys($sectionLabels), []);
		/** @var array<string, list<string>> $children group => link keys */
		$children = [];
		/** @var array<string, true> $placed */
		$placed = [];

		foreach ($layout->order ?? [] as $sectionKey => $entries) {
			foreach ($entries as $entry) {
				$item = $items[$entry->id] ?? null;
				if ($item === null || isset($placed[$item->key])) {
					continue;
				}

				$top[$sectionKey][] = $item->key;
				$placed[$item->key] = true;
				if (!$item->isGroup()) {
					continue;
				}

				foreach ($entry->children as $childKey) {
					$child = $items[$childKey] ?? null;
					if ($child !== null && !$child->isGroup() && !isset($placed[$childKey])) {
						$children[$item->key][] = $childKey;
						$placed[$childKey] = true;
					}
				}
			}
		}

		// the default places: groups and plain links first, so a link finds its group already placed
		$rest = array_diff_key($items, $placed);
		foreach ($rest as $item) {
			if (!isset($parents[$item->key])) {
				$top[$item->section][] = $item->key;
			}
		}

		foreach ($rest as $item) {
			if (isset($parents[$item->key])) {
				$children[$parents[$item->key]][] = $item->key;
			}
		}

		$result = [];
		foreach ($top as $key => $itemKeys) {
			$nodes = [];
			foreach ($itemKeys as $itemKey) {
				$links = array_map(fn(string $link): MenuNode => new MenuNode($items[$link]), $children[$itemKey] ?? []);
				$nodes[] = new MenuNode($items[$itemKey], $links);
			}

			$result[] = new MenuSection($key, $sectionLabels[$key] ?? $key, $nodes);
		}

		return $result;
	}
}
