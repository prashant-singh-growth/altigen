/**
 * Altigen Digital — Homepage Interactions
 *
 * Wires the hero background video pause/play toggle button and respects
 * the user's reduced-motion preference.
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

		function updateButtonState() {
			var isPaused = video.paused;
			toggleBtn.setAttribute(
				'aria-label',
				isPaused ? 'Play background video' : 'Pause background video'
			);
			if (pauseIcon) {
				pauseIcon.hidden = isPaused;
			}
			if (playIcon) {
				playIcon.hidden = !isPaused;
			}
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
