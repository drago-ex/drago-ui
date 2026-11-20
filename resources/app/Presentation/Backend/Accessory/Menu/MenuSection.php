<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;


/** A section at its place in the built menu with its items. */
final readonly class MenuSection
{
	/**
	 * @param string $label translation key or text of backend.menu.sections, the key for a section nobody lists
	 * @param list<MenuNode> $nodes
	 */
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
