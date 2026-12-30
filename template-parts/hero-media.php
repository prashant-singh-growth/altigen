<?php
/**
 * Reusable hero background video and overlay layers.
 *
 * @package Altigen_Digital
 *
 * @param array $args {
 *     Optional arguments.
 *
 *     @type string $video_path     Theme-relative path to the MP4 video.
 *     @type string $poster_path    Theme-relative path to the poster image.
 *     @type bool   $bottom_overlay Whether to render the bottom fade overlay.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$altigen_video_path     = isset( $args['video_path'] ) ? (string) $args['video_path'] : '';
$altigen_poster_path    = isset( $args['poster_path'] ) ? (string) $args['poster_path'] : '';
$altigen_bottom_overlay = ! empty( $args['bottom_overlay'] );

if ( ! $altigen_video_path ) {
	return;
}
?>
<video
	class="hero__video"
	data-hero="1"
	src="<?php echo esc_url( altigen_digital_asset_url( $altigen_video_path ) ); ?>"
	<?php if ( $altigen_poster_path ) : ?>
		poster="<?php echo esc_url( altigen_digital_asset_url( $altigen_poster_path ) ); ?>"
	<?php endif; ?>
	autoplay
	muted
	loop
	playsinline
	tabindex="-1"
	aria-hidden="true"
></video>
<div class="hero__overlay-side" aria-hidden="true"></div>
<?php if ( $altigen_bottom_overlay ) : ?>
	<div class="hero__overlay-bottom" aria-hidden="true"></div>
<?php endif; ?>
