# Drago UI

Latte widgets in the look of [compostrap](https://github.com/compostrap/compostrap) (Bootstrap) for Nette, with their
Naja extensions: modal, offcanvas, dropdown, tabs, content box, flash messages, toasts, form fields, table and
language switch. The widgets are copied into the project and become its own templates: they have only the basic
parameters, anything more is added to the copy by the project.

```latte
{embed widget('modal'), id: $modalId, theme: danger, confirm: true}
	{block title}{_'Confirm delete'}{/block}
	<p n:block="body">{_'Are you sure?'}</p>
{/embed}
```

## Requirements

- PHP >= 8.3, < 9
- Latte 3.1, Nette Application and Forms 3.2
- Bootstrap 5.3, [compostrap](https://github.com/compostrap/compostrap) and Naja 3 (npm)
- a translator of Latte (`{_}`), e.g. [drago-ex/translator](https://github.com/drago-ex/translator)
- [drago-ex/project-tools](https://github.com/drago-ex/project-tools), which copies the widgets (Drago Project has it)

## Installation

```bash
composer require drago-ex/drago-ui
```

`drago-install` of Project Tools copies `src/UI/Widget` into `app/Presentation/Accessory/Widget` of the project, only
the files that are not there yet, so a later `composer update` keeps the changes of the project; `drago-diff` shows
what the package changed since. The copied `conf.neon` registers the Latte extension with the function `widget()`.

## Widgets

`widget('name')` returns the path of `<name>.latte` in the widget folder of the project, so it works wherever Latte
takes a template: `{embed}` for a widget with blocks, `{include}` for one without blocks, `{import}` for a widget of
helper blocks (in an `{embed}`, import it inside the embed). A widget declares its parameters by `{parameters}` at its
top; a block of the page sees all variables of the page. Texts of the widgets go through the translator.

### Modal

```latte
{embed widget('modal'), id: $modalId}
	{block title}{_'Edit article'}{/block}
	{block body}…{/block}
	{block footer}…{/block}
{/embed}
```

`id` (required), `theme` (`danger`, `warning`, `success`, `info`, …: a colored line at the top), `confirm` (a narrow
centered confirmation with a large icon of the theme), `icon` (icon of a confirmation instead of the one of the
theme). A click outside does not close it. The body and the footer are left out when they are empty.

### Offcanvas

```latte
{embed widget('offcanvas'), id: $offcanvasId, size: '48rem'}
	{block title}{_'Comments'}{/block}
	<div n:block="header" class="btn-group" role="tablist">…</div>
	{block body}…{/block}
{/embed}
```

`id` (required), `size` (width of the panel, `61rem` by default, e.g. `100vw` for the whole screen). The block
`header` stands between the title and the close button, e.g. for tabs.

A component with the `Drago\Component\Component` trait of drago-ex/component opens the modal or the offcanvas from a
signal and closes them: the Naja extensions below read its payload.

### Dropdown

```latte
{embed widget('dropdown'), name: 'Actions', icon: 'bi bi-gear', align: end}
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
{embed widget('tabs'), id: product, tabs: [form: 'Product', photos: 'Photos']}
	{block form}…{/block}
	{block photos}…{/block}
{/embed}
```

`id` (required, prefix of the ids of the tabs and panes), `tabs` (`[key => label]`, the labels are translated),
`active` (key of the active tab, the first one by default). The tabs are a segmented button group of compostrap.

### Flash messages and toasts

```latte
{snippet message}
	{include widget('flash-message'), flashes: $flashes}
{/snippet}
```

The flash messages as dismissible alerts with the color and the icon of their type (`success`, `danger`, `warning`,
`info`).

```latte
{snippet message}
	{include widget('toast'), flashes: $flashes}
{/snippet}
```

The flash messages as toasts at the bottom right of the window. Success and info hide after 3 seconds and are announced
politely; a warning and an error stay until closed and are announced at once (`role="alert"`).

### Form

```latte
{embed widget('form'), name: 'article', class: 'ajax', najaHistory: 'off'}
	{import widget('form-input')}
	{import widget('form-check')}
	{block form}
		{include input, name: 'title', columns: 6}
		{include input, name: 'category', type: 'select', columns: 6}
		{include checkbox, name: 'published', switch: true}
		{include submit, name: 'send'}
	{/block}
{/embed}
```

The form gets `row g-3` (`grid: false` leaves it out) and shows its errors at the top, those of the form and of its
fields, also of a field rendered by hand. The fields are imported by the page, each kind from its own file, and stand
in columns (`columns`, 12 by default) with the class `form-error` for the messages of Live Form Validation.

| file | block | parameters |
|---|---|---|
| `form` | `submit` | `name`, `class` (`btn btn-primary`) |
| `form-input` | `input` | `name`, `type` (`text` by default; `select`, `textarea`, `range` get their class), `columns`, `class`, `rows` (textarea) |
| `form-check` | `checkbox` | `name`, `columns`, `class`, `switch` |
| `form-check` | `checkboxList`, `radioList` | `control` (the control itself, `$form[tags]`), `columns`, `label` |
| `form-password` | `password` | `name`, `columns`, `class`; a button that shows the password |
| `form-tom-select` | `tom-select` | `name`, `columns`, `class`, `locked` (the values cannot be changed); needs the script `tom-select` (below) |

The lists take the control itself, because they loop over its items and a `{define}` does not see the `$form` of
the page: `{include checkboxList, control: $form[tags], columns: 6}`.

### Dismiss button

```latte
{import widget('dismiss-button')}
{include dismiss-button, type: modal, label: 'Cancel'}
```

A button that closes a modal, offcanvas, alert or toast: `type` (required), `label` (`Close`), `class`
(`btn btn-secondary`).

### Box

```latte
{embed widget('box')}
	{block title}{_'Blog articles'}{/block}
	{block subtitle}{_'Articles of the website.'}{/block}
	{block buttons}<a n:href="add!" class="btn btn-primary btn-sm ajax">{_'Add item'}</a>{/block}
	{block content}{control articles}{/block}
{/embed}
```

The content box of compostrap (`content-box`) with a header: the title and the subtitle on the left, the buttons on
the right. The header is left out when the title, the subtitle and the buttons are empty, so a box with only
`content` is a plain box.

### Table

```latte
{embed widget('table'), caption: 'Orders'}
	<tr n:block="head"><th>{_'Name'}</th></tr>
	{block body}<tr n:foreach="$orders as $order"><td>{$order->name}</td></tr>{/block}
{/embed}
```

A responsive table with hover: `id`, `caption`. The head is left out when it is empty.

### Language switch

```latte
{import widget('lang-switch')}
<ul class="dropdown-menu">
	{include lang-switch, lang: cs, name: 'Čeština'}
	{include lang-switch, lang: en, name: 'English'}
</ul>
```

The block `lang-switch` is an item of a dropdown with the name, the code and a check at the current language
(`active` and `aria-current="page"`, found by `isLinkCurrent('this', [lang: …])`); the name is written in its own
language and is not translated.

## Assets

Add the Composer package as a local npm dependency in `package.json` (Drago Project installs it by itself), so the
bundler knows `drago-ui`:

```json
{
	"type": "module",
	"dependencies": {
		"drago-ui": "file:vendor/drago-ex/drago-ui"
	}
}
```

Then run `npm install`.

### Naja extensions

```javascript
import { ModalHandler, OffcanvasHandler, DropdownHandler, ToastHandler, SubmitDisableHandler } from 'drago-ui';

naja.registerExtension(new ModalHandler());
naja.registerExtension(new OffcanvasHandler());
naja.registerExtension(new DropdownHandler());
naja.registerExtension(new ToastHandler());
naja.registerExtension(new SubmitDisableHandler());
```

`ModalHandler` and `OffcanvasHandler` open the element whose id comes in the payload `modal` or `offcanvas` and close
them on `close`; `DropdownHandler` opens the dropdowns, also in snippets; `ToastHandler` shows the toasts of each
response; `SubmitDisableHandler` disables the submit buttons of an AJAX form while it is sent. Drago Project already
calls `naja.initialize()` in `assets/core/base.js`.

`DropdownHandler` toggles a dropdown by a listener on its button, which stops the click before the data API of
Bootstrap on `document`. When the bundle has Bootstrap twice (`bootstrap` and `bootstrap/js/dist/dropdown`, e.g.
from another package), each copy has its data API and its own instance, and one click opens the menu and closes it
at once. Keep the handler while that can happen; it closes the other open dropdowns itself.

### Styles

The widgets use the theme and the dialogs of compostrap (Drago Project already imports them in
`assets/core/base.scss`):

```scss
@import 'compostrap/src/scss/theme';
@import 'compostrap/src/scss/dialogs';
```

The box needs the module `dashboard` of compostrap, where `content-box` is (Backend UI and Front UI already
import it):

```scss
@import 'compostrap/src/scss/dashboard';
```

The password field of the form needs the module `password-toggle` of compostrap:

```scss
@import 'compostrap/src/scss/password-toggle';
```

```javascript
import { PasswordToggle } from 'compostrap/password-toggle';

PasswordToggle.init();
```

### Tom Select

```javascript
import TomSelectHandler from 'drago-ui/tom-select';

naja.registerExtension(new TomSelectHandler());
```

```scss
@import 'drago-ui/styles/tom-select';
```
