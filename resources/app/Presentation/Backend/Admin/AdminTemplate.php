<?php declare(strict_types=1);

namespace App\Presentation\Backend\Admin;

use App\Presentation\Backend\Accessory\Dashboard\Chart;
use App\Presentation\Backend\Accessory\Dashboard\Tile;
use App\Presentation\Backend\BackendTemplate;


class AdminTemplate extends BackendTemplate
{
	/** @var list<Tile> */
	public array $tiles = [];

	/** @var list<Chart> */
	public array $charts = [];
}
