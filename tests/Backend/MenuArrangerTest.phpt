<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\Menu\MenuArranger
 */

use Drago\UI\Backend\Menu\MenuArranger;
use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuSection;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


/** @return array<string, MenuItem> */
function menuItems(): array
{
	$blog = new MenuItem('blog', 'Blog', children: [
		new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default'),
		new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories'),
	]);

	return [
		'blog' => $blog,
		'blog.articles' => $blog->children[0],
		'blog.categories' => $blog->children[1],
		'comments' => new MenuItem('comments', 'Comments', 'Backend:Comment:default'),
		'users' => new MenuItem('users', 'Users', 'Backend:User:default', section: 'people'),
		'dashboard' => new MenuItem('dashboard', 'Dashboard', 'Backend:Admin:default', section: 'system'),
	];
}


const Parents = ['blog.articles' => 'blog', 'blog.categories' => 'blog'];
const Sections = ['content' => 'Content', 'system' => 'System'];


/**
 * @param list<MenuSection> $tree
 * @return array<string, array<string, list<string>>> section => item => links
 */
function shape(array $tree): array
{
	$shape = [];
	foreach ($tree as $section) {
		$shape[$section->key . ' ' . $section->label] = [];
		foreach ($section->nodes as $node) {
			$shape[$section->key . ' ' . $section->label][$node->item->key] = array_map(fn($child) => $child->item->key, $node->children);
		}
	}

	return $shape;
}


test('Without an order the items stand at their default places', function () {
	Assert::same([
		'content Content' => ['blog' => ['blog.articles', 'blog.categories'], 'comments' => []],
		'system System' => ['dashboard' => []],
		'people people' => ['users' => []],
	], shape(MenuArranger::build(Sections, menuItems(), Parents, null)));
});


test('The order moves items and links, also between groups and sections', function () {
	$order = MenuOrder::fromArray(['order' => [
		'system' => [['id' => 'comments'], ['id' => 'blog.categories']],
		'content' => [['id' => 'blog', 'children' => ['blog.articles']]],
	]]);

	Assert::same([
		'content Content' => ['blog' => ['blog.articles']],
		'system System' => ['comments' => [], 'blog.categories' => [], 'dashboard' => []],
		'people people' => ['users' => []],
	], shape(MenuArranger::build(Sections, menuItems(), Parents, $order)));
});


test('Unknown keys are skipped, a group cannot stand in a group', function () {
	$order = MenuOrder::fromArray(['order' => [
		'content' => [['id' => 'removed'], ['id' => 'comments', 'children' => ['blog.articles']], ['id' => 'x', 'children' => ['blog']]],
	]]);

	Assert::same([
		'content Content' => ['comments' => [], 'blog' => ['blog.articles', 'blog.categories']],
		'system System' => ['dashboard' => []],
		'people people' => ['users' => []],
	], shape(MenuArranger::build(Sections, menuItems(), Parents, $order)));
});
