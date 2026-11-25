<?php declare(strict_types=1);

namespace Drago\UI\Backend;

use Drago\UI\Backend\Breadcrumb\BreadcrumbControl;
use Drago\UI\Backend\Breadcrumb\BreadcrumbControlFactory;
use Drago\UI\Backend\Menu\Sidebar\SidebarControl;
use Drago\UI\Backend\Menu\Sidebar\SidebarControlFactory;
use Drago\UI\Backend\Notification\NotificationControl;
use Drago\UI\Backend\Notification\NotificationControlFactory;
use Drago\UI\Backend\Search\SearchControl;
use Drago\UI\Backend\Search\SearchControlFactory;
use Nette\Application\UI\Presenter;


/**
 * Components of the backend layout: sidebar, breadcrumb, search and notifications.
 * The layout needs the snippet `message` for the toasts.
 *
 * @phpstan-require-extends Presenter
 */
trait BackendLayout
{
	private SidebarControlFactory $sidebarFactory;
	private BreadcrumbControlFactory $breadcrumbFactory;
	private SearchControlFactory $searchFactory;
	private NotificationControlFactory $notificationFactory;


	public function injectBackendLayout(
		SidebarControlFactory $sidebarFactory,
		BreadcrumbControlFactory $breadcrumbFactory,
		SearchControlFactory $searchFactory,
		NotificationControlFactory $notificationFactory,
	): void
	{
		$this->sidebarFactory = $sidebarFactory;
		$this->breadcrumbFactory = $breadcrumbFactory;
		$this->searchFactory = $searchFactory;
		$this->notificationFactory = $notificationFactory;

		$this->onRender[] = function (): void {
			// any AJAX request may change the counts; only the badges are redrawn, the links keep their scripts
			if ($this->isAjax()) {
				$this['notifications']->redrawControl();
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


	protected function createComponentNotifications(): NotificationControl
	{
		return $this->notificationFactory->create();
	}
}
