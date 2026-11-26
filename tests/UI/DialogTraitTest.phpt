<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Dialog
 */

use Drago\UI\Dialog;
use Nette\Application\UI\Control;
use Nette\Application\UI\Presenter;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


class DialogControl extends Control
{
	use Dialog;
}


function createControl(): DialogControl
{
	$presenter = new class extends Presenter {
	};
	$presenter['articles'] = $control = new DialogControl;
	return $control;
}


test('The id of the element is the unique id of the control and the name', function () {
	$control = createControl();
	Assert::same('articles-modal', $control->getDialogId(DialogControl::Modal));
	Assert::same('articles-comments', $control->getDialogId('comments'));
});


test('A modal is opened by its id in the payload and its snippet is redrawn', function () {
	$control = createControl();
	$control->openModal('modal');
	Assert::same('articles-modal', $control->getPresenter()->payload->modal);
	Assert::true($control->isControlInvalid('modal'));
});


test('An offcanvas of another name is opened without a redraw', function () {
	$control = createControl();
	$control->openOffcanvas(name: 'comments');
	Assert::same('articles-comments', $control->getPresenter()->payload->offcanvas);
	Assert::false($control->isControlInvalid());
});


test('Closing hides every dialog', function () {
	$control = createControl();
	$control->closeDialogs();
	Assert::true($control->getPresenter()->payload->close);
});
