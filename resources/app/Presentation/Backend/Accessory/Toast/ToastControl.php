<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Toast;

use App\Presentation\Backend\Accessory\BaseControl;
use function is_array, is_string;


/**
 * The toasts of the flash messages of the presenter and of all its components, at the end of the body of the layout.
 * The snippet `toasts` is appended by Naja, so the toasts still shown stay; BackendPresenter sends it after an AJAX
 * request with a message, so no redrawControl() is needed for messages. ToastHandler of drago-ex/application shows the
 * new toasts and removes the hidden ones.
 * @property-read ToastControlTemplate $template
 */
class ToastControl extends BaseControl
{
	public function render(): void
	{
		$this->template->toasts = $this->getToasts();
		$this->template->render(__DIR__ . '/toasts.latte');
	}


	/** @return list<Toast> */
	public function getToasts(): array
	{
		$presenter = $this->getPresenter();
		if (!$presenter->hasFlashSession()) {
			return [];
		}

		// every component keeps its messages under its own key (menuEditor-flash), the presenter under "flash"
		$toasts = [];
		foreach ($presenter->getFlashSession() as $key => $flashes) {
			if (!is_string($key) || ($key !== 'flash' && !str_ends_with($key, '-flash')) || !is_array($flashes)) {
				continue;
			}

			foreach ($flashes as $flash) {
				$toast = Toast::fromFlash($flash);
				if ($toast !== null) {
					$toasts[] = $toast;
				}
			}
		}

		return $toasts;
	}
}
