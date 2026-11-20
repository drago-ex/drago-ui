<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;

use Nette\Bridges\ApplicationLatte\Template;


class SearchControlTemplate extends Template
{
	public SearchControl $control;
	public string $id;
	public string $query;

	/** @var list<SearchGroup> */
	public array $groups;

	public int $maxLength;
}
