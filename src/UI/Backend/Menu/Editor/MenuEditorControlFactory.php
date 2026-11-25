<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Editor;


interface MenuEditorControlFactory
{
	public function create(): MenuEditorControl;
}
