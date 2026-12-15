<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;

use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\MenuNode;
use Nette\Utils\Strings;


/**
 * Searches the pages of the menu and the results of all SearchProviders the user may open.
 */
final readonly class Search
{
	public const int MinLength = 2;
	public const int MaxLength = 100;


	public function __construct(
		/** @var list<SearchProvider> */
		private array $providers,
		private Menu $menu,
		private Access $access,
		private int $limit = 5,
	) {
	}


	/** Trims the query and cuts it to MaxLength; returns '' when it is shorter than MinLength. */
	public static function normalizeQuery(string $query): string
	{
		$query = Strings::substring(Strings::trim($query), 0, self::MaxLength);
		return Strings::length($query) < self::MinLength ? '' : $query;
	}


	/** Checks whether every word of the query is in the texts, ignoring case and diacritics. */
	public static function matches(string $query, string ...$texts): bool
	{
		$haystack = self::fold(implode(' ', $texts));
		foreach (Strings::split(self::fold($query), '#\s+#', skipEmpty: true) as $word) {
			if (!str_contains($haystack, $word)) {
				return false;
			}
		}

		return true;
	}


	/**
	 * @param callable(string): string $translate
	 * @return list<SearchGroup>
	 */
	public function search(string $query, callable $translate): array
	{
		$query = self::normalizeQuery($query);
		if ($query === '') {
			return [];
		}

		$groups = [];
		$pages = $this->searchPages($query, $translate);
		if ($pages !== []) {
			$groups[] = new SearchGroup('Pages', $pages);
		}

		foreach ($this->providers as $provider) {
			$results = array_values(array_filter(
				$provider->search($query, $this->limit),
				fn(SearchResult $result): bool => $this->access->isAllowed($result->destination),
			));
			if ($results !== []) {
				$groups[] = new SearchGroup($provider->getTitle(), array_slice($results, 0, $this->limit));
			}
		}

		return $groups;
	}


	/**
	 * @param callable(string): string $translate
	 * @return list<SearchResult>
	 */
	private function searchPages(string $query, callable $translate): array
	{
		$results = [];
		$add = function (MenuNode $node, string $where, ?string $icon) use ($query, $translate, &$results): void {
			$label = $translate($node->item->label);
			$destination = $node->item->destination;
			if ($destination !== null && $this->menu->isAllowed($node->item) && self::matches($query, $label, $where)) {
				$results[] = new SearchResult($label, $destination->link, detail: $where, icon: $node->item->icon ?? $icon);
			}
		};

		// the tree, not the sidebar: there a group with one allowed link stands as that link, its label lost
		foreach ($this->menu->getTree() as $section) {
			$sectionLabel = $translate($section->label);
			foreach ($section->nodes as $node) {
				if (!$node->item->isGroup()) {
					$add($node, $sectionLabel, null);
					continue;
				}

				foreach ($node->children as $child) {
					$add($child, $translate($node->item->label), $node->item->icon);
				}
			}
		}

		return array_slice($results, 0, $this->limit);
	}


	private static function fold(string $text): string
	{
		return Strings::lower(Strings::toAscii($text));
	}
}
