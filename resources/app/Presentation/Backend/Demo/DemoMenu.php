<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use App\Presentation\Backend\Accessory\Menu\MenuItem;
use App\Presentation\Backend\Accessory\Menu\MenuProvider;


/**
 * A sample of what a feature package adds to the menu: the group Blog with two links and the comments as a link of
 * its own. Their numbers come from DemoNotifications.
 */
final class DemoMenu implements MenuProvider
{
	public function getItems(): array
	{
		$blog = new MenuItem(
			key: 'blog',
			label: 'Blog',
			icon: 'bi-journal-text',
			section: 'content',
			order: 10,
			children: [
				new MenuItem('blog.articles', 'Articles', 'Backend:Demo:default', order: 10),
				new MenuItem('blog.categories', 'Categories', 'Backend:Demo:categories', order: 20),
			],
		);

		$comments = new MenuItem(
			key: 'comments',
			label: 'Comments',
			link: 'Backend:Demo:comments',
			icon: 'bi-chat-left-text',
			section: 'content',
			order: 20,
		);

		return [$blog, $comments];
	}
}
