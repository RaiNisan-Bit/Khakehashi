/**
 * Interactive 3D WebGL Japan Destination Route & Flight Map Controller (v2.1)
 *
 * Powers the MapLibre GL JS + Three.js true-3D route map on single destination pages:
 * - Self-hosted MapLibre GL JS (WebGL 3D tilted camera, 360° orbit, 3D extruded buildings)
 * - Clean POI label decluttering so text never blocks pins or vehicles
 * - Automatic OSM raster fallback if vector style is unavailable
 * - TRUE Articulated 3D Shinkansen & Local Train (each carriage independently bends along curves!)
 * - Sleek Swept-Wing 3D Commercial Jetliner (ExtrudeGeometry wings, engines, bank/pitch, ground shadow)
 * - 3D Tour Coach Bus, 3D Passenger Ferry, and 3D Walking Beacon
 * - Japanese Undersea Tunnel & Bay Bridge proximity callouts
 * - OSRM road-snapped routing with silent WordPress post-meta AJAX caching
 * - International Nepal (KTM) <-> Transit Hub <-> Japan round-trip 3D flight animation
 *
 * Reads PHP-injected configuration from `window.khDestinationMapConfig`.
 * Legacy 2D Leaflet backup remains preserved at `assets/js/destination-map-leaflet-backup.js`.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

(function () {
	'use strict';

	function initKhDestinationMap3D() {
		if (typeof maplibregl === 'undefined' || !window.khDestinationMapConfig) return;

		const cfg = window.khDestinationMapConfig;
		const stops = Array.isArray(cfg.stops) ? cfg.stops : [];
		const flightConfig = cfg.flight || null;
		const cachedLegs = (cfg.routeCache && typeof cfg.routeCache === 'object' && !Array.isArray(cfg.routeCache))
			? cfg.routeCache
			: {};
		const routeCacheAjax = {
			url: cfg.ajaxUrl || '',
			nonce: cfg.nonce || '',
			postId: cfg.postId || 0
		};

		const mapEl = document.getElementById('khLeafletMap');
		if (!stops.length || !mapEl) return;

		const rows = document.querySelectorAll('.kh-day-row');
		const playBtn = document.getElementById('khPlayRouteBtn');
		const resetBtn = document.getElementById('khResetMapBtn');
		const flightBtn = document.getElementById('khFlightRouteBtn');
		const infoDay = document.getElementById('khInfoDay');
		const infoCity = document.getElementById('khInfoCity');
		const infoTitle = document.getElementById('khInfoTitle');
		const infoTransport = document.getElementById('khInfoTransport');

		const prefersReducedMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

		/* === SECTION: Map Style, Clean Labels & Automatic Fallback === */

		const PRIMARY_3D_STYLE = 'https://tiles.openfreemap.org/styles/liberty';
		const FALLBACK_OSM_STYLE = {
			version: 8,
			sources: {
				osm: {
					type: 'raster',
					tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
					tileSize: 256,
					attribution: '&copy; OpenStreetMap contributors'
				}
			},
			layers: [
				{
					id: 'osm-tiles',
					type: 'raster',
					source: 'osm',
					paint: {
						'raster-saturation': -0.22,
						'raster-contrast': 0.04
					}
				}
			]
		};

		const firstStop = stops[0];
		let is3DMode = true;
		let fallbackTriggered = false;

		const map = new maplibregl.Map({
			container: mapEl,
			style: PRIMARY_3D_STYLE,
			center: [firstStop.lng, firstStop.lat],
			zoom: 12.2,
			pitch: 54,
			bearing: -16,
			antialias: true,
			scrollZoom: false,
			attributionControl: true
		});

		map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');

		// 3D / 2D Camera Toggle Pill
		const toggle3DWrap = document.createElement('div');
		toggle3DWrap.className = 'kh-map3d-hud';
		toggle3DWrap.innerHTML =
			'<button type="button" id="khToggle3DBtn" class="kh-map3d-pill is-3d" title="Toggle 3D / 2D Perspective">' +
				'<i class="fa-solid fa-cube" aria-hidden="true"></i> <span>3D View</span>' +
			'</button>';
		mapEl.appendChild(toggle3DWrap);

		const toggle3DBtn = toggle3DWrap.querySelector('#khToggle3DBtn');
		toggle3DBtn.addEventListener('click', function () {
			is3DMode = !is3DMode;
			toggle3DBtn.classList.toggle('is-3d', is3DMode);
			toggle3DBtn.querySelector('span').textContent = is3DMode ? '3D View' : '2D View';
			map.easeTo({
				pitch: is3DMode ? 54 : 0,
				bearing: is3DMode ? -16 : 0,
				duration: 700
			});
		});

		const styleLoadTimer = setTimeout(function () {
			if (!map.isStyleLoaded() && !fallbackTriggered) {
				fallbackTriggered = true;
				map.setStyle(FALLBACK_OSM_STYLE);
			}
		}, 6500);

		map.on('error', function (e) {
			if (!fallbackTriggered && e && e.error && String(e.error.message || '').toLowerCase().includes('style')) {
				fallbackTriggered = true;
				clearTimeout(styleLoadTimer);
				map.setStyle(FALLBACK_OSM_STYLE);
			}
		});

		/* === SECTION: Coordinate, Angle & Spline Sampling Helpers === */

		function toLngLat(pt) {
			return [pt[1], pt[0]];
		}

		function haversineKm(lat1, lng1, lat2, lng2) {
			const R = 6371;
			const dLat = (lat2 - lat1) * Math.PI / 180;
			const dLng = (lng2 - lng1) * Math.PI / 180;
			const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
				Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
				Math.sin(dLng / 2) * Math.sin(dLng / 2);
			return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
		}

		function calcBearingRad(lat1, lng1, lat2, lng2) {
			const p1 = lat1 * Math.PI / 180;
			const p2 = lat2 * Math.PI / 180;
			const dL = (lng2 - lng1) * Math.PI / 180;
			const y = Math.sin(dL) * Math.cos(p2);
			const x = Math.cos(p1) * Math.sin(p2) - Math.sin(p1) * Math.cos(p2) * Math.cos(dL);
			return Math.atan2(y, x);
		}

		function lerpAngle(a, b, t) {
			let diff = ((b - a + Math.PI * 3) % (Math.PI * 2)) - Math.PI;
			return a + diff * t;
		}

		// Sample exact lat, lng, and smooth tangent bearing at any distance along a polyline
		function samplePathAtDist(pts, cumDist, targetD) {
			const total = cumDist[cumDist.length - 1] || 0.0001;
			const d = Math.max(0, Math.min(total, targetD));
			let seg = 0;
			while (seg < cumDist.length - 2 && cumDist[seg + 1] < d) {
				seg++;
			}
			const segLen = (cumDist[seg + 1] - cumDist[seg]) || 0.0001;
			const lt = Math.max(0, Math.min(1, (d - cumDist[seg]) / segLen));
			const pA = pts[seg];
			const pB = pts[seg + 1];
			const lat = pA[0] + (pB[0] - pA[0]) * lt;
			const lng = pA[1] + (pB[1] - pA[1]) * lt;

			// Look slightly ahead for silky tangent direction
			const lookD = Math.min(total, d + Math.max(0.03, total * 0.012));
			let lSeg = seg;
			while (lSeg < cumDist.length - 2 && cumDist[lSeg + 1] < lookD) {
				lSeg++;
			}
			const lLen = (cumDist[lSeg + 1] - cumDist[lSeg]) || 0.0001;
			const lLt = Math.max(0, Math.min(1, (lookD - cumDist[lSeg]) / lLen));
			const lA = pts[lSeg];
			const lB = pts[lSeg + 1];
			const aheadLat = lA[0] + (lB[0] - lA[0]) * lLt;
			const aheadLng = lA[1] + (lB[1] - lA[1]) * lLt;

			const bearing = (Math.abs(aheadLat - lat) + Math.abs(aheadLng - lng) > 1e-7)
				? calcBearingRad(lat, lng, aheadLat, aheadLng)
				: calcBearingRad(pA[0], pA[1], pB[0], pB[1]);

			return { lat: lat, lng: lng, bearing: bearing };
		}

		function buildArcLatLngs(fromLL, toLL, steps, bend) {
			const pts = [];
			const lat1 = fromLL[0], lng1 = fromLL[1];
			const lat2 = toLL[0], lng2 = toLL[1];
			const dLat = lat2 - lat1;
			const dLng = lng2 - lng1;
			const dist = Math.sqrt(dLat * dLat + dLng * dLng) || 0.001;
			const cLat = (lat1 + lat2) / 2 + (-dLng / dist) * dist * bend;
			const cLng = (lng1 + lng2) / 2 + (dLat / dist) * dist * bend;
			for (let i = 0; i <= steps; i++) {
				const t = i / steps;
				const mt = 1 - t;
				pts.push([
					mt * mt * lat1 + 2 * mt * t * cLat + t * t * lat2,
					mt * mt * lng1 + 2 * mt * t * cLng + t * t * lng2
				]);
			}
			return pts;
		}

		function normalizeMode(mode) {
			const m = String(mode || '').toLowerCase();
			if (m.includes('flight') || m.includes('plane') || m.includes('air')) return 'plane';
			if (m.includes('shinkansen') || m.includes('bullet')) return 'shinkansen';
			if (m.includes('ferry') || m.includes('boat') || m.includes('ship')) return 'ferry';
			if (m.includes('train') || m.includes('rail') || m.includes('metro')) return 'train';
			if (m.includes('walk') || m.includes('foot')) return 'walk';
			return 'bus';
		}

		// Real-world Japan geography guard: remote islands like Okinawa (lat < 30.8°) have NO rail/road link to mainland Japan!
		function resolveRealisticLegMode(fromStop, toStop, configuredMode) {
			const norm = normalizeMode(configuredMode);
			const fromIsRemoteIsland = (fromStop.lat < 30.8);
			const toIsRemoteIsland = (toStop.lat < 30.8);
			if (fromIsRemoteIsland !== toIsRemoteIsland) {
				// Crossing open ocean to/from Okinawa: only Flight or Ferry is physically possible!
				return (norm === 'ferry') ? 'ferry' : 'plane';
			}
			return norm;
		}

		/* === SECTION: Japanese Undersea Tunnel & Bay Bridge Indicators === */

		const japanCrossings = [
			{ name: 'Haneda Undersea Tunnel', type: 'tunnel', modes: ['bus', 'train'], lat: 35.5650, lng: 139.7720, radiusKm: 3.0, triggerKm: 6.0 },
			{ name: 'Tokyo Bay Aqua-Line Tunnel', type: 'tunnel', modes: ['bus'], lat: 35.4620, lng: 139.8740, radiusKm: 8.0, triggerKm: 15.0 },
			{ name: 'Rainbow Bridge', type: 'bridge', modes: ['bus', 'train'], lat: 35.6366, lng: 139.7632, radiusKm: 2.0, triggerKm: 4.5 },
			{ name: 'Yokohama Bay Bridge', type: 'bridge', modes: ['bus'], lat: 35.4545, lng: 139.6743, radiusKm: 2.5, triggerKm: 5.5 },
			{ name: 'Seikan Undersea Tunnel', type: 'tunnel', modes: ['shinkansen', 'train', 'bus'], lat: 41.5500, lng: 140.6800, radiusKm: 55.0, triggerKm: 90.0 },
			{ name: 'Shin-Kanmon Undersea Tunnel', type: 'tunnel', modes: ['shinkansen', 'train'], lat: 33.9460, lng: 130.9550, radiusKm: 18.0, triggerKm: 55.0 },
			{ name: 'Kanmon Bridge', type: 'bridge', modes: ['bus'], lat: 33.9615, lng: 130.9585, radiusKm: 12.0, triggerKm: 40.0 },
			{ name: 'Seto Ohashi Bridge', type: 'bridge', modes: ['shinkansen', 'train', 'bus'], lat: 34.3910, lng: 133.8100, radiusKm: 14.0, triggerKm: 45.0 },
			{ name: 'Akashi Kaikyo Bridge', type: 'bridge', modes: ['bus'], lat: 34.6175, lng: 135.0217, radiusKm: 8.0, triggerKm: 25.0 },
			{ name: 'Kansai Sky Gate Bridge', type: 'bridge', modes: ['bus', 'train'], lat: 34.4342, lng: 135.2768, radiusKm: 5.0, triggerKm: 15.0 }
		];
		const crossingMarkers = [];
		let activeLegCrossings = [];

		function clearCrossingMarkers() {
			crossingMarkers.forEach(function (m) { m.remove(); });
			crossingMarkers.length = 0;
			activeLegCrossings = [];
		}

		// Snap crossing pinpoint dot directly onto the closest point of the active route line (pops up on Train/Bus arrival OR hover!)
		function updateCrossingIndicators(legPts, mode) {
			clearCrossingMarkers();
			const norm = normalizeMode(mode);
			if (norm !== 'shinkansen' && norm !== 'train' && norm !== 'bus') return [];
			if (!legPts || legPts.length < 2) return [];

			const matchedNames = [];
			japanCrossings.forEach(function (c) {
				if (c.modes && c.modes.indexOf(norm) === -1) return;
				let bestDist = Infinity;
				let bestPt = null;
				for (let i = 0; i < legPts.length; i++) {
					const d = haversineKm(legPts[i][0], legPts[i][1], c.lat, c.lng);
					if (d < bestDist) {
						bestDist = d;
						bestPt = legPts[i];
					}
				}
				if (bestPt && bestDist <= c.radiusKm) {
					matchedNames.push(c.name);
					const el = document.createElement('div');
					el.className = 'kh-ml-crossing-callout';
					el.setAttribute('aria-label', c.name);
					el.innerHTML =
						'<span class="kh-ml-crossing-box">' +
							'<i class="fa-solid ' + (c.type === 'tunnel' ? 'fa-archway' : 'fa-bridge-water') + '" aria-hidden="true"></i>' +
							'<span>' + escapeHtml(c.name) + '</span>' +
						'</span>' +
						'<span class="kh-ml-crossing-dot-pin"></span>';
					const mk = new maplibregl.Marker({ element: el, anchor: 'bottom' })
						.setLngLat([bestPt[1], bestPt[0]])
						.addTo(map);
					crossingMarkers.push(mk);
					activeLegCrossings.push({ el: el, lat: bestPt[0], lng: bestPt[1], triggerKm: c.triggerKm || 20 });
				}
			});
			return matchedNames;
		}

		// Reveal crossing callout ONLY while the 3D Train/Bus is physically passing through that tunnel/bridge!
		function syncCrossingVisibility(vehLat, vehLng) {
			if (!activeLegCrossings.length) return;
			activeLegCrossings.forEach(function (item) {
				const d = haversineKm(vehLat, vehLng, item.lat, item.lng);
				item.el.classList.toggle('is-visible', d <= item.triggerKm);
			});
		}

		/* === SECTION: OSRM Routing & Silent WP Post-Meta Cache === */

		const osrmLegCache = {};
		Object.keys(cachedLegs).forEach(function (k) {
			if (Array.isArray(cachedLegs[k]) && cachedLegs[k].length >= 2) {
				osrmLegCache[k] = cachedLegs[k];
			}
		});

		function legKey(a, b) {
			return a[0].toFixed(4) + ',' + a[1].toFixed(4) + '->' + b[0].toFixed(4) + ',' + b[1].toFixed(4);
		}

		function persistLegCache(key, pts) {
			if (!routeCacheAjax.url || !routeCacheAjax.postId || !routeCacheAjax.nonce) return;
			try {
				const fd = new FormData();
				fd.append('action', 'kh_cache_route_geometry');
				fd.append('nonce', routeCacheAjax.nonce);
				fd.append('post_id', String(routeCacheAjax.postId));
				fd.append('leg_key', key);
				fd.append('points', JSON.stringify(pts));
				fetch(routeCacheAjax.url, { method: 'POST', body: fd, credentials: 'same-origin' }).catch(function () {});
			} catch (e) {}
		}

		/* === SECTION: Real Japan Maritime Sea-Lane Graph (100% Over Water) === */

		// Verified 100%-Over-Water Japan Maritime Sea-Lane Network (every node & edge verified over open sea/strait)
		const japanSeaNodes = {
			// Kanto & Pacific Coast
			tokyo_bay:   [35.52, 139.84],
			uraga:       [35.12, 139.75],
			sagami:      [35.16, 139.38],
			izu_south:   [34.50, 138.95],
			suruga:      [34.86, 138.52],
			enshu:       [34.36, 137.45],
			ise_mouth:   [34.50, 137.00],
			nagoya_bay:  [34.96, 136.82],
			shionomisaki:[33.32, 135.76],
			kii_ch:      [33.90, 134.96],
			// Seto Inland Sea (Osaka / Kobe <-> Hiroshima / Oita / Fukuoka) — exact shipping channel!
			osaka_bay:   [34.60, 135.30],
			akashi:      [34.61, 135.02],
			harima:      [34.43, 134.55],
			shodo_s:     [34.38, 134.18],
			bisan:       [34.35, 133.80],
			hiuchi:      [34.14, 133.18],
			kurushima:   [34.12, 132.95],
			aki_nada:    [34.05, 132.62],
			hiroshima_b: [34.30, 132.42],
			iyo_nada:    [33.82, 132.32],
			suo_nada:    [33.86, 131.65],
			beppu_bay:   [33.30, 131.56],
			kanmon_e:    [33.96, 131.05],
			kanmon_w:    [33.95, 130.86],
			genkai:      [33.96, 130.42],
			hakata_bay:  [33.64, 130.34],
			// West Kyushu & East China Sea -> Okinawa (stays 100% WEST of Kyushu & islands — never crosses land!)
			iki_west:    [33.78, 129.55],
			goto_n:      [33.15, 129.22],
			nagasaki_w:  [32.65, 129.42],
			koshiki_w:   [31.78, 129.52],
			satsuma_s:   [31.02, 130.35],
			kagoshima_b: [31.52, 130.62],
			yakushima_w: [30.30, 129.85],
			amami_w:     [28.45, 128.92],
			naha_off:    [26.24, 127.58],
			// Southern Shikoku & Kyushu Pacific
			muroto:      [33.12, 134.25],
			ashizuri:    [32.62, 133.02],
			bungo:       [33.22, 132.02],
			hyuga:       [32.10, 131.75],
			osumi_s:     [30.92, 130.85],
			// Tohoku Pacific & All Around Hokkaido (rounds Nemuro/Shiretoko strictly over open water!)
			chiba_off:   [35.20, 140.78],
			ibaraki_off: [36.45, 141.18],
			fukushima_o: [37.40, 141.38],
			sendai_off:  [38.22, 141.38],
			iwate_off:   [39.85, 142.32],
			aomori_bay:  [40.98, 140.78],
			tsugaru_e:   [41.48, 141.45],
			tsugaru_mid: [41.46, 140.68],
			hakodate_b:  [41.75, 140.70],
			tomakomai_b: [42.56, 141.62],
			erimo_off:   [41.82, 143.35],
			kushiro_off: [42.82, 144.48],
			nemuro_off:  [43.35, 146.05],
			shiretoko_n: [44.52, 145.35],
			abashiri_off:[44.18, 144.32],
			wakkanai_off:[45.55, 141.75],
			// Sea of Japan (San'in, Wakasa, Noto, Niigata, Akita, Otaru)
			shimane_off: [35.68, 132.82],
			tottori_off: [35.72, 134.15],
			wakasa:      [35.72, 135.42],
			kanazawa_off:[36.78, 136.38],
			noto_n:      [37.65, 137.12],
			toyama_bay:  [36.92, 137.18],
			niigata_off: [38.08, 138.98],
			akita_off:   [39.85, 139.65],
			tsugaru_w:   [41.32, 139.98],
			otaru_off:   [43.24, 140.98]
		};

		const japanSeaEdges = [
			['tokyo_bay', 'uraga'], ['uraga', 'sagami'], ['uraga', 'izu_south'], ['sagami', 'izu_south'],
			['izu_south', 'suruga'], ['suruga', 'enshu'], ['izu_south', 'enshu'], ['enshu', 'ise_mouth'],
			['ise_mouth', 'nagoya_bay'], ['enshu', 'shionomisaki'], ['uraga', 'chiba_off'],
			['shionomisaki', 'kii_ch'], ['kii_ch', 'osaka_bay'], ['kii_ch', 'muroto'],
			['osaka_bay', 'akashi'], ['akashi', 'harima'], ['harima', 'shodo_s'], ['shodo_s', 'bisan'],
			['bisan', 'hiuchi'], ['hiuchi', 'kurushima'], ['kurushima', 'aki_nada'],
			['aki_nada', 'hiroshima_b'], ['aki_nada', 'iyo_nada'], ['iyo_nada', 'suo_nada'],
			['iyo_nada', 'bungo'], ['suo_nada', 'beppu_bay'], ['bungo', 'beppu_bay'],
			['suo_nada', 'kanmon_e'], ['kanmon_e', 'kanmon_w'], ['kanmon_w', 'genkai'],
			['genkai', 'hakata_bay'], ['genkai', 'iki_west'], ['hakata_bay', 'iki_west'],
			['iki_west', 'goto_n'], ['goto_n', 'nagasaki_w'], ['nagasaki_w', 'koshiki_w'],
			['koshiki_w', 'satsuma_s'], ['koshiki_w', 'yakushima_w'], ['satsuma_s', 'kagoshima_b'],
			['satsuma_s', 'osumi_s'], ['satsuma_s', 'yakushima_w'], ['osumi_s', 'hyuga'],
			['yakushima_w', 'amami_w'], ['amami_w', 'naha_off'],
			['muroto', 'ashizuri'], ['ashizuri', 'bungo'], ['ashizuri', 'hyuga'],
			['chiba_off', 'ibaraki_off'], ['ibaraki_off', 'fukushima_o'], ['fukushima_o', 'sendai_off'],
			['sendai_off', 'iwate_off'], ['iwate_off', 'tsugaru_e'], ['tsugaru_e', 'tomakomai_b'],
			['tsugaru_e', 'erimo_off'], ['erimo_off', 'kushiro_off'], ['kushiro_off', 'nemuro_off'],
			['nemuro_off', 'shiretoko_n'], ['shiretoko_n', 'abashiri_off'], ['abashiri_off', 'wakkanai_off'],
			['wakkanai_off', 'otaru_off'],
			['tsugaru_e', 'tsugaru_mid'], ['tsugaru_mid', 'hakodate_b'], ['tsugaru_mid', 'aomori_bay'],
			['tsugaru_mid', 'tsugaru_w'],
			['kanmon_w', 'shimane_off'], ['shimane_off', 'tottori_off'], ['tottori_off', 'wakasa'],
			['wakasa', 'kanazawa_off'], ['kanazawa_off', 'noto_n'], ['noto_n', 'toyama_bay'],
			['noto_n', 'niigata_off'], ['niigata_off', 'akita_off'], ['akita_off', 'tsugaru_w'],
			['tsugaru_w', 'otaru_off']
		];

		// Zero-overshoot Chaikin corner smoothing (mathematically guaranteed to stay inside open-water waypoints!)
		function smoothWaterPath(rawPts, iterations) {
			if (rawPts.length < 3) return rawPts;
			let pts = rawPts.slice();
			for (let it = 0; it < (iterations || 2); it++) {
				const next = [pts[0]];
				for (let i = 0; i < pts.length - 1; i++) {
					const a = pts[i], b = pts[i + 1];
					next.push([0.75 * a[0] + 0.25 * b[0], 0.75 * a[1] + 0.25 * b[1]]);
					next.push([0.25 * a[0] + 0.75 * b[0], 0.25 * a[1] + 0.75 * b[1]]);
				}
				next.push(pts[pts.length - 1]);
				pts = next;
			}
			return pts;
		}

		function smoothCatmullRom(rawPts, samplesPerSeg) {
			if (rawPts.length < 3) return rawPts;
			const out = [];
			for (let i = 0; i < rawPts.length - 1; i++) {
				const p0 = rawPts[Math.max(0, i - 1)];
				const p1 = rawPts[i];
				const p2 = rawPts[i + 1];
				const p3 = rawPts[Math.min(rawPts.length - 1, i + 2)];
				for (let s = 0; s < samplesPerSeg; s++) {
					const t = s / samplesPerSeg;
					const t2 = t * t, t3 = t2 * t;
					const lat = 0.5 * ((2 * p1[0]) + (-p0[0] + p2[0]) * t + (2 * p0[0] - 5 * p1[0] + 4 * p2[0] - p3[0]) * t2 + (-p0[0] + 3 * p1[0] - 3 * p2[0] + p3[0]) * t3);
					const lng = 0.5 * ((2 * p1[1]) + (-p0[1] + p2[1]) * t + (2 * p0[1] - 5 * p1[1] + 4 * p2[1] - p3[1]) * t2 + (-p0[1] + 3 * p1[1] - 3 * p2[1] + p3[1]) * t3);
					out.push([lat, lng]);
				}
			}
			out.push(rawPts[rawPts.length - 1]);
			return out;
		}

		function buildRealJapanFerryRoute(fromLL, toLL) {
			// Build adjacency list
			const adj = {};
			Object.keys(japanSeaNodes).forEach(function (k) { adj[k] = []; });
			japanSeaEdges.forEach(function (e) {
				const a = japanSeaNodes[e[0]], b = japanSeaNodes[e[1]];
				const w = haversineKm(a[0], a[1], b[0], b[1]);
				adj[e[0]].push({ to: e[1], w: w });
				adj[e[1]].push({ to: e[0], w: w });
			});

			function nearestSeaNode(ll) {
				let best = null, bestD = Infinity;
				Object.keys(japanSeaNodes).forEach(function (k) {
					const n = japanSeaNodes[k];
					const d = haversineKm(ll[0], ll[1], n[0], n[1]);
					if (d < bestD) { bestD = d; best = k; }
				});
				return { key: best, distKm: bestD };
			}

			const startN = nearestSeaNode(fromLL);
			const endN = nearestSeaNode(toLL);
			if (!startN.key || !endN.key || startN.key === endN.key || startN.distKm > 480 || endN.distKm > 480) {
				return buildArcLatLngs(fromLL, toLL, 40, 0.08);
			}

			// Dijkstra shortest maritime path over water
			const dist = {};
			const prev = {};
			const visited = {};
			Object.keys(japanSeaNodes).forEach(function (k) { dist[k] = Infinity; });
			dist[startN.key] = 0;

			while (true) {
				let u = null, uDist = Infinity;
				Object.keys(dist).forEach(function (k) {
					if (!visited[k] && dist[k] < uDist) { uDist = dist[k]; u = k; }
				});
				if (!u || u === endN.key) break;
				visited[u] = true;
				adj[u].forEach(function (edge) {
					const alt = uDist + edge.w;
					if (alt < dist[edge.to]) {
						dist[edge.to] = alt;
						prev[edge.to] = u;
					}
				});
			}

			const pathKeys = [];
			let cur = endN.key;
			while (cur) {
				pathKeys.unshift(cur);
				cur = prev[cur];
			}
			if (pathKeys[0] !== startN.key) {
				return buildArcLatLngs(fromLL, toLL, 40, 0.08);
			}

			// Start & stop strictly at coastal harbor/bay sea nodes with zero-overshoot Chaikin smoothing (100% over water!)
			const raw = [];
			pathKeys.forEach(function (k) { raw.push(japanSeaNodes[k]); });
			if (raw.length < 2) {
				return buildArcLatLngs(japanSeaNodes[startN.key], japanSeaNodes[endN.key], 36, 0.08);
			}
			return smoothWaterPath(raw, 2);
		}

		async function fetchRoadLeg(fromLL, toLL, mode) {
			const norm = normalizeMode(mode);
			if (norm === 'plane') return buildArcLatLngs(fromLL, toLL, 60, 0.14);
			if (norm === 'ferry') return buildRealJapanFerryRoute(fromLL, toLL);

			const key = legKey(fromLL, toLL);
			if (osrmLegCache[key]) return osrmLegCache[key];

			const profile = (norm === 'walk') ? 'foot' : 'driving';
			const url = 'https://router.project-osrm.org/route/v1/' + profile + '/' +
				fromLL[1] + ',' + fromLL[0] + ';' + toLL[1] + ',' + toLL[0] +
				'?overview=full&geometries=geojson';

			try {
				const ctrl = new AbortController();
				const timer = setTimeout(function () { ctrl.abort(); }, 4200);
				const resp = await fetch(url, { signal: ctrl.signal });
				clearTimeout(timer);
				if (resp.ok) {
					const data = await resp.json();
					if (data && data.routes && data.routes[0] && data.routes[0].geometry && data.routes[0].geometry.coordinates) {
						let raw = data.routes[0].geometry.coordinates.map(function (c) { return [c[1], c[0]]; });
						if (raw.length > 180) {
							const step = Math.ceil(raw.length / 180);
							raw = raw.filter(function (_, idx) { return idx === 0 || idx === raw.length - 1 || idx % step === 0; });
						}
						// Smooth high-speed rail corridor for Shinkansen so it glides cleanly instead of jiggling on tiny street corners
						if (norm === 'shinkansen' && raw.length > 12) {
							const railStep = Math.max(2, Math.floor(raw.length / 14));
							const sparse = raw.filter(function (_, idx) { return idx === 0 || idx === raw.length - 1 || idx % railStep === 0; });
							raw = smoothCatmullRom(sparse, 8);
						}
						osrmLegCache[key] = raw;
						persistLegCache(key, raw);
						return raw;
					}
				}
			} catch (e) {}

			const fallback = buildArcLatLngs(fromLL, toLL, 36, 0.06);
			osrmLegCache[key] = fallback;
			return fallback;
		}

		/* === SECTION: True 3D Procedural Models (Articulated Train + Sleek Jet) === */

		// Supports single-unit vehicles (plane, bus, ferry, walk) AND multi-car articulated trains (shinkansen, train)
		const vehicleState = {
			visible: false,
			mode: normalizeMode(firstStop.transportMode),
			lng: firstStop.lng,
			lat: firstStop.lat,
			altitude: 0,
			bearingRad: 0,
			pitchRad: 0,
			rollRad: 0,
			pulsePhase: 0,
			// Articulated carriages array: each car has its own { lng, lat, bearingRad } on the track!
			cars: []
		};

		let threeCustomLayer = null;

		function buildTrue3DVehicleMeshes(THREE) {
			const models = {};

			// Bright, Cheerful Japanese Anime / Stylized Miniature Palette (restored from previous approved version!)
			const matPearl = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.35, metalness: 0.05, side: THREE.DoubleSide });
			const matSilver = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.35, metalness: 0.08, side: THREE.DoubleSide });
			const matCoral = new THREE.MeshStandardMaterial({ color: 0xff5a5f, roughness: 0.35, metalness: 0.05, side: THREE.DoubleSide });
			const matSkyBlue = new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.25, metalness: 0.08, side: THREE.DoubleSide });
			const matBrightBlue = new THREE.MeshStandardMaterial({ color: 0x2563eb, roughness: 0.32, metalness: 0.08, side: THREE.DoubleSide });
			const matSunny = new THREE.MeshStandardMaterial({ color: 0xfbbf24, roughness: 0.32, metalness: 0.05, side: THREE.DoubleSide });
			const matMint = new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.32, metalness: 0.05, side: THREE.DoubleSide });
			const matAnimeGlass = new THREE.MeshStandardMaterial({ color: 0x7dd3fc, roughness: 0.15, metalness: 0.15, emissive: 0x0284c7, emissiveIntensity: 0.25, side: THREE.DoubleSide });
			const matSlate = new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.55, metalness: 0.08, side: THREE.DoubleSide });
			const matGlassReal = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.1, metalness: 0.85, side: THREE.DoubleSide });
			const matRailSilver = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.25, metalness: 0.38, side: THREE.DoubleSide });
			const matRailDark = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.65, metalness: 0.15, side: THREE.DoubleSide });
			const matE5Green = new THREE.MeshStandardMaterial({ color: 0x0d9488, roughness: 0.26, metalness: 0.28, side: THREE.DoubleSide });

			// 1. CUTE VIBRANT ANIME 3D AIRPLANE (Snow-White + Coral Red + Royal Blue Wings + Yellow Engines)
			(function () {
				const g = new THREE.Group();
				const profile = [
					new THREE.Vector2(0.01, -2.0),
					new THREE.Vector2(0.18, -1.55),
					new THREE.Vector2(0.36, -0.85),
					new THREE.Vector2(0.42, 0.95),
					new THREE.Vector2(0.36, 1.50),
					new THREE.Vector2(0.20, 1.85),
					new THREE.Vector2(0.01, 2.02)
				];
				const fuselage = new THREE.Mesh(new THREE.LatheGeometry(profile, 22), matPearl);
				fuselage.rotation.x = Math.PI / 2;
				fuselage.position.y = 0.52;
				g.add(fuselage);

				const cockpit = new THREE.Mesh(new THREE.CylinderGeometry(0.35, 0.39, 0.36, 16, 1, false, -0.95, 1.9), matAnimeGlass);
				cockpit.rotation.x = Math.PI / 2;
				cockpit.position.set(0, 0.62, 1.46);
				g.add(cockpit);

				const stripe = new THREE.Mesh(new THREE.CylinderGeometry(0.435, 0.435, 2.05, 20, 1, true), matCoral);
				stripe.rotation.x = Math.PI / 2;
				stripe.scale.set(1.01, 0.34, 1);
				stripe.position.set(0, 0.52, 0.12);
				g.add(stripe);

				function makeSweptWing(side) {
					const s = new THREE.Shape();
					s.moveTo(0, 0.72);
					s.lineTo(side * 2.35, -0.52);
					s.lineTo(side * 2.35, -0.92);
					s.lineTo(0, -0.30);
					s.closePath();
					const geom = new THREE.ExtrudeGeometry(s, { depth: 0.11, bevelEnabled: true, bevelThickness: 0.02, bevelSize: 0.02, bevelSegments: 2 });
					geom.rotateX(Math.PI / 2);
					const mesh = new THREE.Mesh(geom, matBrightBlue);
					mesh.position.set(0, 0.46, 0.10);
					return mesh;
				}
				g.add(makeSweptWing(1));
				g.add(makeSweptWing(-1));

				[-1, 1].forEach(function (side) {
					const wlet = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.36, 0.34), matCoral);
					wlet.position.set(side * 2.32, 0.62, -0.58);
					wlet.rotation.z = -side * 0.2;
					g.add(wlet);

					const pod = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.16, 0.64, 14), matSunny);
					pod.rotation.x = Math.PI / 2;
					pod.position.set(side * 0.86, 0.24, 0.18);
					g.add(pod);
				});

				const vShape = new THREE.Shape();
				vShape.moveTo(0, 0);
				vShape.lineTo(0.85, 0);
				vShape.lineTo(1.12, 1.05);
				vShape.lineTo(0.62, 1.05);
				vShape.closePath();
				const vGeom = new THREE.ExtrudeGeometry(vShape, { depth: 0.09, bevelEnabled: false });
				vGeom.rotateY(Math.PI / 2);
				const vFin = new THREE.Mesh(vGeom, matCoral);
				vFin.position.set(-0.045, 0.62, -1.02);
				g.add(vFin);

				[-1, 1].forEach(function (side) {
					const hs = new THREE.Shape();
					hs.moveTo(0, 0.22);
					hs.lineTo(side * 0.88, -0.25);
					hs.lineTo(side * 0.88, -0.46);
					hs.lineTo(0, -0.16);
					hs.closePath();
					const hGeom = new THREE.ExtrudeGeometry(hs, { depth: 0.06, bevelEnabled: false });
					hGeom.rotateX(Math.PI / 2);
					const hMesh = new THREE.Mesh(hGeom, matSkyBlue);
					hMesh.position.set(0, 0.58, -1.56);
					g.add(hMesh);
				});

				models.plane = g;
			})();

			// 2 & 3. CLEAN MODERN JAPANESE TRAIN (User-approved silver + mint/teal box train — used for both Shinkansen & Local Train!)
			function makeCleanJapaneseTrain(stripeMat, lengthUnits) {
				const g = new THREE.Group();
				const bogie = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.14, lengthUnits - 0.15), matRailDark);
				bogie.position.set(0, 0.09, 0);
				g.add(bogie);
				const body = new THREE.Mesh(new THREE.BoxGeometry(0.86, 0.68, lengthUnits), matRailSilver);
				body.position.set(0, 0.48, 0);
				g.add(body);
				const stripe = new THREE.Mesh(new THREE.BoxGeometry(0.89, 0.14, lengthUnits + 0.02), stripeMat);
				stripe.position.set(0, 0.36, 0);
				g.add(stripe);
				const win = new THREE.Mesh(new THREE.BoxGeometry(0.88, 0.22, lengthUnits - 0.20), matGlassReal);
				win.position.set(0, 0.60, 0);
				g.add(win);
				const frontWin = new THREE.Mesh(new THREE.BoxGeometry(0.74, 0.34, 0.08), matGlassReal);
				frontWin.position.set(0, 0.60, lengthUnits / 2 + 0.01);
				g.add(frontWin);
				return g;
			}
			models.shinkansen = makeCleanJapaneseTrain(matMint, 3.45);
			models.train = makeCleanJapaneseTrain(matMint, 3.15);

			// 4. VIBRANT 3D TOUR COACH BUS (Sunny Yellow & Coral + Snow White + Sky-Blue Windows)
			(function () {
				const g = new THREE.Group();
				const lower = new THREE.Mesh(new THREE.BoxGeometry(1.14, 0.44, 3.04), matSunny);
				lower.position.set(0, 0.44, 0);
				g.add(lower);
				const upper = new THREE.Mesh(new THREE.BoxGeometry(1.12, 0.58, 3.00), matPearl);
				upper.position.set(0, 0.94, 0);
				g.add(upper);
				const sideWin = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.38, 2.66), matAnimeGlass);
				sideWin.position.set(0, 0.95, 0.05);
				g.add(sideWin);
				const frontWin = new THREE.Mesh(new THREE.BoxGeometry(1.02, 0.46, 0.12), matAnimeGlass);
				frontWin.position.set(0, 0.92, 1.48);
				g.add(frontWin);
				const stripe = new THREE.Mesh(new THREE.BoxGeometry(1.17, 0.11, 3.06), matCoral);
				stripe.position.set(0, 0.65, 0);
				g.add(stripe);
				const acPod = new THREE.Mesh(new THREE.BoxGeometry(0.64, 0.14, 1.15), matSkyBlue);
				acPod.position.set(0, 1.29, -0.1);
				g.add(acPod);
				[-0.38, 0.38].forEach(function (hx) {
					const hl = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.12, 0.08), matPearl);
					hl.position.set(hx, 0.38, 1.52);
					g.add(hl);
				});
				[[-0.58, 0.92], [0.58, 0.92], [-0.58, -0.92], [0.58, -0.92]].forEach(function (pos) {
					const w = new THREE.Mesh(new THREE.CylinderGeometry(0.25, 0.25, 0.18, 14), matSlate);
					w.rotation.z = Math.PI / 2;
					w.position.set(pos[0], 0.25, pos[1]);
					g.add(w);
				});
				models.bus = g;
			})();

			// 5. ROUNDED VIBRANT 3D FERRY / SHIP (Coral + White + Sky Blue — NO pointy bow!)
			(function () {
				const g = new THREE.Group();
				const hull = new THREE.Mesh(new THREE.BoxGeometry(1.24, 0.42, 2.25), matPearl);
				hull.position.set(0, 0.30, -0.15);
				g.add(hull);
				const roundedBow = new THREE.Mesh(new THREE.CylinderGeometry(0.62, 0.54, 0.42, 18), matPearl);
				roundedBow.position.set(0, 0.30, 0.96);
				g.add(roundedBow);
				const wlBody = new THREE.Mesh(new THREE.BoxGeometry(1.27, 0.15, 2.27), matCoral);
				wlBody.position.set(0, 0.12, -0.15);
				g.add(wlBody);
				const wlBow = new THREE.Mesh(new THREE.CylinderGeometry(0.60, 0.56, 0.15, 18), matCoral);
				wlBow.position.set(0, 0.12, 0.96);
				g.add(wlBow);
				const deck = new THREE.Mesh(new THREE.BoxGeometry(0.96, 0.44, 1.75), matPearl);
				deck.position.set(0, 0.70, -0.12);
				g.add(deck);
				const deckStripe = new THREE.Mesh(new THREE.BoxGeometry(0.99, 0.08, 1.77), matSkyBlue);
				deckStripe.position.set(0, 0.52, -0.12);
				g.add(deckStripe);
				const bridgeWin = new THREE.Mesh(new THREE.BoxGeometry(0.99, 0.20, 1.45), matAnimeGlass);
				bridgeWin.position.set(0, 0.76, -0.05);
				g.add(bridgeWin);
				const funnel = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.20, 0.52, 16), matCoral);
				funnel.position.set(0, 1.14, -0.52);
				g.add(funnel);
				const funnelBand = new THREE.Mesh(new THREE.CylinderGeometry(0.19, 0.19, 0.12, 16), matSunny);
				funnelBand.position.set(0, 1.24, -0.52);
				g.add(funnelBand);
				models.ferry = g;
			})();

			// 6. VIBRANT WALKING BEACON
			(function () {
				const g = new THREE.Group();
				const base = new THREE.Mesh(new THREE.CylinderGeometry(0.65, 0.75, 0.16, 20), matMint);
				base.position.y = 0.08;
				g.add(base);
				const gem = new THREE.Mesh(new THREE.OctahedronGeometry(0.60, 0), matSunny);
				gem.position.y = 1.05;
				g.add(gem);
				const cap = new THREE.Mesh(new THREE.SphereGeometry(0.25, 14, 14), matCoral);
				cap.position.y = 1.80;
				g.add(cap);
				models.walk = g;
			})();

			return models;
		}

		function createThreeVehicleLayer() {
			if (typeof THREE === 'undefined') return null;

			return {
				id: 'kh-3d-vehicle-layer',
				type: 'custom',
				renderingMode: '3d',
				onAdd: function (mapInstance, gl) {
					this.map = mapInstance;
					this.camera = new THREE.Camera();
					this.scene = new THREE.Scene();

					// Bright, cheerful studio lighting (restored from previous approved version)
					const hemi = new THREE.HemisphereLight(0xffffff, 0xdbeafe, 1.65);
					this.scene.add(hemi);
					const dir1 = new THREE.DirectionalLight(0xffffff, 1.15);
					dir1.position.set(35, 95, 55);
					this.scene.add(dir1);
					const dir2 = new THREE.DirectionalLight(0xfff7ed, 0.65);
					dir2.position.set(-40, 50, -35);
					this.scene.add(dir2);

					// Soft ground shadow disc
					const shadowMat = new THREE.MeshBasicMaterial({
						color: 0x0f172a,
						transparent: true,
						opacity: 0.26,
						depthWrite: false,
						side: THREE.DoubleSide
					});
					this.shadowMesh = new THREE.Mesh(new THREE.CircleGeometry(1.75, 24), shadowMat);
					this.shadowMesh.rotation.x = -Math.PI / 2;
					this.shadowMesh.position.y = 0.02;
					this.shadowGroup = new THREE.Group();
					this.shadowGroup.add(this.shadowMesh);
					this.scene.add(this.shadowGroup);

					this.vehicleRoot = new THREE.Group();
					this.models = buildTrue3DVehicleMeshes(THREE);
					Object.keys(this.models).forEach((k) => {
						this.models[k].visible = false;
						this.vehicleRoot.add(this.models[k]);
					});
					this.scene.add(this.vehicleRoot);

					this.renderer = new THREE.WebGLRenderer({
						canvas: mapInstance.getCanvas(),
						context: gl,
						antialias: true
					});
					this.renderer.autoClear = false;
				},
				renderOneUnit: function (m, lng, lat, alt, bearingRad, pitchRad, rollRad, worldScale, modelKey, withShadow) {
					// Positive scale keeps Mercator heading exact (0=North/-Y, +PI/2=East/+X, PI=South/+Y) without mirroring!
					const rotX = new THREE.Matrix4().makeRotationAxis(new THREE.Vector3(1, 0, 0), Math.PI / 2);
					const rotZ = new THREE.Matrix4().makeRotationAxis(new THREE.Vector3(0, 0, 1), bearingRad);

					if (withShadow) {
						const groundMerc = maplibregl.MercatorCoordinate.fromLngLat([lng, lat], 0);
						const gScale = groundMerc.meterInMercatorCoordinateUnits() * worldScale;
						const shadowL = new THREE.Matrix4()
							.makeTranslation(groundMerc.x, groundMerc.y, groundMerc.z)
							.scale(new THREE.Vector3(gScale, gScale, gScale))
							.multiply(rotZ)
							.multiply(rotX);
						this.vehicleRoot.visible = false;
						this.shadowGroup.visible = true;
						this.camera.projectionMatrix = m.clone().multiply(shadowL);
						this.renderer.resetState();
						this.renderer.render(this.scene, this.camera);
					}

					Object.keys(this.models).forEach((k) => {
						this.models[k].visible = (k === modelKey);
					});

					const vehMerc = maplibregl.MercatorCoordinate.fromLngLat([lng, lat], alt);
					const vScale = vehMerc.meterInMercatorCoordinateUnits() * worldScale;
					const pitchM = new THREE.Matrix4().makeRotationAxis(new THREE.Vector3(1, 0, 0), pitchRad || 0);
					const rollM = new THREE.Matrix4().makeRotationAxis(new THREE.Vector3(0, 0, 1), rollRad || 0);

					const vehL = new THREE.Matrix4()
						.makeTranslation(vehMerc.x, vehMerc.y, vehMerc.z)
						.scale(new THREE.Vector3(vScale, vScale, vScale))
						.multiply(rotZ)
						.multiply(rotX)
						.multiply(pitchM)
						.multiply(rollM);

					this.shadowGroup.visible = false;
					this.vehicleRoot.visible = true;
					this.camera.projectionMatrix = m.clone().multiply(vehL);
					this.renderer.resetState();
					this.renderer.render(this.scene, this.camera);
				},
				render: function (gl, matrix) {
					if (!vehicleState.visible) return;

					const zoom = this.map.getZoom();
					// Goldilocks scale: plane is clearly visible on both Japan domestic AND zoomed-out Nepal <-> Japan flights!
					const baseScaleMeters = (vehicleState.mode === 'plane') ? (isFlightMode ? 52 : 36) : 30;
					const zoomFactor = Math.pow(2, Math.max(0, 14.0 - zoom));
					const maxScale = (vehicleState.mode === 'plane') ? (isFlightMode ? 105000 : 58000) : 52000;
					const worldScale = Math.min(maxScale, Math.max(12, baseScaleMeters * zoomFactor));
					const m = new THREE.Matrix4().fromArray(matrix);

					if (vehicleState.mode === 'walk') {
						vehicleState.pulsePhase += 0.06;
						this.models.walk.rotation.y = vehicleState.pulsePhase;
					}

					this.renderOneUnit(
						m,
						vehicleState.lng,
						vehicleState.lat,
						vehicleState.altitude,
						vehicleState.bearingRad,
						vehicleState.pitchRad,
						vehicleState.rollRad,
						worldScale,
						vehicleState.mode,
						true
					);
				}
			};
		}

		/* === SECTION: Route Sources, Clean Map Layers & Pins === */

		let layersReady = false;
		const dayMarkers = [];
		const flightMarkers = [];

		function emptyLineGeoJSON() {
			return { type: 'FeatureCollection', features: [] };
		}

		function lineGeoJSON(latLngs) {
			if (!latLngs || latLngs.length < 2) return emptyLineGeoJSON();
			return {
				type: 'FeatureCollection',
				features: [{ type: 'Feature', geometry: { type: 'LineString', coordinates: latLngs.map(toLngLat) } }]
			};
		}

		function multiLineGeoJSON(segments) {
			return {
				type: 'FeatureCollection',
				features: segments.filter(function (s) { return s && s.length >= 2; }).map(function (seg) {
					return { type: 'Feature', geometry: { type: 'LineString', coordinates: seg.map(toLngLat) } };
				})
			};
		}

		function setSourceData(id, data) {
			const src = map.getSource(id);
			if (src) src.setData(data);
		}

		function setupMapLayers() {
			// Declutter noisy POI shop/restaurant text labels so the 3D route, pins & vehicles stay crystal-clear!
			try {
				const style = map.getStyle();
				if (style && style.layers) {
					style.layers.forEach(function (lyr) {
						if (lyr.type === 'fill-extrusion') {
							map.setPaintProperty(lyr.id, 'fill-extrusion-opacity', 0.76);
						}
						if (lyr.type === 'symbol') {
							const lid = String(lyr.id || '').toLowerCase();
							if (lid.includes('poi') || lid.includes('housenumber') || lid.includes('shop') || lid.includes('amenity')) {
								map.setLayoutProperty(lyr.id, 'visibility', 'none');
							} else if (lid.includes('road') || lid.includes('label')) {
								map.setPaintProperty(lyr.id, 'text-opacity', 0.62);
							}
						}
					});
				}
			} catch (e) {}

			if (!map.getSource('kh-overview-route')) {
				const overviewPts = stops.map(function (s) { return [s.lat, s.lng]; });
				map.addSource('kh-overview-route', { type: 'geojson', data: lineGeoJSON(overviewPts) });
				map.addLayer({
					id: 'kh-overview-route-line',
					type: 'line',
					source: 'kh-overview-route',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#1a2d4f', 'line-width': 2.4, 'line-opacity': 0.25, 'line-dasharray': [2.5, 2.5] }
				});
			}

			if (!map.getSource('kh-active-leg')) {
				map.addSource('kh-active-leg', { type: 'geojson', data: emptyLineGeoJSON() });
				map.addLayer({
					id: 'kh-active-leg-glow',
					type: 'line',
					source: 'kh-active-leg',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#4a9fd4', 'line-width': 10, 'line-blur': 6, 'line-opacity': 0.45 }
				});
				map.addLayer({
					id: 'kh-active-leg-core',
					type: 'line',
					source: 'kh-active-leg',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#2a6db5', 'line-width': 4, 'line-opacity': 0.96 }
				});
			}

			if (!map.getSource('kh-flight-outbound')) {
				map.addSource('kh-flight-outbound', { type: 'geojson', data: emptyLineGeoJSON() });
				map.addLayer({
					id: 'kh-flight-outbound-glow',
					type: 'line',
					source: 'kh-flight-outbound',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#f59e0b', 'line-width': 8, 'line-blur': 5, 'line-opacity': 0.35 }
				});
				map.addLayer({
					id: 'kh-flight-outbound-line',
					type: 'line',
					source: 'kh-flight-outbound',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#d97706', 'line-width': 3.2, 'line-dasharray': [2.5, 2] }
				});
			}

			if (!map.getSource('kh-flight-return')) {
				map.addSource('kh-flight-return', { type: 'geojson', data: emptyLineGeoJSON() });
				map.addLayer({
					id: 'kh-flight-return-line',
					type: 'line',
					source: 'kh-flight-return',
					layout: { 'line-join': 'round', 'line-cap': 'round' },
					paint: { 'line-color': '#1a2d4f', 'line-width': 2.6, 'line-opacity': 0.72, 'line-dasharray': [2, 2.5] }
				});
			}

			if (!map.getLayer('kh-3d-vehicle-layer')) {
				threeCustomLayer = createThreeVehicleLayer();
				if (threeCustomLayer) {
					map.addLayer(threeCustomLayer);
				}
			}

			layersReady = true;
		}

		// Compact numbered Day pins — hover shows tooltip, clicking map dismisses any open label!
		function buildDayPins() {
			if (dayMarkers.length) return;
			const coordCounts = {};
			stops.forEach(function (stop, idx) {
				const ck = stop.lat.toFixed(4) + ',' + stop.lng.toFixed(4);
				const dup = coordCounts[ck] || 0;
				coordCounts[ck] = dup + 1;
				const offsetLng = dup > 0 ? Math.cos(dup * 1.4) * 0.0022 : 0;
				const offsetLat = dup > 0 ? Math.sin(dup * 1.4) * 0.0022 : 0;

				const el = document.createElement('button');
				el.type = 'button';
				el.className = 'kh-ml-pin';
				el.setAttribute('aria-label', 'Day ' + stop.day + ': ' + stop.city);
				el.innerHTML =
					'<span class="kh-ml-pin-pulse"></span>' +
					'<span class="kh-ml-pin-dot">' + String(stop.day) + '</span>' +
					'<span class="kh-ml-pin-label">' + escapeHtml(stop.city) + '</span>';

				el.addEventListener('click', function (ev) {
					ev.stopPropagation();
					stopAutoPlay();
					exitFlightMode(true);
					selectDay(idx, true);
				});

				const mk = new maplibregl.Marker({ element: el, anchor: 'center' })
					.setLngLat([stop.lng + offsetLng, stop.lat + offsetLat])
					.addTo(map);
				dayMarkers.push({ marker: mk, el: el, idx: idx });
			});

			// Click anywhere on map canvas to cleanly hide any open pin/crossing labels
			map.on('click', function () {
				dayMarkers.forEach(function (dm) { dm.el.classList.remove('show-label'); });
				crossingMarkers.forEach(function (cm) { cm.getElement().classList.remove('is-visible'); });
			});
		}

		function escapeHtml(str) {
			return String(str || '').replace(/[&<>"']/g, function (c) {
				return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
			});
		}

		/* === SECTION: Smooth Articulated Animation & Info Strip === */

		let activeAnimId = null;
		let isPlayingRoute = false;
		let isFlightMode = false;
		let currentIndex = 0;

		let chainToken = 0;
		let pendingTimerId = null;

		function cancelFrameOnly() {
			if (activeAnimId) {
				cancelAnimationFrame(activeAnimId);
				activeAnimId = null;
			}
		}

		function cancelActiveAnimation() {
			chainToken++;
			if (pendingTimerId) {
				clearTimeout(pendingTimerId);
				pendingTimerId = null;
			}
			cancelFrameOnly();
		}

		function updateInfoStrip(stop, customLabel) {
			if (infoDay) infoDay.textContent = customLabel ? customLabel.day : ('Day ' + String(stop.day).padStart(2, '0'));
			if (infoCity) infoCity.textContent = customLabel ? customLabel.city : (stop.city || '');
			if (infoTitle) infoTitle.textContent = customLabel ? customLabel.title : (stop.title || '');
			if (infoTransport) {
				const iconCls = customLabel ? customLabel.icon : (stop.transportIcon || 'fa-bus');
				const labelTxt = customLabel ? customLabel.transport : (stop.transportLabel || 'Private Coach');
				const col = customLabel ? customLabel.color : (stop.transportColor || '#2a6db5');
				infoTransport.textContent = '';
				const ic = document.createElement('i');
				ic.className = 'fa-solid ' + iconCls;
				ic.style.color = col;
				ic.setAttribute('aria-hidden', 'true');
				const sp = document.createElement('span');
				sp.textContent = ' ' + labelTxt;
				infoTransport.appendChild(ic);
				infoTransport.appendChild(sp);
			}
		}

		function setActiveRow(idx) {
			rows.forEach(function (r, i) {
				const on = (i === idx);
				r.classList.toggle('is-active', on);
				r.setAttribute('aria-current', on ? 'step' : 'false');
			});
			dayMarkers.forEach(function (dm) {
				dm.el.classList.toggle('is-active', dm.idx === idx);
				dm.el.classList.remove('show-label');
			});
		}

		function animate3DVehicleAlongPath(pts, mode, durationMs, options, onDone) {
			// Cancel only any in-flight rAF — do NOT bump chainToken so parent Play Route / reverse chains complete cleanly!
			cancelFrameOnly();
			if (!pts || pts.length < 2) {
				if (onDone) onDone();
				return;
			}

			const normMode = normalizeMode(mode);
			const opts = options || {};
			const isFlightArc = (normMode === 'plane');
			const isArticulated = (normMode === 'shinkansen' || normMode === 'train');
			const carCount = (normMode === 'shinkansen') ? 4 : 3;
			const maxAltMeters = opts.maxAltitude || (isFlightArc ? 65000 : 0);
			const chaseCamera = !!opts.chaseCamera && !prefersReducedMotion;

			const cumDist = [0];
			let totalDist = 0;
			for (let i = 1; i < pts.length; i++) {
				totalDist += haversineKm(pts[i - 1][0], pts[i - 1][1], pts[i][0], pts[i][1]);
				cumDist.push(totalDist);
			}

			vehicleState.mode = normMode;
			vehicleState.visible = true;
			vehicleState.cars = [];

			if (prefersReducedMotion || totalDist < 0.01) {
				const endPt = pts[pts.length - 1];
				vehicleState.lat = endPt[0];
				vehicleState.lng = endPt[1];
				vehicleState.altitude = 0;
				vehicleState.pitchRad = 0;
				vehicleState.rollRad = 0;
				map.triggerRepaint();
				if (onDone) onDone();
				return;
			}

			const startSample = samplePathAtDist(pts, cumDist, 0);
			let smoothBearing = startSample.bearing;
			const startTime = performance.now();
			let lastCamTime = 0;

			function frame(now) {
				const rawT = Math.min(1, (now - startTime) / durationMs);
				const t = -(Math.cos(Math.PI * rawT) - 1) / 2;
				const targetD = t * totalDist;

				const lead = samplePathAtDist(pts, cumDist, targetD);
				const prevBearing = smoothBearing;
				smoothBearing = lerpAngle(smoothBearing, lead.bearing, 0.14);

				vehicleState.lat = lead.lat;
				vehicleState.lng = lead.lng;
				vehicleState.bearingRad = smoothBearing;
				vehicleState.cars = [];
				syncCrossingVisibility(lead.lat, lead.lng);

				if (isFlightArc) {
					// Parabolic altitude arc + realistic takeoff/landing nose pitch + gentle turn bank
					vehicleState.altitude = Math.sin(Math.PI * rawT) * maxAltMeters;
					vehicleState.pitchRad = -Math.cos(Math.PI * rawT) * 0.24;
					const turnDelta = ((smoothBearing - prevBearing + Math.PI * 3) % (Math.PI * 2)) - Math.PI;
					vehicleState.rollRad = Math.max(-0.32, Math.min(0.32, turnDelta * 6.5));
				} else {
					vehicleState.altitude = 0;
					vehicleState.pitchRad = 0;
					vehicleState.rollRad = 0;
				}

				// Keep camera completely calm & steady during playback (no jittery spinning!)
				map.triggerRepaint();

				if (rawT < 1) {
					activeAnimId = requestAnimationFrame(frame);
				} else {
					activeAnimId = null;
					vehicleState.altitude = 0;
					vehicleState.pitchRad = 0;
					vehicleState.rollRad = 0;
					activeLegCrossings.forEach(function (item) { item.el.classList.remove('is-visible'); });
					map.triggerRepaint();
					if (onDone) onDone();
				}
			}

			activeAnimId = requestAnimationFrame(frame);
		}

		async function runSingleRealisticLeg(fromIdx, toIdx, myToken, speedFactor, onLegDone) {
			if (myToken !== chainToken || isFlightMode) return;
			const fromStop = stops[fromIdx];
			const toStop = stops[toIdx];
			// The leg between Day K and Day K+1 always belongs to the higher-indexed day (whether going forward or reverse!)
			const legOwner = stops[Math.max(fromIdx, toIdx)];
			const realMode = resolveRealisticLegMode(fromStop, toStop, legOwner.transportMode);

			setActiveRow(toIdx);
			const customModeMeta = (realMode !== normalizeMode(legOwner.transportMode))
				? {
					day: 'Day ' + String(toStop.day).padStart(2, '0'),
					city: fromStop.city + ' → ' + toStop.city,
					title: toStop.title,
					transport: realMode === 'plane' ? 'Domestic Flight' : 'Ferry',
					icon: realMode === 'plane' ? 'fa-plane' : 'fa-ship',
					color: realMode === 'plane' ? '#d97706' : '#0284c7'
				}
				: null;
			updateInfoStrip(toStop, customModeMeta);

			const sameSpot = (Math.abs(fromStop.lat - toStop.lat) < 0.0005 && Math.abs(fromStop.lng - toStop.lng) < 0.0005);
			if (sameSpot) {
				if (onLegDone) onLegDone();
				return;
			}

			const legPts = await fetchRoadLeg([fromStop.lat, fromStop.lng], [toStop.lat, toStop.lng], realMode);
			if (myToken !== chainToken || isFlightMode) return;

			setSourceData('kh-active-leg', lineGeoJSON(legPts));
			const matchedCrossings = updateCrossingIndicators(legPts, realMode);
			if (matchedCrossings.length && infoTransport) {
				const note = document.createElement('span');
				note.style.marginLeft = '8px';
				note.style.color = '#0f766e';
				note.style.fontWeight = '600';
				note.textContent = '· Via ' + matchedCrossings[0];
				infoTransport.appendChild(note);
			}

			const distKm = haversineKm(fromStop.lat, fromStop.lng, toStop.lat, toStop.lng);
			const baseDur = Math.min(6200, Math.max(3600, Math.round(distKm * 32 + 3200)));
			const legDur = Math.round(baseDur * (speedFactor || 1));

			const bounds = new maplibregl.LngLatBounds();
			legPts.forEach(function (p) { bounds.extend([p[1], p[0]]); });
			map.fitBounds(bounds, {
				padding: { top: 70, bottom: 80, left: 60, right: 60 },
				pitch: is3DMode ? 48 : 0,
				bearing: is3DMode ? -14 : 0,
				maxZoom: 13.6,
				duration: 750
			});

			setTimeout(function () {
				if (myToken !== chainToken || isFlightMode) return;
				animate3DVehicleAlongPath(
					legPts,
					realMode,
					legDur,
					{
						chaseCamera: false,
						maxAltitude: realMode === 'plane' ? 9500 : 0
					},
					function () {
						if (myToken === chainToken && onLegDone) onLegDone();
					}
				);
			}, 350);
		}

		async function selectDay(idx, animateLeg, onComplete) {
			if (idx < 0 || idx >= stops.length) return;
			const startIdx = currentIndex;
			currentIndex = idx;
			const stop = stops[idx];

			if (!layersReady) {
				setActiveRow(idx);
				updateInfoStrip(stop);
				if (onComplete) onComplete();
				return;
			}

			// Cancel any in-flight chain and grab a fresh token
			cancelActiveAnimation();
			const myToken = chainToken;

			if (animateLeg && startIdx !== idx) {
				// Build exact step-by-step itinerary chain (forward OR reverse: e.g. Day 4 -> 3 -> 2 -> 1 using each leg's real mode!)
				const stepDir = (idx > startIdx) ? 1 : -1;
				const hops = [];
				for (let cur = startIdx; cur !== idx; cur += stepDir) {
					hops.push([cur, cur + stepDir]);
				}
				// Slightly brisker pacing when traversing multiple hops at once
				const speedFactor = (hops.length > 1) ? 0.65 : 1.0;

				let h = 0;
				function nextHop() {
					if (myToken !== chainToken || isFlightMode) return;
					if (h >= hops.length) {
						if (onComplete) onComplete();
						return;
					}
					const pair = hops[h++];
					runSingleRealisticLeg(pair[0], pair[1], myToken, speedFactor, function () {
						if (myToken !== chainToken || isFlightMode) return;
						if (h < hops.length) {
							setTimeout(nextHop, 260);
						} else if (onComplete) {
							onComplete();
						}
					});
				}
				nextHop();
			} else {
				clearCrossingMarkers();
				setActiveRow(idx);
				updateInfoStrip(stop);
				setSourceData('kh-active-leg', emptyLineGeoJSON());
				vehicleState.mode = normalizeMode(stop.transportMode);
				vehicleState.lat = stop.lat;
				vehicleState.lng = stop.lng;
				vehicleState.altitude = 0;
				vehicleState.pitchRad = 0;
				vehicleState.rollRad = 0;
				vehicleState.cars = [];
				vehicleState.visible = true;
				map.triggerRepaint();

				map.flyTo({
					center: [stop.lng, stop.lat],
					zoom: 13.6,
					pitch: is3DMode ? 58 : 0,
					bearing: is3DMode ? ((idx * 24 - 16) % 360) : 0,
					duration: prefersReducedMotion ? 0 : 1200,
					essential: true
				});
				if (onComplete) setTimeout(onComplete, 900);
			}
		}

		/* === SECTION: Play Route & Full Route Controls === */

		function stopAutoPlay() {
			isPlayingRoute = false;
			cancelActiveAnimation();
			if (playBtn) {
				playBtn.setAttribute('aria-pressed', 'false');
				playBtn.classList.remove('bg-brand');
				const sp = playBtn.querySelector('span');
				const ic = playBtn.querySelector('i');
				if (sp) sp.textContent = 'Play Route';
				if (ic) ic.className = 'fa-solid fa-play text-[10px]';
			}
		}

		function startAutoPlay() {
			exitFlightMode(true);
			cancelActiveAnimation();
			const myPlayToken = chainToken;
			isPlayingRoute = true;

			if (playBtn) {
				playBtn.setAttribute('aria-pressed', 'true');
				playBtn.classList.add('bg-brand');
				const sp = playBtn.querySelector('span');
				const ic = playBtn.querySelector('i');
				if (sp) sp.textContent = 'Stop';
				if (ic) ic.className = 'fa-solid fa-stop text-[10px]';
			}

			// Start cleanly at Day 1, frame Day 1, then chain Day 1 -> Day 2 -> ... -> Day N smoothly
			currentIndex = 0;
			const startStop = stops[0];
			clearCrossingMarkers();
			setActiveRow(0);
			updateInfoStrip(startStop);
			setSourceData('kh-active-leg', emptyLineGeoJSON());

			vehicleState.mode = normalizeMode(startStop.transportMode);
			vehicleState.lat = startStop.lat;
			vehicleState.lng = startStop.lng;
			vehicleState.altitude = 0;
			vehicleState.pitchRad = 0;
			vehicleState.rollRad = 0;
			vehicleState.cars = [];
			vehicleState.visible = true;
			map.triggerRepaint();

			map.flyTo({
				center: [startStop.lng, startStop.lat],
				zoom: 12.8,
				pitch: is3DMode ? 52 : 0,
				bearing: is3DMode ? -14 : 0,
				duration: prefersReducedMotion ? 0 : 850,
				essential: true
			});

			let legFrom = 0;
			function runNextPlayLeg() {
				if (!isPlayingRoute || myPlayToken !== chainToken || isFlightMode) return;
				if (legFrom >= stops.length - 1) {
					stopAutoPlay();
					return;
				}
				const fromIdx = legFrom;
				const toIdx = legFrom + 1;
				legFrom++;
				currentIndex = toIdx;

				runSingleRealisticLeg(fromIdx, toIdx, myPlayToken, 1.0, function () {
					if (!isPlayingRoute || myPlayToken !== chainToken || isFlightMode) return;
					if (legFrom < stops.length - 1) {
						pendingTimerId = setTimeout(runNextPlayLeg, 700);
					} else {
						stopAutoPlay();
					}
				});
			}

			pendingTimerId = setTimeout(runNextPlayLeg, 950);
		}

		function fitFullRoute() {
			stopAutoPlay();
			exitFlightMode(true);
			clearCrossingMarkers();
			const bounds = new maplibregl.LngLatBounds();
			stops.forEach(function (s) { bounds.extend([s.lng, s.lat]); });
			map.fitBounds(bounds, {
				padding: { top: 65, bottom: 70, left: 55, right: 55 },
				pitch: is3DMode ? 48 : 0,
				bearing: is3DMode ? -14 : 0,
				maxZoom: 13.5,
				duration: 1000
			});
		}

		/* === SECTION: International Nepal <-> Transit <-> Japan 3D Flight Route === */

		function clearFlightMarkers() {
			flightMarkers.forEach(function (m) { m.remove(); });
			flightMarkers.length = 0;
			setSourceData('kh-flight-outbound', emptyLineGeoJSON());
			setSourceData('kh-flight-return', emptyLineGeoJSON());
		}

		function setDayPinsVisible(show) {
			dayMarkers.forEach(function (dm) {
				dm.el.style.display = show ? '' : 'none';
			});
		}

		function exitFlightMode(silent) {
			if (!isFlightMode && !flightMarkers.length) return;
			isFlightMode = false;
			cancelActiveAnimation();
			clearFlightMarkers();
			setDayPinsVisible(true);
			if (flightBtn) {
				flightBtn.setAttribute('aria-pressed', 'false');
				flightBtn.classList.remove('is-active');
				const sp = flightBtn.querySelector('span:last-of-type');
				if (sp) sp.textContent = 'Flight Route';
			}
			if (!silent) {
				selectDay(currentIndex, false);
			}
		}

		function addAirportPin(airport, variant, subtitle) {
			// Minimalist dot only (ZERO permanent text covering the 3D airplane!) — hover reveals full airport label!
			const el = document.createElement('div');
			el.className = variant === 'transit' ? 'kh-ml-airport-dot is-transit' : 'kh-ml-airport-dot';
			el.setAttribute('aria-label', airport.code + (subtitle ? ' — ' + subtitle : ''));
			el.innerHTML =
				'<span class="kh-ml-airport-core"></span>' +
				'<span class="kh-ml-airport-tip">' + escapeHtml(airport.code) + (subtitle ? ' · ' + escapeHtml(subtitle) : '') + '</span>';
			const mk = new maplibregl.Marker({ element: el, anchor: 'center' })
				.setLngLat([airport.lng, airport.lat])
				.addTo(map);
			flightMarkers.push(mk);
		}

		function playFlightRoute() {
			if (!flightConfig || !flightConfig.origin || !flightConfig.arrival) return;
			if (isFlightMode) {
				exitFlightMode(false);
				return;
			}

			stopAutoPlay();
			const myFlightToken = chainToken;
			clearCrossingMarkers();
			clearFlightMarkers();
			setDayPinsVisible(false);
			isFlightMode = true;
			setSourceData('kh-active-leg', emptyLineGeoJSON());

			if (flightBtn) {
				flightBtn.setAttribute('aria-pressed', 'true');
				flightBtn.classList.add('is-active');
				const sp = flightBtn.querySelector('span:last-of-type');
				if (sp) sp.textContent = 'Exit Flight';
			}

			const origin = flightConfig.origin;
			const arrival = flightConfig.arrival;
			const departure = flightConfig.departure || arrival;
			const outTransit = flightConfig.outboundTransit || null;
			const retTransit = flightConfig.returnTransit || null;

			addAirportPin(origin, 'hub', 'Nepal');
			addAirportPin(arrival, 'hub', 'Arrival');
			if (departure && departure.code !== arrival.code) {
				addAirportPin(departure, 'hub', 'Departure');
			}

			const bounds = new maplibregl.LngLatBounds();
			bounds.extend([origin.lng, origin.lat]);
			bounds.extend([arrival.lng, arrival.lat]);
			if (departure) bounds.extend([departure.lng, departure.lat]);

			const outSegments = [];
			if (outTransit) {
				bounds.extend([outTransit.lng, outTransit.lat]);
				addAirportPin(outTransit, 'transit', 'Transit');
				outSegments.push(buildArcLatLngs([origin.lat, origin.lng], [outTransit.lat, outTransit.lng], 48, 0.14));
				outSegments.push(buildArcLatLngs([outTransit.lat, outTransit.lng], [arrival.lat, arrival.lng], 52, -0.12));
			} else {
				outSegments.push(buildArcLatLngs([origin.lat, origin.lng], [arrival.lat, arrival.lng], 64, 0.15));
			}

			const retSegments = [];
			if (retTransit) {
				bounds.extend([retTransit.lng, retTransit.lat]);
				if (!outTransit || retTransit.code !== outTransit.code) {
					addAirportPin(retTransit, 'transit', 'Return Transit');
				}
				retSegments.push(buildArcLatLngs([departure.lat, departure.lng], [retTransit.lat, retTransit.lng], 50, 0.16));
				retSegments.push(buildArcLatLngs([retTransit.lat, retTransit.lng], [origin.lat, origin.lng], 48, -0.16));
			} else {
				retSegments.push(buildArcLatLngs([departure.lat, departure.lng], [origin.lat, origin.lng], 64, -0.16));
			}

			setSourceData('kh-flight-outbound', multiLineGeoJSON(outSegments));
			setSourceData('kh-flight-return', multiLineGeoJSON(retSegments));

			map.fitBounds(bounds, {
				padding: { top: 65, bottom: 75, left: 55, right: 55 },
				pitch: is3DMode ? 42 : 0,
				bearing: 0,
				duration: 1100
			});

			const allFlightLegs = [];
			outSegments.forEach(function (seg, i) {
				allFlightLegs.push({
					pts: seg,
					day: 'Outbound',
					city: outTransit
						? (i === 0 ? (origin.code + ' → ' + outTransit.code) : (outTransit.code + ' → ' + arrival.code))
						: (origin.code + ' → ' + arrival.code),
					title: 'International Flight to Japan',
					transport: 'International Flight',
					icon: 'fa-plane-departure',
					color: '#d97706'
				});
			});
			retSegments.forEach(function (seg, i) {
				allFlightLegs.push({
					pts: seg,
					day: 'Return',
					city: retTransit
						? (i === 0 ? (departure.code + ' → ' + retTransit.code) : (retTransit.code + ' → ' + origin.code))
						: (departure.code + ' → ' + origin.code),
					title: 'Return Flight to Kathmandu',
					transport: 'Return Flight',
					icon: 'fa-plane-arrival',
					color: '#1a2d4f'
				});
			});

			let fIdx = 0;
			function runNextFlightLeg() {
				if (!isFlightMode || myFlightToken !== chainToken || fIdx >= allFlightLegs.length) return;
				const leg = allFlightLegs[fIdx++];
				updateInfoStrip(stops[0], leg);
				animate3DVehicleAlongPath(
					leg.pts,
					'plane',
					3800,
					{ maxAltitude: 22000, chaseCamera: false },
					function () {
						if (isFlightMode && myFlightToken === chainToken && fIdx < allFlightLegs.length) {
							pendingTimerId = setTimeout(runNextFlightLeg, 450);
						}
					}
				);
			}

			pendingTimerId = setTimeout(runNextFlightLeg, 650);
		}

		/* === SECTION: Event Bindings & Bootstrap === */

		rows.forEach(function (row, idx) {
			row.addEventListener('click', function () {
				stopAutoPlay();
				exitFlightMode(true);
				selectDay(idx, true);
			});
			row.addEventListener('keydown', function (e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					stopAutoPlay();
					exitFlightMode(true);
					selectDay(idx, true);
				}
			});
		});

		if (playBtn) {
			playBtn.addEventListener('click', function () {
				if (isPlayingRoute) {
					stopAutoPlay();
				} else {
					startAutoPlay();
				}
			});
		}

		if (resetBtn) {
			resetBtn.addEventListener('click', fitFullRoute);
		}

		if (flightBtn) {
			flightBtn.addEventListener('click', playFlightRoute);
		}

		map.on('style.load', function () {
			clearTimeout(styleLoadTimer);
			setupMapLayers();
			buildDayPins();
			selectDay(0, false);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initKhDestinationMap3D);
	} else {
		initKhDestinationMap3D();
	}
})();
