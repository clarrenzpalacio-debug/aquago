@extends('layouts.customer')

@section('title', 'AquaGo — Live Delivery Tracking')

@section('styles')
<style>
    #deliveryMap {
        height: 520px;
        width: 100%;
        border-radius: 16px;
        z-index: 1;
    }
    .custom-marker {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .truck-marker {
        width: 44px;
        height: 44px;
        background: #2851e4;
        border: 3px solid #ffffff;
        font-size: 20px;
        position: relative;
    }
    .truck-marker::after {
        content: '';
        position: absolute;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        border: 2px solid #2851e4;
        opacity: 0.8;
        animation: radar-pulse 1.8s ease-out infinite;
    }
    @keyframes radar-pulse {
        0% { transform: scale(0.6); opacity: 0.9; }
        100% { transform: scale(1.6); opacity: 0; }
    }
    .station-marker {
        width: 38px;
        height: 38px;
        background: #0a2957;
        border: 2px solid #ffffff;
        font-size: 18px;
    }
    .stop-marker-done {
        width: 32px;
        height: 32px;
        background: #198754;
        border: 2px solid #ffffff;
        font-size: 14px;
    }
    .customer-marker {
        width: 42px;
        height: 42px;
        background: #dc3545;
        border: 3px solid #ffffff;
        font-size: 20px;
    }
    .step-timeline {
        position: relative;
        padding-left: 28px;
    }
    .step-timeline::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 14px;
        bottom: 14px;
        width: 2px;
        background: #e2e8f0;
    }
    .step-item {
        position: relative;
        margin-bottom: 22px;
    }
    .step-item:last-child {
        margin-bottom: 0;
    }
    .step-dot {
        position: absolute;
        left: -28px;
        top: 2px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        background: #fff;
        border: 2px solid #cbd5e1;
        z-index: 2;
    }
    .step-dot.completed {
        background: #198754;
        border-color: #198754;
        color: #fff;
    }
    .step-dot.active {
        background: #2851e4;
        border-color: #2851e4;
        color: #fff;
        box-shadow: 0 0 0 4px rgba(40, 81, 228, 0.2);
    }
    .step-dot.destination {
        background: #fff;
        border-color: #dc3545;
        color: #dc3545;
    }
</style>
@endsection

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2 small">
            <li class="breadcrumb-item"><a href="{{ route('customer.orders') }}" class="text-decoration-none text-muted">My Orders</a></li>
            <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Delivery Tracking</li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="fw-bold text-dark mb-1">Live Delivery Route Tracker</h2>
            <p class="text-muted small mb-0">Order #AG-8492 • BlueSpring Refill Station • Surigao City</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm rounded-3" onclick="recenterTruck()">
                <i class="bi bi-crosshair me-1"></i> Recenter Truck
            </button>
            <a href="{{ route('customer.orders') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Orders
            </a>
        </div>
    </div>
</div>

