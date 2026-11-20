<?php declare(strict_types=1);

namespace App\Presentation\Backend\Menu;

use App\Presentation\Backend\BackendPresenter;
use App\Presentation\Backend\Menu\Editor\MenuEditorControl;
use App\Presentation\Backend\Menu\Editor\MenuEditorControlFactory;
use Nette\DI\Attributes\Inject;


/**
 * The administrator puts the menu in order. After saving, the sidebar of this page is drawn again, so the new order
 * shows at once.
 * @property-read MenuTemplate $template
 */
final class MenuPresenter extends BackendPresenter
{
	#[Inject]
	public MenuEditorControlFactory $menuEditorFactory;


	protected function createComponentMenuEditor(): MenuEditorControl
	{
		$editor = $this->menuEditorFactory->create();
		$editor->onChange[] = function (string $message): void {
			$this->flashMessage($message, 'success');
			$this->redrawControl('message');
			$this['sidebar']->redrawControl('menu');
		};

		return $editor;
	}
}
