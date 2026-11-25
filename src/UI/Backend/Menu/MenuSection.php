<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;


final readonly class MenuSection
{
	/** @param list<MenuNode> $nodes */
	public function __construct(
		public string $key,
		public string $label,
		public array $nodes,
	) {
	}


	/** @param list<MenuNode> $nodes */
	public function withNodes(array $nodes): self
	{
		return new self($this->key, $this->label, $nodes);
	}
}
