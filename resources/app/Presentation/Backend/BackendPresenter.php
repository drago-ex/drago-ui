<?php declare(strict_types=1);

namespace App\Presentation\Backend;

use App\Presentation\Backend\Accessory\Breadcrumb\BreadcrumbControl;
use App\Presentation\Backend\Accessory\Breadcrumb\BreadcrumbControlFactory;
use App\Presentation\Backend\Accessory\Notification\Notifications;
use App\Presentation\Backend\Accessory\Search\SearchControl;
use App\Presentation\Backend\Accessory\Search\SearchControlFactory;
use App\Presentation\Backend\Accessory\Sidebar\SidebarControl;
use App\Presentation\Backend\Accessory\Sidebar\SidebarControlFactory;
use App\Presentation\Backend\Accessory\Toast\ToastControl;
use App\Presentation\Backend\Accessory\Toast\ToastControlFactory;
use App\Presentation\BasePresenter;
use Nette\DI\Attributes\Inject;


/**
 * The base of the presenters of the administration: the sidebar, the breadcrumb, the search, the notifications and the
 * toasts of the layout. A page deeper than its menu item adds its steps, e.g. $this['breadcrumb']->add('Edit'); a flash message
 * of the presenter or of a component is a toast, also after an AJAX request, without redrawControl().
 * @property-read BackendTemplate $template
 */
class BackendPresenter extends BasePresenter
{
	#[Inject]
	public Notifications $notifications;

	#[Inject]
	public SidebarControlFactory $sidebarFactory;

	#[Inject]
	public BreadcrumbControlFactory $breadcrumbFactory;

	#[Inject]
	public ToastControlFactory $toastFactory;

	#[Inject]
	public SearchControlFactory $searchFactory;


	protected function beforeRender(): void
	{
		parent::beforeRender();

		// what waits for the user, for the bell in the navbar
		$this->template->notifications = $this->notifications->getNotifications();

		// the numbers may change by any AJAX request (e.g. approving a comment), so the notifications and the numbers
		// of the menu are sent again; the links of the menu stay, their scripts are bound to them
		if ($this->isAjax()) {
			$this->redrawControl('notifications');
			$this['sidebar']->redrawControl('badges');

			// the toasts of the messages of this request, appended to the ones still shown
			if ($this['toasts']->getToasts() !== []) {
				$this['toasts']->redrawControl('toasts');
			}
		}
	}


	protected function createComponentSidebar(): SidebarControl
	{
		return $this->sidebarFactory->create();
	}


	protected function createComponentBreadcrumb(): BreadcrumbControl
	{
		return $this->breadcrumbFactory->create();
	}


	protected function createComponentToasts(): ToastControl
	{
		return $this->toastFactory->create();
	}


	protected function createComponentSearch(): SearchControl
	{
		return $this->searchFactory->create();
	}
}
