// these JS + SCSS will be automatically available after installing the package
import naja from 'naja';
import 'bootstrap';
import { registerNajaExtensions } from './core/base.js';
import { Sidebar, SidebarMenu, ThemeSwitcher } from 'compostrap';
import { MenuEditor } from './core/menu-editor.js';
import { Search } from './core/search.js';

// drago-ex/application: shows the toasts of the flash messages, also the ones appended after an AJAX request
import { ToastHandler } from 'drago-application';

// compostrap: the charts of the dashboard (needs chart.js)
import { Charts } from 'compostrap/chart';

// icons of the menu (Bootstrap Icons, also the arrows of the submenus)
import 'bootstrap-icons/font/bootstrap-icons.css';

// page styles
import './admin.scss';

// the sidebar: the toggle below md, the compact sidebar and the submenus; the theme of the user menu; the charts;
// the menu editor; the search dialog (Ctrl+K)
document.addEventListener('DOMContentLoaded', () => {
	Sidebar.init();
	SidebarMenu.init();
	new ThemeSwitcher().initialize();
	Charts.init();
	MenuEditor.init(document, naja);
	Search.init(naja);
});

// a redrawn sidebar (after the editor saves) and a redrawn editor are bound again
naja.snippetHandler.addEventListener('afterUpdate', (event) => {
	SidebarMenu.init();
	MenuEditor.init(event.detail.snippet, naja);
});

registerNajaExtensions(
	ToastHandler,
);
