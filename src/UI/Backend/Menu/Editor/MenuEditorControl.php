<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Editor;

use Drago\Application\UI\ExtraControl;
use Drago\Permission\Edit;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Menu\Storage\MenuOrderException;
use Nette\Application\Attributes\Requires;
use Nette\Application\BadRequestException;
use Nette\Http\IResponse;
use function is_string;


/**
 * Editor of the menu order. The whole order is posted on save.
 *
 * @property-read MenuEditorControlTemplate $template
 */
class MenuEditorControl extends ExtraControl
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
	 * Saves the order sent as JSON in the POST field `order`.
	 * @throws BadRequestException
	 */
	#[Edit]
	#[Requires(methods: 'POST', sameOrigin: true)]
	public function handleSave(): void
	{
		$json = $this->getPresenter()->getHttpRequest()->getPost('order');
		if (!is_string($json)) {
			$this->error('The order is missing.', IResponse::S400_BadRequest);
		}

		try {
			$order = MenuOrder::fromJson($json);
		} catch (MenuOrderException $e) {
			$this->error($e->getMessage(), IResponse::S400_BadRequest);
		}

		$this->menu->save($order);
		$this->onChange('The order of the menu was saved.');
		if (!$this->getPresenter()->isAjax()) {
			$this->redirect('this');
		}

		$this->redrawControl();
	}
}
