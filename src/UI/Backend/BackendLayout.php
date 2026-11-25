<?php declare(strict_types=1);

namespace Drago\UI\Backend;

use Drago\UI\Backend\Breadcrumb\BreadcrumbControl;
use Drago\UI\Backend\Breadcrumb\BreadcrumbControlFactory;
use Drago\UI\Backend\Menu\Sidebar\SidebarControl;
use Drago\UI\Backend\Menu\Sidebar\SidebarControlFactory;
use Drago\UI\Backend\Notification\Notifications;
use Drago\UI\Backend\Search\SearchControl;
use Drago\UI\Backend\Search\SearchControlFactory;
use Nette\Application\UI\Presenter;


/**
 * Components of the backend layout: sidebar, breadcrumb, search and notifications.
 * The template needs the property `array $notifications`, the layout the snippets `notifications` and `message`.
 *
 * @phpstan-require-extends Presenter
 */
trait BackendLayout
{
	private SidebarControlFactory $sidebarFactory;
	private BreadcrumbControlFactory $breadcrumbFactory;
	private SearchControlFactory $searchFactory;


	public function injectBackendLayout(
		Notifications $notifications,
		SidebarControlFactory $sidebarFactory,
		BreadcrumbControlFactory $breadcrumbFactory,
		SearchControlFactory $searchFactory,
	): void
	{
		$this->sidebarFactory = $sidebarFactory;
		$this->breadcrumbFactory = $breadcrumbFactory;
		$this->searchFactory = $searchFactory;

		$this->onRender[] = function () use ($notifications): void {
			$this->template->notifications = $notifications->getNotifications();

			// any AJAX request may change the counts; only the badges are redrawn, the links keep their scripts
			if ($this->isAjax()) {
				$this->redrawControl('notifications');
				$this['sidebar']->redrawControl('badges');

				// the flash messages of this request, appended as toasts
				if ($this->hasFlashSession() && $this->getFlashSession()->get('flash')) {
					$this->redrawControl('message');
				}
			}
		};
	}


	protected function createComponentSidebar(): SidebarControl
	{
		return $this->sidebarFactory->create();
	}


	protected function createComponentBreadcrumb(): BreadcrumbControl
	{
		return $this->breadcrumbFactory->create();
	}


	protected function createComponentSearch(): SearchControl
	{
		return $this->searchFactory->create();
	}
}
