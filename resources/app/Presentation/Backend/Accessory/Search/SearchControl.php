<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Search;

use App\Presentation\Backend\Accessory\BaseControl;
use Nette\Application\Attributes\Requires;


/**
 * The search dialog of compostrap (module dialogs, .modal-search) with the id `search`: the button of the navbar and
 * Ctrl+K open it (assets/core/search.js), every typed text asks the signal `search` and the results come back as the
 * snippet `results`. It stands at the end of the body of the layout, out of the sticky navbar, whose stacking would put
 * the dialog under its backdrop.
 * @property-read SearchControlTemplate $template
 */
class SearchControl extends BaseControl
{
	public const string Id = 'search';

	private string $query = '';

	/** @var list<SearchGroup> */
	private array $groups = [];


	public function __construct(
		private readonly Search $search,
	) {
	}


	public function render(): void
	{
		$this->template->id = self::Id;
		$this->template->query = $this->query;
		$this->template->groups = $this->groups;
		$this->template->maxLength = Search::MaxLength;
		$this->template->render(__DIR__ . '/search.latte');
	}


	#[Requires(ajax: true)]
	public function handleSearch(string $q = ''): void
	{
		$this->query = Search::normalizeQuery($q);
		$this->groups = $this->search->search($this->query, $this->translate(...));
		$this->redrawControl('results');
	}
}
