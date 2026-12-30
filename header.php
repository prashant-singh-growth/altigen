<?php
/**
 * Header template for Altigen Digital.
 *
 * @package Altigen_Digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$altigen_logo_url    = altigen_digital_asset_url( 'assets/images/logo-light.webp' );
$altigen_is_schools  = function_exists( 'altigen_digital_is_schools_page' ) && altigen_digital_is_schools_page();
$altigen_cta_url     = is_front_page() ? '#offers' : ( $altigen_is_schools ? home_url( '/contact/#demo' ) : home_url( '/#offers' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php if ( is_front_page() ) : ?>
		<meta name="description" content="<?php esc_attr_e( 'Altigen helps schools, banks, credit unions, agencies and businesses serve every customer, any time, on any channel, with AI agents, a Teams contact center and cloud phones.', 'altigen-digital' ); ?>">
	<?php elseif ( $altigen_is_schools ) : ?>
		<meta name="description" content="<?php esc_attr_e( 'Every family served: AI agents that take absences, closures and bus questions day or night, in many languages, plus modern phones for every school. Buy through MiCTA.', 'altigen-digital' ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'altigen-digital' ); ?></a>
<div class="site-shell">
	<header class="site-header">
		<div class="site-header__utility-wrap">
			<nav class="site-header__utility-nav" aria-label="<?php esc_attr_e( 'For customers', 'altigen-digital' ); ?>">
				<?php
				if ( has_nav_menu( 'utility' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'utility',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing', 'altigen-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/support/' ) ); ?>"><?php esc_html_e( 'Support', 'altigen-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>"><?php esc_html_e( 'Partners', 'altigen-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'altigen-digital' ); ?></a>
					<?php
				}
				?>
			</nav>
		</div>

		<div class="site-header__main">
			<a class="site-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( $altigen_logo_url ); ?>" alt="<?php esc_attr_e( 'Altigen, AI customer engagement', 'altigen-digital' ); ?>" width="1500" height="700" decoding="async" class="site-header__logo">
			</a>

			<details class="nav-burger">
				<summary class="nav-burger__toggle" aria-label="<?php esc_attr_e( 'Open menu', 'altigen-digital' ); ?>" aria-expanded="false" aria-controls="mobile-menu-panel">
					<svg class="nav-burger__icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<line x1="3" y1="12" x2="21" y2="12"></line>
						<line x1="3" y1="18" x2="21" y2="18"></line>
					</svg>
					<svg class="nav-burger__icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
						<line x1="6" y1="6" x2="18" y2="18"></line>
						<line x1="18" y1="6" x2="6" y2="18"></line>
					</svg>
				</summary>
				<div id="mobile-menu-panel" class="nav-burger__panel">
					<details class="nav-burger__group" name="mobile-nav-group">
						<summary class="nav-burger__group-trigger" aria-expanded="false" aria-controls="mobile-industries-list">
							<?php esc_html_e( 'Industries', 'altigen-digital' ); ?>
							<svg class="nav-burger__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="6 9 12 15 18 9"></polyline>
							</svg>
						</summary>
						<div id="mobile-industries-list" class="nav-burger__sublist">
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/schools/' ) ); ?>"<?php echo $altigen_is_schools ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Schools', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/banks-credit-unions/' ) ); ?>"><?php esc_html_e( 'Banks & Credit Unions', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/government/' ) ); ?>"><?php esc_html_e( 'Government', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/enterprise/' ) ); ?>"><?php esc_html_e( 'Enterprise', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/all-industries/' ) ); ?>"><?php esc_html_e( 'All other industries', 'altigen-digital' ); ?></a>
						</div>
					</details>
					<details class="nav-burger__group" name="mobile-nav-group">
						<summary class="nav-burger__group-trigger" aria-expanded="false" aria-controls="mobile-products-list">
							<?php esc_html_e( 'Products', 'altigen-digital' ); ?>
							<svg class="nav-burger__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="6 9 12 15 18 9"></polyline>
							</svg>
						</summary>
						<div id="mobile-products-list" class="nav-burger__sublist">
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/teams-phone/' ) ); ?>"><?php esc_html_e( 'Microsoft Teams calling', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>"><?php esc_html_e( 'MaxCloud', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/coreengage/' ) ); ?>"><?php esc_html_e( 'Contact Center (CoreEngage)', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>"><?php esc_html_e( 'AI Voice Agents (CoreInteract)', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/call-analytics/' ) ); ?>"><?php esc_html_e( 'Call Analytics', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink" href="<?php echo esc_url( home_url( '/custom-solutions/' ) ); ?>"><?php esc_html_e( 'Custom Solutions', 'altigen-digital' ); ?></a>
							<a class="nav-burger__sublink nav-burger__sublink--accent" href="<?php echo esc_url( home_url( '/guide/' ) ); ?>"><?php esc_html_e( 'Not sure? Answer 4 quick questions', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></a>
						</div>
					</details>
					<hr class="nav-burger__divider">
					<a class="nav-burger__link" href="<?php echo esc_url( home_url( '/existing-customers/' ) ); ?>"><?php esc_html_e( 'Max Customers', 'altigen-digital' ); ?></a>
					<a class="nav-burger__link" href="<?php echo esc_url( home_url( '/resources/' ) ); ?>"><?php esc_html_e( 'Resources', 'altigen-digital' ); ?></a>
					<a class="nav-burger__link" href="<?php echo esc_url( home_url( '/company/' ) ); ?>"><?php esc_html_e( 'Company', 'altigen-digital' ); ?></a>
					<hr class="nav-burger__divider">
					<div class="nav-burger__utility">
						<a class="nav-burger__utility-link" href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing', 'altigen-digital' ); ?></a>
						<a class="nav-burger__utility-link" href="<?php echo esc_url( home_url( '/support/' ) ); ?>"><?php esc_html_e( 'Support', 'altigen-digital' ); ?></a>
						<a class="nav-burger__utility-link" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>"><?php esc_html_e( 'Partners', 'altigen-digital' ); ?></a>
						<a class="nav-burger__utility-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'altigen-digital' ); ?></a>
					</div>
					<a class="nav-burger__cta" href="<?php echo esc_url( home_url( '/contact/#demo' ) ); ?>"><?php esc_html_e( 'Request a free demo', 'altigen-digital' ); ?></a>
				</div>
			</details>

			<nav aria-label="<?php esc_attr_e( 'Main', 'altigen-digital' ); ?>" class="nav-main">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'nav-main__list',
							'depth'          => 2,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<details class="nav-dropdown" name="site-nav-dropdown">
						<summary class="nav-dropdown__trigger<?php echo $altigen_is_schools ? ' is-active' : ''; ?>" aria-expanded="false" aria-controls="nav-industries-panel">
							<?php esc_html_e( 'Industries', 'altigen-digital' ); ?>
							<svg class="nav-dropdown__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="6 9 12 15 18 9"></polyline>
							</svg>
						</summary>
						<div id="nav-industries-panel" class="nav-dropdown__panel">
							<a class="nav-dropdown__item<?php echo $altigen_is_schools ? ' is-active' : ''; ?>" href="<?php echo esc_url( home_url( '/schools/' ) ); ?>"<?php echo $altigen_is_schools ? ' aria-current="page"' : ''; ?>>
								<span class="nav-dropdown__title"><?php esc_html_e( 'Schools', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'K-12 districts', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/banks-credit-unions/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Banks & Credit Unions', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Community banks and credit unions', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/government/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Government', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'State and local agencies', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/enterprise/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Enterprise', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Large and multi-site organizations', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/all-industries/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'All other industries', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Healthcare, manufacturing and more', 'altigen-digital' ); ?></span>
							</a>
						</div>
					</details>

					<details class="nav-dropdown" name="site-nav-dropdown">
						<summary class="nav-dropdown__trigger" aria-expanded="false" aria-controls="nav-products-panel">
							<?php esc_html_e( 'Products', 'altigen-digital' ); ?>
							<svg class="nav-dropdown__chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<polyline points="6 9 12 15 18 9"></polyline>
							</svg>
						</summary>
						<div id="nav-products-panel" class="nav-dropdown__panel">
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/teams-phone/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Microsoft Teams calling', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Your phones, inside Teams', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'MaxCloud cloud phone system', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Full cloud phone system, no Teams needed', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/coreengage/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Contact Center (CoreEngage)', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Queues, routing and reporting in Teams', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'AI Voice Agents (CoreInteract)', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Every customer served, day or night', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/call-analytics/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Call Analytics', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Recording, insights and reporting', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__item" href="<?php echo esc_url( home_url( '/custom-solutions/' ) ); ?>">
								<span class="nav-dropdown__title"><?php esc_html_e( 'Custom Solutions', 'altigen-digital' ); ?></span>
								<span class="nav-dropdown__desc"><?php esc_html_e( 'Apps and integrations we build for you', 'altigen-digital' ); ?></span>
							</a>
							<a class="nav-dropdown__footer-link" href="<?php echo esc_url( home_url( '/guide/' ) ); ?>"><?php esc_html_e( 'Not sure? Answer 4 quick questions', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></a>
						</div>
					</details>

					<a class="nav-main__link" href="<?php echo esc_url( home_url( '/existing-customers/' ) ); ?>"><?php esc_html_e( 'Max Customers', 'altigen-digital' ); ?></a>
					<a class="nav-main__link" href="<?php echo esc_url( home_url( '/resources/' ) ); ?>"><?php esc_html_e( 'Resources', 'altigen-digital' ); ?></a>
					<a class="nav-main__link" href="<?php echo esc_url( home_url( '/company/' ) ); ?>"><?php esc_html_e( 'Company', 'altigen-digital' ); ?></a>
					<a class="nav-main__cta" href="<?php echo esc_url( $altigen_cta_url ); ?>"><?php esc_html_e( 'Request a free demo', 'altigen-digital' ); ?></a>
					<?php
				}
				?>
			</nav>
		</div>
	</header>
