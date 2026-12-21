import "./bootstrap";
import { initLandingAnimations } from "./landing-animations";
import { gsap } from "gsap";
import L from "leaflet";
import { MarkerClusterGroup } from "leaflet.markercluster";
import "leaflet.markercluster/dist/MarkerCluster.Default.css";
import {
    Activity,
    Building2,
    BadgeCheck,
    Banknote,
    Bell,
    Bus,
    Car,
    CreditCard,
    DoorOpen,
    Droplets,
    Settings,
    ScrollText,
    ArrowRight,
    ChartNoAxesCombined,
    ChevronDown,
    ChevronRight,
    CircleDollarSign,
    Clock3,
    Inbox,
    FileText,
    Filter,
    GraduationCap,
    Gauge,
    GitBranch,
    HeartPulse,
    Home,
    KeyRound,
    LayoutDashboard,
    Landmark,
    List,
    ListChecks,
    LogOut,
    Mail,
    Menu,
    Map as MapIcon,
    MapPin,
    Mountain,
    Navigation,
    EyeOff,
    Pill,
    Plus,
    PhilippinePeso,
    ReceiptText,
    Search,
    Send,
    ShieldAlert,
    ShieldCheck,
    ShoppingBag,
    ShoppingCart,
    Store,
    Trees,
    Utensils,
    Users,
    Wrench,
    Waves,
    Zap,
    X,
    createIcons,
} from "lucide";

createIcons({
    icons: {
        Activity,
        Building2,
        BadgeCheck,
        Banknote,
        Bell,
        Bus,
        Car,
        CreditCard,
        DoorOpen,
        Droplets,
        Settings,
        ScrollText,
        ArrowRight,
        ChartNoAxesCombined,
        ChevronDown,
        ChevronRight,
        CircleDollarSign,
        Clock3,
        Inbox,
        FileText,
        Filter,
        GraduationCap,
        Gauge,
        GitBranch,
        HeartPulse,
        Home,
        KeyRound,
        LayoutDashboard,
        Landmark,
        List,
        ListChecks,
        LogOut,
        Mail,
        Menu,
        Map: MapIcon,
        MapPin,
        Mountain,
        Navigation,
        EyeOff,
        Pill,
        Plus,
        PhilippinePeso,
        ReceiptText,
        Search,
        Send,
        ShieldAlert,
        ShieldCheck,
        ShoppingBag,
        ShoppingCart,
        Store,
        Trees,
        Utensils,
        Users,
        Wrench,
        Waves,
        Zap,
        X,
    },
});

initLandingAnimations();

const logoutModal = document.querySelector('[data-logout-modal]');
if (logoutModal) {
    const cancelButton = logoutModal.querySelector('[data-logout-cancel]');
    const closeButton = logoutModal.querySelector('[data-logout-close]');
    const confirmButton = logoutModal.querySelector('[data-logout-confirm]');
    let logoutForm;
    let returnFocus;
    let isConfirming = false;

    const closeLogoutModal = () => {
        if (!logoutModal.open || logoutModal.classList.contains('is-closing')) return;
        logoutModal.classList.add('is-closing');
        window.setTimeout(() => logoutModal.close(), 180);
    };

    document.querySelectorAll('[data-logout-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (isConfirming) return;
            event.preventDefault();
            logoutForm = form;
            returnFocus = document.activeElement;
            logoutModal.showModal();
            cancelButton?.focus();
        });
    });

    cancelButton?.addEventListener('click', closeLogoutModal);
    closeButton?.addEventListener('click', closeLogoutModal);
    confirmButton?.addEventListener('click', () => {
        if (!logoutForm) return;
        isConfirming = true;
        confirmButton.disabled = true;
        logoutForm.requestSubmit();
    });

    logoutModal.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeLogoutModal();
    });
    logoutModal.addEventListener('click', (event) => {
        if (event.target === logoutModal) closeLogoutModal();
    });
    logoutModal.addEventListener('close', () => {
        logoutModal.classList.remove('is-closing');
        confirmButton.disabled = false;
        logoutForm = undefined;
        if (!isConfirming && returnFocus instanceof HTMLElement) returnFocus.focus();
        returnFocus = undefined;
    });
}

document.querySelectorAll('[data-mobile-menu-button]').forEach((toggle) => {
    const drawer = document.querySelector('[data-mobile-navigation]');
    if (!drawer) return;
    const closeButtons = drawer.querySelectorAll('[data-mobile-navigation-close], [data-mobile-navigation-link]');
    const setDrawerOpen = (open) => {
        drawer.classList.toggle('is-open', open);
        drawer.setAttribute('aria-hidden', String(!open));
        toggle.setAttribute('aria-expanded', String(open));
        document.documentElement.classList.toggle('overflow-hidden', open);
        if (open) drawer.querySelector('[data-mobile-navigation-close]')?.focus();
        else toggle.focus();
    };

    toggle.addEventListener('click', () => setDrawerOpen(!drawer.classList.contains('is-open')));
    closeButtons.forEach((button) => button.addEventListener('click', () => setDrawerOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer.classList.contains('is-open')) {
            event.preventDefault();
            setDrawerOpen(false);
        }
        if (event.key === 'Tab' && drawer.classList.contains('is-open')) {
            const focusable = [...drawer.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')];
            const first = focusable[0];
            const last = focusable.at(-1);
            if (!first || !last) return;
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches && drawer.classList.contains('is-open')) setDrawerOpen(false);
    });
});

