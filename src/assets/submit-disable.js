/** Disables the submit buttons (data-btn-submit) of an AJAX form while it is being sent. */
export default class SubmitDisableHandler {
	initialize(naja) {
		// the interaction of Naja comes only for an AJAX form, also one in a redrawn snippet; the validation of Nette
		// runs before and cancels it for an invalid form, which then sends nothing and keeps its buttons
		naja.uiHandler.addEventListener('interaction', (event) => {
			const { element } = event.detail;
			const form = element instanceof HTMLFormElement ? element : element.form;
			if (!form || event.defaultPrevented) {
				return;
			}

			form.querySelectorAll('[data-btn-submit]:not(:disabled)').forEach((button) => {
				button.disabled = true;
				button.dataset.submitDisabled = '';
			});
		});

		// buttons of a form that was not redrawn (server-side errors, failed request) must work again; a button
		// disabled by the server stays as it is
		naja.addEventListener('complete', () => {
			document.querySelectorAll('[data-submit-disabled]').forEach((button) => {
				button.disabled = false;
				delete button.dataset.submitDisabled;
			});
		});
	}
}
