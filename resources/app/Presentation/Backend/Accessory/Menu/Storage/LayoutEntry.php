<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu\Storage;


/** An item in the administrator's order and, for a group, the keys of its links in their order. */
final readonly class LayoutEntry
{
	/** @param list<string> $children */
	public function __construct(
		public string $id,
		public array $children = [],
	) {
	}
}