<!-- Highlight Stops Banner -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, #1c3ec7 0%, #2851e4 50%, #466efc 100%);">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 12px;">
                    <i class="bi bi-broadcast me-1"></i> LIVE GPS
                </span>
                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold" style="font-size: 12px;">
                    🚚 On Route
                </span>
            </div>
            <h3 class="fw-bold mb-1" id="stopsBannerTitle">The delivery truck is 2 stops away from you!</h3>
            <p class="text-white-50 mb-0 small" id="stopsBannerDesc">
                Currently unloading water containers at <strong class="text-white">Stop 2 (Sampaguita St.)</strong>. Your delivery is next in line!
            </p>
        </div>
        <div class="col-lg-5">
            <div class="row g-2 text-center">
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(5px);">
                        <div class="text-white-50 small mb-1">Estimated Arrival</div>
                        <div class="fs-4 fw-bold text-white" id="etaTime">~12 - 18 mins</div>
                        <div class="text-white-50" style="font-size: 11px;">Around 11:15 AM</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(5px);">
                        <div class="text-white-50 small mb-1">Stops Remaining</div>
                        <div class="fs-4 fw-bold text-warning" id="stopsRemainingCount">2 Stops</div>
                        <div class="text-white-50" id="stopsProgressSubtext" style="font-size: 11px;">1 completed out of 3</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Map Column -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 px-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary text-white rounded-circle p-2">
                        <i class="bi bi-map"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0">Delivery Route in Canlanipa, Surigao City</h6>
                        <small class="text-muted">Interactive GPS simulation & stop markers</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="badge bg-light text-dark border px-2 py-1">
                        <i class="bi bi-speedometer2 text-primary me-1"></i> Multicab Speed: 24 km/h
                    </span>
                    <button class="btn btn-sm btn-light border text-primary" onclick="simulateDeliveryProgress()" id="btnSimulate">
                        <i class="bi bi-play-circle me-1"></i> Next Stop
                    </button>
                </div>
            </div>

            <!-- Leaflet Map Container -->
            <div id="deliveryMap"></div>

            <!-- Map Legend -->
            <div class="d-flex flex-wrap gap-4 mt-3 px-2 py-2 bg-light rounded-3 small text-muted">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-dark text-white p-1">🏪</span>
                    <span>Refill Station (Start)</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-success text-white p-1">✓</span>
                    <span>Completed Stop</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-primary text-white p-1">🚚</span>
                    <span class="fw-semibold text-primary">Current Truck Position</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-circle bg-danger text-white p-1">📍</span>
                    <span class="fw-semibold text-dark">Your Address (Destination)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side Details: Stops Timeline & Driver Details -->
    <div class="col-lg-4">
        <!-- Delivery Route Sequence -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Route Sequence & Stops</h6>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill" style="font-size: 11px;">
                    Route #CR-04
                </span>
            </div>

            <div class="step-timeline mt-2">
                <!-- Station Point -->
                <div class="step-item">
                    <div class="step-dot completed">
                        <i class="bi bi-check"></i>
                    </div>
                    <div class="small fw-semibold text-dark">BlueSpring Refill Station</div>
                    <div class="text-muted" style="font-size: 11px;">Departed: 10:45 AM • 12 Containers loaded</div>
                </div>

                <!-- Stop 1 -->
                <div class="step-item">
                    <div class="step-dot completed">
                        <i class="bi bi-check"></i>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div class="small fw-semibold text-dark">Stop 1: Block 1, Purok Rosal</div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0 rounded-pill" style="font-size: 10px;">Done</span>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">Delivered 2 Round Gallons • 11:02 AM</div>
                </div>

                <!-- Stop 2 (Current) -->
                <div class="step-item" id="timelineStop2">
                    <div class="step-dot active" id="dotStop2">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div class="small fw-bold text-primary" id="titleStop2">Stop 2: Block 5, Sampaguita St.</div>
                        <span class="badge bg-primary text-white rounded-pill px-2 py-0" id="badgeStop2" style="font-size: 10px;">Current</span>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">Delivering 3 Slim Gallons • Unloading now</div>
                    <div class="alert alert-primary bg-primary-subtle border-0 py-1 px-2 mt-2 mb-0 rounded-2" id="alertStop2" style="font-size: 11px;">
                        <i class="bi bi-hourglass-split text-primary me-1"></i> Multicab parked here (~3 mins left)
                    </div>
                </div>

                <!-- Stop 3 (Customer) -->
                <div class="step-item" id="timelineCustomer">
                    <div class="step-dot destination" id="dotCustomer">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div class="d-flex justify-content-between">
                        <div class="small fw-bold text-dark" id="titleCustomer">Your Home (Block 3, Lot 12)</div>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0 rounded-pill" id="badgeCustomer" style="font-size: 10px;">Next</span>
                    </div>
                    <div class="text-muted" style="font-size: 11px;">Canlanipa Homes • 2x Slim Gallon (Purified)</div>
                    <div class="text-danger fw-semibold mt-1" id="subtextCustomer" style="font-size: 11px;">
                        <i class="bi bi-bell-fill me-1"></i> Driver will arrive right after Stop 2!
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver Card -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <h6 class="fw-bold mb-3 text-dark">Assigned Driver</h6>
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3 shadow-sm" style="width: 50px; height: 50px; background: linear-gradient(135deg, #198754, #20c997); font-size: 20px;">
                    👨‍✈️
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Kuya Jun Ramirez</h6>
                    <div class="text-muted small">Official Station Rider • ★ 4.9 (340 deliveries)</div>
                </div>
            </div>
            
            <div class="p-3 bg-light rounded-3 mb-3 small">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Vehicle:</span>
                    <span class="fw-semibold text-dark">Suzuki Multicab #04</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Plate Number:</span>
                    <span class="fw-semibold text-primary">KDA 4821</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Contact:</span>
                    <span class="fw-semibold text-dark">+63 917 888 2341</span>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('customer.messages') }}" class="btn btn-primary btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-chat-dots-fill me-1"></i> Message Driver
                </a>
                <a href="tel:+639178882341" class="btn btn-outline-secondary btn-sm rounded-3">
                    <i class="bi bi-telephone-fill me-1"></i> Call Rider
                </a>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark">Order Items</h6>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1" style="font-size: 11px;">
                    COD
                </span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">2x Slim Gallon (19L - Purified)</span>
                <span class="fw-semibold text-dark">₱70.00</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Delivery Fee (Canlanipa)</span>
                <span class="fw-semibold text-dark">₱15.00</span>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between fw-bold">
                <span class="text-dark">Total to Pay</span>
                <span class="text-primary fs-6">₱85.00</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Initial Coordinates
    const points = {
        station: [9.7895, 125.4910],
        stop1:   [9.7870, 125.4935],
        truck:   [9.7850, 125.4960],
        customer:[9.7820, 125.4985]
    };

    let map = L.map('deliveryMap').setView([9.7855, 125.4950], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    function createDivIcon(content, className) {
        return L.divIcon({
            html: `<div class="custom-marker ${className}">${content}</div>`,
            className: '',
            iconSize: [44, 44],
            iconAnchor: [22, 22],
            popupAnchor: [0, -22]
        });
    }

    const stationMarker = L.marker(points.station, {
        icon: createDivIcon('🏪', 'station-marker')
    }).addTo(map).bindPopup("<b>BlueSpring Refill Station</b><br>Origin point • Departed 10:45 AM");

    let stop1Marker = L.marker(points.stop1, {
        icon: createDivIcon('✓', 'stop-marker-done')
    }).addTo(map).bindPopup("<b>Stop 1: Block 1, Purok Rosal</b><br>Delivered 2 containers (11:02 AM)");

    let stop2Marker = L.marker([9.7850, 125.4960], {
        icon: createDivIcon('2', 'stop-marker-done')
    }).addTo(map).bindPopup("<b>Stop 2: Block 5, Sampaguita St.</b><br>Currently unloading 3 slim gallons");

    let truckMarker = L.marker(points.truck, {
        icon: createDivIcon('🚚', 'truck-marker')
    }).addTo(map).bindPopup("<b>Delivery Truck (Multicab #04)</b><br>Currently at Stop 2 • <b>2 stops away</b>");

    const customerMarker = L.marker(points.customer, {
        icon: createDivIcon('📍', 'customer-marker')
    }).addTo(map).bindPopup("<b>Your Address</b><br>Block 3, Lot 12, Canlanipa Homes<br><b>Destination Stop</b>");

    let completedLine = L.polyline([points.station, points.stop1, points.truck], {
        color: '#198754',
        weight: 5,
        opacity: 0.8
    }).addTo(map);

    let remainingLine = L.polyline([points.truck, points.customer], {
        color: '#2851e4',
        weight: 5,
        dashArray: '10, 8',
        opacity: 0.9
    }).addTo(map);

    truckMarker.openPopup();

    function recenterTruck() {
        map.flyTo(points.truck, 16, { animate: true, duration: 1.2 });
        truckMarker.openPopup();
    }

    let simulationStep = 0;
    function simulateDeliveryProgress() {
        const titleEl = document.getElementById('stopsBannerTitle');
        const descEl = document.getElementById('stopsBannerDesc');
        const countEl = document.getElementById('stopsRemainingCount');
        const progressSubtext = document.getElementById('stopsProgressSubtext');
        const etaEl = document.getElementById('etaTime');
        const btn = document.getElementById('btnSimulate');

        // Timeline elements
        const dotStop2 = document.getElementById('dotStop2');
        const badgeStop2 = document.getElementById('badgeStop2');
        const alertStop2 = document.getElementById('alertStop2');
        const dotCustomer = document.getElementById('dotCustomer');
        const badgeCustomer = document.getElementById('badgeCustomer');
        const subtextCustomer = document.getElementById('subtextCustomer');

        if (simulationStep === 0) {
            // Stop 2 completed -> en route directly to customer
            points.truck = [9.7832, 125.4975];
            truckMarker.setLatLng(points.truck);
            truckMarker.bindPopup("<b>Delivery Truck En Route</b><br>Stop 2 completed • <b>Directly heading to you!</b>").openPopup();

            completedLine.setLatLngs([points.station, points.stop1, [9.7850, 125.4960], points.truck]);
            remainingLine.setLatLngs([points.truck, points.customer]);

            // Update banner
            titleEl.innerHTML = "🚚 Truck departed Stop 2 & heading to your house!";
            descEl.innerHTML = "Multicab has finished deliveries at Sampaguita St. and is on your street now.";
            countEl.innerText = "1 Stop (Yours!)";
            countEl.className = "fs-4 fw-bold text-success";
            progressSubtext.innerText = "2 completed out of 3";
            etaEl.innerText = "~4 - 6 mins";

            // Update timeline
            dotStop2.className = "step-dot completed";
            dotStop2.innerHTML = '<i class="bi bi-check"></i>';
            badgeStop2.className = "badge bg-success-subtle text-success border border-success-subtle px-2 py-0 rounded-pill";
            badgeStop2.innerText = "Done";
            if (alertStop2) alertStop2.style.display = "none";

            dotCustomer.className = "step-dot active";
            dotCustomer.innerHTML = '<i class="bi bi-truck"></i>';
            badgeCustomer.className = "badge bg-primary text-white rounded-pill px-2 py-0";
            badgeCustomer.innerText = "Arriving";

            btn.innerHTML = "<i class='bi bi-house-check me-1'></i> Arrived at House";
            simulationStep = 1;
            map.flyTo(points.truck, 16);
        } else if (simulationStep === 1) {
            // Truck arrived at customer
            points.truck = points.customer;
            truckMarker.setLatLng(points.customer);
            truckMarker.bindPopup("<b>Truck Arrived!</b><br>Kuya Jun is outside your gate! 💧").openPopup();

            completedLine.setLatLngs([points.station, points.stop1, [9.7850, 125.4960], points.customer]);
            if (map.hasLayer(remainingLine)) {
                map.removeLayer(remainingLine);
            }

            titleEl.innerHTML = "🎉 The delivery truck has arrived at your house!";
            descEl.innerHTML = "Kuya Jun is unloading your 2x Slim Gallons. Please prepare <strong>₱85.00</strong> (COD).";
            countEl.innerText = "0 Stops (Here!)";
            countEl.className = "fs-4 fw-bold text-success";
            progressSubtext.innerText = "All 3 stops completed!";
            etaEl.innerText = "Arrived Now";

            dotCustomer.className = "step-dot completed";
            dotCustomer.innerHTML = '<i class="bi bi-check"></i>';
            badgeCustomer.className = "badge bg-success text-white rounded-pill px-2 py-0";
            badgeCustomer.innerText = "Delivered";
            subtextCustomer.className = "text-success fw-semibold mt-1";
            subtextCustomer.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Multicab is at your doorstep!';

            btn.innerHTML = "<i class='bi bi-arrow-counterclockwise me-1'></i> Reset Simulation";
            simulationStep = 2;
            map.flyTo(points.customer, 17);
        } else {
            // Reset to default
            points.truck = [9.7850, 125.4960];
            truckMarker.setLatLng(points.truck);
            truckMarker.bindPopup("<b>Delivery Truck (Multicab #04)</b><br>Currently at Stop 2 • <b>2 stops away</b>").openPopup();

            completedLine.setLatLngs([points.station, points.stop1, points.truck]);
            remainingLine.setLatLngs([points.truck, points.customer]);
            if (!map.hasLayer(remainingLine)) {
                remainingLine.addTo(map);
            }

            titleEl.innerHTML = "The delivery truck is 2 stops away from you!";
            descEl.innerHTML = 'Currently unloading water containers at <strong class="text-white">Stop 2 (Sampaguita St.)</strong>. Your delivery is next in line!';
            countEl.innerText = "2 Stops";
            countEl.className = "fs-4 fw-bold text-warning";
            progressSubtext.innerText = "1 completed out of 3";
            etaEl.innerText = "~12 - 18 mins";

            dotStop2.className = "step-dot active";
            dotStop2.innerHTML = '<i class="bi bi-truck"></i>';
            badgeStop2.className = "badge bg-primary text-white rounded-pill px-2 py-0";
            badgeStop2.innerText = "Current";
            if (alertStop2) alertStop2.style.display = "block";

            dotCustomer.className = "step-dot destination";
            dotCustomer.innerHTML = '<i class="bi bi-geo-alt-fill"></i>';
            badgeCustomer.className = "badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0 rounded-pill";
            badgeCustomer.innerText = "Next";
            subtextCustomer.className = "text-danger fw-semibold mt-1";
            subtextCustomer.innerHTML = '<i class="bi bi-bell-fill me-1"></i> Driver will arrive right after Stop 2!';

            btn.innerHTML = "<i class='bi bi-play-circle me-1'></i> Next Stop";
            simulationStep = 0;
            map.flyTo([9.7855, 125.4950], 15);
        }
    }
</script>
@endsection
