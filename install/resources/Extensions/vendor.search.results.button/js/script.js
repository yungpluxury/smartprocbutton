(function () {
	var allowedTypes = Array.isArray(window.vendorSearchResultsAllowedTypes) ? window.vendorSearchResultsAllowedTypes : [];
	var TARGET_SELECTOR_PREFIX = '#crmtypeitemlist';

	function getDealIdFromUrl() {
		var m = location.pathname.match(/\/crm\/deal\/details\/(\d+)\/?/);
		return m ? m[1] : null;
	}

	function openResultsForDeal(passedTypeId) {
		var dealId = getDealIdFromUrl();
		if (!dealId) return;
		var typeId = passedTypeId || (allowedTypes.length ? String(allowedTypes[0]) : null);
		if (!typeId) return;
		var base = location.origin || (location.protocol + '//' + location.host);
		var url = base + '/crm/type/' + encodeURIComponent(typeId) + '/list/category/0/?apply_filter=Y&PARENT_ID_2=' + encodeURIComponent(dealId);
		var w = window.open(url, '_blank');
		if (w) w.opener = null;
	}

	function appendButton(container, typeId) {
		if (container.querySelector('[data-added="custom-ui-btn"]')) return;

		var btn = document.createElement('button');
		btn.className = 'ui-btn ui-btn-success-light';
		var byType = (window.vendorSearchResultsButtonTextByType && typeof window.vendorSearchResultsButtonTextByType === 'object') ? window.vendorSearchResultsButtonTextByType : null;
		var baseText = 'Открыть результаты';
		var typeText = byType && Object.prototype.hasOwnProperty.call(byType, String(typeId)) && typeof byType[String(typeId)] === 'string' && byType[String(typeId)].trim() !== '' ? byType[String(typeId)] : baseText;
		btn.textContent = typeText;
		btn.setAttribute('data-added', 'custom-ui-btn');
		btn.addEventListener('click', function(){ openResultsForDeal(String(typeId)); });
		container.appendChild(btn);
	}

	function tryAttach() {
		var attached = false;
		for (var i = 0; i < allowedTypes.length; i++) {
			var typeId = String(allowedTypes[i]);
			var selector = TARGET_SELECTOR_PREFIX + typeId + 'parent_2_toolbar';
			var el = document.querySelector(selector);
			if (el) {
				appendButton(el, typeId);
				attached = true;
			}
		}
		return attached;
	}

	if (tryAttach()) return;

	var observer = new MutationObserver(function () {
		tryAttach();
	});

	observer.observe(document.documentElement || document.body, {
		childList: true,
		subtree: true
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			tryAttach();
		}, { once: true });
	} else {
		tryAttach();
	}
})();



