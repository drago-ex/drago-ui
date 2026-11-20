<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu\Storage;

use Nette\Utils\Json;
use Nette\Utils\JsonException;
use function count, is_array, is_string;


/**
 * What the administrator decided in the menu editor, and only that: the keys of the items in each section and in each
 * group. The items themselves come from the packages, so a removed package leaves only keys that are skipped and an
 * installed one adds items that are not here yet (at their default place).
 *
 * As JSON: {"version": 1, "order": {"content": [{"id": "blog", "children": ["blog.articles"]}]}}
 */
final readonly class MenuLayout
{
	public const int Version = 1;
	public const string KeyPattern = '[A-Za-z][A-Za-z0-9_.-]{0,63}';
	private const int MaxEntries = 1000;


	/** @param array<string, list<LayoutEntry>> $order section key => its items */
	public function __construct(
		public array $order,
	) {
	}


	/** @throws MenuLayoutException */
	public static function fromJson(string $json): self
	{
		try {
			$data = Json::decode($json, forceArrays: true);
		} catch (JsonException $e) {
			throw new MenuLayoutException('The order is not valid JSON: ' . $e->getMessage(), previous: $e);
		}

		return self::fromArray($data);
	}


	/**
	 * Checks everything that comes from the browser or from the file: the shape, the keys, no key twice and at most
	 * two levels.
	 * @throws MenuLayoutException
	 */
	public static function fromArray(mixed $data): self
	{
		if (!is_array($data)) {
			throw new MenuLayoutException('The order is not an object.');
		}

		if (($data['version'] ?? self::Version) !== self::Version) {
			throw new MenuLayoutException('Unknown version of the order.');
		}

		$sections = $data['order'] ?? [];
		if (!is_array($sections)) {
			throw new MenuLayoutException('The order is not an object.');
		}

		$order = $seen = [];
		foreach ($sections as $sectionKey => $items) {
			$sectionKey = self::key((string) $sectionKey);
			$order[$sectionKey] = [];
			foreach (self::list($items, 'order') as $item) {
				$order[$sectionKey][] = self::entry($item, $seen);
			}
		}

		if (count($seen) > self::MaxEntries || count($order) > self::MaxEntries) {
			throw new MenuLayoutException('The order is too large.');
		}

		return new self($order);
	}


	/** @return array{version: int, order: array<string, list<array{id: string, children?: list<string>}>>} */
	public function toArray(): array
	{
		$order = [];
		foreach ($this->order as $sectionKey => $entries) {
			$order[$sectionKey] = array_map(
				fn(LayoutEntry $entry): array => $entry->children === []
					? ['id' => $entry->id]
					: ['id' => $entry->id, 'children' => $entry->children],
				$entries,
			);
		}

		return ['version' => self::Version, 'order' => $order];
	}


	public function toJson(): string
	{
		return Json::encode($this->toArray(), pretty: true);
	}


	/**
	 * An item of the order with the links of a group; the browser sends the links as {id} objects
	 * (SortableList.serialize), the file as keys.
	 * @param array<string, true> $seen
	 */
	private static function entry(mixed $item, array &$seen): LayoutEntry
	{
		if (!is_array($item)) {
			throw new MenuLayoutException('An item of the order is not an object.');
		}

		$id = self::unique(self::key($item['id'] ?? null), $seen);
		$children = [];
		foreach (self::list($item['children'] ?? [], 'children') as $child) {
			if (is_array($child) && ($child['children'] ?? []) !== []) {
				throw new MenuLayoutException('The menu has at most two levels.');
			}

			$childId = is_array($child) ? $child['id'] ?? null : $child;
			$children[] = self::unique(self::key($childId), $seen);
		}

		return new LayoutEntry($id, $children);
	}


	/** @return list<mixed> */
	private static function list(mixed $value, string $name): array
	{
		if (!is_array($value) || !array_is_list($value)) {
			throw new MenuLayoutException("'$name' is not a list.");
		}

		return $value;
	}


	private static function key(mixed $value): string
	{
		if (!is_string($value) || !preg_match('#^' . self::KeyPattern . '$#D', $value)) {
			throw new MenuLayoutException('Invalid key ' . (is_string($value) ? "'$value'" : 'type') . '.');
		}

		return $value;
	}


	/** @param array<string, true> $seen */
	private static function unique(string $key, array &$seen): string
	{
		if (isset($seen[$key])) {
			throw new MenuLayoutException("Item '$key' is twice in the order.");
		}

		$seen[$key] = true;
		return $key;
	}
}
