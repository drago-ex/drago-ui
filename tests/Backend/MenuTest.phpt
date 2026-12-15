<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Menu\Menu
 */

use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuSection;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Notification\Notification;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


/** @return list<MenuItem> */
function items(): array
{
	return [
		new MenuItem('comments', 'Comments', 'Backend:Comment:default', order: 20),
		new MenuItem('blog', 'Blog', order: 10, children: [
			new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories', order: 20),
			new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default', order: 10),
		]),
		new MenuItem('dashboard', 'Dashboard', 'Backend:Admin:default', section: 'system'),
		new MenuItem('settings', 'Settings', 'Backend:Settings:default', section: 'system', allow: ['Backend:Admin', 'default']),
	];
}


/**
 * @param list<MenuSection> $tree
 * @return array<string, array<string, int|list<string>|null>> section => item => links or badge
 */
function keys(array $tree): array
{
	$keys = [];
	foreach ($tree as $section) {
		foreach ($section->nodes as $node) {
			$keys[$section->key][$node->item->key] = $node->children
				? array_map(fn($child) => $child->item->key, $node->children)
				: $node->badge;
		}
	}

	return $keys;
}


test('The tree has every item sorted by its order', function () {
	$menu = createMenu(items(), createUser());

	Assert::same([
		'content' => ['blog' => ['blog.articles', 'blog.categories'], 'comments' => null],
		'system' => ['dashboard' => null, 'settings' => null],
	], keys($menu->getTree()));
});


test('The sidebar shows only what the user may open', function () {
	$menu = createMenu(items(), createUser('Backend:Blog', 'Backend:Admin'));

	Assert::same([
		'content' => ['blog' => ['blog.articles', 'blog.categories']],
		'system' => ['dashboard' => null, 'settings' => null],
	], keys($menu->getSidebar()));
});


test('A group and a section without a link the user may open are left out', function () {
	$menu = createMenu(items(), createUser('Backend:Comment'));

	Assert::same(['content' => ['comments' => null]], keys($menu->getSidebar()));
});


test('The counts come from the notifications, a group sums its links', function () {
	$notifications = [
		new Notification('Articles to review', 'Backend:Blog:default', 3, item: 'blog.articles'),
		new Notification('Categories to fill', 'Backend:Blog:categories', 2, item: 'blog.categories'),
		new Notification('Comments to approve', 'Backend:Comment:default', 5, item: 'comments'),
		new Notification('Hidden', 'Backend:Secret:default', 9, item: 'comments'),
		new Notification('Nothing', 'Backend:Comment:default', 0, item: 'comments'),
	];
	$menu = createMenu(items(), createUser('Backend:Blog', 'Backend:Comment'), notifications: $notifications);

	$sidebar = $menu->getSidebar();
	Assert::same(5, $sidebar[0]->nodes[0]->badge);
	Assert::same(3, $sidebar[0]->nodes[0]->children[0]->badge);
	Assert::same(5, $sidebar[0]->nodes[1]->badge);
});


test('A later item replaces an earlier one with the same key', function () {
	$items = [...items(), new MenuItem('comments', 'Reviews', 'Backend:Review:default', order: 20)];
	$menu = createMenu($items, createUser());

	Assert::same('Reviews', $menu->getTree()[0]->nodes[1]->item->label);
});


test('A saved order is used at once', function () {
	$menu = createMenu(items(), createUser('Backend:Blog', 'Backend:Comment', 'Backend:Admin'));
	$menu->getSidebar();

	$menu->save(MenuOrder::fromArray(['order' => ['content' => [['id' => 'comments'], ['id' => 'blog']]]]));

	Assert::same(['comments', 'blog'], array_keys(keys($menu->getSidebar())['content']));
	Assert::same(['comments', 'blog'], array_keys(keys($menu->getTree())['content']));
});


/** A presenter on one page; a pattern with * (:Backend:Blog:*) matches every action of the presenter. */
final class MenuTestCurrentPresenter extends Nette\Application\UI\Presenter
{
	public function __construct(
		private readonly string $current,
	) {
		parent::__construct();
	}


	public function isLinkCurrent(?string $destination = null, $args = []): bool
	{
		return $destination !== null && (str_ends_with($destination, ':*')
			? str_starts_with($this->current, substr($destination, 0, -1))
			: $destination === $this->current);
	}
}


test('An item is current on its own action and on its pages when more items lead to its presenter', function () {
	$items = [
		new MenuItem('blog', 'Blog', children: [
			new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default', pages: ['Backend:Blog:edit']),
			new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories'),
		]),
		new MenuItem('comments', 'Comments', 'Backend:Comment:default'),
	];
	$menu = createMenu($items, createUser());
	[$blog, $comments] = $menu->getTree()[0]->nodes;
	[$articles, $categories] = $blog->children;

	$edit = new MenuTestCurrentPresenter(':Backend:Blog:edit');
	Assert::true($menu->isCurrent($edit, $articles));
	Assert::false($menu->isCurrent($edit, $categories));
	Assert::true($menu->isCurrent($edit, $blog));

	// without a page of an item, an action of a shared presenter belongs to none of them
	$other = new MenuTestCurrentPresenter(':Backend:Blog:archive');
	Assert::false($menu->isCurrent($other, $articles));
	Assert::false($menu->isCurrent($other, $blog));

	// a presenter only one item leads to is current on every action
	Assert::true($menu->isCurrent(new MenuTestCurrentPresenter(':Backend:Comment:detail'), $comments));
});


test('A group with one link the user may open stands as that link, under the label and the icon of the group', function () {
	$items = [
		new MenuItem('blog', 'Blog', icon: 'bi-journal-text', order: 30, children: [
			new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default', icon: 'bi-file', pages: ['Backend:Blog:edit']),
			new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories', allow: ['Backend:Admin', 'default']),
		]),
	];
	$notifications = [new Notification('Articles to review', 'Backend:Blog:default', 3, item: 'blog.articles')];
	$menu = createMenu($items, createUser('Backend:Blog'), notifications: $notifications);

	$blog = $menu->getSidebar()[0]->nodes[0];
	Assert::same(['blog', 'Blog', 'bi-journal-text', 30], [$blog->item->key, $blog->item->label, $blog->item->icon, $blog->item->order]);
	Assert::false($blog->item->isGroup());
	Assert::same([], $blog->children);
	Assert::same(':Backend:Blog:default', $blog->item->destination?->link);
	Assert::same(3, $blog->badge);

	// current on the pages of its link, the presenter is still shared with the link the user may not open
	Assert::true($menu->isCurrent(new MenuTestCurrentPresenter(':Backend:Blog:edit'), $blog));
	Assert::false($menu->isCurrent(new MenuTestCurrentPresenter(':Backend:Blog:categories'), $blog));

	// the tree (the menu editor) keeps the group
	Assert::count(2, $menu->getTree()[0]->nodes[0]->children);
});
