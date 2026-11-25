<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;

use Drago\UI\Backend\Access\Destination;
use Drago\UI\Backend\Menu\Storage\MenuOrder;


/**
 * Item of the menu; an item with children is a group without its own page.
 */
final readonly class MenuItem
{
	public ?Destination $destination;


	/**
	 * @param string $key unique, matches MenuOrder::KeyPattern
	 * @param ?string $link presenter destination, null for a group
	 * @param ?string $icon Bootstrap Icons class (bi-journal-text)
	 * @param ?list<string> $allow [resource, privilege, ...] instead of the link
	 * @param list<MenuItem> $children
	 */
	public function __construct(
		public string $key,
		public string $label,
		?string $link = null,
		public ?string $icon = null,
		public string $section = 'content',
		public int $order = 100,
		public ?array $allow = null,
		public array $children = [],
	) {
		$this->destination = $link !== null ? new Destination($link) : null;
	}


	public function isGroup(): bool
	{
		return $this->destination === null;
	}
}
