<?php declare(strict_types=1);

namespace App\Presentation\Backend\Admin;

use App\Presentation\Backend\BackendTemplate;
use Drago\UI\Backend\Dashboard\Chart;
use Drago\UI\Backend\Dashboard\Ranking;
use Drago\UI\Backend\Dashboard\StatTile;


class AdminTemplate extends BackendTemplate
{
	/** @var list<StatTile> */
	public array $tiles = [];

	/** @var list<Chart|Ranking> */
	public array $boxes = [];
}
