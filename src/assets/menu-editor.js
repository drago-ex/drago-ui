/**
 * Menu editor: a change enables Save, which posts the whole order as JSON in the field `order`.
 */
import { SortableList } from 'compostrap';

const Version = 1;

export class MenuEditor {
	static _naja = null;

	/** Binds the editors in the page or in a redrawn snippet. */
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

	/** Returns the order in the shape of MenuOrder::fromArray(). */
	static serialize(editor) {
		const order = { version: Version, order: {} };
		editor.querySelectorAll('[data-menu-section]').forEach((list) => {
			order.order[list.dataset.menuSection] = SortableList.serialize(list);
		});

		return order;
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
			data.append('order', JSON.stringify(this.serialize(editor)));
			this._naja.makeRequest('POST', editor.dataset.saveUrl, data, { history: false })
				.catch(() => button.disabled = false);
		});
	}
}
