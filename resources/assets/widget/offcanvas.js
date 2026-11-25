import { Offcanvas } from 'bootstrap';

// a panel, also a responsive one (offcanvas-lg is a panel only below its breakpoint)
const selector = '.offcanvas, .offcanvas-sm, .offcanvas-md, .offcanvas-lg, .offcanvas-xl, .offcanvas-xxl';

/** Shows the offcanvas whose id the server sends in payload.offcanvas, hides every open one on payload.close. */
export default class OffcanvasHandler {
	initialize(naja) {
		naja.addEventListener('complete', ({ detail: { payload } }) => {
			if (payload?.offcanvas) {
				const el = document.getElementById(payload.offcanvas);
				const panel = el?.matches(selector) ? el : el?.querySelector(selector);
				if (panel) {
					Offcanvas.getOrCreateInstance(panel).show();
				}
			}

			if (payload?.close) {
				document.querySelectorAll('.show:is(' + selector + ')').forEach((panel) => Offcanvas.getInstance(panel)?.hide());
			}
		});
	}
}
