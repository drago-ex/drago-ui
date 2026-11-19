# Agent Guide

Use this file as package-specific guidance when working in this repository. Keep changes aligned with the existing public API, project conventions, and supported PHP range.

## Package Overview
- **Package**: `drago-ex/drago-ui`
- **Type**: library
- **Purpose**: Latte widgets in the look of compostrap (Bootstrap) for Nette, with their Naja extensions.
- **PHP**: >=8.3 <9
- **Runtime dependencies**: latte/latte (^3.1), nette/application (^3.2, `n:href` and `isLinkCurrent()` in the widgets), nette/forms (^3.2, the form tags and `field()`)
- **License**: MIT

## Repository Layout
- `src/UI/Latte/WidgetLatteExtension.php`: the functions `widget()` and `field()`; `src/UI/DI/conf.neon` registers it.
- `src/UI/Widget/*.latte`: the widgets, one file per widget, named as `widget()` takes them (lowercase with dashes).
- `src/assets/*.js`: one Naja extension per widget, named after it; `index.js` exports them except `tom-select.js`; `package.json` names the npm package `drago-ui`.
- `tests/`: Nette Tester; `bootstrap.php` holds the helpers, `tests/UI/*.phpt` render the widgets.

## Key Parts
- `widget('name')` returns the absolute path of `src/UI/Widget/<name>.latte`, so `{embed}`, `{include}` and `{import}` take it; a name outside `[a-z][a-z-]*` or without a file throws. It is a function, not a Latte loader: an application has one loader, and a loader of a library would replace the one of the project or of another package.
- There is one source of a widget: a project changes it only by its parameters and blocks, no lookup of an overriding file in the project. What a project misses is added to the widget as a parameter or a block.
- `field('name')` returns the control of the form being rendered (`$template->global->forms`). The helper blocks of the form widget are called from the blocks of the page, where the `$form` of `<form n:name>` is not visible, and Latte forbids `$this` in a template; a function whose first parameter is `Latte\Runtime\Template` receives the template.
- A widget with blocks is embedded (`form`, `modal`, `offcanvas`, `dropdown`, `tabs`, `table`); `flash-message` and `toast` are included; `tom-select`, `dismiss-button` and `lang-switch` hold only `{define}` blocks and are imported, in an `{embed}` inside it (an embedded template does not see the imports of the page).
- The modal and offcanvas JS reads the payload of the `Drago\Component\Component` trait of drago-ex/component: `modal` or `offcanvas` with the element id, `close` to hide all. Keep both sides the same.
- `form.js` disables `[data-btn-submit]` (set by the block `submit`); `tom-select.js` finds `.select-tom` and `data-locked` (set by the block `tom-select`); the fields keep `form-error` on their column, the parent of the messages of Live Form Validation in Drago Project.

## Writing a Widget
- Header: a one-line `{* … *}` comment saying what the widget is and its blocks. Parameters are documented in `readme.md`; Latte allows no comments inside `{parameters}`.
- Parameters by `{parameters}`: the widget sees only what it declares, a block of the page still sees all variables of the page. `{parameters}` takes a passed `null` as not passed and uses the default, so a value that can be switched off takes `false` (`size: false`, `headerClass: false`, `class: false`) when its default is not null.
- Blocks are defined in the widget (`{block footer}{/block}`) and their wrapper is left out by `n:ifcontent`, not by `n:ifset` with `{include}`: the Latte plugin of PhpStorm reports an `{include}` of a block that the file does not define. A block used in two branches is defined in one and included in the other.
- Classes as arrays `class={[…]}` and attributes by the smart attributes of Latte 3.1 (`null` leaves the attribute out); no `n:attr` arrays, no `n:class`.
- `{match …}` cannot start an attribute value (Latte reads it as a tag): a map of values goes into `{var}` above.
- Texts go through `{_}`; the names of languages in `lang-switch` are not translated (written in their own language, with `lang` and `hreflang`).
- The look is compostrap: the classes of its modules (`modal-status`, `modal-confirm`, `toast-status`, `form-adorn`, `number-input`, `password-toggle`, `btn-group-segmented`, `offcanvas-flush`); the package ships no CSS except `tom-select.scss`.
- Every new widget gets tests in `tests/UI` and a section in `readme.md`; `WidgetLatteExtensionTest` compiles every file of `src/UI/Widget`.

## Dependencies

Composer constraints describe the package contract. Before changing integration behavior, inspect the source and the actual call sites in this package; do not infer runtime usage solely from dependency declarations.
Development dependencies include nette/tester (^2.5), tracy/tracy (^2.10), phpstan/phpstan-nette (^2.0). npm: tom-select (dependency), bootstrap and naja (peer).

## Essential Commands

```bash
composer tester                 # tester tests -s -C
composer phpstan                # phpstan analyse
```

## Conventions & Rules

- Preserve backward compatibility unless the task explicitly permits a breaking change. Check callers and public signatures before changing behavior.
- Follow the existing PHP style: strict types, explicit parameter and return types, tabs for indentation, and single-quoted strings where practical. Match nearby code when a convention is unclear.
- Tests render through `render()` of `tests/bootstrap.php`: `ControlStub` gives links as `/<destination>?<args>` and the forms by name, the translator marks texts as `[text]`, `isLinkCurrent()` is true for the language `cs`. Quote values like `"48rem"` in a test page, Latte does not read them unquoted.
- Update README examples and Composer metadata when a public API or supported requirement changes.
