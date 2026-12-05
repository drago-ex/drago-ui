# Plan

Changes planned across the drago-ex packages, to be done once drago-ui is finished. Each section is one task; it
says what to change, in which order and why. Remove a section when it is done.

## Base control: one class in drago-ex/application

drago-ui has its own `Drago\UI\Backend\BaseControl` and drago-ex/application has `Drago\Application\UI\ExtraControl`;
both solve the translator of a control, each in another way:

- `ExtraControl` has a public `$translator` that someone has to fill by hand: in cms the presenter does
  `$control->translator = $this->getTranslator()` (Blog, Gallery, Page) and every control calls
  `$template->setTranslator($this->translator)` itself (about 5 places).
- `BaseControl` does it on its own: it takes the translator of the presenter and gives it to the template in
  `createTemplate()` (`TranslatorAdapter` of drago-ex/translator sets it only to the template of the presenter).

Move the behavior of `BaseControl` into `ExtraControl` and drop `BaseControl`.

### 1. drago-ex/application (release first)

- `ExtraControl`: the translator is the property when it is set, otherwise the one of the presenter
  (`method_exists($presenter, 'getTranslator')`, as `BaseControl::getTranslator()` does now).
- `ExtraControl::createTemplate()`: sets that translator to the template of the control, as
  `BaseControl::createTemplate()` does now.
- `translate()` stays as it is (it already handles parameters by `vsprintf`, without them it returns the message).
- `ExtraTemplate`: keep all its variables. Nette fills the default variables only into properties the template
  class declares (`property_exists` in `TemplateFactory::injectDefaultVariables()`), so a template with `$flashes`
  only would lose `$user`, `$basePath`, `$presenter` and `$control`, which the layout and the templates of the
  components use. Add a class comment: it is a copy of Nette's `DefaultTemplate`, which is `final`, so a template
  of a project cannot extend it.
- `Flashes`: keep. Add a class comment: it is only the shape of a flash message for `{varType}` in the widgets and
  the IDE; at runtime the messages are `stdClass`, the class is never created.
- Tests: a control without a set translator gets the one of the presenter, in `translate()` and in its template.
- Remove the assets: `ToastHandler` moved into drago-ui (`src/assets/toast.js`, `drago-ui/widget`), so drop
  `src/assets` (`bootstrap-toast.js`, `index.js`) and `package.json` with its exports; drago-ex/project and the
  projects remove `"drago-application": "file:vendor/drago-ex/application"` from their `package.json`.

### 2. drago-ui

- `composer.json`: require drago-ex/application in the released version (the widgets `@msg-flash` and `@msg-toast`
  already type `Drago\Application\UI\Flashes` without it).
- The controls of `src/UI/Backend` (Sidebar, Breadcrumb, Search, Notification, Menu Editor) extend `ExtraControl`;
  delete `src/UI/Backend/BaseControl.php`.
- `stubs/BaseTemplate.php` extends `ExtraTemplate` (only `$lang` stays in it).
- `AGENTS.md`: remove `BaseControl` from the layout, note the dependency.
- Run `composer tester` and `composer phpstan`; check the admin of project-test (translated sidebar, search,
  notifications, menu editor).

### 3. cms

- Remove the hand-made translator: `$control->translator = $this->getTranslator()` in the presenters and
  `$template->setTranslator($this->translator)` in the controls.

## drago-ex/component: end of the package

The PHP part moved into drago-ui as the trait `Drago\UI\Dialog` (`src/UI/Dialog.php`); the assets, the scripts and
the Latte templates are already in drago-ui (`src/assets`, the widgets `@dialog-*` and `@nav-*`). The
interfaces `ModalHandle` and `OffcanvasHandle` were left out: Nette does not read `#[Requires]` on a method of an
interface, each signal has to carry it (and its privilege attribute of drago-ex/permission) itself.

### 1. cms

Switch to the trait (about 30 places), then remove drago-ex/component from `composer.json`:

| drago-ex/component | drago-ui |
|---|---|
| `use Drago\Component\Component` | `use Drago\UI\Dialog` |
| `getUniqueIdComponent($name)` | `getDialogId($name)` |
| `modalComponent($snippet)` | `openModal($snippet)` |
| `offCanvasComponent($snippet)` | `openOffcanvas($snippet)` |
| `closeComponent()` | `closeDialogs()` |
| `payload->offcanvas = getUniqueIdComponent(self::Comments)` (`ArticleControl`) | `openOffcanvas(name: self::Comments)` |
| `implements ModalHandle, OffcanvasHandle` | drop |

The id gets a hyphen (`articles-modal` instead of `articlesmodal`); templates take it from `getDialogId()` as well,
so nothing else changes. `payload->close` is `true` instead of `'close'`; the scripts test only that it is set.

### 2. drago-ex/component

Once no project needs it: mark the package abandoned on Packagist with drago-ex/drago-ui as the replacement, or
remove it.
