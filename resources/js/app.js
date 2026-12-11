import "./bootstrap";
import { initLandingAnimations } from "./landing-animations";
import { gsap } from "gsap";
import L from "leaflet";
import {
    Building2,
    BadgeCheck,
    Banknote,
    Bell,
    CreditCard,
    DoorOpen,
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
    Home,
    KeyRound,
    LayoutDashboard,
    LogOut,
    Mail,
    Menu,
    Plus,
    ReceiptText,
    Search,
    Send,
    ShieldAlert,
    ShieldCheck,
    Users,
    Wrench,
    X,
    createIcons,
} from "lucide";

createIcons({
    icons: {
        Building2,
        BadgeCheck,
        Banknote,
        Bell,
        CreditCard,
        DoorOpen,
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
        Home,
        KeyRound,
        LayoutDashboard,
        LogOut,
        Mail,
        Menu,
        Plus,
        ReceiptText,
        Search,
        Send,
        ShieldAlert,
        ShieldCheck,
        Users,
        Wrench,
        X,
    },
});

initLandingAnimations();

document
    .querySelector("[data-mobile-menu-button]")
    ?.addEventListener("click", () => {
        document
            .querySelector("#mobile-navigation")
            ?.classList.toggle("hidden");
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
    L.tileLayer(canvas.dataset.tileUrl, {
        attribution: canvas.dataset.attribution,
        maxZoom: 19,
    }).addTo(map);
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
    const status = container.querySelector("[data-route-status]"),
        summary = container.querySelector("[data-route-summary]");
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
        // A clean reload disposes the Leaflet route layer and all related listeners.
        // It intentionally preserves the location-map anchor for keyboard users.
        window.location.assign(
            `${window.location.pathname}${window.location.search}#location-map`,
        );
    });
});

// Homepage cards reuse the single detail-page map to avoid initializing a map per card.
document.querySelectorAll('a[href*="#location-map"]').forEach((mapLink) => {
    if (mapLink.dataset.homeDirections) return;
    const directions = document.createElement("a");
    directions.dataset.homeDirections = "true";
    directions.href = `${mapLink.href.replace("#location-map", "")}#location-map`;
    directions.className = mapLink.className;
    directions.textContent = "Get directions";
    mapLink.insertAdjacentElement("afterend", directions);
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
