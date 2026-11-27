<?php declare(strict_types=1);

namespace Drago\UI\Backend\Breadcrumb;


final readonly class Crumb
{
	public function __construct(
		public string $label,
		/** @var string|null presenter destination */
		public ?string $link = null,
		/** @var array<string, mixed> */
		public array $args = [],
		public bool $translate = true,
	) {
	}
}
