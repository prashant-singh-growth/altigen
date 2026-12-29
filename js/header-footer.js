/**
 * Altigen Digital — Header & Footer Interactions
 *
 * Keeps native <details> dropdowns and mobile accordion groups mutually
 * exclusive (only one open at a time), syncs ARIA states, and closes open
 * panels on outside click, link selection, resize, or Escape.
 */
(function () {
	'use strict';

	function syncExpanded(detailsEl, isBurger) {
		var summary = detailsEl.querySelector(':scope > summary');
		if (!summary) {
			return;
		}
		var isOpen = detailsEl.open;
		summary.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		if (isBurger) {
			summary.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
		}
	}

	function bindExclusiveGroup(items) {
		function closeOthers(active) {
			items.forEach(function (item) {
				if (item !== active && item.open) {
					item.open = false;
					syncExpanded(item, false);
				}
			});
		}

		items.forEach(function (item) {
			var summary = item.querySelector(':scope > summary');
			syncExpanded(item, false);

			if (summary) {
				summary.addEventListener('click', function () {
					// If this item is about to open, immediately close siblings.
					if (!item.open) {
						closeOthers(item);
					}
				});
			}

			item.addEventListener('toggle', function () {
				syncExpanded(item, false);
				if (item.open) {
					closeOthers(item);
				}
			});
		});

		return closeOthers;
	}

	function initHeader() {
		var header = document.querySelector('.site-header');
		if (!header) {
			return;
		}

		var dropdowns = Array.prototype.slice.call(
			header.querySelectorAll('details.nav-dropdown')
		);
		var burger = header.querySelector('details.nav-burger');
		var mobileGroups = burger
			? Array.prototype.slice.call(burger.querySelectorAll('details.nav-burger__group'))
			: [];

		bindExclusiveGroup(dropdowns);
		bindExclusiveGroup(mobileGroups);

		function closeMobileGroups() {
			mobileGroups.forEach(function (group) {
				if (group.open) {
					group.open = false;
					syncExpanded(group, false);
				}
			});
		}

		function closeAllDropdowns() {
			dropdowns.forEach(function (dropdown) {
				if (dropdown.open) {
					dropdown.open = false;
					syncExpanded(dropdown, false);
				}
			});
		}

		function closeBurger() {
			if (burger && burger.open) {
				burger.open = false;
				syncExpanded(burger, true);
				closeMobileGroups();
			}
		}

		if (burger) {
			syncExpanded(burger, true);
			burger.addEventListener('toggle', function () {
				syncExpanded(burger, true);
				if (burger.open) {
					closeAllDropdowns();
				} else {
					closeMobileGroups();
				}
			});

			burger.querySelectorAll('.nav-burger__panel a').forEach(function (link) {
				link.addEventListener('click', closeBurger);
			});
		}

		dropdowns.forEach(function (dropdown) {
			dropdown.querySelectorAll('.nav-dropdown__panel a').forEach(function (link) {
				link.addEventListener('click', closeAllDropdowns);
			});
		});

		document.addEventListener('click', function (event) {
			dropdowns.forEach(function (dropdown) {
				if (dropdown.open && !dropdown.contains(event.target)) {
					dropdown.open = false;
					syncExpanded(dropdown, false);
				}
			});
			if (burger && burger.open && !burger.contains(event.target)) {
				closeBurger();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key !== 'Escape') {
				return;
			}
			dropdowns.forEach(function (dropdown) {
				if (dropdown.open) {
					var wasInside = dropdown.contains(document.activeElement);
					dropdown.open = false;
					syncExpanded(dropdown, false);
					if (wasInside) {
						var summary = dropdown.querySelector(':scope > summary');
						if (summary) {
							summary.focus();
						}
					}
				}
			});
			if (burger && burger.open) {
				var openGroup = mobileGroups.find(function (g) {
					return g.open && g.contains(document.activeElement);
				});
				if (openGroup) {
					openGroup.open = false;
					syncExpanded(openGroup, false);
					var groupSummary = openGroup.querySelector(':scope > summary');
					if (groupSummary) {
						groupSummary.focus();
					}
					return;
				}
				var wasInsideBurger = burger.contains(document.activeElement);
				closeBurger();
				if (wasInsideBurger) {
					var burgerSummary = burger.querySelector(':scope > summary');
					if (burgerSummary) {
						burgerSummary.focus();
					}
				}
			}
		});

		var tabletQuery = window.matchMedia ? window.matchMedia('(min-width: 1025px)') : null;
		if (tabletQuery) {
			var onViewportChange = function (e) {
				if (e.matches) {
					closeBurger();
				} else {
					closeAllDropdowns();
				}
			};
			if (typeof tabletQuery.addEventListener === 'function') {
				tabletQuery.addEventListener('change', onViewportChange);
			} else if (typeof tabletQuery.addListener === 'function') {
				tabletQuery.addListener(onViewportChange);
			}
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initHeader);
	} else {
		initHeader();
	}
})();
