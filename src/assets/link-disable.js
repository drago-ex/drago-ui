/** Disables an AJAX link (data-link-disable) after a click until its request ends, so it is not sent twice. */
export default class LinkDisableHandler {
	initialize(naja) {
		// the interaction of Naja comes only for an AJAX link, also one in a redrawn snippet
		naja.uiHandler.addEventListener('interaction', (event) => {
			const link = event.detail.element;
			// a request cancelled by another extension is not sent, the link stays as it is
			if (!link.matches('a[data-link-disable]') || event.defaultPrevented) {
				return;
			}

			if (link.classList.contains('disabled')) {
				// a link without the class btn can still be clicked
				event.preventDefault();
				return;
			}

			link.classList.add('disabled');
			link.setAttribute('aria-disabled', 'true');
		});

		naja.addEventListener('complete', () => {
			document.querySelectorAll('a[data-link-disable].disabled').forEach((link) => {
				link.classList.remove('disabled');
				link.removeAttribute('aria-disabled');
			});
		});
	}
}
