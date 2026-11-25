<?php declare(strict_types=1);

namespace App\Presentation\Backend\Menu;

use App\Presentation\Backend\BackendPresenter;
use Drago\UI\Backend\Menu\Editor\MenuEditorControl;
use Drago\UI\Backend\Menu\Editor\MenuEditorControlFactory;
use Nette\DI\Attributes\Inject;


/** @property-read MenuTemplate $template */
final class MenuPresenter extends BackendPresenter
{
	#[Inject]
	public MenuEditorControlFactory $menuEditorFactory;


	protected function createComponentMenuEditor(): MenuEditorControl
	{
		$editor = $this->menuEditorFactory->create();
		$editor->onChange[] = function (string $message): void {
			$this->flashMessage($message, 'success');
			$this['sidebar']->redrawControl('menu');
		};

		return $editor;
	}
}
