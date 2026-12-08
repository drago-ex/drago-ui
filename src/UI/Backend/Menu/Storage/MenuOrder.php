<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Storage;

use Nette\Utils\Json;
use Nette\Utils\JsonException;
use Nette\Utils\Strings;
use function count, is_array, is_string;


/**
 * Order of the menu saved by the administrator: item keys in each section and group.
 * JSON: {"version": 1, "order": {"content": [{"id": "blog", "children": ["blog.articles"]}]}}
 */
final readonly class MenuOrder
{
	public const int Version = 1;
	public const string KeyPattern = '[A-Za-z][A-Za-z0-9_.-]{0,63}';
	private const int MaxEntries = 1000;


	public function __construct(
		/** @var array<string, list<MenuOrderEntry>> section key => items */
		public array $sections,
	) {
	}


	/** @throws MenuOrderException */
	public static function fromJson(string $json): self
	{
		try {
			$data = Json::decode($json, forceArrays: true);
		} catch (JsonException $e) {
			throw new MenuOrderException('The order is not valid JSON: ' . $e->getMessage(), previous: $e);
		}

		return self::fromArray($data);
	}


	/**
	 * Validates the shape, the keys, their uniqueness and the depth of two levels.
	 * @throws MenuOrderException
	 */
	public static function fromArray(mixed $data): self
	{
		if (!is_array($data)) {
			throw new MenuOrderException('The order is not an object.');
		}

		if (($data['version'] ?? self::Version) !== self::Version) {
			throw new MenuOrderException('Unknown version of the order.');
		}

		$sections = $data['order'] ?? [];
		if (!is_array($sections)) {
			throw new MenuOrderException('The order is not an object.');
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
			throw new MenuOrderException('The order is too large.');
		}

		return new self($order);
	}


	/** @return array{version: int, order: array<string, list<array{id: string, children?: list<string>}>>} */
	public function toArray(): array
	{
		$order = [];
		foreach ($this->sections as $sectionKey => $entries) {
			$order[$sectionKey] = array_map(
				fn(MenuOrderEntry $entry): array => $entry->children === []
					? ['id' => $entry->id]
					: ['id' => $entry->id, 'children' => $entry->children],
				$entries,
			);
		}

		return ['version' => self::Version, 'order' => $order];
	}


	/** @throws JsonException */
	public function toJson(): string
	{
		return Json::encode($this->toArray(), pretty: true);
	}


	/**
	 * The browser sends the links as {id} objects, the file as keys.
	 * @param array<string, true> $seen
	 * @throws MenuOrderException
	 */
	private static function entry(mixed $item, array &$seen): MenuOrderEntry
	{
		if (!is_array($item)) {
			throw new MenuOrderException('An item of the order is not an object.');
		}

		$id = self::unique(self::key($item['id'] ?? null), $seen);
		$children = [];
		foreach (self::list($item['children'] ?? [], 'children') as $child) {
			if (is_array($child) && ($child['children'] ?? []) !== []) {
				throw new MenuOrderException('The menu has at most two levels.');
			}

			$childId = is_array($child) ? $child['id'] ?? null : $child;
			$children[] = self::unique(self::key($childId), $seen);
		}

		return new MenuOrderEntry($id, $children);
	}


	/**
	 * @return list<mixed>
	 * @throws MenuOrderException
	 */
	private static function list(mixed $value, string $name): array
	{
		if (!is_array($value) || !array_is_list($value)) {
			throw new MenuOrderException("'$name' is not a list.");
		}

		return $value;
	}


	/** @throws MenuOrderException */
	private static function key(mixed $value): string
	{
		if (!is_string($value) || !Strings::match($value, '#^' . self::KeyPattern . '$#D')) {
			throw new MenuOrderException('Invalid key ' . (is_string($value) ? "'$value'" : 'type') . '.');
		}

		return $value;
	}


	/**
	 * @param array<string, true> $seen
	 * @throws MenuOrderException
	 */
	private static function unique(string $key, array &$seen): string
	{
		if (isset($seen[$key])) {
			throw new MenuOrderException("Item '$key' is twice in the order.");
		}

		$seen[$key] = true;
		return $key;
	}
}