const publicToggle = document.querySelector("[data-public-nav-toggle]");
const publicMenu = document.querySelector("#public-nav-menu");
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    if (!input) return;
    button.addEventListener('click', () => {
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        button.textContent = visible ? 'Show' : 'Hide';
        button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
    });
});
document.querySelectorAll('[data-auth-split]').forEach((shell) => {
    const setMode = (mode, focus = true) => {
        shell.dataset.mode = mode;
        shell.querySelectorAll('[data-auth-form]').forEach((form) => {
            form.setAttribute('aria-hidden', String(form.dataset.authForm !== mode));
        });
        if (focus) {
            const target = shell.querySelector(`[data-auth-form="${mode}"] input`);
            window.setTimeout(() => target?.focus(), matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300);
        }
    };
    shell.querySelectorAll('[data-auth-switch]').forEach((button) => {
        button.addEventListener('click', () => setMode(button.dataset.authSwitch));
    });
    setMode(shell.dataset.mode, false);
    if (shell.dataset.mode === 'application') {
        requestAnimationFrame(() => window.scrollTo({ top: 0, behavior: 'instant' }));
    }

    const loginForm = shell.querySelector('[data-login-form]');
    const loginError = shell.querySelector('[data-login-error]');
    if (loginForm && loginError) {
        const loginErrorMessage = loginError.querySelector('span');
        const submit = loginForm.querySelector('[type="submit"]');
        let submitting = false;
        const clearLoginError = () => {
            loginError.hidden = true;
            loginErrorMessage.textContent = '';
        };
        const showLoginError = (message) => {
            loginErrorMessage.textContent = message;
            loginError.hidden = false;
        };
        loginForm.querySelectorAll('input').forEach((input) => input.addEventListener('input', clearLoginError));
        loginForm.addEventListener('submit', async (event) => {
            if (!loginForm.checkValidity()) return;
            event.preventDefault();
            if (submitting) return;
            submitting = true;
            clearLoginError();
            if (submit) submit.disabled = true;
            try {
                const response = await fetch(loginForm.action, {
                    method: 'POST',
                    body: new FormData(loginForm),
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                const payload = await response.json();
                if (response.ok && payload.redirect) {
                    window.location.assign(payload.redirect);
                    return;
                }
                showLoginError(response.status === 422 ? 'Invalid username or password.' : 'Unable to sign in right now. Please try again.');
            } catch {
                showLoginError('Unable to sign in right now. Please try again.');
            } finally {
                submitting = false;
                if (submit) submit.disabled = false;
            }
        });
    }

    shell.querySelectorAll('[data-application-workflow]').forEach((workflow) => {
        const form = workflow.querySelector('[data-application-form]');
        const progress = workflow.querySelector('[data-application-progress]');
        const setStep = (step, focus = true) => {
            workflow.dataset.step = String(step);
            if (progress) progress.textContent = `Step ${step} of 2`;
            if (focus) {
                const target = workflow.querySelector(`[data-application-step="${step}"] input`);
                target?.focus({ preventScroll: true });
            }
        };
        workflow.querySelector('[data-application-next]')?.addEventListener('click', () => {
            const current = workflow.querySelector('[data-application-step="1"]');
            const invalid = [...current.querySelectorAll('input')].find((input) => !input.checkValidity());
            if (invalid) {
                invalid.reportValidity();
                return;
            }
            setStep(2);
        });
        workflow.querySelector('[data-application-back]')?.addEventListener('click', () => setStep(1));
        form?.addEventListener('submit', (event) => {
            const invalid = [...form.querySelectorAll('input')].find((input) => !input.checkValidity());
            if (!invalid) return;
            event.preventDefault();
            setStep(invalid.closest('[data-application-step]')?.dataset.applicationStep || 1, false);
            invalid.focus({ preventScroll: true });
            invalid.reportValidity();
        });
    });
});
const publicNav = document.querySelector("[data-public-nav]");
if (publicNav?.classList.contains("public-nav-home")) {
    const updatePublicNav = () => publicNav.classList.toggle("is-scrolled", window.scrollY > 12);
    updatePublicNav();
    addEventListener("scroll", updatePublicNav, { passive: true });
}
if (publicToggle && publicMenu) {
    const reducedMotion = matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;
    const close = () => {
        publicToggle.setAttribute("aria-expanded", "false");
        publicToggle.setAttribute("aria-label", "Open navigation");
        publicMenu.dataset.open = "false";
        if (reducedMotion) {
            publicMenu.hidden = true;
            return;
        }
        gsap.to(publicMenu, {
            y: -8,
            autoAlpha: 0,
            duration: 0.16,
            onComplete: () => {
                publicMenu.hidden = true;
                gsap.set(publicMenu, {
                    clearProps: "transform,opacity,visibility",
                });
            },
        });
    };
    publicToggle.addEventListener("click", (event) => {
        event.stopPropagation();
        const open = publicToggle.getAttribute("aria-expanded") !== "true";
        if (!open) {
            close();
            return;
        }
        publicToggle.setAttribute("aria-expanded", "true");
        publicToggle.setAttribute("aria-label", "Close navigation");
        publicMenu.hidden = false;
        publicMenu.dataset.open = "true";
        if (!reducedMotion)
            gsap.fromTo(
                publicMenu,
                { y: -8, autoAlpha: 0 },
                { y: 0, autoAlpha: 1, duration: 0.22, ease: "power2.out" },
            );
    });
    publicMenu
        .querySelectorAll("a")
        .forEach((a) => a.addEventListener("click", close));
    publicMenu.addEventListener("click", (event) => event.stopPropagation());
    document.addEventListener("click", (event) => {
        if (
            publicToggle.getAttribute("aria-expanded") === "true" &&
            !publicMenu.contains(event.target) &&
            !publicToggle.contains(event.target)
        ) {
            close();
        }
    });
    addEventListener("keydown", (e) => {
        if (e.key === "Escape") close();
    });
    addEventListener(
        "resize",
        () => {
            if (innerWidth >= 1024) close();
        },
        { passive: true },
    );
}

document.querySelectorAll("[data-rentspace-map]").forEach((element) => {
    const latitude = Number(element.dataset.latitude);
    const longitude = Number(element.dataset.longitude);
    if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;
    const map = L.map(element, { scrollWheelZoom: false }).setView(
        [latitude, longitude],
        15,
    );
    L.tileLayer(element.dataset.tileUrl, {
        attribution: element.dataset.attribution,
        maxZoom: 19,
    }).addTo(map);
    const marker = L.marker([latitude, longitude], {
        draggable: element.dataset.editable === "true",
        keyboard: true,
        icon: L.divIcon({
            className: "",
            html: '<div style="width:18px;height:18px;border-radius:50%;background:#175E49;border:3px solid #D7EF9F;box-shadow:0 2px 8px rgba(23,44,40,.25)"></div>',
            iconSize: [18, 18],
            iconAnchor: [9, 9],
        }),
        title:
            element.dataset.editable === "true"
                ? "Drag to adjust property location"
                : "Apartment location",
    }).addTo(map);
    element._rentspaceMap = map;
    element._rentspaceMarker = marker;
    if (element.dataset.editable === "true") {
        const form = element
            .closest("article")
            ?.querySelector("[data-location-form]");
        marker.on("dragend", () => {
            const position = marker.getLatLng();
            if (!form) return;
            form.querySelector("[name=latitude]").value =
                position.lat.toFixed(7);
            form.querySelector("[name=longitude]").value =
                position.lng.toFixed(7);
            const latitudeDisplay = form.querySelector(
                "[data-latitude-display]",
            );
            const longitudeDisplay = form.querySelector(
                "[data-longitude-display]",
            );
            if (latitudeDisplay)
                latitudeDisplay.textContent = position.lat.toFixed(7);
            if (longitudeDisplay)
                longitudeDisplay.textContent = position.lng.toFixed(7);
            const status = form.querySelector("[data-geocode-status]");
            if (status)
                status.textContent =
                    "Marker adjusted. Save location to persist.";
        });
    }
});

document.querySelectorAll("[data-geocode-button]").forEach((button) => {
    button.addEventListener("click", async () => {
        const form = button.closest("form");
        if (!form) return;
        const queryInput = form.querySelector("[name=query]");
        const address = form.querySelector("[name=address]")?.value?.trim();
        const city = form.querySelector("[name=city]")?.value?.trim();
        const query =
            queryInput?.value?.trim() ||
            (address && city ? `${address}, ${city}` : "");
        const status = form.querySelector("[data-geocode-status]");
        if (query.length < 5) {
            if (status)
                status.textContent =
                    "Enter at least five characters for the address.";
            return;
        }
        button.disabled = true;
        if (status) status.textContent = "Searching OpenStreetMap...";
        try {
            const response = await fetch("/landlord/mapping/geocode", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN":
                        document.querySelector('meta[name="csrf-token"]')
                            ?.content || "",
                },
                body: JSON.stringify({ query }),
            });
            const payload = await response.json();
            if (!response.ok)
                throw new Error(payload.message || "Geocoding unavailable.");
            const results = payload.results || [];
            const select = form.querySelector("[data-geocode-results]");
            if (!select) return;
            select.innerHTML = '<option value="">Choose a location</option>';
            results.forEach((result, index) => {
                const option = document.createElement("option");
                option.value = `${result.latitude},${result.longitude}`;
                option.textContent = result.label;
                select.appendChild(option);
            });
            select.classList.remove("hidden");
            if (status)
                status.textContent = results.length
                    ? "Choose the correct address result."
                    : "No matching address found.";
            select.onchange = () => {
                if (!select.value) return;
                const [latitude, longitude] = select.value
                    .split(",")
                    .map(Number);
                const lat = form.querySelector("[name=latitude]");
                const lng = form.querySelector("[name=longitude]");
                if (lat) lat.value = latitude;
                if (lng) lng.value = longitude;
                const latitudeDisplay = form.querySelector(
                    "[data-latitude-display]",
                );
                const longitudeDisplay = form.querySelector(
                    "[data-longitude-display]",
                );
                if (latitudeDisplay)
                    latitudeDisplay.textContent = latitude.toFixed(7);
                if (longitudeDisplay)
                    longitudeDisplay.textContent = longitude.toFixed(7);
                const mapElement = form
                    .closest("article")
                    ?.querySelector("[data-rentspace-map]");
                if (mapElement?._rentspaceMap && mapElement._rentspaceMarker) {
                    mapElement._rentspaceMap.setView([latitude, longitude], 15);
                    mapElement._rentspaceMarker.setLatLng([
                        latitude,
                        longitude,
                    ]);
                }
                if (status) status.textContent = "Location selected.";
            };
        } catch (error) {
            if (status) status.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
});

document.querySelectorAll("[data-location-picker]").forEach((picker) => {
    const mapNode = picker.querySelector("[data-location-picker-map]");
    const form = picker.closest("form");
    if (!mapNode || !form) return;
    const initialLat =
        Number(form.querySelector("[name=latitude]")?.value) || 14.5995;
    const initialLng =
        Number(form.querySelector("[name=longitude]")?.value) || 120.9842;
    const map = L.map(mapNode).setView([initialLat, initialLng], 12);
    L.tileLayer(picker.dataset.tileUrl, {
        attribution: picker.dataset.attribution,
        maxZoom: 19,
    }).addTo(map);
    let marker = null;
    let requestVersion = 0;
    const status = picker.querySelector("[data-location-status]");
    const preview = picker.querySelector("[data-location-preview]");
    const confirmed = form.querySelector("[data-location-confirmed]");
    const state = picker.querySelector("[data-location-state]");
    const invalidate = () => {
        confirmed.value = "0";
        state.textContent = "Not confirmed";
    };
    const reverse = async (lat, lng) => {
        const version = ++requestVersion;
        status.textContent = "Detecting address…";
        try {
            const response = await fetch(picker.dataset.reverseUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN":
                        document.querySelector('meta[name="csrf-token"]')
                            ?.content || "",
                },
                body: JSON.stringify({ latitude: lat, longitude: lng }),
            });
            const body = await response.json();
            if (!response.ok)
                throw new Error(body.message || "Address unavailable.");
            if (version !== requestVersion) return;
            const label = body.result?.label;
            preview.textContent =
                label ||
                `Address unavailable — coordinates ${lat.toFixed(7)}, ${lng.toFixed(7)} will be saved.`;
            form.querySelector("[data-map-address]").value =
                label ||
                `Map-selected location ${lat.toFixed(7)}, ${lng.toFixed(7)}`;
            form.querySelector("[data-map-city]").value =
                label || "Location pending address verification";
            status.textContent = label
                ? "Address detected. Confirm the pin when ready."
                : "Address unavailable. Confirm the pin to save the selected coordinates.";
        } catch (error) {
            if (version !== requestVersion) return;
            preview.textContent = `Address unavailable — coordinates ${lat.toFixed(7)}, ${lng.toFixed(7)} will be saved.`;
            form.querySelector("[data-map-address]").value =
                `Map-selected location ${lat.toFixed(7)}, ${lng.toFixed(7)}`;
            form.querySelector("[data-map-city]").value =
                "Location pending address verification";
            status.textContent =
                "Address lookup failed. Your selected pin is still valid; confirm it to continue.";
        }
    };
    const select = (lat, lng) => {
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
        if (!marker) {
            marker = L.marker([lat, lng], {
                draggable: true,
                keyboard: true,
            }).addTo(map);
            marker.on("dragend", () => {
                const p = marker.getLatLng();
                select(p.lat, p.lng);
            });
        } else marker.setLatLng([lat, lng]);
        form.querySelector("[name=latitude]").value = lat.toFixed(7);
        form.querySelector("[name=longitude]").value = lng.toFixed(7);
        invalidate();
        reverse(lat, lng);
    };
    map.on("click", (event) => select(event.latlng.lat, event.latlng.lng));
    picker
        .querySelector("[data-use-current-location]")
        ?.addEventListener("click", () => {
            if (!navigator.geolocation) {
                status.textContent =
                    "Location is unavailable in this browser. Place a pin manually.";
                return;
            }
            status.textContent = "Requesting your location…";
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const { latitude, longitude, accuracy } = position.coords;
                    map.setView([latitude, longitude], 17);
                    select(latitude, longitude);
                    status.textContent = `Current location found (accuracy about ${Math.round(accuracy)}m). Adjust the pin, then confirm.`;
                },
                () => {
                    status.textContent =
                        "Current location was unavailable or denied. Place a pin manually.";
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 },
            );
        });
    picker
        .querySelector("[data-reset-location]")
        ?.addEventListener("click", () => {
            if (marker) map.removeLayer(marker);
            marker = null;
            form.querySelector("[name=latitude]").value = "";
            form.querySelector("[name=longitude]").value = "";
            form.querySelector("[data-map-address]").value = "";
            form.querySelector("[data-map-city]").value = "";
            preview.textContent = "No location selected.";
            status.textContent = "Click the map to place a pin.";
            invalidate();
        });
    picker
        .querySelector("[data-confirm-location]")
        ?.addEventListener("click", () => {
            const lat = Number(form.querySelector("[name=latitude]").value),
                lng = Number(form.querySelector("[name=longitude]").value);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                status.textContent = "Choose a valid map location first.";
                return;
            }
            confirmed.value = "1";
            state.textContent = "Location confirmed";
            status.textContent =
                "Location confirmed. You can now create the property.";
        });
    const manual = () => {
        const lat = Number(picker.querySelector("[data-manual-lat]").value),
            lng = Number(picker.querySelector("[data-manual-lng]").value);
        if (
            Number.isFinite(lat) &&
            Number.isFinite(lng) &&
            Math.abs(lat) <= 90 &&
            Math.abs(lng) <= 180
        ) {
            map.setView([lat, lng], 16);
            select(lat, lng);
        }
    };
    picker
        .querySelectorAll("[data-manual-lat],[data-manual-lng]")
        .forEach((input) => input.addEventListener("change", manual));
    if (
        form.querySelector("[name=latitude]")?.value &&
        form.querySelector("[name=longitude]")?.value
    )
        select(initialLat, initialLng);
});

