<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;


final readonly class MenuNode
{
	/**
	 * @param list<MenuNode> $children
	 * @param ?int $badge count next to the label, a group sums its links
	 */
	public function __construct(
		public MenuItem $item,
		public array $children = [],
		public ?int $badge = null,
	) {
	}
}
