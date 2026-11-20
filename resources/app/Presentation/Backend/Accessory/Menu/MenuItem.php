<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;

use App\Presentation\Backend\Accessory\Access\Destination;
use App\Presentation\Backend\Accessory\Menu\Storage\MenuLayout;


/**
 * One link of the sidebar, given by a MenuProvider of a package. The link is a presenter destination
 * (`Backend:Blog:default`); its presenter is the ACL resource and its action the privilege, so the item is shown
 * only to the users who may open the page. An item with children is a group: it has no page of its own and is shown
 * when at least one child is. Its number comes from the notifications that name its key.
 */
final readonly class MenuItem
{
	public ?Destination $destination;


	/**
	 * @param string $key unique key, the order of the administrator keeps it (MenuLayout::KeyPattern)
	 * @param string $label translation key or text
	 * @param string|null $link presenter destination, null for a group
	 * @param string|null $icon Bootstrap Icons class without `bi` (`bi-journal-text`)
	 * @param string $section key of the section (see `backend.menu.sections` in 8.conf.neon)
	 * @param int $order lower first, within the section or the group
	 * @param list<string>|null $allow [resource, privilege, ...] instead of the ones of the link (any privilege)
	 * @param list<MenuItem> $children links of a group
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