document.querySelectorAll("[data-route-map]").forEach((container) => {
    const routeMarkerIcon = (color) =>
        L.divIcon({
            className: "",
            html: `<span aria-hidden="true" style="display:block;width:24px;height:24px;border:3px solid #fff;border-radius:50% 50% 50% 0;background:${color};box-shadow:0 2px 8px rgba(23,44,40,.32);transform:rotate(-45deg)"></span>`,
            iconSize: [24, 24],
            iconAnchor: [12, 24],
        });
    const canvas = container.querySelector("[data-route-map-canvas]");
    if (!canvas) return;
    const dest = [
        Number(container.dataset.destinationLatitude),
        Number(container.dataset.destinationLongitude),
    ];
    const map = L.map(canvas).setView(dest, 15);
    const standardTiles = L.tileLayer(canvas.dataset.tileUrl, {
        attribution: canvas.dataset.attribution,
        maxZoom: 19,
    }).addTo(map);
    let topoTiles;
    container.querySelector("[data-map-layer]")?.addEventListener("change", (event) => {
        // Switches base tiles only; all apartment, route, and nearby marker layers stay on this map.
        if (event.target.value === "topographic") {
            map.removeLayer(standardTiles);
            topoTiles ??= L.tileLayer(container.dataset.topoTileUrl, { attribution: container.dataset.topoTileAttribution, maxZoom: 17 });
            topoTiles.addTo(map);
        } else {
            if (topoTiles) map.removeLayer(topoTiles);
            standardTiles.addTo(map);
        }
    });
    const destination = L.marker(dest, {
        icon: routeMarkerIcon("#175E49"),
        title: "Apartment destination",
    })
        .addTo(map)
        .bindPopup("Apartment destination");
    let startMarker,
        routeLayer,
        start,
        routeRequest = 0;
    const nearbyMarkers = L.layerGroup().addTo(map);
    let nearbyRouteLayer,
        nearbyRouteRequest = 0;
    const status = container.querySelector("[data-route-status]"),
        summary = container.querySelector("[data-route-summary]");
    const nearbyEstimate = container.querySelector("[data-nearby-estimate]");
    const resetNearbyEstimate = () => {
        nearbyRouteRequest += 1;
        nearbyEstimate.hidden = true;
        nearbyEstimate.classList.remove("is-loading", "is-error");
        if (nearbyRouteLayer) map.removeLayer(nearbyRouteLayer);
        nearbyRouteLayer = null;
    };
    new ResizeObserver(() => map.invalidateSize({ pan: false })).observe(
        canvas,
    );
    const setStart = (lat, lng) => {
        start = [lat, lng];
        if (!startMarker)
            startMarker = L.marker(start, {
                draggable: true,
                icon: routeMarkerIcon("#2F7D62"),
                title: "Starting point",
            }).addTo(map);
        else startMarker.setLatLng(start);
        startMarker.on("dragend", () => {
            const p = startMarker.getLatLng();
            setStart(p.lat, p.lng);
        });
        status.textContent =
            "Starting point selected. Get driving directions when ready.";
    };
    /** Draws a route returned by either approved server-side route endpoint. */
    const drawRoute = (coordinates, color = "#175E49") => {
        if (nearbyRouteLayer) map.removeLayer(nearbyRouteLayer);
        nearbyRouteLayer = L.geoJSON({ type: "LineString", coordinates }, { style: { color, weight: 5 } }).addTo(map);
        map.fitBounds(nearbyRouteLayer.getBounds(), { padding: [24, 24] });
    };
    /** Escapes public OSM tag values before they are placed into a Leaflet popup. */
    const escapeHtml = (value) => String(value || "").replace(/[&<>'"]/g, (character) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", "'": "&#39;", '"': "&quot;" })[character]);
    const nearbyCategories = {
        health: { label: "Health care", color: "#C2413B", icon: '<path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.5-7 10-7 10Z"/><path d="M12 9v4m-2-2h4"/>' },
        education: { label: "Schools", color: "#2563A8", icon: '<path d="m3 10 9-5 9 5-9 5-9-5Z"/><path d="M7 12.2V16c2.8 1.7 7.2 1.7 10 0v-3.8"/>' },
        grocery: { label: "Groceries", color: "#2F7D62", icon: '<path d="M3 4h2l2.2 10.2h9.6L19 7H6"/><circle cx="9" cy="19" r="1"/><circle cx="17" cy="19" r="1"/>' },
        mall: { label: "Malls", color: "#7C4D9D", icon: '<path d="M6 8h12l-1 12H7L6 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>' },
        food: { label: "Food & cafes", color: "#D97706", icon: '<path d="M7 3v8M4 3v5a3 3 0 0 0 6 0V3m5 0v18m0-18c2 1 3 3 3 5h-3"/>' },
        pharmacy: { label: "Pharmacies", color: "#0F8A8A", icon: '<path d="m9 9 6 6M8 16l8-8a3 3 0 0 1 4 4l-8 8a3 3 0 0 1-4-4Z"/><path d="m10 10 4 4"/>' },
        convenience: { label: "Convenience", color: "#C88618", icon: '<path d="M4 20V9l2-5h12l2 5v11"/><path d="M3 9h18M8 20v-5h8v5"/>' },
        transport: { label: "Transport", color: "#4656B8", icon: '<path d="M5 17V6a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v11"/><path d="M5 13h14M8 17h.01M16 17h.01M7 21l1-4m8 4-1-4"/>' },
        finance: { label: "Banks & ATMs", color: "#175E49", icon: '<path d="m3 10 9-6 9 6M5 10v8m4-8v8m6-8v8m4-8v8M3 21h18"/>' },
        recreation: { label: "Parks", color: "#3D8B4B", icon: '<path d="M12 22V13m0 0c-4 0-6-2-6-5 3 0 6 1 6 5Zm0 0c4 0 6-2 6-5-3 0-6 1-6 5Zm0-4c-3 0-4-2-4-4 2 0 4 1 4 4Z"/>' },
    };
    const nearbyMarkerIcon = (category, selected = false) => {
        const style = nearbyCategories[category] || nearbyCategories.recreation;
        return L.divIcon({
            className: "nearby-place-marker-shell",
            html: `<span class="nearby-place-marker${selected ? " is-selected" : ""}" style="--nearby-marker-color:${style.color}" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${style.icon}</svg></span>`,
            iconSize: [34, 34],
            iconAnchor: [17, 17],
            popupAnchor: [0, -17],
        });
    };
    const formatNearbyDistance = (distance) => distance >= 1000 ? `${(distance / 1000).toFixed(1)} km` : `${Math.round(distance)} m`;
    /** Requests an apartment-to-place OSRM estimate through the bounded public endpoint. */
    const routeToPlace = async (place) => {
        const status = container.querySelector("[data-nearby-status]");
        const request = ++nearbyRouteRequest;
        if (nearbyRouteLayer) map.removeLayer(nearbyRouteLayer);
        nearbyRouteLayer = null;
        nearbyEstimate.hidden = false;
        nearbyEstimate.classList.remove("is-error");
        nearbyEstimate.classList.add("is-loading");
        nearbyEstimate.querySelector("[data-nearby-estimate-distance]").textContent = "--";
        nearbyEstimate.querySelector("[data-nearby-estimate-duration]").textContent = "--";
        nearbyEstimate.querySelector("[data-nearby-estimate-destination]").textContent = place.name;
        nearbyEstimate.querySelector("[data-nearby-estimate-message]").textContent = "Calculating route...";
        status.textContent = `Calculating travel estimate to ${place.name}…`;
        try {
            const url = new URL(container.dataset.nearbyRouteUrl, window.location.origin);
            url.searchParams.set("latitude", place.latitude);
            url.searchParams.set("longitude", place.longitude);
            const response = await fetch(url, { headers: { Accept: "application/json" } });
            const body = await response.json();
            if (!response.ok) throw new Error(body.message || "Travel estimate is unavailable.");
            if (request !== nearbyRouteRequest) return;
            drawRoute(body.route.coordinates, "#2F7D62");
            nearbyEstimate.classList.remove("is-loading");
            nearbyEstimate.querySelector("[data-nearby-estimate-distance]").textContent = `${(body.route.distance / 1000).toFixed(1)} km`;
            nearbyEstimate.querySelector("[data-nearby-estimate-duration]").textContent = `${Math.ceil(body.route.duration / 60)} min`;
            nearbyEstimate.querySelector("[data-nearby-estimate-message]").textContent = "";
            status.textContent = `Driving estimate ready for ${place.name}.`;
        } catch (error) {
            if (request !== nearbyRouteRequest) return;
            nearbyEstimate.classList.remove("is-loading");
            nearbyEstimate.classList.add("is-error");
            nearbyEstimate.querySelector("[data-nearby-estimate-message]").textContent = error.message;
            status.textContent = error.message;
        }
    };
    let nearbySearchInProgress = false;
    const setNearbySearchLoading = (button, loading) => {
        button.disabled = loading;
        button.classList.toggle("is-loading", loading);
        button.setAttribute("aria-busy", loading ? "true" : "false");
    };
    /** Fetches the selected categories from the local nearby-places dataset. */
    const searchNearby = async () => {
        if (nearbySearchInProgress) return;
        const panel = container.querySelector("[data-nearby-panel]");
        const status = panel.querySelector("[data-nearby-status]");
        const results = panel.querySelector("[data-nearby-results]");
        const searchButton = panel.querySelector("[data-nearby-search]");
        const categories = [...panel.querySelectorAll("[data-nearby-categories] input:checked")].map((input) => input.value);
        if (!categories.length) { status.textContent = "Select at least one category."; return; }
        nearbySearchInProgress = true;
        setNearbySearchLoading(searchButton, true);
        status.textContent = "Searching OpenStreetMap places…"; results.replaceChildren(); nearbyMarkers.clearLayers(); resetNearbyEstimate();
        const markers = new Map();
        const cards = new Map();
        const selectPlace = (place, focusMap = true) => {
            markers.forEach((marker, id) => marker.setIcon(nearbyMarkerIcon(marker.__nearbyPlace.category, id === place.id)));
            cards.forEach((card, id) => {
                const selected = id === place.id;
                card.classList.toggle("is-selected", selected);
                card.setAttribute("aria-pressed", selected ? "true" : "false");
            });
            const marker = markers.get(place.id);
            if (!marker) return;
            if (focusMap) map.setView(marker.getLatLng(), Math.max(map.getZoom(), 16));
            marker.openPopup();
            routeToPlace(place);
        };
        try {
            const url = new URL(container.dataset.nearbyUrl, window.location.origin);
            url.searchParams.set("radius", panel.querySelector("[data-nearby-radius]:checked").value);
            categories.forEach((category) => url.searchParams.append("categories[]", category));
            const response = await fetch(url, { headers: { Accept: "application/json" } });
            const body = await response.json();
            if (!response.ok) throw new Error(body.message || "Nearby places are unavailable.");
            if (!body.places.length) { status.textContent = "No matching nearby places were found in OpenStreetMap data."; return; }
            status.textContent = `${body.places.length} places found. Select a marker or result for a driving estimate.`;
            body.places.forEach((place) => {
                const category = nearbyCategories[place.category] || nearbyCategories.recreation;
                const marker = L.marker([place.latitude, place.longitude], { icon: nearbyMarkerIcon(place.category), title: place.name }).addTo(nearbyMarkers);
                marker.__nearbyPlace = place;
                markers.set(place.id, marker);
                marker.bindPopup(`<strong>${escapeHtml(place.name)}</strong><br>${escapeHtml(category.label)} · ${formatNearbyDistance(place.distance)} away${place.address ? `<br>${escapeHtml(place.address)}` : ""}<br><button type="button" class="mt-2 rounded bg-[#175E49] px-2 py-1 text-xs text-white" data-nearby-route="${escapeHtml(place.id)}">Travel estimate</button>`);
                marker.on("click", () => selectPlace(place, true));
                marker.on("popupopen", () => marker.getPopup().getElement()?.querySelector("[data-nearby-route]")?.addEventListener("click", () => routeToPlace(place), { once: true }));

                const card = document.createElement("button");
                card.type = "button";
                card.className = "nearby-place-card";
                card.dataset.nearbyPlaceId = place.id;
                card.setAttribute("aria-pressed", "false");
                card.setAttribute("aria-label", `${place.name}, ${category.label}, ${formatNearbyDistance(place.distance)} away`);
                card.innerHTML = `<span class="nearby-place-card-icon" style="--nearby-marker-color:${category.color}" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${category.icon}</svg></span><span class="nearby-place-card-copy"><span class="nearby-place-card-name">${escapeHtml(place.name)}</span><span class="nearby-place-card-distance">${formatNearbyDistance(place.distance)} away</span></span>`;
                card.addEventListener("click", () => selectPlace(place));
                cards.set(place.id, card);
                results.append(card);
            });
        } catch (error) { status.textContent = error.message; }
        finally {
            nearbySearchInProgress = false;
            setNearbySearchLoading(searchButton, false);
        }
    };
    container.querySelector("[data-nearby-search]")?.addEventListener("click", searchNearby);
    container.querySelector("[data-nearby-clear]")?.addEventListener("click", () => { nearbyMarkers.clearLayers(); resetNearbyEstimate(); container.querySelector("[data-nearby-results]")?.replaceChildren(); container.querySelector("[data-nearby-status]").textContent = "Nearby places hidden."; });
    map.on("click", (e) => setStart(e.latlng.lat, e.latlng.lng));
    container
        .querySelector("[data-route-current]")
        ?.addEventListener("click", () => {
            if (!navigator.geolocation) {
                status.textContent =
                    "Location is unavailable. Click the map to choose a starting point.";
                return;
            }
            status.textContent = "Requesting your location…";
            navigator.geolocation.getCurrentPosition(
                (p) => {
                    setStart(p.coords.latitude, p.coords.longitude);
                    map.setView(start, 15);
                },
                () =>
                    (status.textContent =
                        "Location permission was unavailable. Click the map to choose a starting point."),
                { enableHighAccuracy: true, timeout: 10000 },
            );
        });
    container
        .querySelector("[data-route-calculate]")
        ?.addEventListener("click", async () => {
            if (!start) {
                status.textContent = "Choose a starting point first.";
                return;
            }
            status.textContent = "Calculating road route…";
            try {
                const url = new URL(
                    container.dataset.routeUrl,
                    window.location.origin,
                );
                url.searchParams.set("latitude", start[0]);
                url.searchParams.set("longitude", start[1]);
                const response = await fetch(url, {
                    headers: { Accept: "application/json" },
                });
                const body = await response.json();
                if (!response.ok)
                    throw new Error(body.message || "Directions unavailable.");
                if (routeLayer) map.removeLayer(routeLayer);
                routeLayer = L.geoJSON(
                    { type: "LineString", coordinates: body.route.coordinates },
                    { style: { color: "#175E49", weight: 5 } },
                ).addTo(map);
                map.fitBounds(routeLayer.getBounds(), { padding: [24, 24] });
                summary.textContent = `${(body.route.distance / 1000).toFixed(1)} km · about ${Math.ceil(body.route.duration / 60)} min`;
                status.textContent = "Driving route ready.";
            } catch (error) {
                status.textContent = error.message;
                summary.textContent = "";
            }
        });
});

document.querySelectorAll("[data-route-clear]").forEach((button) => {
    button.addEventListener("click", () => {
        // A true reload disposes Leaflet route layers even when the user is already at this anchor.
        window.location.reload();
    });
});

// Native, metadata-stripping image optimization for landlord photo forms.
document.querySelectorAll('[data-image-uploader]').forEach((uploader) => {
        const input = uploader.querySelector("input[type=file]");
        if (input) {
            input.multiple = true;
            input.name = "images[]";
            input.accept = "image/jpeg,image/png,image/webp";
        }
        const preview =
            uploader.querySelector("[data-image-preview]") ||
            Object.assign(document.createElement("div"), {
                className: "mt-2 flex flex-wrap gap-2",
                "data-image-preview": "",
            });
        const status =
            uploader.querySelector("[data-image-status]") ||
            Object.assign(document.createElement("p"), {
                className: "mt-2 text-sm text-rentspace-muted",
                "data-image-status": "",
            });
        if (!uploader.querySelector("[data-image-preview]"))
            uploader.append(preview, status);
        const submitButton = uploader.querySelector('[data-image-upload-button]');
        if (!input) return;
        let files = [];
        let processing = false;
        const size = (value) => `${(value / 1024 / 1024).toFixed(2)} MB`;
        const draw = () => {
            preview.innerHTML = "";
            preview.classList.toggle('hidden', files.length === 0);
            files.forEach((file, index) => {
                const item = document.createElement("div");
                item.className = "relative";
                const image = document.createElement("img");
                image.className = "h-24 w-24 rounded-lg object-cover";
                image.src = URL.createObjectURL(file);
                image.alt = `Selected apartment image ${index + 1}`;
                const remove = document.createElement("button");
                remove.type = "button";
                remove.className =
                    "absolute right-1 top-1 rounded bg-white px-1 text-xs";
                remove.textContent = "Remove";
                remove.onclick = () => {
                    files.splice(index, 1);
                    draw();
                };
                item.append(image, remove);
                preview.append(item);
            });
            if (status)
                status.textContent = `${files.length}/10 images selected · ${files.length ? size(files.reduce((sum, file) => sum + file.size, 0)) : ""}`;
        };
        const compress = (file) =>
            new Promise((resolve, reject) => {
                if (
                    !file.type.match(/^image\/(jpeg|png|webp)$/) ||
                    file.size > 15 * 1024 * 1024
                )
                    return reject(
                        new Error(
                            `${file.name} must be a JPEG, PNG, or WebP under 15 MB.`,
                        ),
                    );
                const image = new Image();
                image.onload = () => {
                    const ratio = Math.min(
                        1,
                        1920 / image.width,
                        1920 / image.height,
                    );
                    const canvas = document.createElement("canvas");
                    canvas.width = Math.round(image.width * ratio);
                    canvas.height = Math.round(image.height * ratio);
                    canvas
                        .getContext("2d")
                        .drawImage(image, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob(
                        (blob) =>
                            blob
                                ? resolve(
                                      new File(
                                          [blob],
                                          `${file.name.replace(/\.[^.]+$/, "")}.webp`,
                                          { type: "image/webp" },
                                      ),
                                  )
                                : reject(
                                      new Error(
                                          `Could not optimize ${file.name}.`,
                                      ),
                                  ),
                        "image/webp",
                        0.8,
                    );
                };
                image.onerror = () =>
                    reject(new Error(`Could not read ${file.name}.`));
                image.src = URL.createObjectURL(file);
            });
        input.addEventListener("change", async () => {
            const selected = [...input.files];
            if (files.length + selected.length > 10) {
                if (status)
                    status.textContent =
                        "A listing can have no more than ten images.";
                return;
            }
            if (status) status.textContent = "Compressing images…";
            processing = true;
            if (submitButton) submitButton.disabled = true;
            try {
                for (const file of selected) files.push(await compress(file));
                const transfer = new DataTransfer();
                files.forEach((file) => transfer.items.add(file));
                input.files = transfer.files;
                draw();
            } catch (error) {
                if (status) status.textContent = error.message;
                input.value = "";
            } finally {
                processing = false;
                if (submitButton) submitButton.disabled = false;
            }
        });
        uploader.addEventListener('submit', (event) => {
            if (processing) {
                event.preventDefault();
                if (status) status.textContent = 'Your images are still being prepared. Please wait a moment.';
                return;
            }
            if (files.length === 0) {
                event.preventDefault();
                if (status) status.textContent = 'Choose at least one image before uploading.';
                return;
            }
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Uploading…';
            }
            if (status) status.textContent = 'Uploading photos…';
        });
    });

document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const data = gallery.querySelector('[data-gallery-images]');
    const dialog = gallery.querySelector('[data-gallery-dialog]');
    const viewer = gallery.querySelector('[data-gallery-viewer-image]');
    const count = gallery.querySelector('[data-gallery-count]');
    if (!data || !dialog || !viewer || !count) return;

    let images;
    try {
        images = JSON.parse(data.textContent);
    } catch {
        return;
    }
    if (!images.length) return;

    let index = 0;
    const show = (nextIndex) => {
        index = (nextIndex + images.length) % images.length;
        viewer.src = images[index].src;
        viewer.alt = images[index].alt;
        count.textContent = `${index + 1} of ${images.length}`;
    };
    const close = () => {
        document.documentElement.classList.remove('overflow-hidden');
        dialog.close();
    };
    gallery.querySelectorAll('[data-gallery-open]').forEach((button) => {
        button.addEventListener('click', () => {
            show(Number(button.dataset.galleryOpen));
            dialog.showModal();
            document.documentElement.classList.add('overflow-hidden');
        });
    });
    gallery.querySelector('[data-gallery-close]')?.addEventListener('click', close);
    gallery.querySelector('[data-gallery-previous]')?.addEventListener('click', () => show(index - 1));
    gallery.querySelector('[data-gallery-next]')?.addEventListener('click', () => show(index + 1));
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) close();
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            close();
        }
        if (event.key === 'ArrowLeft') { event.preventDefault(); show(index - 1); }
        if (event.key === 'ArrowRight') { event.preventDefault(); show(index + 1); }
    });
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        close();
    });
});

