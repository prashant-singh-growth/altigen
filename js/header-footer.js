/**
 * Altigen Digital — Header & Footer Interactions
 *
 * Keeps native <details> dropdowns and the mobile menu tidy by closing
 * sibling dropdowns and closing open panels on outside click or Escape.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var dropdowns = Array.prototype.slice.call(
			document.querySelectorAll('.site-header details.nav-dropdown')
		);
		var burger = document.querySelector('.site-header details.nav-burger');

		dropdowns.forEach(function (dropdown) {
			dropdown.addEventListener('toggle', function () {
				if (!dropdown.open) {
					return;
				}
				dropdowns.forEach(function (other) {
					if (other !== dropdown && other.open) {
						other.open = false;
					}
				});
			});
		});

		document.addEventListener('click', function (event) {
			dropdowns.forEach(function (dropdown) {
				if (dropdown.open && !dropdown.contains(event.target)) {
					dropdown.open = false;
				}
			});
			if (burger && burger.open && !burger.contains(event.target)) {
				burger.open = false;
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key !== 'Escape') {
				return;
			}
			dropdowns.forEach(function (dropdown) {
				dropdown.open = false;
			});
			if (burger) {
				burger.open = false;
			}
		});
	});
})();
