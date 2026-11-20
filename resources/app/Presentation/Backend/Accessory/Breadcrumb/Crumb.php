<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Breadcrumb;


/** One step of the breadcrumb: a label and, unless it is the current page or a group, a link. */
final readonly class Crumb
{
	/**
	 * @param string $label translation key or text; data (the title of an article) with $translate false
	 * @param string|null $link presenter destination
	 * @param array<string, mixed> $args of the link
	 */
	public function __construct(
		public string $label,
		public ?string $link = null,
		public array $args = [],
		public bool $translate = true,
	) {
	}
}
