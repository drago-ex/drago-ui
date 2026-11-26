import { Dropdown } from 'bootstrap';

/** Toggles dropdowns by their own click handler, also in snippets, and closes the other open ones first. */
export default class DropdownHandler {
	initialize(naja) {
		initDropdowns(document);
		naja.snippetHandler.addEventListener('afterUpdate', (e) => initDropdowns(e.detail.snippet));
	}
}

export function initDropdowns(root = document) {
	root.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((toggle) => {
		if (toggle.dataset.dropdownInitialized) {
			return;
		}

		toggle.dataset.dropdownInitialized = '1';
		toggle.addEventListener('click', (event) => {
			event.preventDefault();
			event.stopPropagation();

			if (!toggle.classList.contains('show')) {
				document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach((other) => {
					if (other !== toggle) {
						Dropdown.getInstance(other)?.hide();
					}
				});
			}

			Dropdown.getOrCreateInstance(toggle).toggle();
		});
	});
}
