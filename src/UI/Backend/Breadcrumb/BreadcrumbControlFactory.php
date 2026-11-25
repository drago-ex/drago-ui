<?php declare(strict_types=1);

namespace Drago\UI\Backend\Breadcrumb;


interface BreadcrumbControlFactory
{
	public function create(): BreadcrumbControl;
}
