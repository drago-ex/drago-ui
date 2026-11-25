# Agent Guide

Use this file as package-specific guidance when working in this repository. Keep changes aligned with the existing public API, project conventions, and supported PHP range.

## Package Overview
- **Package**: `drago-ex/drago-ui`
- **Type**: drago-tools-resource (the widgets are copied into the project by `drago-install` of drago-ex/project-tools)
- **Purpose**: Latte widgets in the look of compostrap (Bootstrap) for Nette, with their Naja extensions, as a starting copy for the project.
- **PHP**: >=8.3 <9
- **Runtime dependencies**: latte/latte (^3.1), nette/application (^3.2, `n:href` and `isLinkCurrent()` in the widgets), nette/forms (^3.2, the form tags)
- **License**: MIT

## Repository Layout
- `src/UI/Latte/WidgetLatteExtension.php`: the function `widget()`, it takes the widget folder of the project.
- `src/UI/Widget/*.latte`: the widgets, one file per widget, named as `widget()` takes them (lowercase with dashes); `src/UI/Widget/conf.neon` registers the extension with `%appDir%/Presentation/Accessory/Widget`.
- `composer.json` `extra.drago-tools.install.copy` copies `src/UI/Widget` into `app/Presentation/Accessory/Widget` of the project, a file only when it is not there yet.
- `src/assets/*.js`: one Naja extension per widget, named after it; `index.js` exports them except `tom-select.js`; `package.json` names the npm package `drago-ui`.
- `tests/`: Nette Tester; `bootstrap.php` holds the helpers, `tests/UI/*.phpt` render the widgets.

## Key Parts
- `widget('name')` returns the absolute path of `<name>.latte` in the widget folder of the project (the copy), so `{embed}`, `{include}` and `{import}` take it; a name outside `[a-z][a-z-]*` or without a file throws, there is no fallback to `vendor/`. It is a function, not a Latte loader: an application has one loader, and a loader of a library would replace the one of the project or of another package.
- The widgets are a starting copy, kept at the scope that cms (the origin, `cms/app/Presentation/Accessory/Widget`) really uses: few parameters, fixed look. What a project misses, it adds to its own copy; do not add parameters "just in case". A fixed value (`data-bs-backdrop: static`, the toast delay) is written as a constant, not a parameter.
- The fields of the form widget take the name of the control (`{input $name}` finds it), except `checkboxList` and `radioList`, which loop over the items and take the control itself (`control: $form[tags]`), as the Bootstrap form template of Nette does: a `{define}` with declared parameters sees only its parameters and global variables, not the `$form` of `<form n:name>`, while the block of the page in the embed sees it. No helper function like `field()` is needed.
- A widget with blocks is embedded (`form`, `modal`, `offcanvas`, `dropdown`, `tabs`, `table`, `box`); `flash-message` and `toast` are included; `dismiss-button` and `lang-switch` hold only `{define}` blocks and are imported, in an `{embed}` inside it (an embedded template does not see the imports of the page). The fields of `form` are split by meaning into `form-input`, `form-check` (checkbox, checkboxList, radioList), `form-password` and `form-tom-select` (needs the script `tom-select.js`); the page imports those it uses in the embed of `form`, as in cms; `submit` stays in `form.latte`.
- The modal and offcanvas JS reads the payload of the `Drago\Component\Component` trait of drago-ex/component: `modal` or `offcanvas` with the element id, `close` to hide all. Keep both sides the same.
- `form.js` disables `[data-btn-submit]` (set by the block `submit`); `tom-select.js` finds `.select-tom` and `data-locked` (set by the block `tom-select`); the fields keep `form-error` on their column, the parent of the messages of Live Form Validation in Drago Project.