document.querySelectorAll('[data-discovery-map]').forEach((container) => {
    const canvas = container.querySelector('[data-discovery-map-canvas]');
    const status = container.querySelector('[data-discovery-map-status]');
    const count = container.querySelector('[data-discovery-map-count]');
    if (!canvas || !status || !count) return;

    const philippines = [12.8797, 121.774];
    const map = L.map(canvas, { minZoom: 5, maxZoom: 18, scrollWheelZoom: false }).setView(philippines, 5);
    L.tileLayer(canvas.dataset.tileUrl, { attribution: canvas.dataset.attribution, maxZoom: 19 }).addTo(map);
    const markers = new MarkerClusterGroup({
        showCoverageOnHover: false,
        maxClusterRadius: 48,
        iconCreateFunction: (cluster) => L.divIcon({
            className: 'discovery-cluster-shell',
            html: '<span class="discovery-cluster">' + cluster.getChildCount() + '</span>',
            iconSize: [38, 38],
            iconAnchor: [19, 19],
        }),
    });
    map.addLayer(markers);
    new ResizeObserver(() => map.invalidateSize({ pan: false })).observe(canvas);

    let activeRequest;
    const markerIcon = () => L.divIcon({
        className: 'discovery-marker-shell',
        html: '<span class="discovery-marker" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg></span>',
        iconSize: [34, 34],
        iconAnchor: [17, 17],
        popupAnchor: [0, -17],
    });
    const popup = (property) => {
        const element = document.createElement('article');
        element.className = 'discovery-popup';
        if (property.thumbnail_url) {
            const image = document.createElement('img');
            image.src = property.thumbnail_url;
            image.alt = '';
            image.loading = 'lazy';
            element.append(image);
        }
        const title = document.createElement('h3');
        title.textContent = property.name;
        element.append(title);
        const location = [property.barangay, property.city].filter(Boolean).join(', ');
        if (location) {
            const place = document.createElement('p');
            place.textContent = location;
            element.append(place);
        }
        const availability = document.createElement('p');
        availability.textContent = property.available_units + ' available ' + (property.available_units === 1 ? 'space' : 'spaces');
        element.append(availability);
        if (property.from_price_centavos > 0) {
            const price = document.createElement('p');
            price.textContent = 'From ₱' + (property.from_price_centavos / 100).toLocaleString(undefined, { minimumFractionDigits: 2 }) + ' / month';
            element.append(price);
        }
        const link = document.createElement('a');
        link.href = property.url;
        link.textContent = 'View details';
        element.append(link);
        return element;
    };
    const resetBounds = () => map.setView(philippines, 5);
    const loadMap = async (location = '') => {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;
        markers.clearLayers();
        status.textContent = 'Loading available properties...';
        count.textContent = '';
        const url = new URL(container.dataset.discoveryUrl, window.location.origin);
        if (location) url.searchParams.set('location', location);
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: request.signal });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Unable to load map properties.');
            if (activeRequest !== request) return;
            const layers = payload.properties.map((property) => {
                const marker = L.marker([property.latitude, property.longitude], { icon: markerIcon(), title: property.name });
                marker.bindPopup(popup(property), { maxWidth: 260 });
                return marker;
            });
            if (!layers.length) {
                resetBounds();
                status.textContent = location ? 'No available properties match this location.' : 'No mapped available properties yet.';
                return;
            }
            markers.addLayers(layers);
            count.textContent = layers.length + ' mapped ' + (layers.length === 1 ? 'property' : 'properties');
            status.textContent = '';
            if (layers.length === 1) map.setView(layers[0].getLatLng(), 14);
            else map.fitBounds(L.featureGroup(layers).getBounds(), { padding: [28, 28], maxZoom: 15 });
        } catch (error) {
            if (error.name !== 'AbortError' && activeRequest === request) {
                resetBounds();
                status.textContent = error.message || 'Unable to load map properties. Please try again.';
            }
        }
    };
    document.addEventListener('inventory:location', (event) => loadMap(event.detail.location));
    loadMap(container.dataset.location || '');
});

