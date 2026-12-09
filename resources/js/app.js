import './bootstrap';
import L from 'leaflet';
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
} from 'lucide';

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

document.querySelector('[data-mobile-menu-button]')?.addEventListener('click', () => {
    document.querySelector('#mobile-navigation')?.classList.toggle('hidden');
});

document.querySelectorAll('[data-rentspace-map]').forEach((element) => {
    const latitude = Number(element.dataset.latitude);
    const longitude = Number(element.dataset.longitude);
    if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;
    const map = L.map(element, { scrollWheelZoom: false }).setView([latitude, longitude], 15);
    L.tileLayer(element.dataset.tileUrl, {
        attribution: element.dataset.attribution,
        maxZoom: 19,
    }).addTo(map);
    const marker = L.marker([latitude, longitude], {
        draggable: element.dataset.editable === 'true',
        keyboard: true,
        icon: L.divIcon({
            className: '',
            html: '<div style="width:18px;height:18px;border-radius:50%;background:#175E49;border:3px solid #D7EF9F;box-shadow:0 2px 8px rgba(23,44,40,.25)"></div>',
            iconSize: [18, 18],
            iconAnchor: [9, 9],
        }),
        title: element.dataset.editable === 'true' ? 'Drag to adjust property location' : 'Apartment location',
    }).addTo(map);
    element._rentspaceMap = map;
    element._rentspaceMarker = marker;
    if (element.dataset.editable === 'true') {
        const form = element.closest('article')?.querySelector('[data-location-form]');
        marker.on('dragend', () => {
            const position = marker.getLatLng();
            if (!form) return;
            form.querySelector('[name=latitude]').value = position.lat.toFixed(7);
            form.querySelector('[name=longitude]').value = position.lng.toFixed(7);
            const latitudeDisplay = form.querySelector('[data-latitude-display]');
            const longitudeDisplay = form.querySelector('[data-longitude-display]');
            if (latitudeDisplay) latitudeDisplay.textContent = position.lat.toFixed(7);
            if (longitudeDisplay) longitudeDisplay.textContent = position.lng.toFixed(7);
            const status = form.querySelector('[data-geocode-status]');
            if (status) status.textContent = 'Marker adjusted. Save location to persist.';
        });
    }
});

document.querySelectorAll('[data-geocode-button]').forEach((button) => {
    button.addEventListener('click', async () => {
        const form = button.closest('form');
        if (!form) return;
        const queryInput = form.querySelector('[name=query]');
        const address = form.querySelector('[name=address]')?.value?.trim();
        const city = form.querySelector('[name=city]')?.value?.trim();
        const query = queryInput?.value?.trim() || (address && city ? `${address}, ${city}` : '');
        const status = form.querySelector('[data-geocode-status]');
        if (query.length < 5) {
            if (status) status.textContent = 'Enter at least five characters for the address.';
            return;
        }
        button.disabled = true;
        if (status) status.textContent = 'Searching OpenStreetMap...';
        try {
            const response = await fetch('/landlord/mapping/geocode', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ query }),
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Geocoding unavailable.');
            const results = payload.results || [];
            const select = form.querySelector('[data-geocode-results]');
            if (!select) return;
            select.innerHTML = '<option value="">Choose a location</option>';
            results.forEach((result, index) => {
                const option = document.createElement('option');
                option.value = `${result.latitude},${result.longitude}`;
                option.textContent = result.label;
                select.appendChild(option);
            });
            select.classList.remove('hidden');
            if (status) status.textContent = results.length ? 'Choose the correct address result.' : 'No matching address found.';
            select.onchange = () => {
                if (!select.value) return;
                const [latitude, longitude] = select.value.split(',').map(Number);
                const lat = form.querySelector('[name=latitude]');
                const lng = form.querySelector('[name=longitude]');
                if (lat) lat.value = latitude;
                if (lng) lng.value = longitude;
                const latitudeDisplay = form.querySelector('[data-latitude-display]');
                const longitudeDisplay = form.querySelector('[data-longitude-display]');
                if (latitudeDisplay) latitudeDisplay.textContent = latitude.toFixed(7);
                if (longitudeDisplay) longitudeDisplay.textContent = longitude.toFixed(7);
                const mapElement = form.closest('article')?.querySelector('[data-rentspace-map]');
                if (mapElement?._rentspaceMap && mapElement._rentspaceMarker) {
                    mapElement._rentspaceMap.setView([latitude, longitude], 15);
                    mapElement._rentspaceMarker.setLatLng([latitude, longitude]);
                }
                if (status) status.textContent = 'Location selected.';
            };
        } catch (error) {
            if (status) status.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
});
