# Drago UI

The administration of Drago Project in the look of [compostrap](https://github.com/compostrap/compostrap)
(Bootstrap): a sidebar with the menu of the packages, a navbar with the breadcrumb, the search (Ctrl+K), the
notifications, the language and the theme, a dashboard with tiles, charts and rankings, a menu editor and toasts of the flash
messages. Next to it Latte widgets for the pages: modal, offcanvas, dropdown, tabs, content box, flash messages,
toasts, form fields, table and language switch.

The finished components stay in `vendor/` and the application only uses them: it tells them what it has (links of
the menu, notifications, numbers of the dashboard, search results) by implementing their interfaces. What the
application shapes itself, the layout, the pages and the widgets, is copied into it.

## Requirements

- PHP >= 8.3, < 9
- Latte 3.1, Nette Application and Forms 3.2
- [drago-ex/application](https://github.com/drago-ex/application): the base of the components, which translate
  their templates by the translator of the presenter
- [drago-ex/permission](https://github.com/drago-ex/permission): the menu, the notifications, the dashboard and the
  search show only what the user may open
- [drago-ex/project-backend](https://github.com/drago-ex/project-backend): the `Backend` module with its route and
  the ACL of the dashboard, which this package builds on
- a translator of Latte (the filter `translate`), e.g. [drago-ex/translator](https://github.com/drago-ex/translator)
- Bootstrap 5.3, [compostrap](https://github.com/compostrap/compostrap), Naja 3, Bootstrap Icons and Chart.js (npm)
- [drago-ex/project-tools](https://github.com/drago-ex/project-tools), which copies the files of the application
  (Drago Project has it)

## Installation

```bash
composer require drago-ex/drago-ui
```

`drago-install` of Project Tools copies `resources/app` into `app/` and `resources/assets` into `assets/` of the
project. The files of project-backend it changes (the layout, `BackendPresenter`, the dashboard, `admin.js` and
`admin.scss`) are replaced once, so a later `composer update` keeps the changes of the project; `drago-diff` shows
what the package changed since.

## What is where

In `vendor/drago-ex/drago-ui` (namespace `Drago\UI\Backend`), not edited by the project:

| folder | what it is |
|---|---|
| `src/UI/Backend/BackendLayout.php` | the trait of the base presenter: the components of the layout (sidebar, breadcrumb, search, notifications) |
| `src/UI/Backend/Menu` | the menu: the items of every `MenuProvider` in the order of the administrator (`Storage`); the sidebar, the breadcrumb and the search read it |
| `src/UI/Backend/Menu/Sidebar` | the sidebar: the menu in sections, groups with submenus, the numbers of the notifications |
| `src/UI/Backend/Menu/Editor` | the editor of the order of the menu |
| `src/UI/Backend/Breadcrumb` | the breadcrumb in the navbar, made from the menu |
| `src/UI/Backend/Search` | the search dialog: the pages of the menu and the results of every `SearchProvider` |
| `src/UI/Backend/Notification` | what waits for the user: the bell in the navbar (a control) and the numbers of the menu |
| `src/UI/Backend/Dashboard` | the tiles, the charts and the rankings of every `DashboardProvider` |
| `src/UI/Backend/Access` | whether the user may open a link (ACL of drago-ex/permission) |
| `src/assets` | the scripts of the search and of the menu editor (npm `drago-ui/search`, `drago-ui/menu-editor`), the Naja extensions of the widgets (gathered by `widget.js`, npm `drago-ui/widget`) and the styles of the field `tom-select` (`drago-ui/tom-select.scss`) |
| `src/Translate/cs.neon` | the Czech texts of the administration and the widgets, loaded by drago-ex/translator (`extra.drago-translator` in `composer.json`); a project overrides a text in its own translations |

Copied into the project, its own files from then on:

| file | what it is |
|---|---|
| `app/Presentation/Backend/@layout.latte` | the layout: sidebar, navbar, content, search dialog, toasts and the form `postForm`, through which the buttons of signals that change data send them by POST (`form="postForm" formaction="{link …}"`, as Nette recommends) |
| `app/Presentation/Backend/@navbar-user.latte` | the user in the navbar: the avatar, the name and the role, a menu with the theme switch and the sign out; a placeholder ("Guest", the sign out `#`) the project fills in, drago-ex/project-preset replaces it with the signed-in user, the account and the sign out |
| `app/Presentation/Accessory/Widget/@brand.latte` | the brand, imported by the layout of the administration and by the layouts of the other packages: `brand-name` (also in the title), `brand-logo` (the logo, also `www/favicon.svg`) and `brand` (both as a link, in the sidebar and in the navbar on phones) |
| `app/Presentation/Backend/BackendPresenter.php` | the base presenter: `use BackendLayout` gives it the components of the layout |
| `app/Presentation/Backend/drago-ui.neon` | the sections of the menu, the services and the factories of the components (the route is in `8.conf.neon` of project-backend) |
| `app/Presentation/Backend/Admin` | the dashboard (its ACL is the `acl.neon` of project-backend) |
| `app/Presentation/Backend/Menu` | the page of the menu editor and its ACL |
| `app/Presentation/Accessory/Widget` | the widgets |
| `assets/admin.js`, `assets/admin.scss` | the scripts and the styles of the administration |

## Administration

A package adds itself to the administration by classes implementing the interfaces below, somewhere in `app/`. The
class is all it takes: `drago-ui.neon` finds the implementations in `%appDir%` and gives them to the components. Links
are presenter destinations (`Backend:Blog:default`); the presenter is the ACL resource and the action the privilege
(`default` for the default page, as drago-ex/permission checks the page), so the user sees only the links, notifications,
tiles, charts and results of the pages they may open. Without any provider the administration has the dashboard
and the menu editor only.

### Menu

```php
use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuProvider;

final class BlogMenu implements MenuProvider
{
	public function getItems(): array
	{
		return [
			new MenuItem(
				key: 'blog',
				label: 'Blog',
				icon: 'bi-journal-text',
				section: 'content',
				order: 10,
				children: [
					new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default', order: 10),
					new MenuItem('blog.categories', 'Categories', 'Backend:Blog:categories', order: 20),
				],
			),
		];
	}
}
```

`key` (unique, the order of the administrator keeps it), `label` (translated), `link` (`null` for a group), `icon`
(Bootstrap Icons without `bi`), `section`, `order` (lower first), `allow` (`[resource, privilege, …]` instead of the
ones of the link), `children` (the links of a group; a group is shown when one of them is; with only one the user
may open, it stands as that link under its own key, label and icon, so a role that sees one page of a module gets no
submenu of one item; the menu editor and the search keep the group and its links), `pages` (destinations of the pages
below the item, see below).

An item is current (opened in the sidebar, in the breadcrumb) on every action of its presenter. When more items lead
to one presenter (`Backend:Blog:default` and `Backend:Blog:categories` above), each is current only on its own
action, and another action of that presenter belongs to none of them; the item lists such pages in `pages`:

```php
new MenuItem('blog.articles', 'Articles', 'Backend:Blog:default', pages: ['Backend:Blog:edit']),
```

The sections of the sidebar and their order are in `drago-ui.neon`; a package adds its own the same way, the configs
are merged, and a section nobody lists comes last:

```neon
parameters:
	backend:
		menu:
			sections:
				content: Content
				system: System
```

The administrator puts the menu in order on the page `Backend:Menu:default` (drag and drop, or the steps up and down
in the menu of an item, then save); the order is in `temp/menu.json`, written by the web server. Without the file (a
new deploy, a cleared `temp/`) the menu stands in its default order.

### Notifications

```php
use Drago\UI\Backend\Notification\Notification;
use Drago\UI\Backend\Notification\NotificationProvider;

final class CommentNotifications implements NotificationProvider
{
	public function getNotifications(): array
	{
		return [
			new Notification('Comments waiting for approval', 'Backend:Comment:default', 5, item: 'comments'),
		];
	}
}
```

`label` (translated, a line of the bell), `link` (the page where it waits), `count` (zero shows nothing), `item` (the
key of a menu item that shows the count too; a group sums its links). Called once a request, only in the
administration; after every AJAX request the bell and the numbers of the menu are drawn again.

### Dashboard

```php
use Drago\UI\Backend\Dashboard\Chart;
use Drago\UI\Backend\Dashboard\DashboardProvider;
use Drago\UI\Backend\Dashboard\Series;
use Drago\UI\Backend\Dashboard\StatTile;

final class BlogDashboard implements DashboardProvider
{
	public function getWidgets(): array
	{
		return [
			new StatTile('Articles', 'Backend:Blog:default', 25, 'bi-newspaper', 'primary'),
			new Chart(
				title: 'Articles by category',
				link: 'Backend:Blog:categories',
				type: 'bar-horizontal',
				labels: ['News', 'Tips'],
				series: [new Series('Articles', [12, 7])],
			),
		];
	}
}
```

`StatTile`: `label`, `link`, `value` (a number or a formatted one), `icon`, `theme` (`primary`, `success`, `warning`,
`danger`, `info`), `order`. `Chart` (the chart module of compostrap, Chart.js): `title`, `link`, `type` (`area`,
`line`, `bar`, `bar-horizontal`, `sparkline`), `labels`, `series`, `subtitle`, `wide` (8 of 12 columns, else 4),
`format` (options of `Intl.NumberFormat`), `order`. `Series`: `name` (translated), `data` (`null` is a missing value),
`color` (1–4 or `muted`). `Ranking` (a list with a bar of each value against the first): `title`, `link`, `items`,
`subtitle`, `empty` (the text without items), `wide`, `order`; `RankingItem`: `label` (data, not translated), `value`,
`link` with `args` (the page of the ranking without one). Charts and rankings stand under the tiles in one order.
Called only when the dashboard is drawn.

```php
use Drago\UI\Backend\Dashboard\Ranking;
use Drago\UI\Backend\Dashboard\RankingItem;

new Ranking(
	title: 'Most commented',
	link: 'Backend:Blog:default',
	items: [
		new RankingItem('How to write a good article', 11, 'Backend:Blog:edit', ['id' => 5]),
		new RankingItem('Release notes of October', 4),
	],
	subtitle: 'The articles with the most comments.',
);
```

### Search

```php
use Drago\UI\Backend\Search\Search;
use Drago\UI\Backend\Search\SearchProvider;
use Drago\UI\Backend\Search\SearchResult;

final class ArticleSearch implements SearchProvider
{
	public function getTitle(): string
	{
		return 'Articles';
	}


	public function search(string $query, int $limit): array
	{
		// a repository: WHERE title LIKE ? LIMIT ?
		return [new SearchResult('How to write', 'Backend:Blog:edit', ['id' => 5], detail: 'Tips', icon: 'bi-journal-text')];
	}
}
```

The results of a provider stand in a group under its title, after the pages of the menu that match. `SearchResult`:
`title` and `detail` (data, not translated), `link` with `args`, `icon`, `theme`. `Search::matches($query, …$texts)`
tells whether every word of the query is in the texts, without regard to case and diacritics.

### Breadcrumb and toasts

The breadcrumb is made from the menu: the dashboard, the group and the item of the current page (also of one of its
`pages`). A page deeper than its item adds its steps in the presenter; the last step is the current page:

```php
$this['breadcrumb']->add('Edit');
$this['breadcrumb']->add($article->title, translate: false);
```

A flash message is a toast (the widget `@msg-toast`), also after an AJAX request, without `redrawControl()`:
`BackendLayout` redraws the snippet `message` when the request has a message, and the new toasts are appended to the
ones still shown. A component adds its message to the presenter (`addFlashMessage()` of `ExtraControl` of
drago-ex/application).

### Access

The pages of the administration are checked by the ACL of drago-ex/permission (`BasePresenter` of Drago Project): each
presenter has its resource in the `acl.neon` next to it.

A bare Drago Project has no users and no sign-in, so the administration is open to everyone (`guest`) and can be
clicked through right after the installation: the dashboard by `Backend/Admin/acl.neon` of drago-ex/project-backend,
the menu editor by `Backend/Menu/acl.neon` of this package:

```neon
security:
	resources:
		Backend:Menu:

	rules:
		allow:
			- [guest, Backend:Menu]
```

With users the administration is closed: drago-ex/project-auth replaces the `acl.neon` of the dashboard, and the
menu editor is closed by removing the `allow` rule from `Backend/Menu/acl.neon` (drago-ex/project-preset installs
it so). An administrator may still open both, drago-ex/project-permission allows them everything; another role gets
the privileges `default` (the page) and `edit` (saving the order) on the permissions page.

## Widgets

The widgets are templates of the project in `app/Presentation/Accessory/Widget`, taken by their path relative to the
template: `{embed}` for a widget with blocks, `{include}` for one without blocks, `{import}` for a widget of helper
blocks (in an `{embed}`, import it inside the embed). A widget declares its parameters by `{parameters}` at its top; a
block of the page sees all variables of the page. Texts of the widgets go through the filter `translate`. A widget has
only the basic parameters; what a project misses, it adds to its copy.

The name of a widget starts with its group, so the folder lists them sorted by meaning; the general content of a page
has no prefix:

| group | widgets |
|---|---|
| general content | `@box`, `@table` |
| parts of the widgets | `@close-button`, `@status-icon` |
| `dialog-` | `@dialog-modal`, `@dialog-offcanvas`, `@dialog-dismiss` |
| `form` | `@form`, `@form-password`, `@form-tom-select` |
| `msg-` | `@msg-flash`, `@msg-toast` |
| `nav-` | `@nav-dropdown`, `@nav-tabs` |

The paths below are written from a page in `app/Presentation/Backend/<Presenter>/`.

### Modal

```latte
{embed '../../Accessory/Widget/@dialog-modal.latte', id: $modalId, theme: 'danger', confirm: true}
	{block title}{='Confirm delete'|translate}{/block}
	<p n:block="body">{='Are you sure?'|translate}</p>
{/embed}
```

`id` (required), `theme` (`danger`, `warning`, `success`, `info`, …: a colored line at the top), `confirm` (a narrow
centered confirmation with a large icon of the theme), `icon` (icon of a confirmation instead of the one of the
theme). The modal is centered and a click outside does not close it. The body and the footer are left out when
they are empty.

### Offcanvas

```latte
{embed '../../Accessory/Widget/@dialog-offcanvas.latte', id: $offcanvasId, size: '48rem'}
	{block title}{='Comments'|translate}{/block}
	<div n:block="header" class="btn-group" role="tablist">…</div>
	{block body}…{/block}
{/embed}
```

`id` (required), `size` (width of the panel, `61rem` by default, e.g. `100vw` for the whole screen). The block
`header` stands between the title and the close button, e.g. for tabs.

A control with the trait `Drago\UI\Dialog` opens the modal or the offcanvas from an AJAX signal and closes them; the
Naja extensions of `drago-ui/widget` read its payload (`modal` or `offcanvas` with the id, `close` to hide all):

```php
class ArticleControl extends Control
{
	use Dialog;

	public function render(): void
	{
		$this->template->modalId = $this->getDialogId(self::Modal);
		// …
	}

	#[Requires(ajax: true)]
	public function handleEdit(int $id): void
	{
		// … fill the form
		$this->openModal('modal');
	}
}
```

```latte
{embed '../../Accessory/Widget/@dialog-modal.latte', id: $modalId}…{/embed}
```

`getDialogId()` gives the id of the element (`<unique id of the control>-modal`), `openModal()` and `openOffcanvas()`
send it and redraw the given snippet, `closeDialogs()` hides all. A second dialog of a control takes its own name:
`getDialogId('comments')` and `openOffcanvas(name: 'comments')`.

### Dropdown

```latte
{embed '../../Accessory/Widget/@nav-dropdown.latte', name: 'Actions', icon: 'bi bi-gear', align: 'end'}
	{block menu}
		{include item, name: 'Edit', link: 'edit'}
		{include divider}
		{include item, name: 'Delete', link: 'delete!'}
	{/block}
{/embed}
```

`name` (required, translated), `icon`, `align` of the menu (`end`, …). Helper blocks of the menu: `item` (`name`,
`link`) and `divider`; anything else goes into the block `menu` as an `<li>`.

### Tabs

The keys of `tabs` are the ids of the tabs and the names of the blocks with their panes:

```latte
{embed '../../Accessory/Widget/@nav-tabs.latte', id: 'product', tabs: [form: 'Product', photos: 'Photos']}
	{block form}…{/block}
	{block photos}…{/block}
{/embed}
```

`id` (required, prefix of the ids of the tabs and panes), `tabs` (`[key => label]`, the labels are translated),
`active` (key of the active tab, the first one by default). The tabs are a segmented button group of compostrap.

### Box

```latte
{embed '../../Accessory/Widget/@box.latte'}
	{block title}{='Blog articles'|translate}{/block}
	{block subtitle}{='Articles of the website.'|translate}{/block}
	{block buttons}<a n:href="add!" class="btn btn-primary btn-sm ajax">{='Add item'|translate}</a>{/block}
	{block content}{control articles}{/block}
{/embed}
```

The content box of compostrap (`content-box`) with a header: the title and the subtitle on the left, the buttons on
the right. The header is left out when the title, the subtitle and the buttons are empty, so a box with only
`content` is a plain box.

### Table

```latte
{embed '../../Accessory/Widget/@table.latte', caption: 'Orders'}
	<tr n:block="head"><th>{='Name'|translate}</th></tr>
	{block body}<tr n:foreach="$orders as $order"><td>{$order->name}</td></tr>{/block}
{/embed}
```

A responsive table with hover: `id`, `caption` (translated, also the name of the scrolled region). A wide table
scrolls by the keyboard too. The head is left out when it is empty.

### Flash messages and toasts

```latte
{snippet message}
	{include '../../Accessory/Widget/@msg-flash.latte', flashes: $flashes}
{/snippet}
```

The flash messages as dismissible alerts with the color and the icon of their type (`success`, `danger`, `warning`,
`info`).

```latte
{* appended, so the toasts still shown stay *}
<div
	n:snippet="message"
	class="toast-container position-fixed bottom-0 end-0 p-3"
	role="region"
	aria-label="{='Messages'|translate}"
	data-naja-snippet-append
>
	{include '../Accessory/Widget/@msg-toast.latte', flashes: $flashes}
</div>
```

The flash messages as toasts at the bottom right of the window; the layout holds the container, so the toasts of
another request are appended. A message in HTML (`Html::el()`) is printed as it is. Success and info hide after 3 seconds and are announced politely; a warning and an error stay until
closed and are announced at once (`role="alert"`).

### Form

```latte
{embed '../../Accessory/Widget/@form.latte', name: 'article', class: 'ajax', najaHistory: 'off'}
	{import '../../Accessory/Widget/@form-password.latte'}
	{block form}
		{include input, name: 'title', columns: 6}
		{include input, name: 'category', type: 'select', columns: 6}
		{include password, name: 'password'}
		{include checkbox, name: 'published', switch: true}
		{include submit, name: 'send'}
	{/block}
{/embed}
```

The form gets `row g-3` (`grid: false` leaves it out) and shows its errors at the top, those of the form and of its
fields, also of a field rendered by hand. The fields stand in columns (`columns`, 12 by default) with the class
`form-error` for the messages of Live Form Validation.

| file | block | parameters |
|---|---|---|
| `@form` | `input` | `name`, `type` (`text` by default; `select`, `textarea`, `range` get their class), `columns`, `class`, `rows` (textarea) |
| `@form` | `checkbox` | `name`, `columns`, `class`, `switch` |
| `@form` | `checkboxList`, `radioList` | `field` (the control itself, `$form['tags']`), `columns`, `label` |
| `@form` | `submit` | `name`, `class` (`btn btn-primary`); disabled while the form is sent |
| `@form-password` | `password` | `name`, `columns`, `class`; a button that shows the password |
| `@form-tom-select` | `tom-select` | `name`, `columns`, `class`, `locked` (the values cannot be changed); needs `TomSelectHandler` |

The lists take the control itself as `field` (`$control` is a default variable of Nette), because they loop over
its items and a `{define}` does not see the `$form` of the page: `{include checkboxList, field: $form['tags'], columns: 6}`.

### Dismiss button

```latte
{import '../../Accessory/Widget/@dialog-dismiss.latte'}
{include dismiss-button, type: 'modal', label: 'Cancel'}
```

A button that closes a modal, offcanvas, alert or toast: `type` (required), `label` (`Close`), `class`
(`btn btn-secondary`).

### Language switch

```latte
{var $languages = ['cs' => 'Čeština', 'en' => 'English']}
{include '../Accessory/Widget/@nav-lang.latte', lang: $lang, languages: $languages}
```

The language switch of the navbar, in the layout of the administration and of the account: a button with the code of the current language
and a dropdown of the languages, each with its name, its code and a check at the current one (`active` and
`aria-current="page"`). `lang` is the current language, `languages` the codes with their names; a name is written in
its own language and is not translated.

## Assets

Add the Composer package as a local npm dependency in `package.json` (`npm-loader.js` of Drago Project does it by
itself on `npm install`), so the bundler knows `drago-ui`; it brings the libraries of the administration with it
(Bootstrap Icons, Chart.js for the charts of the dashboard, Tom Select):

```json
{
	"type": "module",
	"dependencies": {
		"drago-ui": "file:vendor/drago-ex/drago-ui"
	}
}
```

The copied `assets/admin.js` starts the sidebar, the theme switcher, the charts, the search and the menu editor:

```javascript
import { MenuEditor } from 'drago-ui/menu-editor';
import { Search } from 'drago-ui/search';
```

and `assets/admin.scss` imports the modules of compostrap it needs (`sidebar`, `sidebar-menu`, `dashboard`, `chart`,
`sortable`, `empty`, `elements`, `tooltip`); Drago Project imports its theme and the module `dialogs` in
`assets/core/base.scss`. `admin.js` also calls `Dialogs.init()` of compostrap: a click outside does not close a modal
or an offcanvas, and Esc still closes an offcanvas after such a click.

### Naja extensions of the widgets

The scripts of the widgets stay in the package (`src/assets`, npm `drago-ui/widget`), so a fix reaches the
project by an update; the copied `assets/admin.js` registers those the administration needs:

```javascript
import {
	ErrorToastHandler,
	LinkDisableHandler,
	ModalHandler,
	OffcanvasHandler,
	SpinnerHandler,
	SubmitDisableHandler,
	ToastHandler,
	TomSelectHandler,
} from 'drago-ui/widget';

registerNajaExtensions(
	ErrorToastHandler,
	LinkDisableHandler,
	ModalHandler,
	OffcanvasHandler,
	SpinnerHandler,
	SubmitDisableHandler,
	ToastHandler,
	TomSelectHandler,
);
```

`ModalHandler` and `OffcanvasHandler` open the element whose id comes in the payload `modal` or `offcanvas` and close
them on `close` (the other side of the trait `Drago\UI\Dialog`); `SpinnerHandler` shows a spinner of compostrap
(`compostrap/spinner`, `admin.scss` imports its styles) while a request runs: a line at the top of the window, or
a dark overlay that stops clicks for a link or a form with `data-spinner="overlay"` (or the option `spinner: 'overlay'`
of `naja.makeRequest()`), for an action during which nothing else may be clicked;
`LinkDisableHandler` and `SubmitDisableHandler` disable an AJAX link with `data-link-disable` and the submit buttons
(`data-btn-submit`) of an AJAX form while the request runs, so it is not sent twice, also a button joined to the form
by its `form` attribute;
`TomSelectHandler` turns the selects of the field `tom-select` into Tom Select, `assets/admin.scss` imports its styles
(`@import 'drago-ui/tom-select.scss';`); `ToastHandler` shows the toasts of the widget `msg-toast`
on the load of the page and after every request (it was in drago-ex/application); `ErrorToastHandler` shows
a failed request (an HTTP error or no response) as a danger toast in the same markup. A project that does not use
some of them leaves them out of `admin.js`.

```latte
<a n:href="load!" class="ajax" data-naja-history="off" data-link-disable>{='Load'|translate}</a>
<a n:href="export!" class="ajax" data-naja-history="off" data-spinner="overlay">{='Export'|translate}</a>
```

`DropdownHandler` is not registered: the data API of Bootstrap opens the dropdowns, also in snippets, and next to it
the handler toggled a menu twice by one click (it stayed closed). Register it only when the bundle has Bootstrap twice
(`bootstrap` and `bootstrap/js/dist/dropdown`, e.g. from another package): each copy then has its data API and its own
instance, and the handler, which stops the click on the button before the data API on `document`, keeps one of them.

The password field needs the module `password-toggle` of compostrap:

```scss
@import 'compostrap/src/scss/password-toggle';
```

```javascript
import { PasswordToggle } from 'compostrap/password-toggle';

PasswordToggle.init();
```
