<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\BackendPresenter;
use Nette\Application\UI\Form;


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


	/** A slow request, so the spinner is seen. */
	public function handleLoad(): void
	{
		sleep(2);
		$this->flashMessage('The data were loaded.', 'success');
		$this->redirectUnlessAjax();
	}


	public function handleDelete(): void
	{
		$this->flashMessage('The item was deleted.', 'success');
		$this->redirectUnlessAjax();
	}


	/** A slow form, so the disabled button is seen. */
	protected function createComponentSaveForm(): Form
	{
		$form = new Form;
		$form->addSubmit('send', 'Save for two seconds');
		$form->onSuccess[] = function (): void {
			sleep(2);
			$this->flashMessage(self::Messages['success'], 'success');
			$this->redirectUnlessAjax();
		};
		return $form;
	}


	private function redirectUnlessAjax(): void
	{
		if (!$this->isAjax()) {
			$this->redirect('this');
		}
	}
}