document.querySelectorAll('[data-map-explorer]').forEach((container) => {
    const canvas = container.querySelector('[data-map-explorer-canvas]');
    const form = container.querySelector('[data-map-explorer-search]');
    const input = form?.querySelector('[name="location"]');
    const clear = form?.querySelector('[data-map-explorer-clear]');
    const status = container.querySelector('[data-map-explorer-status]');
    const count = container.querySelector('[data-map-explorer-count]');
    const listingPanel = container.querySelector('[data-map-explorer-listings]');
    if (!canvas || !form || !input || !clear || !status || !count || !listingPanel) return;

    const philippines = [12.8797, 121.774];
    const map = L.map(canvas, { minZoom: 5, maxZoom: 18 }).setView(philippines, 5);
    L.tileLayer(canvas.dataset.tileUrl, { attribution: canvas.dataset.attribution, maxZoom: 19 }).addTo(map);
    const markers = new MarkerClusterGroup({ showCoverageOnHover: false, maxClusterRadius: 48, iconCreateFunction: (cluster) => L.divIcon({ className: 'discovery-cluster-shell', html: '<span class="discovery-cluster">' + cluster.getChildCount() + '</span>', iconSize: [38, 38], iconAnchor: [19, 19] }) });
    map.addLayer(markers);
    new ResizeObserver(() => map.invalidateSize({ pan: false })).observe(canvas);

    let activeRequest;
    const markerById = new Map();
    const cardById = new Map();
    const markerIcon = () => L.divIcon({ className: 'discovery-marker-shell', html: '<span class="discovery-marker" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01"/></svg></span>', iconSize: [34, 34], iconAnchor: [17, 17], popupAnchor: [0, -17] });
    const locationLabel = (property) => [property.barangay, property.city].filter(Boolean).join(', ');
    const priceLabel = (property) => property.from_price_centavos > 0 ? 'From PHP ' + (property.from_price_centavos / 100).toLocaleString(undefined, { minimumFractionDigits: 2 }) + ' / month' : '';
    const selectProperty = (id, focusMap = false) => {
        cardById.forEach((card, cardId) => card.classList.toggle('is-selected', cardId === id));
        const marker = markerById.get(id);
        if (marker && focusMap) { map.setView(marker.getLatLng(), Math.max(map.getZoom(), 14)); marker.openPopup(); }
        if (!focusMap) cardById.get(id)?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    };
    const popup = (property) => {
        const element = document.createElement('article'); element.className = 'discovery-popup';
        if (property.thumbnail_url) { const image = document.createElement('img'); image.src = property.thumbnail_url; image.alt = ''; image.loading = 'lazy'; element.append(image); }
        const title = document.createElement('h3'); title.textContent = property.name; element.append(title);
        const place = document.createElement('p'); place.textContent = locationLabel(property); element.append(place);
        const availability = document.createElement('p'); availability.textContent = property.available_units + ' available ' + (property.available_units === 1 ? 'space' : 'spaces'); element.append(availability);
        if (priceLabel(property)) { const price = document.createElement('p'); price.textContent = priceLabel(property); element.append(price); }
        const link = document.createElement('a'); link.href = property.url; link.textContent = 'View details'; element.append(link);
        return element;
    };
    const createCard = (property) => {
        const card = document.createElement('article'); card.className = 'map-explorer-card';
        if (property.latitude !== null && property.longitude !== null) { card.tabIndex = 0; card.setAttribute('role', 'button'); card.setAttribute('aria-label', 'Show ' + property.name + ' on the map'); }
        if (property.thumbnail_url) { const image = document.createElement('img'); image.src = property.thumbnail_url; image.alt = property.name; image.loading = 'lazy'; card.append(image); }
        else { const image = document.createElement('div'); image.className = 'map-explorer-card-image'; image.textContent = 'Home'; card.append(image); }
        const content = document.createElement('div'); content.className = 'map-explorer-card-content';
        const title = document.createElement('h3'); title.textContent = property.name; content.append(title);
        const place = document.createElement('p'); place.textContent = locationLabel(property) || 'Location available on map'; content.append(place);
        const availability = document.createElement('p'); availability.textContent = property.available_units + ' available ' + (property.available_units === 1 ? 'space' : 'spaces'); content.append(availability);
        if (property.latitude === null || property.longitude === null) { const pending = document.createElement('p'); pending.textContent = 'Map location pending'; content.append(pending); }
        if (priceLabel(property)) { const price = document.createElement('p'); price.textContent = priceLabel(property); content.append(price); }
        const link = document.createElement('a'); link.href = property.url; link.textContent = 'View details'; link.addEventListener('click', (event) => event.stopPropagation()); content.append(link);
        card.append(content);
        if (property.latitude !== null && property.longitude !== null) {
            card.addEventListener('click', () => selectProperty(property.id, true));
            card.addEventListener('keydown', (event) => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectProperty(property.id, true); } });
        }
        return card;
    };
    const resetBounds = () => map.setView(philippines, 5);
    const render = (properties, location) => {
        markers.clearLayers(); markerById.clear(); cardById.clear(); listingPanel.replaceChildren();
        if (!properties.length) {
            resetBounds(); count.textContent = '0 matching properties'; status.textContent = location ? 'No available properties match this location.' : 'No mapped available properties yet.';
            const empty = document.createElement('p'); empty.className = 'map-explorer-empty'; empty.textContent = location ? 'No available apartments or rooms were found in this location. Clear the search to explore all properties.' : 'No mapped available properties are available yet.'; listingPanel.append(empty); return;
        }
        const layers = properties.filter((property) => property.latitude !== null && property.longitude !== null).map((property) => {
            const marker = L.marker([property.latitude, property.longitude], { icon: markerIcon(), title: property.name });
            marker.bindPopup(popup(property), { maxWidth: 260 }); marker.on('click', () => selectProperty(property.id)); markerById.set(property.id, marker);
            const card = createCard(property); cardById.set(property.id, card); listingPanel.append(card); return marker;
        });
        markers.addLayers(layers); count.textContent = properties.length + ' matching ' + (properties.length === 1 ? 'property' : 'properties'); status.textContent = '';
        if (!layers.length) { resetBounds(); status.textContent = 'These available properties do not have registered map coordinates yet.'; return; }
        if (layers.length === 1) map.setView(layers[0].getLatLng(), 14); else map.fitBounds(L.featureGroup(layers).getBounds(), { padding: [28, 28], maxZoom: 15 });
    };
    const load = async (location = '') => {
        activeRequest?.abort(); const request = new AbortController(); activeRequest = request;
        status.textContent = 'Loading available properties...'; count.textContent = 'Loading...';
        const url = new URL(container.dataset.discoveryUrl, window.location.origin); url.searchParams.set('include_unmapped', '1'); if (location) url.searchParams.set('location', location);
        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: request.signal }); const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Unable to load properties.'); if (activeRequest !== request) return; render([...payload.properties, ...(payload.unmapped_properties || [])], location);
        } catch (error) {
            if (error.name !== 'AbortError' && activeRequest === request) { resetBounds(); count.textContent = ''; status.textContent = error.message || 'Unable to load properties. Please try again.'; }
        }
    };
    form.addEventListener('submit', (event) => { event.preventDefault(); const location = input.value.trim(); clear.hidden = location === ''; load(location); });
    input.addEventListener('input', () => { clear.hidden = input.value.trim() === ''; });
    clear.addEventListener('click', () => { input.value = ''; clear.hidden = true; load(); });
    load();
});

