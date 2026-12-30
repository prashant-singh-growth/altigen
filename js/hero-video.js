/**
 * Altigen Digital — Hero Background Video Controls
 *
 * Wires the hero background video pause/play toggle button and respects
 * the user's reduced-motion preference across all templates with a hero video.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		var video = document.querySelector('video[data-hero="1"]');
		var toggleBtn = document.querySelector('[data-hero-toggle]');

		if (!video || !toggleBtn) {
			return;
		}

		var pauseIcon = toggleBtn.querySelector('.hero__icon-pause');
		var playIcon = toggleBtn.querySelector('.hero__icon-play');

		function setIconHidden(icon, shouldHide) {
			if (!icon) {
				return;
			}
			if (shouldHide) {
				icon.setAttribute('hidden', '');
			} else {
				icon.removeAttribute('hidden');
			}
		}

		function updateButtonState() {
			var isPaused = video.paused;
			toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
			toggleBtn.setAttribute(
				'aria-label',
				isPaused ? 'Play background video' : 'Pause background video'
			);
			setIconHidden(pauseIcon, isPaused);
			setIconHidden(playIcon, !isPaused);
		}

		if (
			window.matchMedia &&
			window.matchMedia('(prefers-reduced-motion: reduce)').matches
		) {
			video.pause();
		}

		updateButtonState();

		toggleBtn.addEventListener('click', function () {
			if (video.paused) {
				var playPromise = video.play();
				if (playPromise && typeof playPromise.catch === 'function') {
					playPromise.catch(function () {
						updateButtonState();
					});
				}
			} else {
				video.pause();
			}
			updateButtonState();
		});

		video.addEventListener('play', updateButtonState);
		video.addEventListener('pause', updateButtonState);
	});
})();
