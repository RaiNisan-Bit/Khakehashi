/**
 * Interactive Japan Destination Route Map Controller
 *
 * Powers the Leaflet.js route map on single destination pages, including:
 * - Day-numbered landmark pins with duplicate-coordinate separation
 * - OSRM road geometry fetching with silent WordPress post-meta AJAX caching
 * - Automatic Japanese undersea tunnel & bay bridge proximity indicators
 * - 3D-shaded rotating SVG vehicle animations (Shinkansen, Coach, Train, Flight, Ferry, Walk)
 * - Chained Play Route auto-tour and Full Route camera framing
 * - International Nepal <-> Transit <-> Japan round-trip flight route animation
 *
 * Reads PHP-injected configuration from `window.khDestinationMapConfig`.
 *
 * @package Khakehashi_Educational_Tours
 * @author  Nisan Rai <https://nissanrai.com.np>
 */

(function () {
    'use strict';

    function initKhDestinationMap() {
        if (typeof L === 'undefined' || !window.khDestinationMapConfig) return;

        const cfg = window.khDestinationMapConfig;
        const stops = cfg.stops;
        const flightConfig = cfg.flight;
        const cachedLegs = (cfg.routeCache && typeof cfg.routeCache === 'object' && !Array.isArray(cfg.routeCache))
            ? cfg.routeCache
            : {};
        const routeCacheAjax = {
            url: cfg.ajaxUrl,
            nonce: cfg.nonce,
            postId: cfg.postId
        };

        const mapEl = document.getElementById('khLeafletMap');
        if (!stops || !stops.length || !mapEl) return;

        const rows = document.querySelectorAll('.kh-day-row');
        const playBtn = document.getElementById('khPlayRouteBtn');
        const resetBtn = document.getElementById('khResetMapBtn');
        const flightBtn = document.getElementById('khFlightRouteBtn');
        const infoDay = document.getElementById('khInfoDay');
        const infoCity = document.getElementById('khInfoCity');
        const infoTitle = document.getElementById('khInfoTitle');
        const infoTransport = document.getElementById('khInfoTransport');

        /* === SECTION: Leaflet Map & Base Layers === */

        // Initialize Leaflet map with standard OpenStreetMap tiles (100% Free, Zero API Key)
        const map = L.map(mapEl, {
            scrollWheelZoom: false,
            zoomControl: true
        });

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        /* === SECTION: Waypoint Deduplication & Route Polylines === */

        // Deduplicate consecutive identical coordinates for clean route legs
        const uniqueWaypoints = [];
        stops.forEach((s, idx) => {
            const last = uniqueWaypoints[uniqueWaypoints.length - 1];
            if (!last || (last.lat !== s.lat || last.lng !== s.lng)) {
                uniqueWaypoints.push({
                    city: s.city,
                    lat: s.lat,
                    lng: s.lng,
                    mode: s.transportMode,
                    firstIndex: idx
                });
            }
        });

        const allLatLngs = uniqueWaypoints.map(w => [w.lat, w.lng]);

        // Full route polyline (upgraded from DB cache immediately or OSRM road geometry)
        let fullPolyline = null;
        if (allLatLngs.length > 1) {
            fullPolyline = L.polyline(allLatLngs, {
                color: '#6b94bd',
                weight: 3.5,
                dashArray: '7, 7',
                opacity: 0.85
            }).addTo(map);
        }

        // Active route solid polyline
        const activePolyline = L.polyline([], {
            color: '#2a6db5',
            weight: 4.5,
            opacity: 0.95
        }).addTo(map);

        // Store real road/curve path coordinates per leg
        const legPaths = {};

        /* === SECTION: Curved Arc Geometry & Attribute Escaping Helpers === */

        // Helper: generate smooth curved arc between two lat/lng points
        function buildArcPoints(p1, p2, steps = 32, bend = 0.1) {
            const pts = [];
            const midLat = (p1[0] + p2[0]) / 2 + (p2[1] - p1[1]) * bend;
            const midLng = (p1[1] + p2[1]) / 2 - (p2[0] - p1[0]) * bend;
            for (let i = 0; i <= steps; i++) {
                const t = i / steps;
                const lat = (1 - t) * (1 - t) * p1[0] + 2 * (1 - t) * t * midLat + t * t * p2[0];
                const lng = (1 - t) * (1 - t) * p1[1] + 2 * (1 - t) * t * midLng + t * t * p2[1];
                pts.push([lat, lng]);
            }
            return pts;
        }

        function escapeAttr(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/"/g, '&quot;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        /* === SECTION: Undersea Tunnel & Bay Bridge Proximity Indicators === */

        // Automatic Undersea Tunnel & Bay Bridge Indicator Layer
        // Shows a helpful teal badge ONLY when the route crosses a famous Japanese tunnel/bridge
        const japanCrossings = [
            { name: 'Haneda Undersea Tunnel (Route 357)', sub: 'Real highway tunnel beneath Haneda Airport & Tokyo Bay', lat: 35.5525, lng: 139.7765, icon: 'fa-road-bridge' },
            { name: 'Yokohama Bay Bridge',                sub: 'Expressway bridge across Tokyo Bay',                      lat: 35.4544, lng: 139.6742, icon: 'fa-bridge-water' },
            { name: 'Rainbow Bridge (Tokyo Bay)',         sub: 'Suspension bridge linking central Tokyo & Odaiba',        lat: 35.6366, lng: 139.7632, icon: 'fa-bridge-water' },
            { name: 'Tokyo Bay Aqua-Line',                sub: 'Bridge & undersea tunnel across Tokyo Bay',               lat: 35.4642, lng: 139.8744, icon: 'fa-road-bridge' },
            { name: 'Kansai Airport Sky Gate Bridge',     sub: 'Sea bridge linking Osaka mainland & Kansai Airport',      lat: 34.4395, lng: 135.2680, icon: 'fa-bridge-water' },
            { name: 'Akashi Kaikyo Bridge',               sub: 'Suspension bridge connecting Kobe & Awaji Island',        lat: 34.6175, lng: 135.0217, icon: 'fa-bridge-water' },
            { name: 'Kanmon Undersea Tunnel',             sub: 'Undersea highway/rail tunnel between Honshu & Kyushu',    lat: 33.9630, lng: 130.9600, icon: 'fa-road-bridge' },
            { name: 'Seikan Undersea Tunnel',             sub: 'Undersea rail tunnel between Honshu & Hokkaido',          lat: 41.3200, lng: 140.3500, icon: 'fa-road-bridge' }
        ];
        const infraLayerGroup = L.layerGroup().addTo(map);

        function updateCrossingIndicators(routeCoords) {
            infraLayerGroup.clearLayers();
            if (!routeCoords || routeCoords.length < 2) return;
            japanCrossings.forEach((c) => {
                let near = false;
                for (let i = 0; i < routeCoords.length; i++) {
                    const dLat = (routeCoords[i][0] - c.lat) * 111;
                    const dLng = (routeCoords[i][1] - c.lng) * 91;
                    if (dLat * dLat + dLng * dLng <= 9.0) { // within ~3 km of actual route
                        near = true;
                        break;
                    }
                }
                if (near) {
                    const infraIcon = L.divIcon({
                        className: '',
                        html: `<div class="kh-leaflet-infra-pin" title="${escapeAttr(c.name)}"><i class="fa-solid ${c.icon}"></i></div>`,
                        iconSize: [24, 24],
                        iconAnchor: [12, 12]
                    });
                    const m = L.marker([c.lat, c.lng], { icon: infraIcon, zIndexOffset: 150 }).addTo(infraLayerGroup);
                    m.bindTooltip(`<strong>${escapeAttr(c.name)}</strong><br><span style="font-weight:400;opacity:0.88;">${escapeAttr(c.sub)}</span>`, {
                        permanent: false,
                        direction: 'top',
                        offset: [0, -14],
                        className: 'kh-leaflet-tooltip-infra'
                    });
                }
            });
        }

        function rebuildFullPolyline() {
            if (!fullPolyline || uniqueWaypoints.length < 2) return;
            const combined = [];
            for (let i = 0; i < uniqueWaypoints.length - 1; i++) {
                const a = uniqueWaypoints[i];
                const b = uniqueWaypoints[i + 1];
                const key = `${a.lat},${a.lng}->${b.lat},${b.lng}`;
                const seg = legPaths[key] || buildArcPoints([a.lat, a.lng], [b.lat, b.lng], 28, 0.08);
                combined.push(...seg);
            }
            if (combined.length > 1) {
                fullPolyline.setLatLngs(combined);
            }
            updateCrossingIndicators(combined);
        }

        /* === SECTION: OSRM Routing & WordPress AJAX Geometry Caching === */

        // Silently persist freshly fetched OSRM geometry into WordPress post meta
        function persistLegGeometry(legKey, points) {
            if (!routeCacheAjax || !routeCacheAjax.url || !routeCacheAjax.nonce || !Array.isArray(points) || points.length < 2) return;
            try {
                let ptsToSave = points;
                if (points.length > 250) {
                    const maxPts = 250;
                    const sampled = [];
                    const step = (points.length - 1) / (maxPts - 1);
                    for (let i = 0; i < maxPts - 1; i++) {
                        sampled.push(points[Math.round(i * step)]);
                    }
                    sampled.push(points[points.length - 1]);
                    ptsToSave = sampled;
                }
                const body = new URLSearchParams();
                body.append('action', 'kh_cache_route_geometry');
                body.append('nonce', routeCacheAjax.nonce);
                body.append('post_id', String(routeCacheAjax.postId));
                body.append('leg_key', legKey);
                body.append('points', JSON.stringify(ptsToSave));
                fetch(routeCacheAjax.url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                    body: body.toString()
                }).catch(() => {});
            } catch (e) { /* silent */ }
        }

        // Load geometry: apply WP DB cached legs synchronously (0 network calls), fetch OSRM only for uncached road legs
        async function loadRealRouteGeometry() {
            if (uniqueWaypoints.length < 2) return;
            const uncachedRoadLegs = [];

            for (let i = 0; i < uniqueWaypoints.length - 1; i++) {
                const a = uniqueWaypoints[i];
                const b = uniqueWaypoints[i + 1];
                const key = `${a.lat},${a.lng}->${b.lat},${b.lng}`;

                if (Array.isArray(cachedLegs[key]) && cachedLegs[key].length > 1) {
                    legPaths[key] = cachedLegs[key];
                } else {
                    legPaths[key] = buildArcPoints([a.lat, a.lng], [b.lat, b.lng], 28, 0.08);
                    if (b.mode !== 'flight' && b.mode !== 'ferry') {
                        uncachedRoadLegs.push({ a, b, key });
                    }
                }
            }

            // Immediately render cached/arc geometry
            rebuildFullPolyline();

            // Fetch OSRM only for uncached road legs
            let updated = false;
            for (const leg of uncachedRoadLegs) {
                try {
                    const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${leg.a.lng},${leg.a.lat};${leg.b.lng},${leg.b.lat}?overview=simplified&geometries=geojson`;
                    const res = await fetch(osrmUrl);
                    if (res.ok) {
                        const data = await res.json();
                        if (data.routes && data.routes[0] && data.routes[0].geometry && data.routes[0].geometry.coordinates) {
                            const segPts = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                            if (segPts.length > 1) {
                                legPaths[leg.key] = segPts;
                                cachedLegs[leg.key] = segPts;
                                updated = true;
                                persistLegGeometry(leg.key, segPts);
                            }
                        }
                    }
                } catch (e) { /* keep smooth arc fallback */ }
            }

            if (updated) {
                rebuildFullPolyline();
            }
        }
        loadRealRouteGeometry();

        /* === SECTION: Day-Numbered Landmark Pins === */

        // 1-to-1 Day Numbered Pins (every itinerary day gets its own exact Day number pin!)
        const pinMarkers = [];
        const seenCoords = {};
        stops.forEach((s, idx) => {
            const coordKey = `${s.lat.toFixed(4)},${s.lng.toFixed(4)}`;
            const dupCount = seenCoords[coordKey] || 0;
            seenCoords[coordKey] = dupCount + 1;
            // Subtle visual separation only if two days share the exact same coordinate
            const offsetLat = dupCount ? (dupCount % 2 === 1 ? 0.004 : -0.004) * Math.ceil(dupCount / 2) : 0;
            const offsetLng = dupCount ? (dupCount % 2 === 1 ? 0.005 : -0.005) * Math.ceil(dupCount / 2) : 0;
            s.pinLat = s.lat + offsetLat;
            s.pinLng = s.lng + offsetLng;

            const icon = L.divIcon({
                className: '',
                html: `<div class="kh-leaflet-pin" data-day="${s.day}" data-city="${escapeAttr(s.city)}"><span class="kh-leaflet-pin-pulse"></span><span class="kh-leaflet-pin-num">${s.day}</span></div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });
            const marker = L.marker([s.pinLat, s.pinLng], { icon: icon, zIndexOffset: 200 + idx }).addTo(map);
            const fullTooltip = `<strong>Day ${String(s.day).padStart(2, '0')} · ${escapeAttr(s.city)}</strong><br><span style="font-weight:400;opacity:0.85;">${escapeAttr(s.title)}</span>`;
            marker.bindTooltip(fullTooltip, {
                permanent: false,
                direction: 'top',
                offset: [0, -16],
                className: 'kh-leaflet-tooltip'
            });
            marker.on('click', () => {
                stopAutoPlay();
                cancelFlightAnimation();
                selectStop(idx, true);
            });
            pinMarkers.push(marker);
        });

        /* === SECTION: 3D Rotating Vehicle SVG Library & Orientation === */

        // 3D-Shaded Custom Vehicle SVG Library
        const vehicleSVGs = {
            flight: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="khPlaneBody" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#e2e8f0"/>
                        <stop offset="48%" stop-color="#ffffff"/>
                        <stop offset="100%" stop-color="#94a3b8"/>
                    </linearGradient>
                    <linearGradient id="khPlaneWing" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#4a8fd4"/>
                        <stop offset="100%" stop-color="#1a2d4f"/>
                    </linearGradient>
                </defs>
                <path d="M24 4 C26.2 4 27.6 7.5 27.6 13 L27.6 19.5 L43 27.5 L43 31.2 L27.4 27.2 L27.2 35.8 L33 39.4 L33 42.2 L24 39.8 L15 42.2 L15 39.4 L20.8 35.8 L20.6 27.2 L5 31.2 L5 27.5 L20.4 19.5 L20.4 13 C20.4 7.5 21.8 4 24 4 Z" fill="url(#khPlaneBody)" stroke="#1a2d4f" stroke-width="1.2" stroke-linejoin="round"/>
                <path d="M20.4 20.5 L6.5 28 L6.5 30 L20.6 26.2 Z M27.6 20.5 L41.5 28 L41.5 30 L27.4 26.2 Z" fill="url(#khPlaneWing)" opacity="0.9"/>
                <path d="M22.2 10.5 Q24 8.5 25.8 10.5 L25.4 12.6 Q24 11.6 22.6 12.6 Z" fill="#0d2240"/>
                <rect x="23.2" y="34.5" width="1.6" height="6.5" rx="0.8" fill="#2a6db5"/>
            </svg>`,

            shinkansen: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="khShinkBody" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="55%" stop-color="#f1f5f9"/>
                        <stop offset="100%" stop-color="#cbd5e1"/>
                    </linearGradient>
                    <linearGradient id="khShinkBlue" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#1a2d4f"/>
                        <stop offset="100%" stop-color="#2a6db5"/>
                    </linearGradient>
                </defs>
                <ellipse cx="24" cy="34.5" rx="19" ry="3" fill="#0d2240" opacity="0.22"/>
                <path d="M5 19 C5 16.5 7 15 10 15 L29 15 C34.5 15 41.5 18.5 44 24.5 C44.6 26 43.8 29 41.5 29.5 L7.5 29.5 C5.8 29.5 5 28.4 5 26.8 Z" fill="url(#khShinkBody)" stroke="#1a2d4f" stroke-width="1.3"/>
                <path d="M5.5 24.2 L43.4 24.2 C43.2 25.5 42.6 26.5 41.6 27 L5.5 27 Z" fill="url(#khShinkBlue)"/>
                <path d="M31.5 16.8 C35.2 17.2 38.6 19.2 40.4 21.8 L32.2 21.8 C31.4 21.8 30.8 21.1 30.8 20.2 L30.8 17.5 C30.8 17.1 31.1 16.8 31.5 16.8 Z" fill="#0d2240"/>
                <rect x="9" y="18.2" width="5" height="3.2" rx="1" fill="#1e3a5f"/>
                <rect x="16" y="18.2" width="5" height="3.2" rx="1" fill="#1e3a5f"/>
                <rect x="23" y="18.2" width="5" height="3.2" rx="1" fill="#1e3a5f"/>
                <circle cx="40.5" cy="25.6" r="1.2" fill="#fde047"/>
                <rect x="9" y="29.5" width="30" height="2.4" rx="1.2" fill="#1a2d4f"/>
            </svg>`,

            bus: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="khBusBody" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#ffffff"/>
                        <stop offset="65%" stop-color="#e2e8f0"/>
                        <stop offset="100%" stop-color="#cbd5e1"/>
                    </linearGradient>
                    <linearGradient id="khBusStripe" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#1a2d4f"/>
                        <stop offset="100%" stop-color="#2a6db5"/>
                    </linearGradient>
                </defs>
                <ellipse cx="24" cy="35" rx="18" ry="2.8" fill="#0d2240" opacity="0.22"/>
                <path d="M7 15.5 C7 13.8 8.4 12.5 10.2 12.5 L36.8 12.5 C39.4 12.5 41.4 14.5 41.8 17.2 L42.5 23.5 L42.5 29 C42.5 30.2 41.5 31 40.3 31 L8.5 31 C7.5 31 7 30.2 7 29.2 Z" fill="url(#khBusBody)" stroke="#1a2d4f" stroke-width="1.3"/>
                <path d="M7.5 24.5 L42 24.5 L42 27.6 L7.5 27.6 Z" fill="url(#khBusStripe)"/>
                <rect x="10" y="15.2" width="7.2" height="6.8" rx="1.3" fill="#1e3a5f"/>
                <rect x="19" y="15.2" width="7.2" height="6.8" rx="1.3" fill="#1e3a5f"/>
                <rect x="28" y="15.2" width="6.2" height="6.8" rx="1.3" fill="#1e3a5f"/>
                <path d="M36 15.2 L39.2 15.2 C40.1 15.2 40.8 16 41 17 L41.5 22 L36 22 Z" fill="#0d2240"/>
                <circle cx="40.6" cy="28.6" r="1.2" fill="#fde047"/>
                <circle cx="14.5" cy="31.5" r="3.4" fill="#1a2d4f" stroke="#ffffff" stroke-width="1.2"/>
                <circle cx="34.5" cy="31.5" r="3.4" fill="#1a2d4f" stroke="#ffffff" stroke-width="1.2"/>
            </svg>`,

            train: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="khTrainBody" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#f8fafc"/>
                        <stop offset="100%" stop-color="#cbd5e1"/>
                    </linearGradient>
                </defs>
                <ellipse cx="24" cy="35" rx="18" ry="2.8" fill="#0d2240" opacity="0.22"/>
                <rect x="6" y="14" width="36" height="16.5" rx="3.5" fill="url(#khTrainBody)" stroke="#1a2d4f" stroke-width="1.3"/>
                <rect x="6.6" y="24.2" width="34.8" height="3.2" fill="#2a6db5"/>
                <rect x="9.5" y="17" width="6.5" height="5.2" rx="1.1" fill="#1e3a5f"/>
                <rect x="18" y="17" width="6.5" height="5.2" rx="1.1" fill="#1e3a5f"/>
                <rect x="26.5" y="17" width="6.5" height="5.2" rx="1.1" fill="#1e3a5f"/>
                <rect x="35" y="17" width="4.5" height="5.2" rx="1.1" fill="#0d2240"/>
                <path d="M18 14 L21 10.5 L27 10.5 L30 14" fill="none" stroke="#1a2d4f" stroke-width="1.4" stroke-linecap="round"/>
                <rect x="10" y="30.5" width="28" height="2.4" rx="1.2" fill="#1a2d4f"/>
                <circle cx="39.8" cy="25.8" r="1.1" fill="#fde047"/>
            </svg>`,

            ferry: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="khFerryHull" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#2a6db5"/>
                        <stop offset="100%" stop-color="#1a2d4f"/>
                    </linearGradient>
                </defs>
                <path d="M6 25.5 L42.5 25.5 L38.5 32.5 C37.8 33.5 36.8 34 35.5 34 L11 34 C9.6 34 8.5 33.3 8 32 Z" fill="url(#khFerryHull)" stroke="#0d2240" stroke-width="1.2"/>
                <path d="M11 19 L34 19 L37.5 25.5 L9.5 25.5 Z" fill="#ffffff" stroke="#1a2d4f" stroke-width="1.2"/>
                <rect x="16" y="14" width="12" height="5" rx="1.2" fill="#e2e8f0" stroke="#1a2d4f" stroke-width="1.1"/>
                <rect x="19" y="10.5" width="3.8" height="3.8" rx="0.8" fill="#d97706"/>
                <rect x="14" y="21" width="4" height="2.6" rx="0.7" fill="#2a6db5"/>
                <rect x="20" y="21" width="4" height="2.6" rx="0.7" fill="#2a6db5"/>
                <rect x="26" y="21" width="4" height="2.6" rx="0.7" fill="#2a6db5"/>
                <path d="M6 36.5 Q12 34.5 18 36.5 T30 36.5 T42 36.5" fill="none" stroke="#4a8fd4" stroke-width="1.6" stroke-linecap="round"/>
            </svg>`,

            walk: `<svg viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <radialGradient id="khWalkOrb" cx="35%" cy="30%" r="70%">
                        <stop offset="0%" stop-color="#4a8fd4"/>
                        <stop offset="65%" stop-color="#2a6db5"/>
                        <stop offset="100%" stop-color="#1a2d4f"/>
                    </radialGradient>
                </defs>
                <circle cx="24" cy="24" r="15" fill="url(#khWalkOrb)" stroke="#ffffff" stroke-width="2.2"/>
                <circle cx="25" cy="16.2" r="2.6" fill="#ffffff"/>
                <path d="M24.2 19.8 L22.5 26.2 L19.2 32.5 M24.2 19.8 L27.6 24.4 L29.6 25.2 M22.5 26.2 L26.5 28.4 L28 32.8 M24.2 19.8 L20.4 23.2 L18.4 24.5" fill="none" stroke="#ffffff" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>`
        };

        let currentVehicleMode = stops[0].transportMode || 'bus';

        function makeVehicleIcon(mode) {
            const safeMode = vehicleSVGs[mode] ? mode : 'bus';
            currentVehicleMode = safeMode;
            return L.divIcon({
                className: '',
                html: `<div class="kh-leaflet-vehicle-3d"><div class="kh-vehicle-rot">${vehicleSVGs[safeMode]}</div></div>`,
                iconSize: [40, 40],
                iconAnchor: [20, 20]
            });
        }

        // Compute smooth orientation transform for current vehicle along segment (p1 -> p2)
        function applyVehicleOrientation(mode, p1, p2) {
            const el = vehicleMarker.getElement();
            if (!el) return;
            const rotEl = el.querySelector('.kh-vehicle-rot');
            if (!rotEl) return;

            const dLat = p2[0] - p1[0];
            const dLng = p2[1] - p1[1];
            if (Math.abs(dLat) < 1e-6 && Math.abs(dLng) < 1e-6) return;

            const avgLatRad = ((p1[0] + p2[0]) * 0.5) * (Math.PI / 180);
            const dx = dLng * Math.cos(avgLatRad);
            const dy = dLat;

            if (mode === 'flight') {
                // Airplane SVG nose points North (0 deg); rotate clockwise by compass bearing
                const deg = Math.atan2(dx, dy) * (180 / Math.PI);
                rotEl.style.transform = `rotate(${deg.toFixed(1)}deg)`;
            } else if (mode === 'walk') {
                const flipX = dx < 0 ? -1 : 1;
                rotEl.style.transform = `scaleX(${flipX})`;
            } else {
                // Ground/water vehicles face Right by default: flip horizontally for Westbound, subtle pitch tilt
                const flipX = dx < 0 ? -1 : 1;
                const rawTilt = Math.atan2(-dy, Math.abs(dx) + 0.0001) * (180 / Math.PI);
                const tilt = Math.max(-14, Math.min(14, rawTilt * 0.35));
                rotEl.style.transform = `scaleX(${flipX}) rotate(${tilt.toFixed(1)}deg)`;
            }
        }

        const vehicleMarker = L.marker([stops[0].lat, stops[0].lng], {
            icon: makeVehicleIcon(stops[0].transportMode),
            zIndexOffset: 1000,
            interactive: false
        }).addTo(map);

        /* === SECTION: Map Framing, State Management & Stop Selection === */

        // Fit map to full Japan internal route nicely
        function fitFullRoute(animate = false) {
            const pinLatLngs = stops.map(s => [s.pinLat || s.lat, s.pinLng || s.lng]);
            if (pinLatLngs.length > 1) {
                map.fitBounds(L.latLngBounds(pinLatLngs), {
                    padding: [50, 50],
                    maxZoom: 12,
                    animate: animate
                });
            } else {
                map.setView([stops[0].lat, stops[0].lng], 12, { animate: animate });
            }
        }
        fitFullRoute(false);

        let currentIdx = 0;
        let animFrame = null;
        let playTimer = null;
        let isAutoPlaying = false;
        let isFlightMode = false;
        let flightPauseTimer = null;
        let flightLayerGroup = null;

        function setActivePinMarker(activeIndex) {
            pinMarkers.forEach((marker, i) => {
                const el = marker.getElement();
                const isCurrent = (i === activeIndex);
                if (el) {
                    const pinDiv = el.querySelector('.kh-leaflet-pin');
                    if (pinDiv) pinDiv.classList.toggle('is-active', isCurrent);
                }
                if (isCurrent) {
                    marker.openTooltip();
                } else {
                    marker.closeTooltip();
                }
            });
        }

        function cancelFlightAnimation() {
            if (flightPauseTimer) {
                clearTimeout(flightPauseTimer);
                flightPauseTimer = null;
            }
            if (animFrame) {
                cancelAnimationFrame(animFrame);
                animFrame = null;
            }
        }

        function exitFlightMode(restoreJapanState) {
            cancelFlightAnimation();
            if (flightLayerGroup) {
                map.removeLayer(flightLayerGroup);
                flightLayerGroup = null;
            }
            if (flightBtn) {
                flightBtn.classList.remove('is-active');
                flightBtn.setAttribute('aria-pressed', 'false');
            }
            const wasFlight = isFlightMode;
            isFlightMode = false;
            if (wasFlight && restoreJapanState) {
                const activeStop = stops[currentIdx] || stops[0];
                if (activeStop) {
                    vehicleMarker.setIcon(makeVehicleIcon(activeStop.transportMode));
                    vehicleMarker.setLatLng([activeStop.lat, activeStop.lng]);
                    infoDay.textContent = activeStop.dayLabel;
                    infoCity.textContent = activeStop.city;
                    infoTitle.textContent = activeStop.title;
                    infoTransport.innerHTML = `<i class="fa-solid ${activeStop.transportIcon}"></i> ${activeStop.transportLabel}`;
                    setActivePinMarker(currentIdx);
                }
                fitFullRoute(true);
            }
        }

        function animateAlongPoints(pts, mode, duration, onComplete) {
            if (animFrame) cancelAnimationFrame(animFrame);
            if (currentVehicleMode !== mode) {
                vehicleMarker.setIcon(makeVehicleIcon(mode));
            }
            if (!pts || pts.length < 2) {
                if (pts && pts[0]) vehicleMarker.setLatLng(pts[0]);
                if (onComplete) onComplete();
                return;
            }

            const startTime = performance.now();
            function step(now) {
                const t = Math.min((now - startTime) / duration, 1);
                // Silky easeInOutSine for calm, natural vehicle motion
                const ease = -(Math.cos(Math.PI * t) - 1) / 2;
                const exactIdx = ease * (pts.length - 1);
                const i0 = Math.floor(exactIdx);
                const i1 = Math.min(i0 + 1, pts.length - 1);
                const frac = exactIdx - i0;
                const lat = pts[i0][0] + (pts[i1][0] - pts[i0][0]) * frac;
                const lng = pts[i0][1] + (pts[i1][1] - pts[i0][1]) * frac;
                vehicleMarker.setLatLng([lat, lng]);

                // Look slightly ahead for smooth heading calculation
                const lookIdx = Math.min(i0 + 2, pts.length - 1);
                if (lookIdx > i0) {
                    applyVehicleOrientation(mode, pts[i0], pts[lookIdx]);
                }

                if (t < 1) {
                    animFrame = requestAnimationFrame(step);
                } else {
                    animFrame = null;
                    if (onComplete) onComplete();
                }
            }
            animFrame = requestAnimationFrame(step);
        }

        // Stitch real sequential road legs between fromIndex and toIndex so vehicle NEVER teleports
        function buildStitchedPath(fromIdx, toIdx) {
            if (fromIdx === toIdx) return [[stops[toIdx].lat, stops[toIdx].lng]];
            const stepDir = toIdx > fromIdx ? 1 : -1;
            const stitched = [];
            for (let i = fromIdx; i !== toIdx; i += stepDir) {
                const a = stops[i];
                const b = stops[i + stepDir];
                if (a.lat === b.lat && a.lng === b.lng) continue;
                const key = `${a.lat},${a.lng}->${b.lat},${b.lng}`;
                const revKey = `${b.lat},${b.lng}->${a.lat},${a.lng}`;
                let seg = legPaths[key] || (legPaths[revKey] ? [...legPaths[revKey]].reverse() : null);
                if (!seg || seg.length < 2) {
                    seg = buildArcPoints([a.lat, a.lng], [b.lat, b.lng], 28, 0.05);
                }
                if (stitched.length > 0) {
                    stitched.push(...seg.slice(1));
                } else {
                    stitched.push(...seg);
                }
            }
            return stitched.length ? stitched : [[stops[toIdx].lat, stops[toIdx].lng]];
        }

        function animateVehicle(fromIdx, toIdx, mode, onComplete) {
            if (animFrame) cancelAnimationFrame(animFrame);
            vehicleMarker.setIcon(makeVehicleIcon(mode));

            const fromStop = stops[fromIdx];
            const toStop = stops[toIdx];
            if (!fromStop || !toStop || (fromStop.lat === toStop.lat && fromStop.lng === toStop.lng)) {
                if (toStop) vehicleMarker.setLatLng([toStop.lat, toStop.lng]);
                if (onComplete) onComplete();
                return;
            }

            const pts = buildStitchedPath(fromIdx, toIdx);
            const legCount = Math.abs(toIdx - fromIdx);
            // Natural cruising speed: 1850ms for 1 leg, gently longer for multi-leg jumps
            const duration = Math.min(2600, 1550 + legCount * 300);
            animateAlongPoints(pts, mode, duration, onComplete);
        }

        function selectStop(index, scrollRow, onComplete) {
            const wasFlight = isFlightMode;
            if (wasFlight) {
                exitFlightMode(false);
            }

            const prevIdx = wasFlight ? index : currentIdx;
            const stop = stops[index];
            if (!stop) return;
            currentIdx = index;

            // Highlight itinerary row
            rows.forEach((r, i) => r.classList.toggle('is-active', i === index));
            if (scrollRow && rows[index]) {
                rows[index].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Highlight exact Day numbered pin + open full tooltip
            setActivePinMarker(index);

            // Update active solid route up to current stop
            const visitedStops = [];
            for (let i = 0; i <= index; i++) {
                const last = visitedStops[visitedStops.length - 1];
                if (!last || last.lat !== stops[i].lat || last.lng !== stops[i].lng) {
                    visitedStops.push(stops[i]);
                }
            }
            const activeCoords = [];
            for (let i = 0; i < visitedStops.length - 1; i++) {
                const a = visitedStops[i], b = visitedStops[i + 1];
                const key = `${a.lat},${a.lng}->${b.lat},${b.lng}`;
                if (legPaths[key]) {
                    activeCoords.push(...legPaths[key]);
                } else {
                    activeCoords.push([a.lat, a.lng], [b.lat, b.lng]);
                }
            }
            activePolyline.setLatLngs(activeCoords);

            // Update info strip immediately
            infoDay.textContent = stop.dayLabel;
            infoCity.textContent = stop.city;
            infoTitle.textContent = stop.title;
            infoTransport.innerHTML = `<i class="fa-solid ${stop.transportIcon}"></i> ${stop.transportLabel}`;

            // Animate 3D vehicle smoothly along real stitched road path
            animateVehicle(prevIdx, index, stop.transportMode, onComplete);

            // Gentle camera framing: return from flight or pan only if stop is near/outside view
            if (wasFlight) {
                fitFullRoute(true);
            } else if (!map.getBounds().pad(-0.18).contains([stop.pinLat || stop.lat, stop.pinLng || stop.lng])) {
                map.panTo([stop.pinLat || stop.lat, stop.pinLng || stop.lng], { animate: true, duration: 0.9 });
            }
        }

        /* === SECTION: Nepal <-> Transit <-> Japan Round-Trip Flight Animation === */

        // International Nepal <-> Transit <-> Japan Round-Trip Flight Route Animation
        function playFlightRoute() {
            if (!flightConfig || !flightConfig.show) return;
            stopAutoPlay();
            cancelFlightAnimation();

            isFlightMode = true;
            if (flightBtn) {
                flightBtn.classList.add('is-active');
                flightBtn.setAttribute('aria-pressed', 'true');
            }

            // Close Japan city tooltips for a clean regional view
            pinMarkers.forEach(marker => marker.closeTooltip());

            if (flightLayerGroup) {
                map.removeLayer(flightLayerGroup);
            }
            flightLayerGroup = L.layerGroup().addTo(map);

            const origin = flightConfig.origin;
            const outboundTransit = flightConfig.outboundTransit;
            const arrival = flightConfig.arrival;
            const departure = flightConfig.departure || arrival;
            const returnTransit = flightConfig.returnTransit;

            // Origin KTM pin
            const originIcon = L.divIcon({
                className: '',
                html: `<div class="kh-leaflet-origin-pin">KTM</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });
            const originMarker = L.marker([origin.lat, origin.lng], { icon: originIcon, zIndexOffset: 600 }).addTo(flightLayerGroup);
            originMarker.bindTooltip(`Kathmandu (${origin.code})`, {
                permanent: false,
                direction: 'top',
                offset: [0, -12],
                className: 'kh-leaflet-tooltip'
            });

            // Arrival Japan airport badge
            const arrivalIcon = L.divIcon({
                className: '',
                html: `<div class="kh-leaflet-origin-pin">${arrival.code}</div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });
            const arrivalMarker = L.marker([arrival.lat, arrival.lng], { icon: arrivalIcon, zIndexOffset: 600 }).addTo(flightLayerGroup);
            arrivalMarker.bindTooltip(`${arrival.name} (${arrival.code})`, {
                permanent: false,
                direction: 'top',
                offset: [0, -12],
                className: 'kh-leaflet-tooltip'
            });

            const boundsPts = [[origin.lat, origin.lng], [arrival.lat, arrival.lng]];

            // Departure Japan airport badge (if different from arrival)
            let departureMarker = arrivalMarker;
            if (departure && departure.code !== arrival.code) {
                boundsPts.push([departure.lat, departure.lng]);
                const departureIcon = L.divIcon({
                    className: '',
                    html: `<div class="kh-leaflet-origin-pin">${departure.code}</div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });
                departureMarker = L.marker([departure.lat, departure.lng], { icon: departureIcon, zIndexOffset: 600 }).addTo(flightLayerGroup);
                departureMarker.bindTooltip(`${departure.name} (${departure.code})`, {
                    permanent: false,
                    direction: 'top',
                    offset: [0, -12],
                    className: 'kh-leaflet-tooltip'
                });
            }

            // Build & render Outbound arc(s)
            let outLeg1Pts = [];
            let outLeg2Pts = [];
            if (outboundTransit) {
                boundsPts.push([outboundTransit.lat, outboundTransit.lng]);
                outLeg1Pts = buildArcPoints([origin.lat, origin.lng], [outboundTransit.lat, outboundTransit.lng], 48, 0.14);
                outLeg2Pts = buildArcPoints([outboundTransit.lat, outboundTransit.lng], [arrival.lat, arrival.lng], 52, -0.12);

                // Curved dashed amber arc: KTM -> Outbound Transit
                L.polyline(outLeg1Pts, {
                    color: '#d97706',
                    weight: 3,
                    dashArray: '8, 7',
                    opacity: 0.9
                }).addTo(flightLayerGroup);

                // Curved dashed brand-blue arc: Outbound Transit -> Japan Arrival
                L.polyline(outLeg2Pts, {
                    color: '#2a6db5',
                    weight: 3,
                    dashArray: '8, 7',
                    opacity: 0.92
                }).addTo(flightLayerGroup);

                // Distinct Amber/Gold Transit Pin
                const transitIcon = L.divIcon({
                    className: '',
                    html: `<div class="kh-leaflet-transit-pin"><span class="kh-leaflet-transit-pulse"></span><span class="kh-leaflet-transit-core"></span></div>`,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13]
                });
                const outboundTransitMarker = L.marker([outboundTransit.lat, outboundTransit.lng], { icon: transitIcon, zIndexOffset: 750 }).addTo(flightLayerGroup);
                const outTransitLabel = (returnTransit && returnTransit.code !== outboundTransit.code)
                    ? `Outbound · ${outboundTransit.code}`
                    : `Transit · ${outboundTransit.code}`;
                outboundTransitMarker.bindTooltip(outTransitLabel, {
                    permanent: true,
                    direction: 'bottom',
                    offset: [0, 12],
                    className: 'kh-leaflet-tooltip-transit'
                });
            } else {
                outLeg1Pts = buildArcPoints([origin.lat, origin.lng], [arrival.lat, arrival.lng], 64, 0.14);
                L.polyline(outLeg1Pts, {
                    color: '#d97706',
                    weight: 3,
                    dashArray: '8, 7',
                    opacity: 0.92
                }).addTo(flightLayerGroup);
            }

            // Build & render Return arc(s) in distinct soft navy-dashed style
            let retLeg1Pts = [];
            let retLeg2Pts = [];
            const returnArcStyle = {
                color: '#1a2d4f',
                weight: 2.8,
                dashArray: '5, 7',
                opacity: 0.72
            };

            if (returnTransit) {
                boundsPts.push([returnTransit.lat, returnTransit.lng]);
                retLeg1Pts = buildArcPoints([departure.lat, departure.lng], [returnTransit.lat, returnTransit.lng], 52, 0.16);
                retLeg2Pts = buildArcPoints([returnTransit.lat, returnTransit.lng], [origin.lat, origin.lng], 48, -0.16);

                L.polyline(retLeg1Pts, returnArcStyle).addTo(flightLayerGroup);
                L.polyline(retLeg2Pts, returnArcStyle).addTo(flightLayerGroup);

                if (!outboundTransit || returnTransit.code !== outboundTransit.code) {
                    const retTransitIcon = L.divIcon({
                        className: '',
                        html: `<div class="kh-leaflet-transit-pin"><span class="kh-leaflet-transit-pulse"></span><span class="kh-leaflet-transit-core"></span></div>`,
                        iconSize: [26, 26],
                        iconAnchor: [13, 13]
                    });
                    const retTransitMarker = L.marker([returnTransit.lat, returnTransit.lng], { icon: retTransitIcon, zIndexOffset: 740 }).addTo(flightLayerGroup);
                    retTransitMarker.bindTooltip(`Return · ${returnTransit.code}`, {
                        permanent: true,
                        direction: 'bottom',
                        offset: [0, 12],
                        className: 'kh-leaflet-tooltip-transit'
                    });
                }
            } else {
                retLeg1Pts = buildArcPoints([departure.lat, departure.lng], [origin.lat, origin.lng], 64, -0.16);
                L.polyline(retLeg1Pts, returnArcStyle).addTo(flightLayerGroup);
            }

            // Zoom out smoothly to frame full round-trip: KTM, outbound transit, arrival, departure, return transit
            map.fitBounds(L.latLngBounds(boundsPts), {
                padding: [42, 42],
                animate: true,
                duration: 0.85
            });

            // Prepare 3D airplane at KTM
            vehicleMarker.setIcon(makeVehicleIcon('flight'));
            vehicleMarker.setLatLng([origin.lat, origin.lng]);

            function runReturnFlight() {
                if (!isFlightMode) return;
                if (arrivalMarker) arrivalMarker.closeTooltip();
                vehicleMarker.setLatLng([departure.lat, departure.lng]);

                if (returnTransit) {
                    infoDay.textContent = 'Return';
                    infoCity.textContent = `${departure.code} → ${returnTransit.code}`;
                    infoTitle.textContent = `Return Flight: ${departure.name} to ${returnTransit.name} (Transit)`;
                    infoTransport.innerHTML = `<i class="fa-solid fa-plane-departure"></i> Return Flight`;

                    animateAlongPoints(retLeg1Pts, 'flight', 1650, () => {
                        if (!isFlightMode) return;
                        infoDay.textContent = 'Transit';
                        infoCity.textContent = `Return Transit at ${returnTransit.name} (${returnTransit.code})`;
                        infoTitle.textContent = `Connecting home to Kathmandu (${origin.code})`;
                        infoTransport.innerHTML = `<i class="fa-solid fa-clock"></i> Layover`;

                        flightPauseTimer = setTimeout(() => {
                            flightPauseTimer = null;
                            if (!isFlightMode) return;
                            infoDay.textContent = 'Return';
                            infoCity.textContent = `${returnTransit.code} → ${origin.code}`;
                            infoTitle.textContent = `Return to Kathmandu (${origin.code})`;
                            infoTransport.innerHTML = `<i class="fa-solid fa-plane-arrival"></i> Return to Kathmandu`;

                            animateAlongPoints(retLeg2Pts, 'flight', 1650, () => {
                                if (!isFlightMode) return;
                                if (originMarker) originMarker.openTooltip();
                                infoDay.textContent = 'Return';
                                infoCity.textContent = `Return to Kathmandu (${origin.code})`;
                                infoTitle.textContent = `Round-trip complete: ${origin.code} ⇄ ${arrival.code}`;
                                infoTransport.innerHTML = `<i class="fa-solid fa-plane-arrival"></i> Return to Kathmandu`;
                            });
                        }, 700);
                    });
                } else {
                    infoDay.textContent = 'Return';
                    infoCity.textContent = `${departure.code} → ${origin.code}`;
                    infoTitle.textContent = `Direct Return: ${departure.name} to Kathmandu (${origin.code})`;
                    infoTransport.innerHTML = `<i class="fa-solid fa-plane-departure"></i> Return Flight`;

                    animateAlongPoints(retLeg1Pts, 'flight', 2100, () => {
                        if (!isFlightMode) return;
                        if (originMarker) originMarker.openTooltip();
                        infoDay.textContent = 'Return';
                        infoCity.textContent = `Return to Kathmandu (${origin.code})`;
                        infoTitle.textContent = `Round-trip complete: ${origin.code} ⇄ ${arrival.code}`;
                        infoTransport.innerHTML = `<i class="fa-solid fa-plane-arrival"></i> Return to Kathmandu`;
                    });
                }
            }

            function onArrivedInJapan() {
                if (!isFlightMode) return;
                if (arrivalMarker) arrivalMarker.openTooltip();
                infoDay.textContent = 'Arrived';
                infoCity.textContent = `Arrived in Japan (${arrival.code})`;
                infoTitle.textContent = `${arrival.name} — preparing return flight preview`;
                infoTransport.innerHTML = `<i class="fa-solid fa-plane-arrival"></i> Arrived in Japan`;

                flightPauseTimer = setTimeout(() => {
                    flightPauseTimer = null;
                    runReturnFlight();
                }, 900);
            }

            if (outboundTransit) {
                infoDay.textContent = 'Outbound';
                infoCity.textContent = `${origin.code} → ${outboundTransit.code}`;
                infoTitle.textContent = `Kathmandu to ${outboundTransit.name} (Transit)`;
                infoTransport.innerHTML = `<i class="fa-solid fa-plane"></i> International Flight`;

                animateAlongPoints(outLeg1Pts, 'flight', 1650, () => {
                    if (!isFlightMode) return;
                    // Brief 700ms transit pause
                    infoDay.textContent = 'Transit';
                    infoCity.textContent = `Transit at ${outboundTransit.name} (${outboundTransit.code})`;
                    infoTitle.textContent = `Connecting onward to ${arrival.name} (${arrival.code})`;
                    infoTransport.innerHTML = `<i class="fa-solid fa-clock"></i> Layover`;

                    flightPauseTimer = setTimeout(() => {
                        flightPauseTimer = null;
                        if (!isFlightMode) return;
                        infoDay.textContent = 'Arrival';
                        infoCity.textContent = `${outboundTransit.code} → ${arrival.code}`;
                        infoTitle.textContent = `Arriving at ${arrival.name} (${arrival.code})`;
                        infoTransport.innerHTML = `<i class="fa-solid fa-plane-arrival"></i> Japan Arrival`;

                        animateAlongPoints(outLeg2Pts, 'flight', 1750, onArrivedInJapan);
                    }, 700);
                });
            } else {
                infoDay.textContent = 'Outbound';
                infoCity.textContent = `${origin.code} → ${arrival.code}`;
                infoTitle.textContent = `Direct Flight: Kathmandu to ${arrival.name}`;
                infoTransport.innerHTML = `<i class="fa-solid fa-plane"></i> Direct Flight`;

                animateAlongPoints(outLeg1Pts, 'flight', 2100, onArrivedInJapan);
            }
        }

        /* === SECTION: UI Event Listeners & Chained Play Route Controls === */

        rows.forEach((row, idx) => {
            row.addEventListener('click', () => {
                stopAutoPlay();
                selectStop(idx, false);
            });
            row.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    stopAutoPlay();
                    selectStop(idx, false);
                }
            });
        });

        function stopAutoPlay() {
            isAutoPlaying = false;
            if (playTimer) {
                clearTimeout(playTimer);
                playTimer = null;
            }
            if (playBtn) {
                playBtn.innerHTML = '<i class="fa-solid fa-play text-[10px]" aria-hidden="true"></i><span>Play Route</span>';
                playBtn.setAttribute('aria-pressed', 'false');
            }
        }

        function playNextLeg(nextIdx) {
            if (!isAutoPlaying || nextIdx >= stops.length) {
                stopAutoPlay();
                return;
            }
            selectStop(nextIdx, false, () => {
                if (!isAutoPlaying) return;
                // Dwell calmly for 1.1s at each stop so user can read the pin & tooltip
                playTimer = setTimeout(() => {
                    playNextLeg(nextIdx + 1);
                }, 1100);
            });
        }

        if (playBtn) {
            playBtn.addEventListener('click', () => {
                if (isAutoPlaying) {
                    stopAutoPlay();
                    return;
                }
                if (isFlightMode) {
                    exitFlightMode(true);
                }
                isAutoPlaying = true;
                playBtn.innerHTML = '<i class="fa-solid fa-stop text-[10px]" aria-hidden="true"></i><span>Stop</span>';
                playBtn.setAttribute('aria-pressed', 'true');
                selectStop(0, false, () => {
                    if (!isAutoPlaying) return;
                    playTimer = setTimeout(() => {
                        playNextLeg(1);
                    }, 900);
                });
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                stopAutoPlay();
                exitFlightMode(true);
                fitFullRoute(true);
            });
        }

        if (flightBtn) {
            flightBtn.addEventListener('click', () => {
                playFlightRoute();
            });
        }

        /* === SECTION: Initial Day 1 Highlight === */

        // Initial highlight on Day 1 without zooming away from full Japan route bounds
        setTimeout(() => {
            const firstStop = stops[0];
            setActivePinMarker(0);
            infoDay.textContent = firstStop.dayLabel;
            infoCity.textContent = firstStop.city;
            infoTitle.textContent = firstStop.title;
            infoTransport.innerHTML = `<i class="fa-solid ${firstStop.transportIcon}"></i> ${firstStop.transportLabel}`;
        }, 150);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initKhDestinationMap);
    } else {
        initKhDestinationMap();
    }
})();
