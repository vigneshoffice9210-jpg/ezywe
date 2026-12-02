/* EzyWe LMS admin: tabs + repeaters. */
(function () {
	'use strict';
	document.addEventListener('click', function (e) {
		var tab = e.target.closest('.ezl-tab');
		if (tab) {
			var box = tab.closest('.ezl-box');
			box.querySelectorAll('.ezl-tab').forEach(function (t) { t.classList.toggle('is-active', t === tab); });
			box.querySelectorAll('.ezl-panel').forEach(function (p) { p.classList.toggle('is-active', p.dataset.panel === tab.dataset.tab); });
			return;
		}
		var rep = e.target.closest('.ezl-repeater');
		if (!rep) { return; }
		var rows = rep.querySelector('.ezl-rows');
		if (e.target.closest('.ezl-add')) {
			var tpl = rep.querySelector('template').innerHTML.replace(/__i__/g, String(Date.now()));
			rows.insertAdjacentHTML('beforeend', tpl);
			var added = rows.lastElementChild;
			var first = added.querySelector('input,textarea');
			if (first) { first.focus(); }
		}
		var row = e.target.closest('.ezl-row');
		if (row && e.target.closest('.ezl-remove')) {
			if (window.confirm('Remove this item?')) { row.remove(); }
		}
		if (row && e.target.closest('.ezl-up') && row.previousElementSibling) {
			rows.insertBefore(row, row.previousElementSibling);
		}
		if (row && e.target.closest('.ezl-down') && row.nextElementSibling) {
			rows.insertBefore(row.nextElementSibling, row);
		}
		number(rep);
	});
	function number(rep) {
		rep.querySelectorAll('.ezl-rows > .ezl-row').forEach(function (r, i) {
			var n = r.querySelector('.ezl-row__num');
			var t = r.querySelector('input[type=text]');
			if (n) { n.textContent = '#' + (i + 1) + (t && t.value ? ' — ' + t.value : ''); }
		});
	}
	document.addEventListener('input', function (e) {
		var rep = e.target.closest('.ezl-repeater');
		if (rep) { number(rep); }
	});
	document.querySelectorAll('.ezl-repeater').forEach(number);
})();
