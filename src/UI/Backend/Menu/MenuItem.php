<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;

use Drago\UI\Backend\Access\Destination;


/**
 * Item of the menu; an item with children is a group without its own page.
 */
final readonly class MenuItem
{
	public ?Destination $destination;

	/** @var list<Destination> */
	public array $pages;


	/**
	 * @param ?string $link presenter destination, null for a group
	 * @param list<string> $pages presenter destinations of the pages below the item (Backend:Blog:edit), current
	 *   with it; for a page of a presenter more items lead to, which none of them would take otherwise
	 */
	public function __construct(
		/** @var string unique, matches MenuOrder::KeyPattern */
		public string $key,
		public string $label,
		?string $link = null,
		/** @var ?string Bootstrap Icons class (bi-journal-text) */
		public ?string $icon = null,
		public string $section = 'content',
		public int $order = 100,
		/** @var ?list<string> [resource, privilege, ...] instead of the link */
		public ?array $allow = null,
		/** @var list<MenuItem> */
		public array $children = [],
		array $pages = [],
	) {
		$this->destination = $link !== null ? new Destination($link) : null;
		$this->pages = array_map(fn(string $page): Destination => new Destination($page), $pages);
	}


	public function isGroup(): bool
	{
		return $this->destination === null;
	}
}
