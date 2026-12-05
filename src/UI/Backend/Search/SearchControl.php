<?php declare(strict_types=1);

namespace Drago\UI\Backend\Search;

use Drago\Application\UI\ExtraControl;
use Drago\Permission\View;
use Nette\Application\Attributes\Requires;


/**
 * Search dialog; the results of the signal `search` are sent as the snippet `results`.
 *
 * @property-read SearchControlTemplate $template
 */
class SearchControl extends ExtraControl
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


	/** Renders the button opening the dialog: {control search:button}. */
	public function renderButton(): void
	{
		$this->template->id = self::Id;
		$this->template->render(__DIR__ . '/search-button.latte');
	}


	/** Needs only the page: Search shows only the results the user may open. */
	#[View]
	#[Requires(ajax: true)]
	public function handleSearch(string $q = ''): void
	{
		$this->query = Search::normalizeQuery($q);
		$this->groups = $this->search->search($this->query, $this->translate(...));
		$this->redrawControl('results');
	}
}
