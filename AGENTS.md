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
- `src/UI/Backend/` (`Drago\UI\Backend\…`): the finished components of the administration, they stay in `vendor/`: `Menu` (the menu of the providers: `MenuArranger` puts the items in the saved `MenuOrder` of `Storage`; the controls `Menu/Sidebar` and `Menu/Editor`; the breadcrumb and the search read it too), `Breadcrumb`, `Search`, `Notification` (controls with their templates, the notifications also the service of the counts), `Dashboard` (`StatTile` and `Chart` of the home page of the administration, collected by `DashboardWidgets`), `Access` and `BaseControl`. Each area has its item (`MenuItem`, `Notification`, `StatTile` and `Chart`, `SearchResult`), the provider a package implements to add it, and the service collecting them (`Menu`, `Notifications`, `DashboardWidgets`, `Search`); a new area follows the same names. The app implements `MenuProvider`, `NotificationProvider`, `DashboardProvider`, `SearchProvider` (as `Backend/Demo` shows) and gets the controls of the layout by the trait `BackendLayout` (`use BackendLayout` in `BackendPresenter`: the components `sidebar`, `breadcrumb`, `search`, `notifications` and, after an AJAX request, the redraw of the bell, of the counts in the sidebar and of the snippet `message` with the toasts; the work before rendering is a closure in `onRender[]` of the inject method, as in `TranslatorAdapter` of drago-ex/translator, no method starting with `render`, Nette takes those as views).
- `src/assets/search.js`, `src/assets/menu-editor.js`: the scripts of the search and of the menu editor, exported by the npm package `drago-ui` as `drago-ui/search` and `drago-ui/menu-editor`.
- `resources/app`, `resources/assets`: copied into the project by `drago-install` (`composer.json` `extra.drago-tools.install.copy`), a file only when it is not there yet: the layout, `BackendPresenter`, `8.conf.neon` (registers the services and the factories of `src/UI/Backend`, which the `search` of the app does not find outside `%appDir%`), the pages `Admin`, `Menu`, `Demo`, the widgets in `Accessory/Widget` and `admin.js`/`admin.scss` with the widget scripts.
- `stubs/`: `App\Presentation\BasePresenter` and `BaseTemplate` of Drago Project, which `resources/app` extends, so the IDE and PHPStan (`scanDirectories`, it analyses `resources/app` too) know them; `export-ignore`, not in the package.
- `tests/`: Nette Tester; `bootstrap.php` holds the helpers (`render()`, `createUser()` a guest with an ACL, `createMenu()`), `tests/UI/*.phpt` render the widgets, `tests/Backend/*.phpt` test the menu, the search, the order and its storage.

## Key Parts
- The widgets lie in one folder, `app/Presentation/Accessory/Widget`, taken by their path relative to the template (`{embed '../Accessory/Widget/@dialog-modal.latte'}`). Their names start with the group of their meaning, so a listing sorts them into groups without subfolders: `dialog-` (`modal`, `offcanvas`, `dismiss`), `form` and `form-` (`password`, `tom-select`), `msg-` (`flash`, `toast`), `nav-` (`dropdown`, `tabs`, `lang-switch`). The general content of a page has no prefix (`box`, `table`). A new widget takes the prefix of its group, or none when it is general content. `Shared/` holds the parts imported only by other widgets (`close-button`, `status-icon`), never by a page.
- The widgets are a starting copy, kept at the scope that cms (the origin, `cms/app/Presentation/Accessory/Widget`) really uses: few parameters, fixed look. What a project misses, it adds to its own copy; do not add parameters "just in case". A fixed value (`data-bs-backdrop: static`, the toast delay) is written as a constant, not a parameter.
- The fields of the form widget take the name of the control (`{input $name}` finds it), except `checkboxList` and `radioList`, which loop over the items and take the control itself (`control: $form[tags]`), as the Bootstrap form template of Nette does: a `{define}` with declared parameters sees only its parameters and global variables, not the `$form` of `<form n:name>`, while the block of the page in the embed sees it. No helper function like `field()` is needed.
- A widget with blocks is embedded (`form`, `dialog-modal`, `dialog-offcanvas`, `nav-dropdown`, `nav-tabs`, `table`, `box`); `msg-flash` and `msg-toast` are included; `dialog-dismiss` and `nav-lang-switch` hold only `{define}` blocks (`dismiss-button`, `lang-switch`) and are imported, in an `{embed}` inside it (an embedded template does not see the imports of the page). `form` holds the fields `input`, `checkbox`, `checkboxList`, `radioList` and `submit`; `form-password` and `form-tom-select` (needs the script `tom-select.js`) are imported by the page in the embed of `form`, as in cms.
- The modal and offcanvas JS reads the payload of the `Drago\Component\Component` trait of drago-ex/component: `modal` or `offcanvas` with the element id, `close` to hide all. Keep both sides the same.
- `submit-disable.js` disables `[data-btn-submit]` (set by the block `submit`); `tom-select.js` finds `.select-tom` and `data-locked` (set by the block `tom-select`); the fields keep `form-error` on their column, the parent of the messages of Live Form Validation in Drago Project.

