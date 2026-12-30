<?php
/**
 * Reusable hero background video pause/play toggle button.
 *
 * Wired by js/hero-video.js.
 *
 * @package Altigen_Digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<button class="hero__pause-btn" type="button" data-hero-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause background video', 'altigen-digital' ); ?>">
	<svg class="hero__icon-pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
		<rect x="6" y="5" width="4" height="14"></rect>
		<rect x="14" y="5" width="4" height="14"></rect>
	</svg>
	<svg class="hero__icon-play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" hidden>
		<polygon points="7 4 20 12 7 20 7 4"></polygon>
	</svg>
</button>
