<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;


/** An item at its place in the built menu. */
final readonly class MenuNode
{
	/**
	 * @param list<MenuNode> $children links of a group
	 * @param int|null $badge count next to the label (a group sums its links), null without one
	 */
	public function __construct(
		public MenuItem $item,
		public array $children = [],
		public ?int $badge = null,
	) {
	}
}