## Writing a Widget
- Header: a one-line `{* … *}` comment saying what the widget is and its blocks (`{* Modal; blocks title, body and footer. *}`). Parameters are documented in `readme.md`; Latte allows no comments inside `{parameters}`.
- Parameters by `{parameters}`: the widget sees only what it declares, a block of the page still sees all variables of the page. `{parameters}` takes a passed `null` as not passed and uses the default, so a value that can be switched off takes `false` when its default is not null.
- Blocks are defined in the widget (`{block footer}{/block}`) and their wrapper is left out by `n:ifcontent`, not by `n:ifset` with `{include}`: the Latte plugin of PhpStorm reports an `{include}` of a block that the file does not define. A block used in two branches is defined in one and included in the other.
- A condition or a value that may be `null` goes into an n:macro of Latte, not into a smart attribute `attr={…}` (the Latte Pro plugin of PhpStorm does not know smart attributes and reports a nullable value as "Print probably nullable type"): classes with a condition by `n:class` with a list of expressions (`n:class="form-check, $switch ? form-switch"`, a ternary without `: null` gives nothing), an attribute that may be `null` by `n:attr` (`n:attr="data-naja-history: $najaHistory"`, `null` leaves it out). `n:class` takes the expressions themselves, not an array in a variable (that prints `Array`). Everything else stays a smart attribute of Latte 3.1: classes as an array `class={["col-md-$columns", form-error]}` (not a string with `{$columns}` inside), a value that is never `null` as `id={$labelId}`, `aria-label={='Close'|translate}`.
- No long lines: a long class array or expression goes into `{var}` right above the tag that uses it (`{var $headerClass = […]}` then `<header class={$headerClass}>`), a variable stays next to its use, not at the top.
- A tag that does not fit on one line is split: `<tag` alone, then one attribute per line indented one level, the `>` on a line of its own aligned with `<tag` (the default of Prettier; an attribute is added or removed without moving the `>`); an empty element closes there too (`></button>`). Its content starts on the next line, one level in, as in any element; inside an inline element where the spaces would show the content follows the `>` at once (`>{$label}</a>`). Order of the attributes: `n:` macros (`n:if`, `n:snippet`, `n:href`, `n:attr`), plain attributes (`type`, `class`, `id`, `role`, …), then `aria-*`, then `data-*`.
  ```latte
  <button
  	type="button"
  	class="navbar-icon"
  	aria-label="{='Search'|translate}"
  	data-bs-toggle="modal"
  	data-bs-target="#search"
  >
  	<i class="bi bi-search" aria-hidden="true"></i>
  </button>
  ```
- `{parameters}` and `{define}` with up to four parameters stay on one line (`{parameters array $flashes}`, `{define item, string $name, string $link}`); with five or more, one parameter per line with a trailing comma, the closing `}` on its own line.
- A block in an element stands on its own line (`<div n:ifcontent class="modal-footer">`, `{block footer}{/block}`, `</div>` on three lines), except inside an inline element where the spaces would show (`<a>` of a dropdown item).
- Comments, as Nette recommends: only what the code does not say itself, a reason or a non-obvious behavior, short and in English; no comment that names a part of the HTML or repeats a signature, no mention of compostrap or of other packages where it adds nothing. PHP: a class gets a one-sentence description (then an empty line and `@property-read`), a method a docblock only for a non-obvious behavior (`Returns …`, `Checks whether …`) or a type PHP cannot express (`@param list<MenuItem> $children`, `@return array<string, int>`), a parameter a note only for a format (`presenter destination`, `Bootstrap Icons class (bi-newspaper)`). Latte: a widget has a one-line header with its purpose and blocks, a page or a component template none; inside, a `{* … *}` only for a reason (`{* set before the page is drawn, so nothing flashes *}`). NEON: a `#` comment only for what the configuration does not show.
- No `{capture}` of a block to test it: the Latte plugin of PhpStorm reports the captured variable as undefined; `n:ifcontent` on the element is enough (nested ones leave out an empty child and then its empty parent).
- `{match …}` cannot start an attribute value (Latte reads it as a tag): a map of values goes into `{var}` above.
- Texts go through the filter `translate`: a text as `{='Close'|translate}`, a variable as `{$label|translate}`, in an expression `('Close'|translate)`; no `{_}` tags; the names of languages in `lang-switch` (an item of a dropdown, the only block of the widget) are not translated (written in their own language, with `lang` and `hreflang`).
- The look is compostrap: the classes of its modules (`modal-status`, `modal-confirm`, `toast-status`, `password-toggle`, `btn-group-segmented`); the package ships no CSS except `tom-select.scss`.
- Every new widget gets tests in `tests/UI` and a section in `readme.md`; `TemplateTest` compiles every widget and every template of the components.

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
- Tests render through `render()` of `tests/bootstrap.php` with `WidgetDir` (`resources/app/Presentation/Accessory/Widget`) as the folder of the page, so a test takes a widget as `{embed '@box.latte'}`: `ControlStub` gives links as `/<destination>?<args>` and the forms by name, the translator marks texts as `[text]`, `isLinkCurrent()` is true for the language `cs`. Quote values like `"48rem"` in a test page, Latte does not read them unquoted.
- Update README examples and Composer metadata when a public API or supported requirement changes.
