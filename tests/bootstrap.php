<?php declare(strict_types=1);

use Drago\UI\Latte\WidgetLatteExtension;
use Latte\Engine;
use Latte\Loaders\FileLoader;
use Nette\Bridges\ApplicationLatte\UIExtension;
use Nette\Bridges\FormsLatte\FormsExtension;
use Nette\Forms\Form;

if (@!include __DIR__ . '/../vendor/autoload.php') { // @ dependencies may not be installed
	echo 'Install Nette Tester using `composer install`';
	exit(1);
}

Tester\Environment::setup();
Tester\Environment::setupFunctions();

/** the widgets of the package; in a project, their copy (conf.neon) */
const WidgetDir = __DIR__ . '/../src/UI/Widget';

date_default_timezone_set('Europe/Prague');


/**
 * The control of a presenter for n:href and n:name of the widgets: links are "/<destination>?<args>", forms are found by name.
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


/** Loads the tested page from a string and the widgets from their files. */
final class PageLoader extends FileLoader
{
	public function __construct(
		private readonly string $page,
	) {
		parent::__construct();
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
 * Latte with the extension of drago-ui, a translator marking the texts as [text], links of ControlStub and
 * isLinkCurrent() true for the language cs.
 * @param array<string, Form> $forms
 */
function createLatte(string $page, array $forms = []): Engine
{
	$latte = new Engine;
	$latte->setLoader(new PageLoader($page));
	$latte->setStrictParsing();
	$latte->addExtension(new WidgetLatteExtension(WidgetDir));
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
