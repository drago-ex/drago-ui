<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu\Storage;


/**
 * Where the administrator's order of the menu is kept. FileMenuStorage is the default (8.conf.neon); a project that
 * wants it in the database registers its own implementation instead.
 */
interface MenuStorage
{
	/** The saved order, null when the administrator has not saved any (the menu is in the default order). */
	public function load(): ?MenuLayout;


	public function save(MenuLayout $layout): void;
}
