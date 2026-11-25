<?php declare(strict_types=1);

namespace Drago\UI\Backend\Breadcrumb;


final readonly class Crumb
{
	/**
	 * @param string|null $link presenter destination
	 * @param array<string, mixed> $args
	 */
	public function __construct(
		public string $label,
		public ?string $link = null,
		public array $args = [],
		public bool $translate = true,
	) {
	}
}
