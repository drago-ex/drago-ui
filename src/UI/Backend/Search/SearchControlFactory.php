<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;


interface SearchControlFactory
{
	public function create(): SearchControl;
}
