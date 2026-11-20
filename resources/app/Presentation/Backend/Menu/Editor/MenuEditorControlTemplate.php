<?php declare(strict_types=1);

namespace App\Presentation\Backend\Menu\Editor;

use App\Presentation\Backend\Accessory\Menu\MenuSection;
use Nette\Bridges\ApplicationLatte\Template;


class MenuEditorControlTemplate extends Template
{
	/** @var list<MenuSection> */
	public array $sections;
}
