<?php
/**
 * Reusable FAQ accordion section.
 *
 * Supports two layouts:
 * - 'split'    : Two-column intro + hairline accordion (homepage)
 * - 'centered' : Centered max-width 860px carded accordion (Schools & inner pages)
 *
 * @package Altigen_Digital
 *
 * @param array $args {
 *     @type string $id            Section HTML id. Defaults to 'faq'.
 *     @type string $title         Section heading.
 *     @type string $subtitle_html Optional safe HTML subtitle (used in split layout).
 *     @type string $layout        'split' or 'centered'. Defaults to 'centered'.
 *     @type array  $items         List of ['question' => string, 'answer' => safe HTML string].
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$altigen_faq_id       = isset( $args['id'] ) ? (string) $args['id'] : 'faq';
$altigen_faq_title_id = $altigen_faq_id . '-title';
$altigen_faq_title    = isset( $args['title'] ) ? (string) $args['title'] : '';
$altigen_faq_subtitle = isset( $args['subtitle_html'] ) ? (string) $args['subtitle_html'] : '';
$altigen_faq_layout   = ( isset( $args['layout'] ) && 'split' === $args['layout'] ) ? 'split' : 'centered';
$altigen_faq_items    = ( isset( $args['items'] ) && is_array( $args['items'] ) ) ? $args['items'] : array();

if ( empty( $altigen_faq_items ) ) {
	return;
}
?>
<section id="<?php echo esc_attr( $altigen_faq_id ); ?>" class="faq faq--<?php echo esc_attr( $altigen_faq_layout ); ?>" aria-labelledby="<?php echo esc_attr( $altigen_faq_title_id ); ?>">
	<div class="faq__inner">
		<?php if ( 'split' === $altigen_faq_layout ) : ?>
			<div class="faq__intro">
				<h2 id="<?php echo esc_attr( $altigen_faq_title_id ); ?>" class="faq__title"><?php echo esc_html( $altigen_faq_title ); ?></h2>
				<?php if ( $altigen_faq_subtitle ) : ?>
					<p class="faq__subtitle"><?php echo wp_kses_post( $altigen_faq_subtitle ); ?></p>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<h2 id="<?php echo esc_attr( $altigen_faq_title_id ); ?>" class="faq__title"><?php echo esc_html( $altigen_faq_title ); ?></h2>
		<?php endif; ?>

		<div class="faq__list">
			<?php foreach ( $altigen_faq_items as $altigen_faq_item ) : ?>
				<?php
				if ( empty( $altigen_faq_item['question'] ) || empty( $altigen_faq_item['answer'] ) ) {
					continue;
				}
				?>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php echo esc_html( $altigen_faq_item['question'] ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php echo wp_kses_post( $altigen_faq_item['answer'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
