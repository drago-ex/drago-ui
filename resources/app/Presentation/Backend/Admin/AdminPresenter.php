<?php declare(strict_types=1);

namespace App\Presentation\Backend\Admin;

use App\Presentation\Backend\BackendPresenter;
use Drago\UI\Backend\Dashboard\DashboardWidgets;
use Nette\DI\Attributes\Inject;


/** @property-read AdminTemplate $template */
final class AdminPresenter extends BackendPresenter
{
	#[Inject]
	public DashboardWidgets $dashboardWidgets;


	public function renderDefault(): void
	{
		$this->template->tiles = $this->dashboardWidgets->getTiles();
		$this->template->charts = $this->dashboardWidgets->getCharts();
	}
}
