<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;

use App\Presentation\Backend\Accessory\Access\Destination;


/** One found thing: its title and a line under it (data, not translated) and the page that opens it. */
final readonly class SearchResult
{
	public Destination $destination;


	/**
	 * @param string $link presenter destination (`Backend:Blog:edit`)
	 * @param array<string, mixed> $args of the link (`['id' => 5]`)
	 * @param string|null $icon Bootstrap Icons class without `bi` (`bi-journal-text`)
	 * @param string|null $theme color of the icon: primary, success, warning, danger, info
	 */
	public function __construct(
		public string $title,
		string $link,
		public array $args = [],
		public ?string $detail = null,
		public ?string $icon = null,
		public ?string $theme = null,
	) {
		$this->destination = new Destination($link);
	}
}