document.querySelectorAll('[data-inventory-search]').forEach((form) => {
    const input = form.querySelector('[name="location"]');
    const button = form.querySelector('[data-inventory-search-button]');
    const label = form.querySelector('[data-inventory-search-label]');
    const clear = form.querySelector('[data-inventory-clear]');
    const section = form.closest('[id="available-spaces"]');
    const results = section?.querySelector('[data-inventory-results]');
    const count = section?.querySelector('[data-inventory-count]');
    const status = section?.querySelector('[data-inventory-status]');
    const heroForm = document.querySelector('[data-hero-inventory-search]');
    const heroInput = heroForm?.querySelector('[data-hero-inventory-location]');
    const heroButton = heroForm?.querySelector('[data-hero-inventory-button]');
    if (!input || !button || !label || !clear || !results || !count || !status) return;

    let activeRequest;
    const setLoading = (loading) => {
        button.disabled = loading;
        button.classList.toggle('is-loading', loading);
        label.textContent = loading ? 'Searching...' : 'Search';
        if (heroButton) heroButton.disabled = loading;
    };
    const refreshInventoryIcons = () => createIcons({
        icons: { Building2, FileText, Map: MapIcon, Navigation },
    });
    const setClearVisibility = (term) => { clear.hidden = term === ''; };
    const searchUrl = (baseUrl = window.location.href, term = input.value.trim()) => {
        const url = new URL(baseUrl, window.location.origin);
        url.searchParams.delete('page');
        url.searchParams.delete('city');
        if (term) url.searchParams.set('location', term);
        else url.searchParams.delete('location');
        return url;
    };
    const loadInventory = async (url, pushHistory = false) => {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;
        document.dispatchEvent(new CustomEvent('inventory:location', {
            detail: { location: new URL(url, window.location.origin).searchParams.get('location') || '' },
        }));
        setLoading(true);
        status.textContent = 'Loading available spaces...';
        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: request.signal,
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Unable to load available spaces. Please try again.');
            if (activeRequest !== request) return;
            results.innerHTML = payload.html;
            count.textContent = `${payload.count} spaces currently ready to explore.`;
            setClearVisibility(input.value.trim());
            if (heroInput) heroInput.value = input.value;
            refreshInventoryIcons();
            status.textContent = '';
            if (pushHistory && `${url.pathname}${url.search}` !== `${window.location.pathname}${window.location.search}`) {
                window.history.pushState({}, '', `${url.pathname}${url.search}`);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && activeRequest === request) {
                status.textContent = error.message || 'Unable to load available spaces. Please try again.';
            }
        } finally {
            if (activeRequest === request) setLoading(false);
        }
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        loadInventory(searchUrl(), true);
    });
    heroForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        input.value = heroInput.value;
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        loadInventory(searchUrl(window.location.href, heroInput.value.trim()), true);
    });
    clear.addEventListener('click', (event) => {
        event.preventDefault();
        input.value = '';
        loadInventory(searchUrl(), true);
    });
    results.addEventListener('click', (event) => {
        const clearLink = event.target.closest('[data-inventory-clear]');
        const pageLink = event.target.closest('[data-inventory-pagination] a[href]');
        if (!clearLink && !pageLink) return;
        event.preventDefault();
        if (clearLink) {
            input.value = '';
            loadInventory(searchUrl(), true);
        } else {
            loadInventory(new URL(pageLink.href, window.location.origin), true);
        }
    });
    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        input.value = url.searchParams.get('location') ?? url.searchParams.get('city') ?? '';
        if (heroInput) heroInput.value = input.value;
        loadInventory(url);
    });
});
