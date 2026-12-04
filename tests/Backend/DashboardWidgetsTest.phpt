<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Dashboard\DashboardWidgets and the dashboard
 */

use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Dashboard\Chart;
use Drago\UI\Backend\Dashboard\DashboardProvider;
use Drago\UI\Backend\Dashboard\DashboardWidgets;
use Drago\UI\Backend\Dashboard\Ranking;
use Drago\UI\Backend\Dashboard\RankingItem;
use Drago\UI\Backend\Dashboard\Series;
use Drago\UI\Backend\Dashboard\StatTile;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


final readonly class WidgetsProvider implements DashboardProvider
{
	public function __construct(
		/** @var list<StatTile|Chart|Ranking> */
		private array $widgets,
	) {
	}


	public function getWidgets(): array
	{
		return $this->widgets;
	}
}


/** @param list<RankingItem> $items */
function createRanking(int $order = 100, array $items = []): Ranking
{
	return new Ranking('Most read', 'Backend:Blog:default', $items, order: $order);
}


test('Charts and rankings are boxes in one order, without the pages the user may not open', function () {
	$chart = new Chart('Comments', 'Backend:Blog:default', 'bar', ['Mon'], [new Series('Comments', [3])], order: 20);
	$ranking = createRanking(order: 10);
	$hidden = new Ranking('Secret', 'Backend:Secret:default', []);
	$tile = new StatTile('Articles', 'Backend:Blog:default', 5);

	$provider = new WidgetsProvider([$chart, $hidden, $ranking, $tile]);
	$widgets = new DashboardWidgets([$provider], new Access(createUser('Backend:Blog')));

	Assert::same([$tile], $widgets->getTiles());
	Assert::same([$ranking, $chart], $widgets->getBoxes());
});


test('The bars of a ranking are measured against its largest value', function () {
	Assert::same(1, createRanking()->getMax());
	Assert::same(40, createRanking(items: [new RankingItem('A', 40), new RankingItem('B', '12')])->getMax());
});


test('The dashboard draws a ranking with its links and bars, or its empty text', function () {
	$ranking = createRanking(items: [
		new RankingItem('How to write', 40, 'Backend:Blog:edit', ['id' => 5]),
		new RankingItem('Tips', 10),
	]);
	$empty = new Ranking('Drafts', 'Backend:Blog:drafts', [], empty: 'No drafts.');

	$dom = render(
		"{include '../../Backend/Admin/default.latte', tiles: [], boxes: \$boxes}",
		['boxes' => [$ranking, $empty]],
	);

	$links = $dom->find('ol a');
	Assert::same('/:Backend:Blog:edit?id=5', (string) $links[0]['href']);
	Assert::same('/:Backend:Blog:default', (string) $links[1]['href']);
	Assert::same('How to write', (string) $links[0]['title']);
	Assert::same('width: 25%', (string) $dom->find('.progress-bar')[1]['style']);
	Assert::contains('[No drafts.]', (string) $dom->find('.content-box p')[1]);
});
