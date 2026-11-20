<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;

use App\Presentation\Backend\Accessory\Access\Access;
use App\Presentation\Backend\Accessory\Menu\Menu;
use App\Presentation\Backend\Accessory\Menu\MenuNode;
use Nette\Utils\Strings;
use Throwable;
use Tracy\Debugger;
use Tracy\ILogger;


/**
 * The search of the administration: the pages of the menu the user sees (by their translated labels) and the results
 * of every SearchProvider, each group at most $limit results the user may open. A provider that fails is logged and
 * left out, so the search still works.
 */
final class Search
{
	public const int MinLength = 2;
	public const int MaxLength = 100;


	/** @param list<SearchProvider> $providers */
	public function __construct(
		private readonly array $providers,
		private readonly Menu $menu,
		private readonly Access $access,
		private readonly int $limit = 5,
	) {
	}


	/** The text as it is searched: trimmed and cut to MaxLength, '' when shorter than MinLength. */
	public static function normalizeQuery(string $query): string
	{
		$query = Strings::substring(Strings::trim($query), 0, self::MaxLength);
		return Strings::length($query) < self::MinLength ? '' : $query;
	}


	/** Whether every word of the query is in the texts, without regard to case and diacritics. */
	public static function matches(string $query, string ...$texts): bool
	{
		$haystack = self::fold(implode(' ', $texts));
		foreach (preg_split('#\s+#', self::fold($query), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $word) {
			if (!str_contains($haystack, $word)) {
				return false;
			}
		}

		return true;
	}


	/**
	 * @param callable(string): string $translate the labels of the menu are translation keys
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
			try {
				$results = $provider->search($query, $this->limit);
			} catch (Throwable $e) {
				Debugger::log($e, ILogger::EXCEPTION);
				continue;
			}

			$results = array_values(array_filter(
				$results,
				fn(SearchResult $result): bool => $this->access->isAllowed($result->destination),
			));
			if ($results !== []) {
				$groups[] = new SearchGroup($provider->getTitle(), array_slice($results, 0, $this->limit));
			}
		}

		return $groups;
	}


	/**
	 * The links of the sidebar of the user; the line under the label is the group or the section.
	 * @param callable(string): string $translate
	 * @return list<SearchResult>
	 */
	private function searchPages(string $query, callable $translate): array
	{
		$results = [];
		$add = function (MenuNode $node, string $where, ?string $icon) use ($query, $translate, &$results): void {
			$label = $translate($node->item->label);
			$destination = $node->item->destination;
			if ($destination !== null && self::matches($query, $label, $where)) {
				$results[] = new SearchResult($label, $destination->link, detail: $where, icon: $node->item->icon ?? $icon);
			}
		};

		foreach ($this->menu->getSidebar() as $section) {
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
