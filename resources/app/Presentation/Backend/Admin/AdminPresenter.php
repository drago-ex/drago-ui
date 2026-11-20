<?php declare(strict_types=1);

namespace App\Presentation\Backend\Admin;

use App\Presentation\Backend\Accessory\Dashboard\Dashboard;
use App\Presentation\Backend\BackendPresenter;
use Nette\DI\Attributes\Inject;


/**
 * The dashboard: a welcome with the tiles of the packages, their charts under it.
 * @property-read AdminTemplate $template
 */
final class AdminPresenter extends BackendPresenter
{
	#[Inject]
	public Dashboard $dashboard;


	public function renderDefault(): void
	{
		$this->template->tiles = $this->dashboard->getTiles();
		$this->template->charts = $this->dashboard->getCharts();
	}
}
