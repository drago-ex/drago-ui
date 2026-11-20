<?php declare(strict_types=1);

namespace App\Presentation\Backend\Admin;

use App\Presentation\Backend\Accessory\Menu\MenuItem;
use App\Presentation\Backend\Accessory\Menu\MenuProvider;


/** The links of the administration itself: the dashboard and the menu editor; feature packages add theirs. */
final class AdminMenu implements MenuProvider
{
	public function getItems(): array
	{
		return [
			new MenuItem('dashboard', 'Dashboard', 'Backend:Admin:default', 'bi-house-door', section: 'system', order: 0),
			new MenuItem('menu', 'Menu', 'Backend:Menu:default', 'bi-list-nested', section: 'system', order: 900),
		];
	}
}
