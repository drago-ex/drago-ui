<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Storage;


final readonly class MenuOrderEntry
{
	/** @param list<string> $children keys of the links of a group */
	public function __construct(
		public string $id,
		public array $children = [],
	) {
	}
}
