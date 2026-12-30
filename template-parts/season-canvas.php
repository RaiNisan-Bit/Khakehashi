<?php
/**
 * Shared Seasonal Ambient Animation Canvas (Main Gate + Education + Travel).
 *
 * Controlled via WP Admin → Season Settings (`current_season_setting` & `kh_season_sites`).
 *
 * @package Khakehashi
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$chosen_season = get_option( 'current_season_setting', 'auto' );
if ( 'off' === $chosen_season ) {
	return;
}

$site_scope = 'education';
if ( is_front_page() ) {
	$site_scope = 'maingate';
} elseif ( function_exists( 'kh_is_travel_template' ) && kh_is_travel_template() ) {
	$site_scope = 'travel';
}

$season_sites = get_option(
	'kh_season_sites',
	array(
		'maingate'  => '1',
		'education' => '1',
		'travel'    => '1',
	)
);
if ( is_array( $season_sites ) && empty( $season_sites[ $site_scope ] ) ) {
	return;
}
?>
<div id="global-sakura-canvas" aria-hidden="true"></div>
<style>
	#global-sakura-canvas {
		position: fixed;
		top: 0;
		left: 0;
		width: 100vw;
		height: 100vh;
		pointer-events: none;
		overflow: hidden;
		z-index: 40;
	}
	.kh-petal {
		position: absolute;
		top: -40px;
		pointer-events: none;
		animation: khFallAndSway linear forwards;
		will-change: transform;
	}
	@keyframes khFallAndSway {
		0%   { transform: translateY(0) rotate(0deg) translateX(0); }
		50%  { transform: translateY(50vh) rotate(180deg) translateX(30px); }
		100% { transform: translateY(110vh) rotate(360deg) translateX(70px); }
	}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
	const canvas = document.getElementById('global-sakura-canvas');
	if (!canvas || canvas.dataset.khInit === '1') return;
	canvas.dataset.khInit = '1';
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	const dashboardSeason = <?php echo wp_json_encode( $chosen_season ); ?>;
	let activeSeason = dashboardSeason;

	if (dashboardSeason === 'auto') {
		const japanMonth = parseInt(new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Tokyo', month: 'numeric' }).format(new Date()), 10);
		if (japanMonth >= 3 && japanMonth <= 5) activeSeason = 'spring';
		else if (japanMonth >= 6 && japanMonth <= 8) activeSeason = 'summer';
		else if (japanMonth >= 9 && japanMonth <= 11) activeSeason = 'autumn';
		else activeSeason = 'winter';
	}

	const svgShapes = {
		spring: `<svg viewBox="0 0 24 24" fill="url(#khSakuraGrad)"><defs><linearGradient id='khSakuraGrad' x1='0%' y1='0%' x2='100%' y2='100%'><stop offset='0%' stop-color='#ffccd5'/><stop offset='100%' stop-color='#ff94b8'/></linearGradient></defs><path d="M12 21c-2-2.5-5-5-5-9 0-3.5 2.5-6 5-4 2.5-2 5 .5 5 4 0 4-3 6.5-5 9z"/></svg>`,
		summer: `<svg viewBox="0 0 24 24" fill="url(#khSummerGrad)"><defs><linearGradient id='khSummerGrad' x1='0%' y1='0%' x2='100%' y2='100%'><stop offset='0%' stop-color='#74c69d'/><stop offset='100%' stop-color='#2d6a4f'/></linearGradient></defs><path d="M17 11c-2-6-5-9-5-9s-3 3-5 9c-2 6 5 11 5 11s7-5 5-11z"/></svg>`,
		autumn: `<svg viewBox="0 0 24 24" fill="#d94814"><path d="M12 2c-.3 1.2-.5 2.5-1.5 3.3-.8-.5-1.8-.7-2.6-.4.5 1 1 2 .4 3-1-.5-2.2-.6-3.1-.2.7 1.1 1.2 2.2.5 3.4-1.2-.2-2.3.2-3 .9 1 .7 1.9 1.6 2.1 2.8-1 .1-1.9.7-2.3 1.6 1.3.1 2.5.7 3 1.9.1-1 .7-1.9 1.6-2.3-.2 1.3.1 2.6.9 3.5.7-1 1.6-1.7 2.8-1.9V22h2v-3.5c1.2.2 2.1.9 2.8 1.9.8-.9 1.1-2.2.9-3.5.9.4 1.5 1.3 1.6 2.3.5-1.2 1.7-1.8 3-1.9-.4-.9-1.3-1.5-2.3-1.6.2-1.2 1.1-2.1 2.1-2.8-.7-.7-1.8-1.1-3-.9-.7-1.2-.2-2.3.5-3.4-.9-.4-2.1-.3-3.1.2-.6-1-.1-2 .4-3-.8-.3-1.8-.1-2.6.4-1-.8-1.2-2.1-1.5-3.3z"/></svg>`,
		winter: `<svg viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" style="filter: drop-shadow(1px 1.5px 2px rgba(0, 0, 0, 0.55));"><line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/><line x1="4.93" y1="19.07" x2="19.07" y2="4.93"/><path d="M12 5l3 3M12 5l-3 3M12 19l3-3M12 19l-3-3M5 12l3 3M5 12l3-3M19 12l-3 3M19 12l-3-3"/></svg>`
	};

	function createPetal() {
		if (document.hidden || canvas.children.length > 20) return;
		const petal = document.createElement('div');
		petal.className = 'kh-petal';
		petal.innerHTML = svgShapes[activeSeason] || svgShapes.spring;

		const size = (activeSeason === 'winter') ? Math.random() * 12 + 10 : Math.random() * 16 + 14;
		petal.style.width = size + 'px';
		petal.style.height = size + 'px';
		petal.style.left = Math.random() * 100 + 'vw';
		const duration = Math.random() * 5 + 7;
		petal.style.animationDuration = duration + 's';
		petal.style.opacity = String(Math.random() * 0.4 + 0.6);

		canvas.appendChild(petal);
		setTimeout(function () { petal.remove(); }, duration * 1000);
	}

	setInterval(createPetal, 800);
});
</script>
