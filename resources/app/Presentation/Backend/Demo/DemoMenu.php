<?php declare(strict_types=1);

namespace App\Presentation\Backend\Demo;

use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuProvider;


/**
 * Sample of a MenuProvider: a group with two links and two single links.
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

		$dialogs = new MenuItem(
			key: 'dialogs',
			label: 'Dialogs',
			link: 'Backend:Demo:dialogs',
			icon: 'bi-window-stack',
			section: 'content',
			order: 30,
		);

		return [$blog, $comments, $dialogs];
	}
}
