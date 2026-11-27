<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Storage;


final readonly class MenuOrderEntry
{
	public function __construct(
		public string $id,
		/** @var list<string> keys of the links of a group */
		public array $children = [],
	) {
	}
}
