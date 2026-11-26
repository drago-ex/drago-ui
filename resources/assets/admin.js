import naja from 'naja';
import 'bootstrap';
import { registerNajaExtensions } from './core/base.js';
import { Sidebar, SidebarMenu, ThemeSwitcher } from 'compostrap';
import { Charts } from 'compostrap/chart';
import { ToastHandler } from 'drago-application';
import { MenuEditor } from 'drago-ui/menu-editor';
import { Search } from 'drago-ui/search';
import { ModalHandler, OffcanvasHandler, SubmitDisableHandler, TomSelectHandler } from 'drago-ui/widget';
import 'bootstrap-icons/font/bootstrap-icons.css';
import './admin.scss';

document.addEventListener('DOMContentLoaded', () => {
	Sidebar.init();
	SidebarMenu.init();
	new ThemeSwitcher().initialize();
	Charts.init();
	MenuEditor.init(document, naja);
	Search.init(naja);
});

// a redrawn sidebar and editor are bound again
naja.snippetHandler.addEventListener('afterUpdate', (event) => {
	SidebarMenu.init();
	MenuEditor.init(event.detail.snippet, naja);
});

registerNajaExtensions(
	ToastHandler,
	ModalHandler,
	OffcanvasHandler,
	SubmitDisableHandler,
	TomSelectHandler,
);
