<?php declare(strict_types=1);

/**
 * Test: Drago\UI\Backend\BackendLayout
 */

use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Breadcrumb\BreadcrumbControl;
use Drago\UI\Backend\Breadcrumb\BreadcrumbControlFactory;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\Sidebar\SidebarControl;
use Drago\UI\Backend\Menu\Sidebar\SidebarControlFactory;
use Drago\UI\Backend\Notification\Notification;
use Drago\UI\Backend\Search\Search;
use Drago\UI\Backend\Search\SearchControl;
use Drago\UI\Backend\Search\SearchControlFactory;
use Latte\Engine;
use Nette\Application\UI\Control;
use Nette\Bridges\ApplicationLatte\LatteFactory;
use Nette\Bridges\ApplicationLatte\TemplateFactory;
use Nette\Http\Request;
use Nette\Http\Response;
use Nette\Http\Session;
use Nette\Http\UrlScript;
use Nette\Utils\Arrays;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


function createPresenter(bool $ajax): LayoutPresenter
{
	$user = createUser('Backend:Blog');
	$items = [new MenuItem('blog', 'Blog', 'Backend:Blog:default')];
	$notifications = [
		new Notification('Articles to review', 'Backend:Blog:default', 3, item: 'blog'),
		new Notification('Hidden', 'Backend:Secret:default', 1),
	];
	$menu = createMenu($items, $user, notifications: $notifications);

	$latteFactory = new class implements LatteFactory {
		public function create(?Control $control = null): Engine
		{
			return new Engine;
		}
	};

	$headers = $ajax ? ['X-Requested-With' => 'XMLHttpRequest'] : [];
	$request = new Request(new UrlScript('http://localhost/'), headers: $headers);
	$response = new Response;
	$presenter = new LayoutPresenter;
	$presenter->injectPrimary(
		$request,
		$response,
		session: new Session($request, $response),
		templateFactory: new TemplateFactory($latteFactory),
	);

	$presenter->injectBackendLayout(
		createNotifications($notifications, $user),
		new class ($menu) implements SidebarControlFactory {
			public function __construct(
				private Menu $menu,
			) {
			}


			public function create(): SidebarControl
			{
				return new SidebarControl($this->menu);
			}
		},
		new class ($menu) implements BreadcrumbControlFactory {
			public function __construct(
				private Menu $menu,
			) {
			}


			public function create(): BreadcrumbControl
			{
				return new BreadcrumbControl($this->menu);
			}
		},
		new class (new Search([], $menu, new Access($user))) implements SearchControlFactory {
			public function __construct(
				private Search $search,
			) {
			}


			public function create(): SearchControl
			{
				return new SearchControl($this->search);
			}
		},
	);

	return $presenter;
}


test('The components of the layout come from their factories', function () {
	$presenter = createPresenter(ajax: false);

	Assert::type(SidebarControl::class, $presenter['sidebar']);
	Assert::type(BreadcrumbControl::class, $presenter['breadcrumb']);
	Assert::type(SearchControl::class, $presenter['search']);
});


test('Before rendering the template gets the notifications the user may open', function () {
	$presenter = createPresenter(ajax: false);
	Arrays::invoke($presenter->onRender, $presenter);

	Assert::count(1, $presenter->template->notifications);
	Assert::same('Articles to review', $presenter->template->notifications[0]->label);
	Assert::false($presenter->isControlInvalid('notifications'));
});


test('An AJAX request redraws the notifications and the badges, not the whole sidebar', function () {
	$presenter = createPresenter(ajax: true);
	Arrays::invoke($presenter->onRender, $presenter);

	Assert::true($presenter->isControlInvalid('notifications'));
	Assert::true($presenter['sidebar']->isControlInvalid('badges'));
	Assert::false($presenter['sidebar']->isControlInvalid('menu'));
	Assert::false($presenter->isControlInvalid('message'));
});


test('An AJAX request with a flash message redraws the toasts', function () {
	$presenter = createPresenter(ajax: true);
	$presenter->flashMessage('Saved', 'success');
	Arrays::invoke($presenter->onRender, $presenter);

	Assert::true($presenter->isControlInvalid('message'));
});
