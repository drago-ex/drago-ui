import TomSelect from 'tom-select';

/** Turns the selects of the tom-select widget (.select-tom) into Tom Select, also in snippets; data-locked locks it. */
export default class TomSelectHandler {
	initialize(naja) {
		const init = (root) => {
			root.querySelectorAll('.select-tom').forEach((select) => {
				// Tom Select throws when an element is initialized twice, e.g. in an appended snippet
				if (select.tomselect) {
					return;
				}

				const locked = select.hasAttribute('data-locked');
				// the list closes after a choice, so it does not cover the fields below; typing or a click opens it again
				const tom = new TomSelect(select, {
					plugins: locked ? [] : ['remove_button'],
					closeAfterSelect: true,
				});
				if (locked) {
					tom.lock();
				}
			});
		};

		init(document);
		naja.snippetHandler.addEventListener('afterUpdate', (e) => init(e.detail.snippet));
	}
}
