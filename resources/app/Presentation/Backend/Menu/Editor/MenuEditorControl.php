<?php declare(strict_types=1);

namespace App\Presentation\Backend\Menu\Editor;

use App\Presentation\Backend\Accessory\Menu\Menu;
use App\Presentation\Backend\Accessory\Menu\MenuControl;
use App\Presentation\Backend\Accessory\Menu\Storage\MenuLayout;
use App\Presentation\Backend\Accessory\Menu\Storage\MenuLayoutException;
use Nette\Application\Attributes\Requires;
use Nette\Application\BadRequestException;
use Nette\Http\IResponse;
use function is_string;


/**
 * The page of the administrator who puts the menu in order, as "Menu of the administration" of compostrap: every
 * section and item at its place, moved by SortableList (also into and out of a group). Nothing is sent until Save,
 * which posts the whole order (assets/core/menu-editor.js).
 *
 * After it the editor is redrawn and onChange is called, e.g. for a flash message and the sidebar of the page.
 * @property-read MenuEditorControlTemplate $template
 */
class MenuEditorControl extends MenuControl
{
	/** @var array<callable(string $message): void> */
	public array $onChange = [];


	public function __construct(
		private readonly Menu $menu,
	) {
	}


	public function render(): void
	{
		$this->template->sections = $this->menu->getTree();
		$this->template->render(__DIR__ . '/menu-editor.latte');
	}


	/**
	 * The order as JSON in the POST field `layout`.
	 * @throws BadRequestException
	 */
	#[Requires(methods: 'POST', sameOrigin: true)]
	public function handleSave(): void
	{
		$json = $this->getPresenter()->getHttpRequest()->getPost('layout');
		if (!is_string($json)) {
			$this->error('The order is missing.', IResponse::S400_BadRequest);
		}

		try {
			$layout = MenuLayout::fromJson($json);
		} catch (MenuLayoutException $e) {
			$this->error($e->getMessage(), IResponse::S400_BadRequest);
		}

		$this->menu->save($layout);
		$this->onChange('The order of the menu was saved.');
		if (!$this->getPresenter()->isAjax()) {
			$this->redirect('this');
		}

		$this->redrawControl();
	}
}
