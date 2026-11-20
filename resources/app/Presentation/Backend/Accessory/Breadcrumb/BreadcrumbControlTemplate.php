<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Breadcrumb;

use Nette\Bridges\ApplicationLatte\Template;


class BreadcrumbControlTemplate extends Template
{
	/** @var list<Crumb> */
	public array $crumbs;
}
