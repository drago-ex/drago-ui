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
use Drago\UI\Backend\Notification\NotificationControl;
use Drago\UI\Backend\Notification\NotificationControlFactory;
use Drago\UI\Backend\Notification\Notifications;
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
use Nette\InvalidStateException;
use Nette\Utils\Arrays;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';


/** @throws InvalidStateException */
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
		new class (createNotifications($notifications, $user)) implements NotificationControlFactory {
			public function __construct(
				private Notifications $notifications,
			) {
			}


			public function create(): NotificationControl
			{
				return new NotificationControl($this->notifications);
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
	Assert::type(NotificationControl::class, $presenter['notifications']);
});


test('A request without AJAX redraws nothing', function () {
	$presenter = createPresenter(ajax: false);
	Arrays::invoke($presenter->onRender, $presenter);

	Assert::false($presenter['notifications']->isControlInvalid());
	Assert::false($presenter['sidebar']->isControlInvalid());
});


test('An AJAX request redraws the notifications and the badges, not the whole sidebar', function () {
	$presenter = createPresenter(ajax: true);
	Arrays::invoke($presenter->onRender, $presenter);

	Assert::true($presenter['notifications']->isControlInvalid());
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
