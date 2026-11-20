<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Toast;

use Nette\Bridges\ApplicationLatte\Template;


class ToastControlTemplate extends Template
{
	/** @var list<Toast> */
	public array $toasts;
}