## Writing a Widget
- Header: a one-line `{* … *}` comment saying what the widget is and its blocks. Parameters are documented in `readme.md`; Latte allows no comments inside `{parameters}`.
- Parameters by `{parameters}`: the widget sees only what it declares, a block of the page still sees all variables of the page. `{parameters}` takes a passed `null` as not passed and uses the default, so a value that can be switched off takes `false` when its default is not null.
- Blocks are defined in the widget (`{block footer}{/block}`) and their wrapper is left out by `n:ifcontent`, not by `n:ifset` with `{include}`: the Latte plugin of PhpStorm reports an `{include}` of a block that the file does not define. A block used in two branches is defined in one and included in the other.
- A condition or a value that may be `null` goes into an n:macro of Latte, not into a smart attribute `attr={…}` (the Latte Pro plugin of PhpStorm does not know smart attributes and reports a nullable value as "Print probably nullable type"): classes with a condition by `n:class` with a list of expressions (`n:class="form-check, $switch ? form-switch"`, a ternary without `: null` gives nothing), an attribute that may be `null` by `n:attr` (`n:attr="data-naja-history: $najaHistory"`, `null` leaves it out). `n:class` takes the expressions themselves, not an array in a variable (that prints `Array`). Everything else stays a smart attribute of Latte 3.1: classes as an array `class={["col-md-$columns", form-error]}` (not a string with `{$columns}` inside), a value that is never `null` as `id={$labelId}`, `aria-label={_'Close'}`.
- No long lines: a long class array or expression goes into `{var}` right above the tag that uses it (`{var $headerClass = […]}` then `<header class={$headerClass}>`), a variable stays next to its use, not at the top.
- No tag split over lines with a lone `>`: its attributes go into an array right above it, `{var $modalAttrs = [id: $id, tabindex: -1, …]}` then `<div n:attr="$modalAttrs">`; `n:attr` of Latte 3.1 formats them as smart attributes (`null` leaves out, `aria-*` and `data-*` get `"true"`/`"false"`), a text is translated by `('Close'|translate)`. In a loop the array is set inside `{foreach}`. Order in the array: plain attributes (`type`, `class`, `id`, `role`, …), then `aria-*`, then `data-*`.
- `{parameters}` and `{define}` with up to four parameters stay on one line (`{parameters array $flashes}`, `{define item, string $name, string $link}`); with five or more, one parameter per line with a trailing comma, the closing `}` on its own line.
- A block in an element stands on its own line (`<div n:ifcontent class="modal-footer">`, `{block footer}{/block}`, `</div>` on three lines), except inside an inline element where the spaces would show (`<a>` of a dropdown item).
- Comments: each part of the HTML gets a short one-line `{* … *}` above it with an empty line above the comment; above an `n:ifcontent` the comment says what it prevents (`{* footer: no empty bar with a border *}`).
- No `{capture}` of a block to test it: the Latte plugin of PhpStorm reports the captured variable as undefined; `n:ifcontent` on the element is enough (nested ones leave out an empty child and then its empty parent).
- `{match …}` cannot start an attribute value (Latte reads it as a tag): a map of values goes into `{var}` above.
- Texts go through `{_}`; the names of languages in `lang-switch` (an item of a dropdown, the only block of the widget) are not translated (written in their own language, with `lang` and `hreflang`).
- The look is compostrap: the classes of its modules (`modal-status`, `modal-confirm`, `toast-status`, `password-toggle`, `btn-group-segmented`); the package ships no CSS except `tom-select.scss`.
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

- Preserve backward compatibility unless the task explicitly permits a breaking change. Check callers and public signatures before changing behavior. A change of a widget reaches only new projects: an installed project keeps its copy (`drago-diff` shows the difference).
- Follow the existing PHP style: strict types, explicit parameter and return types, tabs for indentation, and single-quoted strings where practical. Match nearby code when a convention is unclear.
- Tests render through `render()` of `tests/bootstrap.php` with `WidgetDir` (`src/UI/Widget`) as the widget folder: `ControlStub` gives links as `/<destination>?<args>` and the forms by name, the translator marks texts as `[text]`, `isLinkCurrent()` is true for the language `cs`. Quote values like `"48rem"` in a test page, Latte does not read them unquoted.
- Update README examples and Composer metadata when a public API or supported requirement changes.
