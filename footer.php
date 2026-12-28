<?php
/**
 * Footer template for Altigen Digital.
 *
 * @package Altigen_Digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$altigen_logo_url = altigen_digital_asset_url( 'assets/images/logo-light.webp' );
?>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__grid">
				<div class="site-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<img src="<?php echo esc_url( $altigen_logo_url ); ?>" alt="<?php esc_attr_e( 'Altigen, back to the homepage', 'altigen-digital' ); ?>" class="site-footer__logo">
					</a>
					<p class="site-footer__tagline"><?php esc_html_e( 'Every customer served.', 'altigen-digital' ); ?></p>
					<p class="site-footer__address">
						39899 Balentine Drive, Ste 112<br>
						Newark, CA 94560
					</p>
					<p class="site-footer__contact">
						<a class="site-footer__phone" href="tel:+14085979000">+1 408-597-9000</a><br>
						<a class="site-footer__email" href="mailto:sales@altigen.com">sales@altigen.com</a>
					</p>
					<p class="site-footer__social">
						<a href="https://www.linkedin.com/company/altigen-technologies" target="_blank" rel="noopener"><?php esc_html_e( 'LinkedIn', 'altigen-digital' ); ?></a>
						<a href="https://www.youtube.com/@altigentechnologies" target="_blank" rel="noopener"><?php esc_html_e( 'YouTube', 'altigen-digital' ); ?></a>
					</p>
				</div>

				<div class="site-footer__col">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Industries', 'altigen-digital' ); ?></h2>
					<ul class="site-footer__list">
						<li><a href="<?php echo esc_url( home_url( '/schools/' ) ); ?>"><?php esc_html_e( 'Schools', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/banks-credit-unions/' ) ); ?>"><?php esc_html_e( 'Banks & Credit Unions', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/government/' ) ); ?>"><?php esc_html_e( 'Government', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/enterprise/' ) ); ?>"><?php esc_html_e( 'Enterprise', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/all-industries/' ) ); ?>"><?php esc_html_e( 'All other industries', 'altigen-digital' ); ?></a></li>
					</ul>
				</div>

				<div class="site-footer__col">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Products', 'altigen-digital' ); ?></h2>
					<ul class="site-footer__list">
						<li><a href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>"><?php esc_html_e( 'AI Voice Agents (CoreInteract)', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/coreengage/' ) ); ?>"><?php esc_html_e( 'Contact Center (CoreEngage)', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/teams-phone/' ) ); ?>"><?php esc_html_e( 'Microsoft Teams calling', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>"><?php esc_html_e( 'MaxCloud', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/call-analytics/' ) ); ?>"><?php esc_html_e( 'Call Analytics', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/custom-solutions/' ) ); ?>"><?php esc_html_e( 'Custom Solutions', 'altigen-digital' ); ?></a></li>
					</ul>
				</div>

				<div class="site-footer__col">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Resources', 'altigen-digital' ); ?></h2>
					<ul class="site-footer__list">
						<li><a href="<?php echo esc_url( home_url( '/resources/' ) ); ?>"><?php esc_html_e( 'Resources hub', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/customer-stories/' ) ); ?>"><?php esc_html_e( 'Customer stories', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/compare/' ) ); ?>"><?php esc_html_e( 'Compare options', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/altigen-at-a-glance/' ) ); ?>"><?php esc_html_e( 'Altigen at a glance', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/trust-center/' ) ); ?>"><?php esc_html_e( 'Trust Center', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/for-it/' ) ); ?>"><?php esc_html_e( 'How it works, for IT', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>"><?php esc_html_e( 'Not sure? 4 questions', 'altigen-digital' ); ?></a></li>
					</ul>
				</div>

				<div class="site-footer__col">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Company', 'altigen-digital' ); ?></h2>
					<ul class="site-footer__list">
						<li><a href="<?php echo esc_url( home_url( '/company/' ) ); ?>"><?php esc_html_e( 'About Altigen', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/existing-customers/' ) ); ?>"><?php esc_html_e( 'Max customers', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>"><?php esc_html_e( 'Partners', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/company/#investors' ) ); ?>"><?php esc_html_e( 'Investors', 'altigen-digital' ); ?></a></li>
						<li><a href="https://altigen.com/careers/" target="_blank" rel="noopener"><?php esc_html_e( 'Careers', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/support/' ) ); ?>"><?php esc_html_e( 'Support', 'altigen-digital' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'altigen-digital' ); ?></a></li>
					</ul>
				</div>
			</div>

			<div class="site-footer__bottom">
				<p class="site-footer__copyright">
					<?php
					printf(
						/* translators: %s: current year */
						esc_html__( '© %s Altigen Technologies · OTCQB: ATGN', 'altigen-digital' ),
						esc_html( wp_date( 'Y' ) )
					);
					?>
				</p>
				<p class="site-footer__legal">
					<a href="https://altigen.com/privacy-policy/" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy Policy', 'altigen-digital' ); ?></a>
					<a href="https://altigen.com/terms-of-service/" target="_blank" rel="noopener"><?php esc_html_e( 'Terms of Service', 'altigen-digital' ); ?></a>
					<a href="https://altigen.com/corporate-governance/" target="_blank" rel="noopener"><?php esc_html_e( 'Corporate governance', 'altigen-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/contact/#other' ) ); ?>"><?php esc_html_e( 'Accessibility', 'altigen-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/contact/#other' ) ); ?>"><?php esc_html_e( 'Cookie choices', 'altigen-digital' ); ?></a>
				</p>
			</div>
		</div>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
