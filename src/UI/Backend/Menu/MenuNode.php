<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;


final readonly class MenuNode
{
	public function __construct(
		public MenuItem $item,
		/** @var list<MenuNode> */
		public array $children = [],
		/** @var ?int count next to the label, a group sums its links */
		public ?int $badge = null,
	) {
	}
}
