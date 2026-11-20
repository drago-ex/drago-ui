/**
 * MenuEditor: the page where the administrator puts the menu in order (MenuEditorControl), as "Menu of the
 * administration" of compostrap.
 *
 * The items are moved by SortableList of compostrap (the sections share the group "menu", a group holds a nested
 * list); a change enables Save, which posts the whole order as JSON in the field `layout`; the server redraws the
 * editor and the sidebar.
 */
import { SortableList } from 'compostrap';

const Version = 1;

export class MenuEditor {
	static _naja = null;

	/** Binds the editors in the element (the page or a redrawn snippet). */
	static init(root = document, naja = window.naja) {
		this._naja = naja ?? this._naja;
		SortableList.init();

		const editors = root.matches?.('[data-menu-editor]')
			? [root]
			: root.querySelectorAll?.('[data-menu-editor]') ?? [];

		editors.forEach((editor) => {
			if (editor.dataset.menuEditorBound !== 'true') {
				editor.dataset.menuEditorBound = 'true';
				this._bind(editor);
			}
		});
	}

	/** The order as the server reads it (MenuLayout::fromArray). */
	static serialize(editor) {
		const layout = { version: Version, order: {} };
		editor.querySelectorAll('[data-menu-section]').forEach((list) => {
			layout.order[list.dataset.menuSection] = SortableList.serialize(list);
		});

		return layout;
	}

	static _bind(editor) {
		const save = () => editor.querySelector('[data-menu-save]');
		editor.addEventListener('change.bs.sortable', () => save().disabled = false);
		editor.addEventListener('click', (event) => {
			const button = event.target.closest('[data-menu-save]');
			if (!button || !editor.contains(button)) {
				return;
			}

			button.disabled = true;
			const data = new FormData();
			data.append('layout', JSON.stringify(this.serialize(editor)));
			this._naja.makeRequest('POST', editor.dataset.saveUrl, data, { history: false })
				.catch(() => button.disabled = false);
		});
	}
}
