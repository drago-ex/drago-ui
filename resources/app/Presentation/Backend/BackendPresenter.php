<?php declare(strict_types=1);

namespace App\Presentation\Backend;

use App\Presentation\BasePresenter;
use Drago\UI\Backend\BackendLayout;


/**
 * Base presenter of the administration.
 *
 * @property-read BackendTemplate $template
 */
class BackendPresenter extends BasePresenter
{
	use BackendLayout;
}
