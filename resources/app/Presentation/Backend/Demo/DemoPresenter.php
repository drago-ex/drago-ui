<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\BackendPresenter;


/** @property-read DemoTemplate $template */
final class DemoPresenter extends BackendPresenter
{
	private const array Messages = [
		'success' => 'The changes were saved.',
		'info' => 'A new version is available.',
		'warning' => 'Your session expires in five minutes.',
		'danger' => 'The changes could not be saved.',
	];


	public function handleToast(string $type = 'success'): void
	{
		$type = isset(self::Messages[$type]) ? $type : 'info';
		$this->flashMessage(self::Messages[$type], $type);
		$this->redirectUnlessAjax();
	}


	public function handleDelete(): void
	{
		$this->flashMessage('The item was deleted.', 'success');
		$this->redirectUnlessAjax();
	}


	private function redirectUnlessAjax(): void
	{
		if (!$this->isAjax()) {
			$this->redirect('this');
		}
	}
}
