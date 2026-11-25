<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu;


/**
 * Adds items to the menu; implementations in the app are registered automatically.
 */
interface MenuProvider
{
	/** @return list<MenuItem> */
	public function getItems(): array;
}
