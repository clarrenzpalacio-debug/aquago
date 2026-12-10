<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaGo — Water Station Portal</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --aquago-bg: #f6f9fd;
            --aquago-primary: #2851e4;
            --aquago-primary-light: #ebf7ff;
            --aquago-dark: #0a2957;
            --aquago-text-muted: #6b85a3;
            --aquago-text-dark: #1f3352;
            --aquago-border: #e0e5ed;
            --aquago-success: #21c01c;
            --aquago-success-bg: #eaf7ee;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--aquago-bg);
            color: var(--aquago-text-dark);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 236px;
            background-color: #ffffff;
            border-right: 1px solid var(--aquago-border);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 16px 22px 16px;
        }

        .brand-logo {
            font-size: 20px;
            font-weight: 600;
            color: var(--aquago-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .brand-subtitle {
            font-size: 10px;
            color: var(--aquago-text-muted);
            font-weight: 400;
            margin-top: 2px;
        }

        .nav-item-custom {
            height: 44px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            font-size: 13px;
            font-weight: 400;
            color: var(--aquago-text-dark);
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 6px;
        }

        .nav-item-custom:hover, .nav-item-custom.active {
            background-color: var(--aquago-primary-light);
            color: var(--aquago-primary);
            font-weight: 600;
        }

        .profile-box {
            background-color: var(--aquago-primary-light);
            border-radius: 10px;
            padding: 12px 16px;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--aquago-dark);
        }

        .profile-role {
            font-size: 11px;
            color: var(--aquago-text-muted);
        }

        .account-btn {
            background-color: #ffffff;
            border-radius: 8px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--aquago-primary);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 6px;
        }

        /* Main Workspace */
        .main-workspace {
            margin-left: 236px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        .topbar {
            height: 78px;
            background-color: #ffffff;
            border-bottom: 1px solid var(--aquago-border);
            padding: 0 32px 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .search-box, .location-box {
            background-color: #ffffff;
            border: 1px solid #20252d;
            border-radius: 10px;
            height: 41px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            gap: 10px;
            font-size: 13px;
            color: #20252d;
        }

        .search-box {
            width: 559px;
        }

        .location-box {
            width: 223px;
            justify-content: space-between;
            cursor: pointer;
        }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(135deg, #e7f5ff 0%, #d0ebff 100%);
            border: 1px solid var(--aquago-border);
            border-radius: 10px;
            height: 249px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 35px;
        }

        .hero-banner img {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            object-fit: cover;
        }

        /* Benefit Cards */
        .benefit-card {
            background-color: #fbfdff;
            border: 1px solid var(--aquago-border);
            border-radius: 10px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .benefit-icon {
            width: 48px;
            height: 48px;
            background-color: var(--aquago-primary-light);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--aquago-primary);
            font-size: 20px;
        }

        /* Station Card */
        .station-card {
            background-color: #ffffff;
            border: 1px solid var(--aquago-border);
            border-radius: 10px;
            padding: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .station-card:hover {
            box-shadow: 0 4px 12px rgba(40, 81, 228, 0.08);
        }

        .station-img {
            height: 122px;
            border-radius: 8px;
            object-fit: cover;
            width: 100%;
            background-color: #e0e5ed;
        }

        /* Recent Order Card */
        .recent-order-card {
            background-color: #ffffff;
            border: 1px solid var(--aquago-border);
            border-radius: 10px;
            padding: 16px;
        }

        /* Buttons */
        .btn-aquago-primary {
            background-color: var(--aquago-primary);
            color: #ffffff;
            font-weight: 600;
            font-size: 13px;
            border-radius: 10px;
            border: none;
            height: 38px;
            transition: background-color 0.2s;
        }

        .btn-aquago-primary:hover {
            background-color: #1f3ed0;
            color: #ffffff;
        }

        .badge-open {
            background-color: var(--aquago-success-bg);
            color: var(--aquago-success);
            font-weight: 600;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .badge-ontheway {
            background-color: #bdf1b8;
            color: var(--aquago-success);
            font-weight: 700;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* Quantity controls */
        .qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1px solid var(--aquago-border);
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--aquago-text-dark);
            font-weight: 600;
        }
        .qty-btn:hover {
            border-color: var(--aquago-primary);
            color: var(--aquago-primary);
        }

        @media (max-width: 992px) {
            .sidebar {
                display: none;
            }
            .main-workspace {
                margin-left: 0;
            }
            .search-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar">
        <div>
            <div class="mb-4 ps-2">
                <a href="#" class="brand-logo" onclick="switchView('discover')">
                    <i class="bi bi-droplet-fill text-primary"></i> AquaGo
                </a>
                <div class="brand-subtitle">Water Station Portal</div>
            </div>
            <div class="d-flex flex-column gap-1">
                <a href="#" class="nav-item-custom active" id="nav-home" onclick="switchView('discover')">
                    Home
                </a>
                <a href="#" class="nav-item-custom" id="nav-orders" onclick="switchView('orders')">
                    My Orders
                </a>
                <a href="#" class="nav-item-custom" id="nav-saved" onclick="switchView('saved')">
                    Saved Stations
                </a>
                <a href="#" class="nav-item-custom" id="nav-messages" onclick="switchView('messages')">
                    Messages
                </a>
            </div>
        </div>
        <div class="profile-box">
            <div class="profile-name">Pikachu</div>
            <div class="profile-role">• Customer</div>
            <a href="#" class="account-btn" onclick="switchView('account')">Account</a>
        </div>
    </nav>

    <!-- Main Workspace -->
    <div class="main-workspace">
        
        <!-- Topbar -->
        <header class="topbar">
            <div class="search-box">
                <i class="bi bi-search text-dark"></i>
                <input type="text" class="border-0 bg-transparent w-100 outline-none" placeholder="Search for water stations..." style="font-size: 13px;">
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="location-box">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt text-primary"></i>
                        <span>Surigao City, Canlanipa</span>
                    </div>
                    <i class="bi bi-chevron-down text-muted" style="font-size: 12px;"></i>
                </div>
                <i class="bi bi-bell fs-5 text-dark cursor-pointer"></i>
                <div class="d-flex align-items-center gap-2 cursor-pointer">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80" alt="Avatar" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                    <span class="fw-medium text-dark" style="font-size: 13px;">Pikachu.</span>
                    <i class="bi bi-chevron-down text-muted" style="font-size: 11px;"></i>
                </div>
            </div>
        </header>

        <!-- VIEW 1: Discover Stations (Home) -->
        <div id="view-discover" class="p-4 p-xl-4 flex-grow-1">
            <!-- Hero Banner -->
            <div class="hero-banner mb-4">
                <div style="max-width: 485px; z-index: 2;">
                    <h1 class="fw-bold text-dark mb-3" style="font-size: 32px; line-height: 1.2;">Fresh Water Delivered to Your Door</h1>
                    <p class="text-secondary mb-0" style="font-size: 14px;">Find trusted water stations near you and enjoy convenient, reliable delivery.</p>
                </div>
                <!-- Banner illustration / placeholder image -->
                <img src="https://images.unsplash.com/photo-1548839140-29a749e1cf4d?w=800&auto=format&fit=crop&q=80" alt="Water Delivery" class="h-100 opacity-75">
            </div>

            <!-- Service Benefits -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon"><i class="bi bi-truck"></i></div>
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 14px;">Fast Delivery</div>
                            <div class="text-muted" style="font-size: 11px;">Get your orders on time</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon"><i class="bi bi-shield-check"></i></div>
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 14px;">Trusted Stations</div>
                            <div class="text-muted" style="font-size: 11px;">Verified and loved</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon"><i class="bi bi-credit-card"></i></div>
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 14px;">Secure Payments</div>
                            <div class="text-muted" style="font-size: 11px;">Multiple payment options</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Headers -->
            <div class="d-flex align-items-center justify-between mb-3">
                <h3 class="fw-bold text-dark m-0" style="font-size: 20px; color: var(--aquago-dark) !important;">Recommended Water Stations</h3>
                <a href="#" class="fw-bold text-primary text-decoration-none" style="font-size: 18px;">View all <i class="bi bi-arrow-right"></i></a>
            </div>

            <!-- Station Cards & Recent Order Row -->
            <div class="row g-4">
                <!-- Station 1: BlueWave -->
                <div class="col-md-6 col-lg-3">
                    <div class="station-card h-100 d-flex flex-column justify-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=600&auto=format&fit=crop&q=80" alt="BlueWave" class="station-img mb-3">
                            <div class="d-flex align-items-center gap-1 mb-2 text-warning" style="font-size: 12px;">
                                <i class="bi bi-star-fill"></i>
                                <span class="text-muted ms-1">4.5 stars</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="color: var(--aquago-dark); font-size: 16px;">BlueWave</h5>
                            <div class="d-flex align-items-center gap-1 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-geo-alt"></i> Surigao city
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-chat-circle"></i> Chat with us.
                            </div>
                            <button class="btn btn-aquago-primary w-100" onclick="switchView('order-bluewave')">Select Station</button>
                        </div>
                    </div>
                </div>

                <!-- Station 2: AquaGo Station -->
                <div class="col-md-6 col-lg-3">
                    <div class="station-card h-100 d-flex flex-column justify-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?w=600&auto=format&fit=crop&q=80" alt="AquaGo" class="station-img mb-3">
                            <div class="d-flex align-items-center gap-1 mb-2 text-warning" style="font-size: 12px;">
                                <i class="bi bi-star-fill"></i>
                                <span class="text-muted ms-1">4.5 stars</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="color: var(--aquago-dark); font-size: 16px;">AquaGo</h5>
                            <div class="d-flex align-items-center gap-1 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-geo-alt"></i> Surigao city
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-chat-circle"></i> Chat with us.
                            </div>
                            <button class="btn btn-aquago-primary w-100" onclick="switchView('order-bluewave')">Select Station</button>
                        </div>
                    </div>
                </div>

                <!-- Station 3: PureDrop -->
                <div class="col-md-6 col-lg-3">
                    <div class="station-card h-100 d-flex flex-column justify-between">
                        <div>
                            <img src="https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=600&auto=format&fit=crop&q=80" alt="PureDrop" class="station-img mb-3">
                            <div class="d-flex align-items-center gap-1 mb-2 text-warning" style="font-size: 12px;">
                                <i class="bi bi-star-fill"></i>
                                <span class="text-muted ms-1">4.5 stars</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-2" style="color: var(--aquago-dark); font-size: 16px;">PureDrop</h5>
                            <div class="d-flex align-items-center gap-1 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-geo-alt"></i> Surigao city
                            </div>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 11px;">
                                <i class="bi bi-chat-circle"></i> Chat with us.
                            </div>
                            <button class="btn btn-aquago-primary w-100" onclick="switchView('order-bluewave')">Select Station</button>
                        </div>
                    </div>
                </div>

                <!-- Recent Order Card -->
                <div class="col-md-6 col-lg-3">
                    <div class="recent-order-card h-100 d-flex flex-column justify-between">
                        <div>
                            <h5 class="fw-bold mb-3" style="color: var(--aquago-dark); font-size: 16px;">Recent Order</h5>
                            <div class="d-flex align-items-center justify-between mb-2">
                                <span class="fw-bold text-dark" style="font-size: 13px;">#AG123456</span>
                                <span class="badge-ontheway">On the way</span>
                            </div>
                            <div class="fw-bold text-dark mb-1" style="font-size: 11px;">2 x 10L Water</div>
                            <div class="text-muted mb-3" style="font-size: 11px;">BlueWave Water Refilling</div>
                            <hr class="text-muted opacity-25 my-2">
                            <div class="fw-bold text-dark mb-3" style="font-size: 11px;">P90</div>
                        </div>
                        <button class="btn btn-aquago-primary w-100" style="font-size: 11px; height: 32px;" onclick="switchView('orders')">Track Order</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIEW 2: BlueWave Order Workspace -->
        <div id="view-order-bluewave" class="p-4 p-xl-4 flex-grow-1" style="display: none;">
            <!-- Page Heading -->
            <div class="mb-4">
                <a href="#" onclick="switchView('discover')" class="text-decoration-none text-muted d-flex align-items-center gap-1 mb-2" style="font-size: 12px;">
                    <i class="bi bi-chevron-left"></i> Back to water stations
                </a>
                <div class="d-flex align-items-center justify-between flex-wrap gap-3">
                    <div>
                        <h2 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 24px;">Order from BlueWave</h2>
                        <p class="text-muted m-0" style="font-size: 13px;">Choose your water and we'll deliver it to your door.</p>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="font-size: 12px;">
                        <span class="fw-semibold text-primary">1 Build your order</span>
                        <span class="text-muted">→</span>
                        <span class="text-muted">2 Confirmation</span>
                    </div>
                </div>
            </div>

            <!-- Selected Station Info Banner -->
            <div class="bg-white border rounded-3 p-3 mb-4 d-flex align-items-center justify-between flex-wrap gap-3" style="border-color: var(--aquago-border) !important;">
                <div class="d-flex align-items-center gap-3">
                    <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=400&auto=format&fit=crop&q=80" alt="Station" class="rounded-2" width="120" height="80" style="object-fit: cover;">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h4 class="fw-bold m-0" style="color: var(--aquago-dark); font-size: 18px;">BlueWave</h4>
                            <span class="badge-open">Open now</span>
                        </div>
                        <div class="text-muted mb-1" style="font-size: 13px;">BlueWave Water Refilling</div>
                        <div class="d-flex align-items-center gap-1 text-dark mb-1" style="font-size: 12px;">
                            <i class="bi bi-geo-alt text-secondary"></i> Surigao City, Canlanipa
                        </div>
                        <div class="d-flex gap-3 text-muted" style="font-size: 12px;">
                            <span class="text-dark">⭐ 4.5 stars</span>
                            <span>Daily · 8:00 AM – 6:00 PM</span>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <button class="btn btn-outline-primary btn-sm mb-2 d-flex align-items-center gap-1" style="font-size: 12px;">
                        <i class="bi bi-chat-circle"></i> Chat with us.
                    </button>
                    <div class="text-dark fw-medium" style="font-size: 12px;">Delivery in 30–45 min</div>
                    <div class="text-muted" style="font-size: 11px;">Delivering to Canlanipa</div>
                </div>
            </div>

            <!-- Order Grid & Summary -->
            <div class="row g-4">
                <!-- Left Column: Water Selection & Delivery Details -->
                <div class="col-lg-8">
                    <!-- Choose Your Water Card -->
                    <div class="bg-white border rounded-3 p-4 mb-4" style="border-color: var(--aquago-border) !important;">
                        <div class="d-flex align-items-center justify-between mb-3">
                            <h5 class="fw-bold m-0" style="color: var(--aquago-dark); font-size: 18px;">Choose your water</h5>
                            <span class="text-primary fw-medium" style="font-size: 12px;" id="selected-count-badge">2 containers selected</span>
                        </div>

                        <!-- 5L Option -->
                        <div class="border rounded-2 p-2 px-3 d-flex align-items-center justify-between mb-3" style="border-color: var(--aquago-border) !important;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-2 d-flex align-items-center justify-content-center text-primary" style="width: 34px; height: 34px;">
                                    <i class="bi bi-droplet-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;">5L Water</div>
                                    <div class="text-muted" style="font-size: 11px;">Purified water · Container refill</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4">
                                <span class="fw-semibold text-dark" style="font-size: 13px;">P25</span>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="qty-btn" onclick="updateQty('5l', -1)">-</button>
                                    <span class="fw-semibold text-dark text-center" style="width: 16px; font-size: 13px;" id="qty-5l">0</span>
                                    <button class="qty-btn" onclick="updateQty('5l', 1)">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- 10L Option (Selected by default) -->
                        <div class="border rounded-2 p-2 px-3 d-flex align-items-center justify-between mb-3" style="border-color: #a9c6ff !important; background-color: var(--aquago-primary-light);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white rounded-2 d-flex align-items-center justify-content-center text-primary shadow-sm" style="width: 34px; height: 34px;">
                                    <i class="bi bi-droplet-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;">10L Water</div>
                                    <div class="text-muted" style="font-size: 11px;">Purified water · Container refill</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4">
                                <span class="fw-semibold text-dark" style="font-size: 13px;">P45</span>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="qty-btn" onclick="updateQty('10l', -1)">-</button>
                                    <span class="fw-semibold text-dark text-center" style="width: 16px; font-size: 13px;" id="qty-10l">2</span>
                                    <button class="qty-btn" onclick="updateQty('10l', 1)">+</button>
                                </div>
                            </div>
                        </div>

                        <!-- 20L Option -->
                        <div class="border rounded-2 p-2 px-3 d-flex align-items-center justify-between mb-2" style="border-color: var(--aquago-border) !important;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-2 d-flex align-items-center justify-content-center text-primary" style="width: 34px; height: 34px;">
                                    <i class="bi bi-droplet-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 13px;">20L Water</div>
                                    <div class="text-muted" style="font-size: 11px;">Purified water · Container refill</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-4">
                                <span class="fw-semibold text-dark" style="font-size: 13px;">P80</span>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="qty-btn" onclick="updateQty('20l', -1)">-</button>
                                    <span class="fw-semibold text-dark text-center" style="width: 16px; font-size: 13px;" id="qty-20l">0</span>
                                    <button class="qty-btn" onclick="updateQty('20l', 1)">+</button>
                                </div>
                            </div>
                        </div>
                        <div class="text-muted mt-2" style="font-size: 11px;">Refill prices only. Have your empty containers ready for exchange.</div>
                    </div>

                    <!-- Delivery Details Card -->
                    <div class="bg-white border rounded-3 p-4" style="border-color: var(--aquago-border) !important;">
                        <div class="d-flex align-items-center justify-between mb-3">
                            <h5 class="fw-bold m-0" style="color: var(--aquago-dark); font-size: 18px;">Delivery details</h5>
                            <div class="bg-light p-1 rounded-2 d-flex gap-1">
                                <button class="btn btn-sm btn-light bg-white text-primary fw-semibold shadow-sm" style="font-size: 12px;">Delivery</button>
                                <button class="btn btn-sm btn-light text-muted" style="font-size: 12px;">Pickup</button>
                            </div>
                        </div>

                        <!-- Saved Address -->
                        <div class="border rounded-2 p-3 mb-3" style="border-color: var(--aquago-border) !important;">
                            <div class="d-flex justify-content-between mb-1" style="font-size: 12px;">
                                <span class="fw-semibold text-dark">Home · Surigao City, Canlanipa</span>
                                <a href="#" class="text-primary text-decoration-none fw-semibold">Change</a>
                            </div>
                            <div class="text-muted mb-1" style="font-size: 12px;">Purok 2, Barangay Canlanipa, Surigao City</div>
                            <div class="text-muted" style="font-size: 11px;">Juan Dela Cruz · 0917 123 4567</div>
                        </div>

                        <!-- Schedule & Instructions -->
                        <div class="row g-3 mb-2">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 12px;">Delivery time</label>
                                <div class="bg-light border rounded-2 p-2 px-3 d-flex align-items-center gap-2" style="border-color: var(--aquago-border) !important; font-size: 12px;">
                                    <i class="bi bi-check-circle-fill text-primary"></i>
                                    <span class="text-dark">ASAP · 30–45 min</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark" style="font-size: 12px;">Delivery instructions (optional)</label>
                                <input type="text" class="form-control bg-light" value="Please call when you arrive." style="font-size: 12px; border-color: var(--aquago-border);">
                            </div>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">Your station will confirm availability and the delivery time after you order.</div>
                    </div>
                </div>

                <!-- Right Column: Order Summary Sidebar -->
                <div class="col-lg-4">
                    <div class="bg-white border rounded-3 p-4 mb-3" style="border-color: var(--aquago-border) !important;">
                        <h5 class="fw-bold mb-3" style="color: var(--aquago-dark); font-size: 18px;">Order summary</h5>
                        
                        <div class="text-muted mb-2" style="font-size: 12px;">BlueWave Water Refilling</div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 13px;" id="summary-item-name">2 x 10L Water</div>
                                <div class="text-muted" style="font-size: 11px;" id="summary-item-desc">Purified water · P45 each</div>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 13px;" id="summary-item-total">P90</div>
                        </div>

                        <hr class="text-muted opacity-25 my-3">

                        <div class="d-flex justify-content-between mb-2" style="font-size: 12px;">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-medium text-dark" id="summary-subtotal">P90</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3" style="font-size: 12px;">
                            <span class="text-muted">Delivery fee</span>
                            <span class="fw-medium text-dark">P20</span>
                        </div>

                        <hr class="text-muted opacity-25 my-3">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-semibold text-dark" style="font-size: 14px;">Total</span>
                            <span class="fw-bold fs-4" style="color: var(--aquago-dark);" id="summary-total">P110</span>
                        </div>

                        <div class="mb-3">
                            <div class="fw-semibold text-dark mb-2" style="font-size: 12px;">Payment method</div>
                            <div class="border rounded-2 p-3 d-flex align-items-center gap-3" style="border-color: #a9c6ff !important; background-color: var(--aquago-primary-light);">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 12px;">Cash on delivery</div>
                                    <div class="text-muted" style="font-size: 11px;">Pay when your water arrives</div>
                                </div>
                            </div>
                        </div>

                        <button class="btn btn-aquago-primary w-100 mb-3" onclick="alert('Order placed successfully!')">Place Order · <span id="btn-total-text">P110</span></button>
                        
                        <div class="text-muted text-center" style="font-size: 11px; line-height: 1.4;">
                            By placing an order, you agree to AquaGo's terms. Your station will confirm your order shortly.
                        </div>
                    </div>

                    <!-- Delivery Assurance Card -->
                    <div class="rounded-3 p-3 d-flex align-items-center gap-3" style="background-color: var(--aquago-primary-light);">
                        <i class="bi bi-truck text-primary fs-3"></i>
                        <div>
                            <div class="fw-semibold text-dark" style="font-size: 12px; color: var(--aquago-dark) !important;">Fresh water, right to your door</div>
                            <div class="text-muted" style="font-size: 11px;">Track your delivery in My Orders once BlueWave confirms your order.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIEW 3: My Orders -->
        <div id="view-orders" class="p-4 p-xl-4 flex-grow-1" style="display: none;">
            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 24px;">My Orders</h2>
                <p class="text-muted m-0" style="font-size: 13px;">View and track your water orders</p>
            </div>
            <!-- Filter Tabs -->
            <div class="d-flex gap-2 border-bottom pb-2 mb-4" style="border-color: var(--aquago-border) !important;">
                <button class="btn btn-sm btn-primary px-3 rounded-pill" style="font-size: 13px;">All</button>
                <button class="btn btn-sm btn-light text-muted px-3 rounded-pill" style="font-size: 13px;">Ongoing</button>
                <button class="btn btn-sm btn-light text-muted px-3 rounded-pill" style="font-size: 13px;">Delivered</button>
                <button class="btn btn-sm btn-light text-muted px-3 rounded-pill" style="font-size: 13px;">Cancelled</button>
            </div>
            <!-- Orders Table / List -->
            <div class="bg-white border rounded-3 p-3" style="border-color: var(--aquago-border) !important;">
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="font-size: 13px;">
                        <thead>
                            <tr class="text-muted" style="font-size: 11px; text-transform: uppercase;">
                                <th>Order ID</th>
                                <th>Station</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">#AGI123455</td>
                                <td>BlueWave Water Refilling</td>
                                <td>2×10L Water</td>
                                <td class="fw-semibold">P90</td>
                                <td><span class="badge-ontheway">On the way</span></td>
                                <td class="text-muted" style="font-size: 12px;">May 10, 2026 - 10:24 AM</td>
                                <td class="text-end"><button class="btn btn-outline-primary btn-sm px-3" style="font-size: 12px;">Track Order</button></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">#AGI12658</td>
                                <td>AquaGo</td>
                                <td>3×10L Water</td>
                                <td class="fw-semibold">P245</td>
                                <td><span class="badge-ontheway">On the way</span></td>
                                <td class="text-muted" style="font-size: 12px;">May 8, 2026 - 12:26 AM</td>
                                <td class="text-end"><button class="btn btn-outline-primary btn-sm px-3" style="font-size: 12px;">Track Order</button></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">#AGI123465</td>
                                <td>Crystal Clear</td>
                                <td>6×10L Water</td>
                                <td class="fw-semibold">P904</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill" style="font-size: 10px; font-weight: 700;">Delivered</span></td>
                                <td class="text-muted" style="font-size: 12px;">May 10, 2026 - 10:24 AM</td>
                                <td class="text-end"><button class="btn btn-outline-secondary btn-sm px-3" style="font-size: 12px;">View Details</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- VIEW 4: Saved Stations -->
        <div id="view-saved" class="p-4 p-xl-4 flex-grow-1" style="display: none;">
            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 24px;">Saved Stations</h2>
                <p class="text-muted m-0" style="font-size: 13px;">Quick access to your favorite water stations</p>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <div class="bg-white border rounded-3 p-3 d-flex align-items-center justify-between flex-wrap gap-3" style="border-color: var(--aquago-border) !important;">
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=300&auto=format&fit=crop&q=80" alt="Station" class="rounded-2" width="89" height="79" style="object-fit: cover;">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 16px;">BlueWave Water Refilling</h5>
                                <div class="text-warning mb-1" style="font-size: 12px;"><i class="bi bi-star-fill"></i> <span class="text-dark">4.9</span></div>
                                <div class="text-muted" style="font-size: 12px;">1.2km · P45/10L</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-heart-fill text-danger fs-5 cursor-pointer"></i>
                            <button class="btn btn-aquago-primary" style="font-size: 13px;" onclick="switchView('order-bluewave')">View Details</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIEW 5: Messages -->
        <div id="view-messages" class="p-4 p-xl-4 flex-grow-1" style="display: none;">
            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 24px;">Messages</h2>
                <p class="text-muted m-0" style="font-size: 13px;">Chat with water stations and get updates on your orders</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="bg-white border rounded-3 p-2" style="border-color: var(--aquago-border) !important;">
                        <div class="p-2 rounded-2 bg-light cursor-pointer d-flex align-items-center justify-between">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=100&auto=format&fit=crop&q=80" alt="Chat" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 12px;">BlueWave Water Refilling</div>
                                    <div class="text-success" style="font-size: 10px;">🟢 Active now</div>
                                    <div class="text-muted text-truncate" style="font-size: 11px; max-width: 150px;">Hi! Your order is on the way..</div>
                                </div>
                            </div>
                            <span class="text-muted" style="font-size: 10px;">10:24 AM</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="bg-white border rounded-3 p-3 d-flex flex-column justify-between" style="border-color: var(--aquago-border) !important; height: 500px;">
                        <div class="border-bottom pb-3 d-flex align-items-center gap-2">
                            <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=100&auto=format&fit=crop&q=80" alt="Chat" class="rounded-circle" width="36" height="36" style="object-fit: cover;">
                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 13px;">BlueWave Water Refilling</div>
                                <div class="text-success" style="font-size: 10px;">🟢 Active now</div>
                            </div>
                        </div>
                        <div class="py-3 flex-grow-1 overflow-auto d-flex flex-column gap-3">
                            <div class="bg-light p-3 rounded-3 text-dark align-self-start" style="max-width: 75%; font-size: 12px;">
                                Hi! Your order #AGI123456 is on the way. It will arrive in about 15 minutes. Thank you for choosing us!
                            </div>
                            <div class="bg-primary text-white p-3 rounded-3 align-self-end" style="max-width: 75%; font-size: 12px;">
                                Thank You!
                            </div>
                        </div>
                        <div class="border-top pt-3 d-flex gap-2">
                            <input type="text" class="form-control" placeholder="Type a message...." style="font-size: 12px;">
                            <button class="btn btn-primary"><i class="bi bi-send-fill"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIEW 6: Account -->
        <div id="view-account" class="p-4 p-xl-4 flex-grow-1" style="display: none;">
            <div class="mb-4">
                <h2 class="fw-bold mb-1" style="color: var(--aquago-dark); font-size: 24px;">Account Settings</h2>
                <p class="text-muted m-0" style="font-size: 13px;">Manage your identity, contact details, and delivery addresses.</p>
            </div>
            <div class="bg-white border rounded-3 p-4 mb-4" style="border-color: var(--aquago-border) !important; max-width: 700px;">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=200&auto=format&fit=crop&q=80" alt="Avatar" class="rounded-circle" width="72" height="72" style="object-fit: cover;">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--aquago-dark);">Pikachu</h4>
                        <div class="text-muted" style="font-size: 13px;">Pikachu@gmail.com</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary btn-sm" style="font-size: 12px;">Edit Profile</button>
                    <button class="btn btn-outline-secondary btn-sm" style="font-size: 12px;">Change Password</button>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // State for water quantities
        let quantities = {
            '5l': 0,
            '10l': 2,
            '20l': 0
        };

        const prices = {
            '5l': 25,
            '10l': 45,
            '20l': 80
        };

        function updateQty(type, change) {
            quantities[type] = Math.max(0, quantities[type] + change);
            document.getElementById(`qty-${type}`).innerText = quantities[type];
            updateOrderSummary();
        }

        function updateOrderSummary() {
            let totalContainers = quantities['5l'] + quantities['10l'] + quantities['20l'];
            let subtotal = (quantities['5l'] * prices['5l']) + (quantities['10l'] * prices['10l']) + (quantities['20l'] * prices['20l']);
            let deliveryFee = totalContainers > 0 ? 20 : 0;
            let total = subtotal + (totalContainers > 0 ? deliveryFee : 0);

            document.getElementById('selected-count-badge').innerText = `${totalContainers} containers selected`;
            
            // Format summary item
            let itemsSummaryText = [];
            if (quantities['5l'] > 0) itemsSummaryText.push(`${quantities['5l']} x 5L`);
            if (quantities['10l'] > 0) itemsSummaryText.push(`${quantities['10l']} x 10L`);
            if (quantities['20l'] > 0) itemsSummaryText.push(`${quantities['20l']} x 20L`);
            
            document.getElementById('summary-item-name').innerText = itemsSummaryText.length > 0 ? itemsSummaryText.join(', ') + ' Water' : 'No water selected';
            document.getElementById('summary-item-total').innerText = `P${subtotal}`;
            document.getElementById('summary-subtotal').innerText = `P${subtotal}`;
            document.getElementById('summary-total').innerText = `P${total}`;
            document.getElementById('btn-total-text').innerText = `P${total}`;
        }

        function switchView(viewName) {
            const views = ['discover', 'order-bluewave', 'orders', 'saved', 'messages', 'account'];
            views.forEach(v => {
                const el = document.getElementById(`view-${v}`);
                if (el) el.style.display = 'none';
            });

            const target = document.getElementById(`view-${viewName}`);
            if (target) target.style.display = 'block';

            // Update sidebar active classes
            document.querySelectorAll('.nav-item-custom').forEach(item => item.classList.remove('active'));
            if (viewName === 'discover') document.getElementById('nav-home').classList.add('active');
            if (viewName === 'orders') document.getElementById('nav-orders').classList.add('active');
            if (viewName === 'saved') document.getElementById('nav-saved').classList.add('active');
            if (viewName === 'messages') document.getElementById('nav-messages').classList.add('active');

            window.scrollTo(0, 0);
        }
    </script>
</body>
</html>
