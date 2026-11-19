# Drago UI

Latte widgets in the look of [compostrap](https://github.com/compostrap/compostrap) (Bootstrap) for Nette, with their
Naja extensions: modal, offcanvas, dropdown, tabs, flash messages, toasts, form fields, table and language links. A
widget is a Latte template with parameters and blocks; a page puts it in by its name, without a path:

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

## Installation

```bash
composer require drago-ex/drago-ui
```

Register the Latte extension, which adds the functions `widget()` and `field()`:

```neon
latte:
	extensions:
		- Drago\UI\Latte\WidgetLatteExtension
```

## Widgets

`widget('name')` returns the path of a widget, so it works wherever Latte takes a template: `{embed}` for a widget
with blocks, `{include}` for one without blocks, `{import}` for a widget of helper blocks. A widget declares its
parameters by `{parameters}` at its top; a block of the page sees all variables of the page. Texts of the widgets go
through the translator.

### Modal

```latte
{embed widget('modal'), id: $modalId, size: lg}
	{block title}{_'Edit article'}{/block}
	{block body}…{/block}
	{block footer}…{/block}
{/embed}
```

| parameter | |
|---|---|
| `id` | id of the modal (required) |
| `theme` | `danger`, `warning`, `success`, `info`, `primary`, …: a colored line at the top |
| `confirm` | a narrow centered confirmation with a large icon of the theme and buttons of the same width |
| `icon` | icon of a confirmation instead of the one of the theme, `false` hides it |
| `size` | `sm`, `lg`, `xl` |
| `fullscreen` | `true`, or a breakpoint below which it is fullscreen (`md` → `modal-fullscreen-md-down`) |
| `centered` | vertically centered (by default only a confirmation) |
| `scrollable` | the body scrolls instead of the page |
| `backdrop` | `'static'` (default, a click outside does not close it), `true`, `false` |

The body and the footer are left out when they are empty.

### Offcanvas

```latte
{embed widget('offcanvas'), id: $offcanvasId, size: '48rem'}
	{block title}{_'Comments'}{/block}
	<div n:block="header" class="btn-group" role="tablist">…</div>
	{block body}…{/block}
{/embed}
```

| parameter | |
|---|---|
| `id` | id of the panel (required) |
| `placement` | `end` (default), `start`, `top`, `bottom` |
| `size` | width of the panel, or its height at the top and bottom (`61rem` by default, `false` for none) |
| `responsive` | breakpoint above which it is a part of the page instead of a panel (`lg` → `offcanvas-lg`) |
| `flush` | stuck to the edge of the window instead of floating |
| `headerClass` | classes of the header (`bg-body-tertiary` by default, `false` for none) |
| `scroll` | the page scrolls while the panel is open |
| `backdrop` | as in the modal |

The block `header` stands between the title and the close button, e.g. for tabs.

A component with the `Drago\Component\Component` trait of drago-ex/component opens the modal or the offcanvas from a
signal and closes them: the Naja extensions below read its payload.

### Dropdown

```latte
{embed widget('dropdown'), name: 'Actions', icon: 'bi bi-gear', align: end}
	{block menu}
		{include header, name: 'Article'}
		{include item, name: 'Edit', link: 'edit', icon: 'bi bi-pencil'}
		{include divider}
		{include item, name: 'Delete', link: 'delete!', class: 'text-danger'}
	{/block}
{/embed}
```

| parameter | |
|---|---|
| `name`, `icon` | content of the button (the name is translated); the block `button` replaces it |
| `buttonClass` | `btn btn-secondary dropdown-toggle` by default |
| `class` | classes of the wrapper |
| `direction` | `dropdown` (default), `dropup`, `dropstart`, `dropend`, `dropup-center`, `dropdown-center` |
| `align` | alignment of the menu: `end`, `start`, `lg-end`, … |
| `autoClose` | `true`, `false`, `inside`, `outside` |
| `split` | a split button: the main button is the block `action` |

Helper blocks of the menu: `item` (`name`, `link`, `icon`, `class`, `active`, `disabled`, `blank` for a new window),
`header` (`name`) and `divider`. Anything else goes into the block `menu` as an `<li>`.

### Tabs

The keys of `tabs` are the ids of the tabs and the names of the blocks with their panes:

```latte
{embed widget('tabs'), id: product, tabs: [form: 'Product', photos: 'Photos'], label: 'Product sections'}
	{block photos-label}{_'Photos'} <span n:snippet="photoCount">({$photoCount})</span>{/block}
	{block form}…{/block}
	{block photos}…{/block}
{/embed}
```

| parameter | |
|---|---|
| `id` | prefix of the ids of the tabs and panes (required) |
| `tabs` | `[key => label]`, the labels are translated; a block `<key>-label` replaces a label |
| `active` | key of the active tab, the first one by default |
| `style` | `segmented` (default: a button group with pills), `tabs`, `pills`, `underline` |
| `fill` | `true` (`nav-fill`, the whole width in a segmented group) or `justified` |
| `label` | `aria-label` of the list of tabs |
| `only` | `nav` or `panes`: only the tabs or only the panes, e.g. the tabs in the header of an offcanvas and the panes in its body |
| `class`, `navClass`, `contentClass` | classes of a wrapper, of the tabs and of the panes |

### Flash messages and toasts

```latte
{snippet message}
	{include widget('flash-message'), flashes: $flashes}
{/snippet}
```

The flash messages as alerts with the color and the icon of their type (`success`, `danger`, `warning`, `info`):
`dismissible` (`true`), `icon` (`true`), `class` (`mt-2`, `false` for none).

```latte
{snippet message}
	{include widget('toast'), flashes: $flashes}
{/snippet}
```

The flash messages as toasts in the corner of the window: `position` (`bottom-end` by default; `top-`, `middle-`,
`bottom-` with `start`, `center`, `end`), `delay` (`3000`), `autohide` (`true`), `label` of the region
(`Notifications`), `class`. Errors are announced at once (`role="alert"`), the others politely.

### Form

```latte
{embed widget('form'), name: 'article', class: 'ajax', najaHistory: 'off'}
	{block form}
		{include input, name: 'title', columns: 6}
		{include input, name: 'price', adorn: 'Kč', adornEnd: true, columns: 6}
		{include input, type: 'select', name: 'category'}
		{include checkbox, name: 'published', switch: true}
		{include submit, name: 'send'}
	{/block}
{/embed}
```

The form gets `row g-3` (`grid: false` leaves it out) and shows its own errors at the top. The fields stand in
columns (`columns`, 12 by default) with the class `form-error` for the messages of Live Form Validation, and a
description set in PHP by `setOption('description', '…')` is shown under the field.

| block | parameters |
|---|---|
| `input` | `name`, `type` (`text`, `select`, `textarea`, `range`, …), `columns`, `class`, `rows`, `size` (`sm`, `lg`), `adorn` (a text or an icon `bi-…` inside the field), `adornEnd`, `buttons` (minus and plus buttons of a number) |
| `checkbox` | `name`, `columns`, `class`, `switch`, `small` |
| `checkboxList`, `radioList` | `name`, `columns`, `inline`, `switch` (checkboxList); the items in a fieldset with the caption as its legend |
| `password` | `name`, `columns`, `class`; a button that shows the password |
| `submit` | `name`, `class` (`btn btn-primary`) |

`field('name')` returns the control of the rendered form in your own blocks, e.g.
`{field('title')->getOption('description')}`.

### Tom Select

```latte
{embed widget('form'), name: 'article'}
	{import widget('tom-select')}
	{block form}
		{include tom-select, name: 'tags', columns: 6}
	{/block}
{/embed}
```

A select or a multiselect turned into Tom Select: `columns`, `class`, `locked` (the values cannot be changed).

### Dismiss button

```latte
{import widget('dismiss-button')}
{include dismiss-button, type: modal, label: 'Cancel'}
```

A button that closes a modal, offcanvas, alert or toast: `type` (required), `label` (`Close`), `class`
(`btn btn-secondary`), `icon`, `target` (id of the element when the button stands outside of it). In an `{embed}`,
import it inside the embed.

### Table

```latte
{embed widget('table'), caption: 'Orders', striped: true}
	<tr n:block="head"><th>{_'Name'}</th></tr>
	{block body}<tr n:foreach="$orders as $order"><td>{$order->name}</td></tr>{/block}
{/embed}
```

`responsive` (`true`, a breakpoint or `false`), `hover` (`true`), `striped`, `borders` (`true`, `all`, `false`),
`small`, `theme` and `headTheme` (`dark`, `light`, …), `caption`, `id`, `class`. The head and the foot are left out
when they are empty.

### Language links

```latte
{import widget('lang-switch')}
{include lang-switch, lang: cs, name: 'Čeština', class: 'nav-link'}
{include lang-switch, lang: en, name: 'English', class: 'nav-link'}
```

The block `lang-switch-item` is an item of a dropdown with the name, the code and a check at the current language.
The current language is found by `isLinkCurrent('this', [lang: …])`; the name is written in its own language and is
not translated.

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

### Styles

The widgets use the theme and the dialogs of compostrap (Drago Project already imports them in
`assets/core/base.scss`):

```scss
@import 'compostrap/src/scss/theme';
@import 'compostrap/src/scss/dialogs';
```

The password and number fields of the form need the modules `password-toggle` and `number-input` of compostrap:

```scss
@import 'compostrap/src/scss/password-toggle';
@import 'compostrap/src/scss/number-input';
```

```javascript
import { PasswordToggle } from 'compostrap/password-toggle';
import { NumberInput } from 'compostrap/number-input';

PasswordToggle.init();
NumberInput.init();
```

### Tom Select

```javascript
import TomSelectHandler from 'drago-ui/tom-select';

naja.registerExtension(new TomSelectHandler());
```

```scss
@import 'drago-ui/styles/tom-select';
```
