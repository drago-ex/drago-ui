<?php declare(strict_types=1);

use Drago\UI\Backend\Access\Access;
use Drago\UI\Backend\Menu\Menu;
use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuProvider;
use Drago\UI\Backend\Menu\Storage\MenuOrder;
use Drago\UI\Backend\Menu\Storage\MenuStorage;
use Drago\UI\Backend\Notification\Notification;
use Drago\UI\Backend\Notification\NotificationProvider;
use Drago\UI\Backend\Notification\Notifications;
use Latte\Engine;
use Latte\Loaders\FileLoader;
use Nette\Bridges\ApplicationLatte\UIExtension;
use Nette\Bridges\FormsLatte\FormsExtension;
use Nette\Forms\Form;
use Nette\InvalidStateException;
use Nette\Security\IIdentity;
use Nette\Security\Permission;
use Nette\Security\User;
use Nette\Security\UserStorage;

if (@!include __DIR__ . '/../vendor/autoload.php') { // @ dependencies may not be installed
	echo 'Install Nette Tester using `composer install`';
	exit(1);
}

Tester\Environment::setup();
Tester\Environment::setupFunctions();

/** the templates copied into the project */
const PresentationDir = __DIR__ . '/../resources/app/Presentation';

/** the widgets copied into the project */
const WidgetDir = PresentationDir . '/Accessory/Widget';

/** the components staying in vendor */
const ComponentDir = __DIR__ . '/../src/UI/Backend';

date_default_timezone_set('Europe/Prague');


/**
 * Links are "/<destination>?<args>", forms are found by name.
 * @implements ArrayAccess<string, Form>
 */
final readonly class ControlStub implements ArrayAccess
{
	public function __construct(
		/** @var array<string, Form> */
		private array $forms = [],
	) {
	}


	/** @param array<mixed> $args */
	public function link(string $destination, array $args = []): string
	{
		return '/' . $destination . ($args ? '?' . http_build_query($args) : '');
	}


	public function offsetExists(mixed $offset): bool
	{
		return isset($this->forms[$offset]);
	}


	public function offsetGet(mixed $offset): Form
	{
		return $this->forms[$offset];
	}


	public function offsetSet(mixed $offset, mixed $value): void
	{
	}


	public function offsetUnset(mixed $offset): void
	{
	}
}


/**
 * Loads the tested page from a string; it takes the widgets by their path relative to the widget folder, the other
 * templates of the project as from there ('../../Backend/Admin/default.latte').
 */
final class PageLoader extends FileLoader
{
	public function __construct(
		private readonly string $page,
	) {
		parent::__construct(PresentationDir);
	}


	public function getReferredName(string $file, string $referringFile): string
	{
		return parent::getReferredName($file, $referringFile === 'page' ? 'Accessory/Widget/page' : $referringFile);
	}


	public function getContent(string $name): string
	{
		return $name === 'page' ? $this->page : parent::getContent($name);
	}


	public function getUniqueId(string $name): string
	{
		return $name === 'page' ? 'page:' . md5($this->page) : parent::getUniqueId($name);
	}
}


/**
 * Translator marks the texts as [text], isLinkCurrent() is true for the language cs.
 * @param array<string, Form> $forms
 */
function createLatte(string $page = '', array $forms = []): Engine
{
	$latte = new Engine;
	$latte->setLoader(new PageLoader($page));
	$latte->setStrictParsing();
	$latte->addExtension(new UIExtension(null));
	$latte->addExtension(new FormsExtension);
	$latte->addExtension(new Latte\Essential\TranslatorExtension(fn(mixed $message): string => '[' . $message . ']'));
	$latte->addProvider('uiControl', new ControlStub($forms));
	$latte->addFunction('isLinkCurrent', fn(?string $destination = null, array $args = []): bool => ($args['lang'] ?? null) === 'cs');
	return $latte;
}


/**
 * @param array<string, mixed> $params
 * @param array<string, Form> $forms
 */
function render(string $page, array $params = [], array $forms = []): Tester\DomQuery
{
	return Tester\DomQuery::fromHtml(createLatte($page, $forms)->renderToString('page', $params));
}


/** A guest who is never logged in. */
final class GuestStorage implements UserStorage
{
	public function saveAuthentication(IIdentity $identity): void
	{
	}


	public function clearAuthentication(bool $clearIdentity): void
	{
	}


	/** @return array{bool, ?IIdentity, ?int} */
	public function getState(): array
	{
		return [false, null, null];
	}


	public function setExpiration(?string $expire, bool $clearIdentity): void
	{
	}
}


final class MemoryMenuStorage implements MenuStorage
{
	public function __construct(
		public ?MenuOrder $order = null,
	) {
	}


	public function load(): ?MenuOrder
	{
		return $this->order;
	}


	public function save(MenuOrder $order): void
	{
		$this->order = $order;
	}
}


/**
 * Guest allowed all privileges of the given resources; the ACL knows every resource of the tests, as an application does.
 * @throws InvalidStateException
 */
function createUser(string ...$resources): User
{
	$acl = new Permission;
	$acl->addRole('guest');
	$known = [
		'Backend:Admin', 'Backend:Blog', 'Backend:Comment', 'Backend:Permission',
		'Backend:Review', 'Backend:Secret', 'Backend:Settings', 'Backend:User',
	];
	foreach (array_unique([...$known, ...$resources]) as $resource) {
		$acl->addResource($resource);
	}

	foreach ($resources as $resource) {
		$acl->allow('guest', $resource);
	}

	return new User(new GuestStorage, null, $acl);
}


/**
 * @param list<MenuItem> $items
 * @param list<Notification> $notifications
 * @param array<string, string> $sections
 */
function createMenu(
	array $items,
	User $user,
	?MenuOrder $order = null,
	array $notifications = [],
	array $sections = ['content' => 'Content', 'system' => 'System'],
): Menu
{
	$access = new Access($user);
	$menuProvider = new class ($items) implements MenuProvider {
		public function __construct(
			/** @var list<MenuItem> */
			private array $items,
		) {
		}


		public function getItems(): array
		{
			return $this->items;
		}
	};

	$notifications = createNotifications($notifications, $user);
	return new Menu([$menuProvider], $sections, new MemoryMenuStorage($order), $access, $notifications);
}


/** @param list<Notification> $notifications */
function createNotifications(array $notifications, User $user): Notifications
{
	$provider = new class ($notifications) implements NotificationProvider {
		public function __construct(
			/** @var list<Notification> */
			private array $notifications,
		) {
		}


		public function getNotifications(): array
		{
			return $this->notifications;
		}
	};

	return new Notifications([$provider], new Access($user));
}


final class LayoutTemplate extends Nette\Bridges\ApplicationLatte\Template
{
	/** @var array<int, stdClass> */
	public array $flashes = [];
}


/** @property-read LayoutTemplate $template */
final class LayoutPresenter extends Nette\Application\UI\Presenter
{
	use Drago\UI\Backend\BackendLayout;
}
