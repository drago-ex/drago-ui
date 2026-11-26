<?php declare(strict_types=1);

namespace Drago\UI;

use Nette\Application\UI\Control;


/**
 * Opens and closes the modal and the offcanvas of a control after its AJAX signal; the Naja extensions
 * modal.js and offcanvas.js read the payload.
 *
 * @phpstan-require-extends Control
 */
trait Dialog
{
	public const string Modal = 'modal',
		Offcanvas = 'offcanvas';


	/** Returns the id of the element, unique in the page also for a control used twice. */
	public function getDialogId(string $name): string
	{
		return $this->getUniqueId() . '-' . $name;
	}


	public function openModal(?string $snippet = null, string $name = self::Modal): void
	{
		$this->openDialog(self::Modal, $name, $snippet);
	}


	public function openOffcanvas(?string $snippet = null, string $name = self::Offcanvas): void
	{
		$this->openDialog(self::Offcanvas, $name, $snippet);
	}


	/** Hides every open modal and offcanvas of the page. */
	public function closeDialogs(): void
	{
		$this->getPresenter()->payload->close = true;
	}


	private function openDialog(string $type, string $name, ?string $snippet): void
	{
		$this->getPresenter()->payload->{$type} = $this->getDialogId($name);
		if ($snippet !== null) {
			$this->redrawControl($snippet);
		}
	}
}
