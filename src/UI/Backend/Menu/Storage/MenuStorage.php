<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Storage;


/**
 * Storage of the menu order saved by the administrator.
 */
interface MenuStorage
{
	/** Returns the saved order, or null if none was saved. */
	function load(): ?MenuOrder;

	function save(MenuOrder $order): void;
}
