<?php
/**
 * Homepage template for Altigen Digital.
 *
 * @package Altigen_Digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main" class="site-main" tabindex="-1">
	<section class="hero" aria-labelledby="hero-title">
		<video
			class="hero__video"
			data-hero="1"
			src="<?php echo esc_url( altigen_digital_asset_url( 'assets/videos/hero-customer-engagement-background.mp4' ) ); ?>"
			poster="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/hero-background-poster.jpg' ) ); ?>"
			autoplay
			muted
			loop
			playsinline
			tabindex="-1"
			aria-hidden="true"
		></video>
		<div class="hero__overlay-side" aria-hidden="true"></div>
		<div class="hero__overlay-bottom" aria-hidden="true"></div>

		<div class="hero__inner">
			<p class="hero__eyebrow rise"><?php esc_html_e( 'AI customer engagement · thirty years of customer experience', 'altigen-digital' ); ?></p>
			<h1 id="hero-title" class="hero__title rise">
				<?php esc_html_e( 'Every customer', 'altigen-digital' ); ?>
				<span class="hero__title-accent"><?php esc_html_e( 'served.', 'altigen-digital' ); ?></span>
			</h1>
			<p class="hero__lead rise">
				<?php esc_html_e( 'Altigen helps organizations of every size, from schools, banks and credit unions to government agencies and global enterprises, serve every customer, any time, on any channel. It started with the phone, and now covers every chat, text and email too. We modernize your phones, organize every conversation and add AI agents for routine requests, starting wherever you are.', 'altigen-digital' ); ?>
			</p>
			<div class="hero__actions rise">
				<a class="hero__btn-primary" href="#offers"><?php esc_html_e( 'Request a free demo', 'altigen-digital' ); ?></a>
				<a class="hero__btn-secondary" href="#film">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<polygon points="7 4 20 12 7 20 7 4"></polygon>
					</svg>
					<?php esc_html_e( 'Watch our story', 'altigen-digital' ); ?>
				</a>
				<button class="hero__pause-btn" type="button" data-hero-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause background video', 'altigen-digital' ); ?>">
					<svg class="hero__icon-pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<rect x="6" y="5" width="4" height="14"></rect>
						<rect x="14" y="5" width="4" height="14"></rect>
					</svg>
					<svg class="hero__icon-play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" hidden>
						<polygon points="7 4 20 12 7 20 7 4"></polygon>
					</svg>
				</button>
			</div>

			<nav class="rise ilf" aria-label="<?php esc_attr_e( "I'm looking for", 'altigen-digital' ); ?>">
				<div class="ilf-head">
					<p class="ilf-q">
						<?php esc_html_e( 'Already know what you need?', 'altigen-digital' ); ?>
						<span><?php esc_html_e( "I'm looking for…", 'altigen-digital' ); ?></span>
					</p>
					<a href="<?php echo esc_url( home_url( '/existing-customers/' ) ); ?>" class="ilf-help">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="12" r="9"></circle>
							<circle cx="12" cy="12" r="4"></circle>
							<path d="M5.6 5.6l3.6 3.6M14.8 14.8l3.6 3.6M18.4 5.6l-3.6 3.6M9.2 14.8l-3.6 3.6"></path>
						</svg>
						<?php esc_html_e( 'Help with my MaxCS or MaxCloud system', 'altigen-digital' ); ?><span aria-hidden="true">→</span>
					</a>
				</div>
				<ul class="ilf-grid">
					<li>
						<a href="<?php echo esc_url( home_url( '/coreengage/' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M4 14v-2a8 8 0 0 1 16 0v2"></path>
									<rect x="3" y="14" width="4" height="6" rx="1.5"></rect>
									<rect x="17" y="14" width="4" height="6" rx="1.5"></rect>
									<path d="M19 20a3 3 0 0 1-3 2h-3"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'A contact center', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z"></path>
									<path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'AI voice agents', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<circle cx="6" cy="5" r="1.4"></circle>
									<circle cx="12" cy="5" r="1.4"></circle>
									<circle cx="18" cy="5" r="1.4"></circle>
									<circle cx="6" cy="11" r="1.4"></circle>
									<circle cx="12" cy="11" r="1.4"></circle>
									<circle cx="18" cy="11" r="1.4"></circle>
									<circle cx="6" cy="17" r="1.4"></circle>
									<circle cx="12" cy="17" r="1.4"></circle>
									<circle cx="18" cy="17" r="1.4"></circle>
									<path d="M3 21h18"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'To replace our phone menu', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/teams-phone/' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'Microsoft Teams calling', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M7 18a4.5 4.5 0 0 1-.5-9A6 6 0 0 1 18 8.5 4.75 4.75 0 0 1 17.5 18z"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'MaxCloud', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
					<li>
						<a href="<?php echo esc_url( home_url( '/custom-solutions/' ) ); ?>" class="ilf-tile">
							<span class="ilf-ic">
								<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<path d="M8 7l-5 5 5 5"></path>
									<path d="M16 7l5 5-5 5"></path>
									<path d="M14 4l-4 16"></path>
								</svg>
							</span>
							<span class="ilf-lb"><?php esc_html_e( 'A custom app or integration', 'altigen-digital' ); ?></span>
							<span class="ilf-ar" aria-hidden="true">→</span>
						</a>
					</li>
				</ul>
			</nav>
		</div>
	</section>

	<section class="stats" aria-labelledby="stats-title">
		<h2 id="stats-title" class="sr-only"><?php esc_html_e( 'Altigen by the numbers', 'altigen-digital' ); ?></h2>
		<div class="stats__inner">
			<div>
				<p class="stats__value">30<span class="stats__plus">+</span></p>
				<p class="stats__label"><?php esc_html_e( 'years taking care of customers', 'altigen-digital' ); ?></p>
			</div>
			<div>
				<p class="stats__value">1,500<span class="stats__plus">+</span></p>
				<p class="stats__label"><?php esc_html_e( 'banks and credit unions rely on Altigen', 'altigen-digital' ); ?></p>
			</div>
			<div>
				<p class="stats__value">24/7</p>
				<p class="stats__label"><?php esc_html_e( 'AI agents that never send a customer to voicemail', 'altigen-digital' ); ?></p>
			</div>
			<div>
				<p class="stats__value">1</p>
				<p class="stats__label"><?php esc_html_e( 'team for your phones, contact center and AI', 'altigen-digital' ); ?></p>
			</div>
		</div>
	</section>

	<section id="film" class="film" aria-labelledby="film-title">
		<div class="film__inner">
			<p class="film__eyebrow"><?php esc_html_e( 'Our story', 'altigen-digital' ); ?></p>
			<h2 id="film-title" class="film__title"><?php esc_html_e( 'Every customer served.', 'altigen-digital' ); ?></h2>
			<p id="film-desc" class="film__lead"><?php esc_html_e( 'In 90 seconds: how we help schools, banks, agencies and businesses of every size take care of every customer, and build what comes next.', 'altigen-digital' ); ?></p>
			<video
				controls
				class="film__video"
				preload="none"
				playsinline
				aria-label="<?php esc_attr_e( 'Altigen company story video (90 seconds)', 'altigen-digital' ); ?>"
				aria-describedby="film-desc"
				poster="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/altigen-our-story-poster.jpg' ) ); ?>"
				src="<?php echo esc_url( altigen_digital_asset_url( 'assets/videos/altigen-our-story.mp4' ) ); ?>"
			>
				<track
					kind="captions"
					src="<?php echo esc_url( altigen_digital_asset_url( 'assets/videos/altigen-our-story.en.vtt' ) ); ?>"
					srclang="en"
					label="<?php esc_attr_e( 'English', 'altigen-digital' ); ?>"
				>
			</video>
		</div>
	</section>

	<section id="path" class="path" aria-labelledby="path-title">
		<div class="path__inner">
			<p class="path__eyebrow"><?php esc_html_e( 'Your path', 'altigen-digital' ); ?></p>
			<h2 id="path-title" class="path__title"><?php esc_html_e( 'AI that answers first. People when it matters. Insight from every conversation.', 'altigen-digital' ); ?></h2>
			<p class="path__lead"><?php esc_html_e( 'Three steps that work together: AI handles the routine, your people handle the moments that matter, and every conversation makes you smarter.', 'altigen-digital' ); ?></p>
			<div class="path__bar draw" aria-hidden="true"></div>
			<div class="path__grid">
				<a href="<?php echo esc_url( home_url( '/coreinteract/' ) ); ?>" class="path__card path__card--1 rise">
					<span class="path__num" aria-hidden="true">1</span>
					<span class="path__tag"><span class="sr-only"><?php esc_html_e( 'Step 1: ', 'altigen-digital' ); ?></span><?php esc_html_e( 'CoreInteract', 'altigen-digital' ); ?></span>
					<h3 class="path__card-title"><?php esc_html_e( 'Answer', 'altigen-digital' ); ?></h3>
					<p class="path__card-text"><?php esc_html_e( 'AI agents serve every customer by phone or chat, day or night, and finish routine requests.', 'altigen-digital' ); ?></p>
					<span class="path__card-link"><?php esc_html_e( 'Meet CoreInteract', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
				</a>
				<a href="<?php echo esc_url( home_url( '/coreengage/' ) ); ?>" class="path__card path__card--2 rise">
					<span class="path__num" aria-hidden="true">2</span>
					<span class="path__tag"><span class="sr-only"><?php esc_html_e( 'Step 2: ', 'altigen-digital' ); ?></span><?php esc_html_e( 'CoreEngage', 'altigen-digital' ); ?></span>
					<h3 class="path__card-title"><?php esc_html_e( 'Assist', 'altigen-digital' ); ?></h3>
					<p class="path__card-text"><?php esc_html_e( 'Anything that needs a person goes to the right one, with the details already captured, inside Microsoft Teams.', 'altigen-digital' ); ?></p>
					<span class="path__card-link"><?php esc_html_e( 'How CoreEngage helps', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
				</a>
				<a href="<?php echo esc_url( home_url( '/call-analytics/' ) ); ?>" class="path__card path__card--3 rise">
					<span class="path__num" aria-hidden="true">3</span>
					<span class="path__tag"><span class="sr-only"><?php esc_html_e( 'Step 3: ', 'altigen-digital' ); ?></span><?php esc_html_e( 'Recording & analytics', 'altigen-digital' ); ?></span>
					<h3 class="path__card-title"><?php esc_html_e( 'Analyze', 'altigen-digital' ); ?></h3>
					<p class="path__card-text"><?php esc_html_e( 'Every conversation is recorded, transcribed and scored for sentiment, so you see trends before they become problems.', 'altigen-digital' ); ?></p>
					<span class="path__card-link"><?php esc_html_e( 'See call analytics', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
				</a>
			</div>
			<p class="path__note">
				<?php esc_html_e( "Still on an old phone system? We'll move you first, to Microsoft Teams or MaxCloud.", 'altigen-digital' ); ?>
				<a href="<?php echo esc_url( home_url( '/teams-phone/' ) ); ?>" class="path__note-link"><?php esc_html_e( 'How the move works', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></a>
			</p>
		</div>
	</section>

	<section class="industries" aria-labelledby="industries-title">
		<div class="industries__inner">
			<div class="industries__header">
				<h2 id="industries-title" class="industries__title"><?php esc_html_e( 'Who we help', 'altigen-digital' ); ?></h2>
				<a href="<?php echo esc_url( home_url( '/all-industries/' ) ); ?>" class="industries__all-link"><?php esc_html_e( 'Every other industry', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="industries__grid">
				<a href="<?php echo esc_url( home_url( '/schools/' ) ); ?>" class="tile industries__tile">
					<img class="industries__img" src="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/industry-schools.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Students heading out of school at the end of the day', 'altigen-digital' ); ?>" width="1600" height="894" loading="lazy" decoding="async">
					<span class="industries__shade" aria-hidden="true"></span>
					<span class="industries__content">
						<span class="industries__name"><?php esc_html_e( 'Schools', 'altigen-digital' ); ?></span>
						<span class="industries__desc"><?php esc_html_e( 'Every family served, so the front office can focus on students.', 'altigen-digital' ); ?></span>
						<span class="industries__cta"><?php esc_html_e( 'See how', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/banks-credit-unions/' ) ); ?>" class="tile industries__tile">
					<img class="industries__img" src="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/industry-banks-credit-unions.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Credit union staff on headsets, calm and smiling', 'altigen-digital' ); ?>" width="1600" height="894" loading="lazy" decoding="async">
					<span class="industries__shade" aria-hidden="true"></span>
					<span class="industries__content">
						<span class="industries__name"><?php esc_html_e( 'Banks & Credit Unions', 'altigen-digital' ); ?></span>
						<span class="industries__desc"><?php esc_html_e( 'Customers get answers any hour, and your team gets time for real conversations.', 'altigen-digital' ); ?></span>
						<span class="industries__cta"><?php esc_html_e( 'See how', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/enterprise/' ) ); ?>" class="tile industries__tile">
					<img class="industries__img" src="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/industry-enterprise.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Two managers in an everyday office checking a call report on a wall TV while their team works', 'altigen-digital' ); ?>" width="960" height="997" loading="lazy" decoding="async">
					<span class="industries__shade" aria-hidden="true"></span>
					<span class="industries__content">
						<span class="industries__name"><?php esc_html_e( 'Enterprise', 'altigen-digital' ); ?></span>
						<span class="industries__desc"><?php esc_html_e( 'Contact center, AI agents and analytics for large and multi-site organizations, built on Microsoft Teams.', 'altigen-digital' ); ?></span>
						<span class="industries__cta"><?php esc_html_e( 'See how', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
				<a href="<?php echo esc_url( home_url( '/government/' ) ); ?>" class="tile industries__tile">
					<img class="industries__img" src="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/industry-government.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Transportation department staff reviewing traffic monitors', 'altigen-digital' ); ?>" width="1600" height="894" loading="lazy" decoding="async">
					<span class="industries__shade" aria-hidden="true"></span>
					<span class="industries__content">
						<span class="industries__name"><?php esc_html_e( 'Government', 'altigen-digital' ); ?></span>
						<span class="industries__desc"><?php esc_html_e( 'Modern systems and answered calls for the agencies the public counts on.', 'altigen-digital' ); ?></span>
						<span class="industries__cta"><?php esc_html_e( 'See how', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
			</div>
			<div class="industries__banner">
				<p class="industries__banner-text">
					<strong><?php esc_html_e( 'Need something built?', 'altigen-digital' ); ?></strong>
					<?php esc_html_e( 'Altigen Consulting Services designs custom apps and AI around the way you work, then runs them for you.', 'altigen-digital' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/custom-solutions/' ) ); ?>" class="industries__banner-btn"><?php esc_html_e( 'Explore custom solutions', 'altigen-digital' ); ?></a>
			</div>
		</div>
	</section>

	<section class="story" aria-labelledby="story-title">
		<div class="story__inner">
			<figure class="story__figure">
				<img class="story__img" src="<?php echo esc_url( altigen_digital_asset_url( 'assets/images/customer-story-first-resource-bank.jpg' ) ); ?>" alt="<?php esc_attr_e( 'First Resource Bank, a community bank in the Pennsylvania Delaware Valley', 'altigen-digital' ); ?>" width="1024" height="683" loading="lazy" decoding="async">
			</figure>
			<div class="story__body">
				<h2 id="story-title" class="story__eyebrow"><?php esc_html_e( 'Customer story', 'altigen-digital' ); ?></h2>
				<blockquote class="story__quote"><?php esc_html_e( '“Customers love us because when they call we actually answer the phone.”', 'altigen-digital' ); ?></blockquote>
				<p class="story__attribution">
					<strong class="story__author"><?php esc_html_e( 'Brian Jackson', 'altigen-digital' ); ?></strong><?php esc_html_e( ', Executive Vice President & CIO, First Resource Bank', 'altigen-digital' ); ?>
				</p>
				<p class="story__link-wrap">
					<a href="<?php echo esc_url( home_url( '/customer-stories/#first-resource' ) ); ?>" class="story__link"><?php esc_html_e( 'Read the story', 'altigen-digital' ); ?> <span aria-hidden="true">→</span></a>
				</p>
				<p class="story__trusted-label"><?php esc_html_e( 'Also trusted by', 'altigen-digital' ); ?></p>
				<div class="story__trusted-grid">
					<div class="story__trusted-card"><?php esc_html_e( 'Forcht Bank', 'altigen-digital' ); ?></div>
					<div class="story__trusted-card"><?php esc_html_e( 'Doble Engineering', 'altigen-digital' ); ?></div>
					<div class="story__trusted-card"><?php esc_html_e( 'Valley Regional Fire Authority', 'altigen-digital' ); ?></div>
				</div>
			</div>
		</div>
	</section>

	<section id="faq" class="faq" aria-labelledby="faq-title">
		<div class="faq__inner">
			<div class="faq__intro">
				<h2 id="faq-title" class="faq__title"><?php esc_html_e( 'Questions people ask us', 'altigen-digital' ); ?></h2>
				<p class="faq__subtitle">
					<?php esc_html_e( "Straight answers, in plain words. Can't find yours?", 'altigen-digital' ); ?>
					<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="faq__ask-link"><?php esc_html_e( 'Ask us', 'altigen-digital' ); ?></a>.
				</p>
			</div>
			<div class="faq__list">
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'What does Altigen do?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( 'Altigen helps organizations of every size, from schools, banks and credit unions to government agencies and global enterprises, serve every customer, any time, on any channel: phone, chat, text and email. We move you to a modern phone system, organize every conversation with a contact center, and add AI agents that handle routine requests day or night. Our roots are in voice: we have been taking care of customers for thirty years.', 'altigen-digital' ); ?></p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'What is CoreInteract?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( "CoreInteract is Altigen's conversational AI platform. Its AI agents answer phone calls by voice and text, complete routine requests such as reporting an absence or checking a balance, and hand the caller to a person, with the details already captured, when a person is needed.", 'altigen-digital' ); ?></p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'What is CoreEngage?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( "CoreEngage is Altigen's contact center built into Microsoft Teams. It adds call queues, routing, wallboards and reporting, so your team answers customers from the app they already use.", 'altigen-digital' ); ?></p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'Do we have to replace our phone system?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( 'No. CoreInteract works in front of Microsoft Teams, Altigen MaxCloud, or the phone system or contact center you already own. You can modernize your phones later, or not at all.', 'altigen-digital' ); ?></p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'Do we have to use Microsoft Teams?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer">
						<?php esc_html_e( "No. If you'd rather not use Teams, Altigen MaxCloud is a complete cloud phone system with calling, video meetings, chat and mobile apps, hosted and supported by Altigen. Our AI agents work in front of either one.", 'altigen-digital' ); ?>
						<a href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>" class="faq__inline-link"><?php esc_html_e( 'About MaxCloud', 'altigen-digital' ); ?></a>
					</p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'How do AI agents hand a call to a person?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( 'When a caller is upset, the request is sensitive, or the question is outside what the agent handles, it transfers the call to the right staff member with a summary, so the caller never has to repeat themselves.', 'altigen-digital' ); ?></p>
				</details>
				<details class="faq__item">
					<summary class="faq__summary">
						<?php esc_html_e( 'How do we get started?', 'altigen-digital' ); ?>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="faq-chev">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</summary>
					<p class="faq__answer"><?php esc_html_e( 'Start with a free assessment of your phone system, or a free CoreInteract demo agent you can call and hear. Most organizations then begin with one step: Move, Organize or Automate.', 'altigen-digital' ); ?></p>
				</details>
			</div>
		</div>
	</section>

	<section id="offers" class="offers drift" aria-labelledby="offers-title">
		<div class="offers__inner">
			<h2 id="offers-title" class="offers__title"><?php esc_html_e( 'Two easy ways to start', 'altigen-digital' ); ?></h2>
			<div class="offers__grid">
				<div class="offers__card">
					<h3 class="offers__card-title"><?php esc_html_e( 'Free phone system readiness check', 'altigen-digital' ); ?></h3>
					<p class="offers__card-text"><?php esc_html_e( 'Find out what moving off your old system really involves: licenses, numbers, E911 and cost. Plain answers, no obligation.', 'altigen-digital' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/#readiness' ) ); ?>" class="offers__btn-primary"><?php esc_html_e( 'Book my readiness check', 'altigen-digital' ); ?></a>
				</div>
				<div class="offers__card">
					<h3 class="offers__card-title"><?php esc_html_e( 'Free CoreInteract demo', 'altigen-digital' ); ?></h3>
					<p class="offers__card-text"><?php esc_html_e( "Call a working AI agent set up for your kind of calls, and hear it before you decide. Integrations and full deployment come next, when you're ready.", 'altigen-digital' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/contact/#demo' ) ); ?>" class="offers__btn-secondary"><?php esc_html_e( 'Request a free demo', 'altigen-digital' ); ?></a>
				</div>
			</div>
		</div>
	</section>

	<section id="existing" class="existing" aria-label="<?php esc_attr_e( 'Existing MaxCS and MaxCloud customers', 'altigen-digital' ); ?>">
		<div class="existing__inner">
			<p class="existing__text"><?php esc_html_e( "On MaxCS or MaxCloud? Here's your path forward.", 'altigen-digital' ); ?></p>
			<div class="existing__actions">
				<a href="<?php echo esc_url( home_url( '/existing-customers/#maxcs' ) ); ?>" class="existing__btn-primary"><?php esc_html_e( 'MaxCS: plan your move', 'altigen-digital' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/existing-customers/#maxcloud' ) ); ?>" class="existing__btn-secondary"><?php esc_html_e( "MaxCloud: what's next", 'altigen-digital' ); ?></a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
