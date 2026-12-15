<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Search\Search
 */

use Drago\Permission\PrivilegeResolver;
use Drago\Permission\View;
use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Search\Search;
use Drago\UI\Backend\Search\SearchControl;
use Drago\UI\Backend\Search\SearchGroup;
use Drago\UI\Backend\Search\SearchProvider;
use Drago\UI\Backend\Search\SearchResult;
use Nette\InvalidStateException;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


test('The query is trimmed, cut and empty when too short', function () {
	Assert::same('', Search::normalizeQuery('  a '));
	Assert::same('ab', Search::normalizeQuery(' ab '));
	Assert::same(Search::MaxLength, mb_strlen(Search::normalizeQuery(str_repeat('č', 200))));
});


test('Every word must match, ignoring case and diacritics', function () {
	Assert::true(Search::matches('cest', 'Čeština'));
	Assert::true(Search::matches('BLOG kat', 'Blog', 'Kategorie'));
	Assert::false(Search::matches('blog news', 'Blog', 'Kategorie'));
	Assert::true(Search::matches('', 'anything'));
});


/**
 * @return list<SearchGroup>
 * @throws InvalidStateException
 */
function search(string $query, string ...$resources): array
{
	$user = createUser(...$resources);
	$items = [
		new MenuItem('blog', 'Blog', icon: 'bi-journal', children: [
			new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories'),
		]),
		new MenuItem('comments', 'Comments', 'Backend:Comment:default'),
	];

	$provider = new class implements SearchProvider {
		public function getTitle(): string
		{
			return 'Articles';
		}


		public function search(string $query, int $limit): array
		{
			return [
				new SearchResult('Categories of the blog', 'Backend:Blog:edit', ['id' => 1]),
				new SearchResult('Secret categories', 'Backend:Secret:edit'),
			];
		}
	};

	$search = new Search([$provider], createMenu($items, $user), new Access($user));
	return $search->search($query, fn(string $text): string => strtolower($text));
}


test('The pages of the menu and the results of the providers the user may open', function () {
	$groups = search('categ', 'Backend:Blog', 'Backend:Comment');

	Assert::same(['Pages', 'Articles'], array_map(fn(SearchGroup $group) => $group->title, $groups));
	Assert::same('categories', $groups[0]->results[0]->title);
	Assert::same('blog', $groups[0]->results[0]->detail);
	Assert::same('bi-journal', $groups[0]->results[0]->icon);
	Assert::same(':Backend:Blog:categories', $groups[0]->results[0]->destination->link);
	Assert::count(1, $groups[1]->results);
	Assert::same(['id' => 1], $groups[1]->results[0]->args);
});


test('Nothing is searched for a too short query or without access', function () {
	Assert::same([], search('c', 'Backend:Blog'));
	Assert::same([], search('categ'));
});


test('Searching needs only the page, the results are filtered by access', function () {
	$rule = PrivilegeResolver::methodRule(new ReflectionMethod(SearchControl::class, 'handleSearch'));
	Assert::type(View::class, $rule);
});


test('A page of a group with one link the user may open is found by its own label', function () {
	$groups = search('categ', 'Backend:Blog');

	Assert::same('categories', $groups[0]->results[0]->title);
	Assert::same('blog', $groups[0]->results[0]->detail);
});
