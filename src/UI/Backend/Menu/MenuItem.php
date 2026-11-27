<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;

use Drago\UI\Backend\Access\Destination;


/**
 * Item of the menu; an item with children is a group without its own page.
 */
final readonly class MenuItem
{
	public ?Destination $destination;


	/**
	 * @param ?string $link presenter destination, null for a group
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
	) {
		$this->destination = $link !== null ? new Destination($link) : null;
	}


	public function isGroup(): bool
	{
		return $this->destination === null;
	}
}
