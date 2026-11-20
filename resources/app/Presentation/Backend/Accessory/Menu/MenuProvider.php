<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu;


/**
 * Implemented by every package that adds links to the sidebar. The class is all it takes: 8.conf.neon searches the
 * app for the implementations and Menu receives them all.
 */
interface MenuProvider
{
	/** @return list<MenuItem> */
	public function getItems(): array;
}
