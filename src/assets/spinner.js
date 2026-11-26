import { Spinner } from 'compostrap/spinner';

/**
 * Shows a spinner of compostrap while a Naja request runs: a line at the top of the window, or a dark overlay that
 * stops clicks for a link or a form with data-spinner="overlay" (or the option spinner: 'overlay' of a request).
 */
export default class SpinnerHandler {
	initialize(naja) {
		const spinners = { line: new Spinner(), overlay: new Spinner({ overlay: true }) };
		const spinner = (options) => spinners[options?.spinner] ?? spinners.line;

		// the element is a link, a form or its submit button
		naja.uiHandler.addEventListener('interaction', (event) => {
			const { element, options } = event.detail;
			options.spinner ??= element.dataset.spinner ?? element.form?.dataset.spinner;
		});

		naja.addEventListener('start', (event) => spinner(event.detail.options).show());
		naja.addEventListener('complete', (event) => spinner(event.detail.options).hide());
	}
}
