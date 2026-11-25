<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;

use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Nette\StaticClass;


/**
 * Puts the items in the saved order. Unknown keys are skipped, items missing in the order go to their default place
 * after the placed ones, and the menu never has more than two levels.
 */
final class MenuArranger
{
	use StaticClass;

	/**
	 * @param array<string, string> $sectionLabels key => label
	 * @param array<string, MenuItem> $items
	 * @param array<string, string> $parents link key => group key
	 * @return list<MenuSection>
	 */
	public static function build(array $sectionLabels, array $items, array $parents, ?MenuOrder $order): array
	{
		$top = array_fill_keys(array_keys($sectionLabels), []); // section => item keys
		$children = []; // group => link keys
		$placed = [];

		foreach ($order->sections ?? [] as $sectionKey => $entries) {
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

		// groups first, so a link finds its group already placed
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
