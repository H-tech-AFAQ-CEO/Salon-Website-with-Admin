<?php
require_once 'auth.php';
$auth->requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Hair by Megan Essig</title>
    <meta name="description" content="Admin dashboard for managing appointments, clients, and services">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --cream: #faf8f5;
            --ivory: #f4f0ea;
            --pearl: #ede8df;
            --stone: #d4cdc2;
            --mist: #b8b0a4;
            --taupe: #8a7f72;
            --mocha: #5c4e42;
            --espresso: #2d2118;
            --ink: #1a1410;
            --gold: #c9a96e;
            --gold-light: #e0c898;
            --gold-dark: #a8844a;
            --blush: #e8ddd4;
            --sage: #c4bfb5;
            --accent: #7a6a58;
            --success: #4caf50;
            --warning: #ff9800;
            --error: #f44336;
            --info: #2196f3;
            --sidebar-width: 260px;
            --header-height: 70px;
            --transition: 0.3s ease;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        html { font-size: 16px; -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--cream);
            color: var(--espresso);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── Layout ─────────────────────────────────────────── */
        .admin-container { display: flex; min-height: 100vh; }

        /* ─── Overlay (mobile) ───────────────────────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 999;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }
        .sidebar-overlay.active { display: block; }

        /* ─── Sidebar ────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--espresso);
            color: var(--cream);
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            transition: transform var(--transition);
            display: flex;
            flex-direction: column;
            scrollbar-width: thin;
            scrollbar-color: rgba(201,169,110,0.3) transparent;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(201,169,110,0.3); border-radius: 2px; }

        .sidebar-header {
            padding: 1.75rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(250,248,245,0.1);
            flex-shrink: 0;
        }

        .sidebar-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--gold);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .sidebar-logo i { font-size: 1rem; }

        .sidebar-nav { padding: 1rem 0; flex: 1; }

        .sidebar-menu { list-style: none; padding: 0 0.75rem; }
        .sidebar-menu li { margin-bottom: 0.25rem; }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 1rem;
            color: rgba(250,248,245,0.75);
            text-decoration: none;
            border-radius: 8px;
            transition: all var(--transition);
            font-size: 0.875rem;
            letter-spacing: 0.01em;
            white-space: nowrap;
        }
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(201,169,110,0.18);
            color: var(--gold-light);
        }
        .sidebar-menu i { width: 18px; text-align: center; font-size: 0.875rem; flex-shrink: 0; }

        /* ─── Mobile Toggle ──────────────────────────────────── */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem; left: 1rem;
            z-index: 1001;
            background: var(--espresso);
            color: var(--cream);
            border: none;
            width: 42px; height: 42px;
            border-radius: 8px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.2);
            transition: background var(--transition);
            flex-shrink: 0;
        }
        .mobile-toggle:hover { background: var(--mocha); }

        /* ─── Main Content ───────────────────────────────────── */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-width: 0;
            transition: margin-left var(--transition);
        }

        /* ─── Admin Header ───────────────────────────────────── */
        .admin-header {
            background: var(--ivory);
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            flex-wrap: wrap;
        }

        .admin-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.7rem;
            font-weight: 300;
            color: var(--espresso);
            line-height: 1.2;
        }

        .admin-user { display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0; }

        .user-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            background: var(--gold);
            display: flex; align-items: center; justify-content: center;
            color: var(--ink);
            font-weight: 600; font-size: 0.8rem;
            flex-shrink: 0;
        }

        .user-info { display: flex; flex-direction: column; }
        .user-name { font-weight: 500; color: var(--espresso); font-size: 0.9rem; }
        .user-role { font-size: 0.75rem; color: var(--taupe); }

        /* ─── Stats Grid ─────────────────────────────────────── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: var(--ivory);
            padding: 1.25rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 4px solid var(--gold);
            min-width: 0;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 0.75rem;
            gap: 0.5rem;
        }

        .stat-title {
            font-size: 0.78rem;
            color: var(--taupe);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            line-height: 1.3;
        }

        .stat-icon {
            width: 36px; height: 36px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            background: var(--gold);
            color: var(--ink);
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .stat-value { font-size: 1.75rem; font-weight: 600; color: var(--espresso); line-height: 1; }
        .stat-change { font-size: 0.75rem; color: var(--success); margin-top: 0.4rem; }

        /* ─── Content Card ───────────────────────────────────── */
        .content-card {
            background: var(--ivory);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--pearl);
            gap: 1rem;
            flex-wrap: wrap;
        }

        .card-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 300;
            color: var(--espresso);
        }

        /* ─── Buttons ────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.65rem 1.25rem;
            border: none;
            border-radius: 6px;
            font-family: 'Jost', sans-serif;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            cursor: pointer;
            transition: all var(--transition);
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-primary { background: var(--gold); color: var(--ink); }
        .btn-primary:hover { background: var(--gold-dark); }
        .btn-secondary { background: var(--pearl); color: var(--espresso); }
        .btn-secondary:hover { background: var(--stone); }
        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.72rem; }

        /* ─── Table wrapper ──────────────────────────────────── */
        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0 -1.5rem;
            padding: 0 1.5rem;
        }

        /* ─── Table ──────────────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; min-width: 500px; }

        .data-table th,
        .data-table td {
            padding: 0.875rem 1rem;
            text-align: left;
            border-bottom: 1px solid var(--pearl);
            white-space: nowrap;
        }

        .data-table th {
            background: var(--pearl);
            font-weight: 500;
            color: var(--espresso);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            position: sticky;
            top: 0;
        }

        .data-table td { color: var(--mocha); font-size: 0.875rem; }
        .data-table tr:hover td { background: rgba(201,169,110,0.05); }

        /* ─── Actions cell ───────────────────────────────────── */
        .actions-cell { display: flex; gap: 0.4rem; flex-wrap: wrap; align-items: center; }

        /* ─── Badges ─────────────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }
        .badge-success  { background: var(--success); color: #fff; }
        .badge-warning  { background: var(--warning); color: #fff; }
        .badge-error    { background: var(--error);   color: #fff; }
        .badge-info     { background: var(--info);    color: #fff; }

        /* ─── Forms ──────────────────────────────────────────── */
        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: 500;
            color: var(--espresso);
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.7rem 0.9rem;
            border: 1px solid var(--pearl);
            border-radius: 6px;
            background: var(--cream);
            font-family: 'Jost', sans-serif;
            font-size: 0.875rem;
            color: var(--espresso);
            transition: border-color var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,169,110,0.2);
        }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        /* ─── Page content ───────────────────────────────────── */
        .page-content { animation: fadeIn 0.2s ease; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── Modal ──────────────────────────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0,0,0,0.6);
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal-overlay.open { display: flex; }

        .modal-box {
            background: var(--ivory);
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }

        /* ─── Select in card-header ──────────────────────────── */
        .card-header .form-control { width: auto; min-width: 120px; }

        /* ─── Settings form ──────────────────────────────────── */
        #settingsForm { max-width: 600px; }

        /* ─── Responsive: Large Tablets (≤1100px) ────────────── */
        @media (max-width: 1100px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }

        /* ─── Responsive: Tablets (≤900px) ──────────────────── */
        @media (max-width: 900px) {
            :root { --sidebar-width: 240px; }

            .main-content { padding: 1.25rem; }

            .sidebar {
                transform: translateX(-100%);
                box-shadow: 4px 0 24px rgba(0,0,0,0.15);
            }

            .sidebar.open { transform: translateX(0); }

            .main-content {
                margin-left: 0;
                padding-top: 4.5rem;
            }

            .mobile-toggle { display: flex; }
            .admin-header { padding: 1rem 1.25rem; }
            .admin-title { font-size: 1.4rem; }
        }

        /* ─── Responsive: Mobile (≤600px) ───────────────────── */
        @media (max-width: 600px) {
            .main-content { padding: 4rem 0.875rem 1rem; }

            .stats-grid { grid-template-columns: 1fr 1fr; gap: 0.875rem; }

            .stat-value { font-size: 1.4rem; }
            .stat-title { font-size: 0.7rem; }
            .stat-card { padding: 1rem; }
            .content-card { padding: 1rem; }

            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }

            .admin-header { border-radius: 8px; }
            .admin-user .user-info { display: none; }
            .form-row { grid-template-columns: 1fr; }
            .btn { font-size: 0.75rem; padding: 0.55rem 1rem; }

            .table-wrapper { margin: 0 -1rem; padding: 0 1rem; }

            .modal-box { padding: 1.25rem; }
        }

        /* ─── Responsive: Small Mobile (≤380px) ─────────────── */
        @media (max-width: 380px) {
            .stats-grid { grid-template-columns: 1fr; }

            .stat-card {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 0.875rem 1rem;
            }

            .stat-header {
                flex-direction: row;
                align-items: center;
                margin-bottom: 0;
                flex: 1;
            }

            .stat-value { font-size: 1.6rem; }
        }
    </style>
</head>
<body>
<div class="admin-container">

    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-cut"></i>
                Admin Portal
            </div>
        </div>
        <nav class="sidebar-nav">
            <ul class="sidebar-menu">
                <li><a href="#" class="nav-link active" data-page="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#" class="nav-link" data-page="appointments"><i class="fas fa-calendar-alt"></i> Appointments</a></li>
                <li><a href="#" class="nav-link" data-page="clients"><i class="fas fa-users"></i> Clients</a></li>
                <li><a href="#" class="nav-link" data-page="services"><i class="fas fa-scissors"></i> Services</a></li>
                <li><a href="#" class="nav-link" data-page="portfolio"><i class="fas fa-images"></i> Portfolio</a></li>
                <li><a href="#" class="nav-link" data-page="pricing"><i class="fas fa-tag"></i> Pricing</a></li>
                <li><a href="#" class="nav-link" data-page="settings"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">

        <!-- ─── Dashboard Page ─────────────────────────────── -->
        <div id="page-dashboard" class="page-content">
            <div class="admin-header">
                <h1 class="admin-title">Dashboard</h1>
                <div class="admin-user">
                    <div class="user-avatar">ME</div>
                    <div class="user-info">
                        <span class="user-name">Megan Essig</span>
                        <span class="user-role">Administrator</span>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Total Appointments</span>
                        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    </div>
                    <div class="stat-value" id="stat-total">—</div>
                    <div class="stat-change">This month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Total Clients</span>
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                    </div>
                    <div class="stat-value" id="stat-clients">—</div>
                    <div class="stat-change">+8% from last month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Revenue</span>
                        <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                    </div>
                    <div class="stat-value" id="stat-revenue">—</div>
                    <div class="stat-change">+15% from last month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-title">Pending</span>
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    </div>
                    <div class="stat-value" id="stat-pending">—</div>
                    <div class="stat-change">Requires attention</div>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Recent Appointments</h2>
                    <button class="btn btn-primary btn-sm" onclick="navigate('appointments')">View All</button>
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="dashboardAppointmentsBody">
                            <tr><td colspan="5" style="text-align:center;color:var(--taupe);">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ─── Appointments Page ──────────────────────────── -->
        <div id="page-appointments" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Appointments</h1>
                <button class="btn btn-primary" onclick="openAppointmentModal()">+ New Appointment</button>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">All Appointments</h2>
                    <select class="form-control" id="appointmentStatusFilter" onchange="filterAppointments()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            <tr><td colspan="7" style="text-align:center;color:var(--taupe);">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ─── Clients Page ───────────────────────────────── -->
        <div id="page-clients" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Clients</h1>
                <button class="btn btn-primary" onclick="openClientModal()">+ Add Client</button>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Client Database</h2>
                    <input type="text" class="form-control" id="clientSearch" placeholder="Search clients…" style="max-width:240px;" oninput="filterClients()">
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Total Visits</th>
                                <th>Last Visit</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="clientsTableBody">
                            <tr><td colspan="6" style="text-align:center;color:var(--taupe);">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ─── Services Page ──────────────────────────────── -->
        <div id="page-services" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Services</h1>
                <button class="btn btn-primary" onclick="openServiceModal()">+ Add Service</button>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Service List</h2>
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Service Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="servicesTableBody">
                            <tr><td colspan="6" style="text-align:center;color:var(--taupe);">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ─── Portfolio Page ─────────────────────────────── -->
        <div id="page-portfolio" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Portfolio</h1>
                <button class="btn btn-primary" onclick="openPortfolioModal()">+ Add Portfolio Item</button>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Portfolio Gallery</h2>
                    <select class="form-control" id="portfolioFilter" onchange="filterPortfolio()">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div id="portfolioGrid" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:1rem;"></div>
            </div>
        </div>

        <!-- ─── Pricing Page ─────────────────────────────────── -->
        <div id="page-pricing" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Pricing</h1>
                <button class="btn btn-primary" onclick="openPricingModal()">+ Add Pricing Item</button>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">Pricing List</h2>
                    <select class="form-control" id="pricingCategoryFilter" onchange="filterPricing()">
                        <option value="">All Categories</option>
                    </select>
                </div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Service Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="pricingTableBody">
                            <tr><td colspan="7" style="text-align:center;color:var(--taupe);">Loading…</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ─── Settings Page ──────────────────────────────── -->
        <div id="page-settings" class="page-content" style="display:none;">
            <div class="admin-header">
                <h1 class="admin-title">Settings</h1>
            </div>
            <div class="content-card">
                <div class="card-header">
                    <h2 class="card-title">General Settings</h2>
                </div>
                <form id="settingsForm">
                    <div class="form-group">
                        <label class="form-label">Salon Name</label>
                        <input type="text" class="form-control" id="salonName" value="Hair by Megan Essig">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Contact Email</label>
                        <input type="email" class="form-control" id="contactEmail" value="meganessig1@gmail.com">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Contact Phone</label>
                            <input type="tel" class="form-control" id="contactPhone" value="407-927-1927">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" value="1235 N. Orange Ave. St 201, Orlando, FL 32804">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pricing Description</label>
                        <textarea class="form-control" id="pricingDescriptionText" rows="3">All pricing is discussed during your consultation. Final pricing depends on hair length, density, and service complexity.</textarea>
                        <small style="color: var(--taupe);">This text appears on the pricing page of your website</small>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </form>
            </div>
        </div>

    </main>
</div>

<!-- ─── Pricing Modal ─────────────────────────────────── -->
<div class="modal-overlay" id="pricingModal">
    <div class="modal-box">
        <h2 class="card-title" id="pricingModalTitle" style="margin-bottom:1.5rem;">Pricing Item</h2>
        <form id="pricingForm">
            <input type="hidden" id="pricingId">
            <div class="form-group">
                <label class="form-label">Category *</label>
                <input type="text" class="form-control" id="pricingCategory" placeholder="e.g., Women's Services, Men's Services" required>
            </div>
            <div class="form-group">
                <label class="form-label">Service Name *</label>
                <input type="text" class="form-control" id="pricingServiceName" placeholder="e.g., Haircut, Brazilian Blowout" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="pricingDescription" rows="3" placeholder="Detailed description of the service"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Price *</label>
                    <input type="text" class="form-control" id="pricingPrice" placeholder="e.g., $95, From $295" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Display Order</label>
                    <input type="number" class="form-control" id="pricingOrder" value="0" min="0">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" id="pricingStatus">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" onclick="closePricingModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- ─── Appointment Modal ─────────────────────────────────── -->
<div class="modal-overlay" id="appointmentModal">
    <div class="modal-box">
        <h2 class="card-title" id="appointmentModalTitle" style="margin-bottom:1.5rem;">Appointment</h2>
        <form id="appointmentForm">
            <input type="hidden" id="appointmentId">
            <div class="form-group">
                <label class="form-label">Client Name *</label>
                <input type="text" class="form-control" id="appointmentClientName" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" id="appointmentClientEmail">
                </div>
                <div class="form-group">
                    <label class="form-label">Phone</label>
                    <input type="tel" class="form-control" id="appointmentClientPhone">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Service *</label>
                <select class="form-control" id="appointmentService" required>
                    <option value="">Select service</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Date *</label>
                    <input type="date" class="form-control" id="appointmentDate" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Time *</label>
                    <select class="form-control" id="appointmentTime" required>
                        <option value="">Select time</option>
                        <option value="09:00:00">9:00 AM</option>
                        <option value="10:00:00">10:00 AM</option>
                        <option value="11:00:00">11:00 AM</option>
                        <option value="12:00:00">12:00 PM</option>
                        <option value="13:00:00">1:00 PM</option>
                        <option value="14:00:00">2:00 PM</option>
                        <option value="15:00:00">3:00 PM</option>
                        <option value="16:00:00">4:00 PM</option>
                        <option value="17:00:00">5:00 PM</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Amount ($)</label>
                    <input type="number" class="form-control" id="appointmentAmount" step="0.01" value="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select class="form-control" id="appointmentStatus">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea class="form-control" id="appointmentNotes" rows="3"></textarea>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" onclick="closeAppointmentModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- ─── Client Modal ──────────────────────────────────────── -->
<div class="modal-overlay" id="clientModal">
    <div class="modal-box">
        <h2 class="card-title" id="clientModalTitle" style="margin-bottom:1.5rem;">Client</h2>
        <form id="clientForm">
            <input type="hidden" id="clientId">
            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" class="form-control" id="clientName" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" class="form-control" id="clientEmail" required>
            </div>
            <div class="form-group">
                <label class="form-label">Phone</label>
                <input type="tel" class="form-control" id="clientPhone">
            </div>
            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea class="form-control" id="clientAddress" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea class="form-control" id="clientNotes" rows="3"></textarea>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" onclick="closeClientModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- ─── Service Modal ─────────────────────────────────────── -->
<div class="modal-overlay" id="serviceModal">
    <div class="modal-box">
        <h2 class="card-title" id="serviceModalTitle" style="margin-bottom:1.5rem;">Service</h2>
        <form id="serviceForm">
            <input type="hidden" id="serviceId">
            <div class="form-group">
                <label class="form-label">Service Name *</label>
                <input type="text" class="form-control" id="serviceName" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category *</label>
                <input type="text" class="form-control" id="serviceCategory" placeholder="e.g., Color, Cuts, Styling" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Price ($) *</label>
                    <input type="number" class="form-control" id="servicePrice" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Duration *</label>
                    <input type="text" class="form-control" id="serviceDuration" placeholder="e.g., 60 min" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="serviceDescription" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" id="serviceStatus">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" onclick="closeServiceModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- ─── Portfolio Modal ───────────────────────────────────── -->
<div class="modal-overlay" id="portfolioModal">
    <div class="modal-box">
        <h2 class="card-title" id="portfolioModalTitle" style="margin-bottom:1.5rem;">Portfolio Item</h2>
        <form id="portfolioForm" enctype="multipart/form-data">
            <input type="hidden" id="portfolioId">
            <div class="form-group">
                <label class="form-label">Title *</label>
                <input type="text" class="form-control" id="portfolioTitle" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category *</label>
                <input type="text" class="form-control" id="portfolioCategory" placeholder="e.g., Balayage, Color, Cut" required>
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="portfolioDescription" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Image *</label>
                <input type="file" class="form-control" id="portfolioImage" accept="image/*">
                <small style="color:var(--taupe);">Allowed: JPEG, PNG, GIF, WebP</small>
            </div>
            <div class="form-group">
                <label class="form-label">Alt Text (for accessibility)</label>
                <input type="text" class="form-control" id="portfolioAltText" placeholder="Describe the image">
            </div>
            <div class="form-group">
                <label class="form-label">Display Order</label>
                <input type="number" class="form-control" id="portfolioOrder" value="0" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select class="form-control" id="portfolioStatus">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary">Save</button>
                <button type="button" class="btn btn-secondary" onclick="closePortfolioModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
// ─── API Client ────────────────────────────────────────────
class AdminAPI {
    constructor() { this.baseURL = './api/'; }

    async request(endpoint, options = {}) {
        try {
            const res = await fetch(this.baseURL + endpoint, {
                headers: { 'Content-Type': 'application/json', ...options.headers },
                ...options
            });
            
            // Check if response is HTML (error page)
            const contentType = res.headers.get('content-type');
            if (contentType && contentType.includes('text/html')) {
                const text = await res.text();
                console.error('API returned HTML instead of JSON:', text.substring(0, 200));
                return { success: false, error: 'Server returned HTML instead of JSON. Check database connection.' };
            }
            
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            
            const json = await res.json();
            return json;
        } catch (err) {
            console.error('API Error:', err);
            return { success: false, error: err.message };
        }
    }

    getAppointments()             { return this.request('appointments.php?action=all'); }
    createAppointment(data)       { return this.request('appointments.php?action=create', { method: 'POST', body: JSON.stringify(data) }); }
    updateAppointment(id, data)   { return this.request(`appointments.php?id=${id}`, { method: 'PUT', body: JSON.stringify(data) }); }
    deleteAppointment(id)         { return this.request(`appointments.php?id=${id}`, { method: 'DELETE' }); }
    confirmAppointment(id)        { return this.request(`appointments.php?action=confirm&id=${id}`, { method: 'POST' }); }
    completeAppointment(id)       { return this.request(`appointments.php?action=complete&id=${id}`, { method: 'POST' }); }
    getAppointmentStats()         { return this.request('appointments.php?action=stats'); }

    getClients()                  { return this.request('clients.php?action=all'); }
    createClient(data)            { return this.request('clients.php', { method: 'POST', body: JSON.stringify(data) }); }
    updateClient(id, data)        { return this.request(`clients.php?id=${id}`, { method: 'PUT', body: JSON.stringify(data) }); }
    deleteClient(id)              { return this.request(`clients.php?id=${id}`, { method: 'DELETE' }); }

    getServices()                 { return this.request('services.php?action=all'); }
    createService(data)           { return this.request('services.php', { method: 'POST', body: JSON.stringify(data) }); }
    updateService(id, data)       { return this.request(`services.php?id=${id}`, { method: 'PUT', body: JSON.stringify(data) }); }
    deleteService(id)             { return this.request(`services.php?id=${id}`, { method: 'DELETE' }); }

    getSettings()                 { return this.request('settings.php'); }
    updateSettings(data)          { return this.request('settings.php', { method: 'POST', body: JSON.stringify(data) }); }

    // Pricing API methods
    getPricing()                  { return this.request('pricing.php?action=all'); }
    getPricingCategories()       { return this.request('pricing.php?action=categories'); }
    createPricing(data)           { return this.request('pricing.php', { method: 'POST', body: JSON.stringify(data) }); }
    updatePricing(id, data)       { return this.request(`pricing.php?id=${id}`, { method: 'PUT', body: JSON.stringify(data) }); }
    deletePricing(id)             { return this.request(`pricing.php?id=${id}`, { method: 'DELETE' }); }

    getPortfolio()                { return this.request('portfolio.php?action=all'); }
    createPortfolio(formData) {
        return fetch(this.baseURL + 'portfolio.php?action=upload', { method: 'POST', body: formData })
            .then(r => r.json()).catch(err => ({ success: false, error: err.message }));
    }
    updatePortfolio(id, data)     { return this.request(`portfolio.php?id=${id}`, { method: 'PUT', body: JSON.stringify(data) }); }
    updatePortfolioWithImage(fd) {
        return fetch(this.baseURL + 'portfolio.php?action=update', { method: 'POST', body: fd })
            .then(r => r.json()).catch(err => ({ success: false, error: err.message }));
    }
    deletePortfolio(id)           { return this.request(`portfolio.php?id=${id}`, { method: 'DELETE' }); }
}

const api = new AdminAPI();

// ─── State ────────────────────────────────────────────────
let appointmentsData = [];
let clientsData      = [];
let servicesData     = [];
let portfolioData    = [];
let pricingData      = [];
let currentPage      = 'dashboard';

// ─── Sidebar / Toggle ────────────────────────────────────
const sidebar        = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const mobileToggle   = document.getElementById('mobileToggle');

function openSidebar()  {
    sidebar.classList.add('open');
    sidebarOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeSidebar() {
    sidebar.classList.remove('open');
    sidebarOverlay.classList.remove('active');
    document.body.style.overflow = '';
}

mobileToggle.addEventListener('click', () =>
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar()
);
sidebarOverlay.addEventListener('click', closeSidebar);

// ─── Navigation ──────────────────────────────────────────
function navigate(page) {
    // Update nav links
    document.querySelectorAll('.nav-link').forEach(l => {
        l.classList.toggle('active', l.dataset.page === page);
    });

    // Hide all pages
    document.querySelectorAll('.page-content').forEach(p => p.style.display = 'none');

    // Show target page
    const target = document.getElementById('page-' + page);
    if (target) {
        target.style.display = 'block';
        currentPage = page;
        loadPageData(page);
    } else {
        showNotification('Page not found: ' + page, 'error');
    }
    closeSidebar();
}

// Attach nav link listeners
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', e => {
        e.preventDefault();
        const page = link.dataset.page;
        if (page) navigate(page);
    });
});

// ─── Page Data Loaders ────────────────────────────────────
async function loadPageData(page) {
    try {
        switch (page) {
            case 'dashboard':    return await loadDashboard();
            case 'appointments': return await loadAppointments();
            case 'clients':      return await loadClients();
            case 'services':     return await loadServices();
            case 'portfolio':    return await loadPortfolio();
            case 'pricing':      return await loadPricing();
            case 'settings':     return await loadSettings();
        }
    } catch (err) {
        console.error('Error loading ' + page, err);
        showNotification('Error loading ' + page, 'error');
    }
}

// ─── Dashboard ────────────────────────────────────────────
async function loadDashboard() {
    const [statsRes, aptsRes] = await Promise.all([
        api.getAppointmentStats(),
        api.getAppointments()
    ]);

    if (statsRes.success) {
        const s = statsRes.data;
        document.getElementById('stat-total').textContent   = s.total || 0;
        document.getElementById('stat-clients').textContent = s.clients || 0;
        document.getElementById('stat-revenue').textContent = '$' + (s.revenue || 0).toLocaleString();
        document.getElementById('stat-pending').textContent = s.pending || 0;
    }

    if (aptsRes.success) {
        appointmentsData = aptsRes.data;
        const tbody = document.getElementById('dashboardAppointmentsBody');
        tbody.innerHTML = '';
        aptsRes.data.slice(0, 5).forEach(apt => {
            const tr = tbody.insertRow();
            tr.innerHTML = `
                <td>${apt.date}</td>
                <td>${apt.client_name}</td>
                <td>${apt.service}</td>
                <td><span class="badge badge-${getStatusClass(apt.status)}">${apt.status}</span></td>
                <td><button class="btn btn-sm btn-secondary" onclick="viewAppointment('${apt.id}')">View</button></td>
            `;
        });
        if (!aptsRes.data.length) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:var(--taupe);">No appointments yet.</td></tr>';
        }
    }
}

// ─── Appointments ─────────────────────────────────────────
async function loadAppointments() {
    const res = await api.getAppointments();
    if (res.success) {
        appointmentsData = res.data;
        renderAppointmentsTable(res.data);
    }
}

function renderAppointmentsTable(data) {
    const tbody = document.getElementById('appointmentsTableBody');
    tbody.innerHTML = '';
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--taupe);">No appointments found.</td></tr>';
        return;
    }
    data.forEach(apt => {
        const tr = tbody.insertRow();
        tr.innerHTML = `
            <td>${apt.date}</td>
            <td>${apt.time}</td>
            <td>${apt.client_name}</td>
            <td>${apt.service}</td>
            <td><span class="badge badge-${getStatusClass(apt.status)}">${apt.status}</span></td>
            <td>$${apt.amount || 0}</td>
            <td>
                <div class="actions-cell">
                    <button class="btn btn-sm btn-secondary" onclick="viewAppointment('${apt.id}')">View</button>
                    ${apt.status === 'pending'   ? `<button class="btn btn-sm btn-primary" onclick="doConfirmAppointment('${apt.id}')">Confirm</button>` : ''}
                    ${apt.status === 'confirmed' ? `<button class="btn btn-sm btn-primary" onclick="doCompleteAppointment('${apt.id}')">Complete</button>` : ''}
                    <button class="btn btn-sm btn-secondary" onclick="doDeleteAppointment('${apt.id}')">Delete</button>
                </div>
            </td>
        `;
    });
}

function filterAppointments() {
    const status = document.getElementById('appointmentStatusFilter').value;
    renderAppointmentsTable(status ? appointmentsData.filter(a => a.status === status) : appointmentsData);
}

async function doConfirmAppointment(id) {
    const res = await api.confirmAppointment(id);
    if (res.success) { showNotification('Appointment confirmed', 'success'); await loadAppointments(); }
    else showNotification('Error confirming appointment', 'error');
}

async function doCompleteAppointment(id) {
    const res = await api.completeAppointment(id);
    if (res.success) { showNotification('Appointment completed', 'success'); await loadAppointments(); }
    else showNotification('Error completing appointment', 'error');
}

async function doDeleteAppointment(id) {
    if (!confirm('Delete this appointment?')) return;
    const res = await api.deleteAppointment(id);
    if (res.success) { showNotification('Appointment deleted', 'success'); await loadAppointments(); }
    else showNotification('Error deleting appointment', 'error');
}

function viewAppointment(id) {
    const apt = appointmentsData.find(a => a.id == id);
    if (apt) openAppointmentModal(apt);
}

// Appointment Modal
function openAppointmentModal(apt = null) {
    document.getElementById('appointmentForm').reset();
    document.getElementById('appointmentId').value = '';
    document.getElementById('appointmentModalTitle').textContent = apt ? 'Edit Appointment' : 'Add Appointment';

    const today = new Date().toISOString().split('T')[0];
    document.getElementById('appointmentDate').min = today;

    // Load services into select
    loadServicesForSelect();

    if (apt) {
        document.getElementById('appointmentId').value          = apt.id;
        document.getElementById('appointmentClientName').value  = apt.client_name || '';
        document.getElementById('appointmentClientEmail').value = apt.client_email || '';
        document.getElementById('appointmentClientPhone').value = apt.client_phone || '';
        document.getElementById('appointmentDate').value        = apt.date || '';
        document.getElementById('appointmentTime').value        = apt.time || '';
        document.getElementById('appointmentAmount').value      = apt.amount || 0;
        document.getElementById('appointmentStatus').value      = apt.status || 'pending';
        document.getElementById('appointmentNotes').value       = apt.notes || '';
        // service is set after select loads
        window._pendingServiceVal = apt.service;
    }

    document.getElementById('appointmentModal').classList.add('open');
}

function closeAppointmentModal() {
    document.getElementById('appointmentModal').classList.remove('open');
}

async function loadServicesForSelect() {
    const res = await api.getServices();
    const select = document.getElementById('appointmentService');
    select.innerHTML = '<option value="">Select service</option>';
    if (res.success) {
        res.data.forEach(s => {
            const opt = new Option(`${s.name} — $${s.price}`, s.name);
            select.add(opt);
        });
    }
    if (window._pendingServiceVal) {
        select.value = window._pendingServiceVal;
        window._pendingServiceVal = null;
    }
}

document.getElementById('appointmentForm').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('appointmentId').value;
    const data = {
        client_name:  document.getElementById('appointmentClientName').value,
        client_email: document.getElementById('appointmentClientEmail').value,
        client_phone: document.getElementById('appointmentClientPhone').value,
        service:      document.getElementById('appointmentService').value,
        date:         document.getElementById('appointmentDate').value,
        time:         document.getElementById('appointmentTime').value,
        amount:       document.getElementById('appointmentAmount').value,
        status:       document.getElementById('appointmentStatus').value,
        notes:        document.getElementById('appointmentNotes').value
    };
    const res = id ? await api.updateAppointment(id, data) : await api.createAppointment(data);
    if (res.success) {
        showNotification('Appointment saved', 'success');
        closeAppointmentModal();
        await loadAppointments();
        if (currentPage === 'dashboard') await loadDashboard();
    } else {
        showNotification('Error: ' + (res.error || 'Unknown error'), 'error');
    }
});

// ─── Clients ──────────────────────────────────────────────
async function loadClients() {
    const res = await api.getClients();
    if (res.success) {
        clientsData = res.data;
        renderClientsTable(res.data);
    }
}

function renderClientsTable(data) {
    const tbody = document.getElementById('clientsTableBody');
    tbody.innerHTML = '';
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--taupe);">No clients found.</td></tr>';
        return;
    }
    data.forEach(c => {
        const tr = tbody.insertRow();
        tr.innerHTML = `
            <td>${c.name}</td>
            <td>${c.email}</td>
            <td>${c.phone || ''}</td>
            <td>${c.total_visits || 0}</td>
            <td>${c.last_visit || 'Never'}</td>
            <td>
                <div class="actions-cell">
                    <button class="btn btn-sm btn-secondary" onclick="editClient('${c.id}')">Edit</button>
                    <button class="btn btn-sm btn-secondary" onclick="doDeleteClient('${c.id}')">Delete</button>
                </div>
            </td>
        `;
    });
}

function filterClients() {
    const term = document.getElementById('clientSearch').value.toLowerCase();
    renderClientsTable(term
        ? clientsData.filter(c =>
            c.name.toLowerCase().includes(term) ||
            c.email.toLowerCase().includes(term) ||
            (c.phone && c.phone.includes(term)))
        : clientsData
    );
}

function editClient(id) {
    const c = clientsData.find(x => x.id == id);
    if (c) openClientModal(c);
}

async function doDeleteClient(id) {
    if (!confirm('Delete this client?')) return;
    const res = await api.deleteClient(id);
    if (res.success) { showNotification('Client deleted', 'success'); await loadClients(); }
    else showNotification('Error: ' + (res.error || 'Unknown'), 'error');
}

function openClientModal(client = null) {
    document.getElementById('clientForm').reset();
    document.getElementById('clientId').value = '';
    document.getElementById('clientModalTitle').textContent = client ? 'Edit Client' : 'Add Client';
    if (client) {
        document.getElementById('clientId').value      = client.id;
        document.getElementById('clientName').value    = client.name    || '';
        document.getElementById('clientEmail').value   = client.email   || '';
        document.getElementById('clientPhone').value   = client.phone   || '';
        document.getElementById('clientAddress').value = client.address || '';
        document.getElementById('clientNotes').value   = client.notes   || '';
    }
    document.getElementById('clientModal').classList.add('open');
}

function closeClientModal() {
    document.getElementById('clientModal').classList.remove('open');
}

document.getElementById('clientForm').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('clientId').value;
    const data = {
        name:    document.getElementById('clientName').value,
        email:   document.getElementById('clientEmail').value,
        phone:   document.getElementById('clientPhone').value,
        address: document.getElementById('clientAddress').value,
        notes:   document.getElementById('clientNotes').value
    };
    const res = id ? await api.updateClient(id, data) : await api.createClient(data);
    if (res.success) {
        showNotification('Client saved', 'success');
        closeClientModal();
        await loadClients();
    } else {
        showNotification('Error: ' + (res.error || 'Unknown'), 'error');
    }
});

// ─── Services ─────────────────────────────────────────────
async function loadServices() {
    const res = await api.getServices();
    if (res.success) {
        servicesData = res.data;
        renderServicesTable(res.data);
    }
}

function renderServicesTable(data) {
    const tbody = document.getElementById('servicesTableBody');
    tbody.innerHTML = '';
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--taupe);">No services found.</td></tr>';
        return;
    }
    data.forEach(s => {
        const tr = tbody.insertRow();
        tr.innerHTML = `
            <td>${s.name}</td>
            <td>${s.category}</td>
            <td>$${s.price}</td>
            <td>${s.duration}</td>
            <td><span class="badge badge-${s.status === 'active' ? 'success' : 'error'}">${s.status}</span></td>
            <td>
                <div class="actions-cell">
                    <button class="btn btn-sm btn-secondary" onclick="editService('${s.id}')">Edit</button>
                    <button class="btn btn-sm btn-secondary" onclick="doDeleteService('${s.id}')">Delete</button>
                </div>
            </td>
        `;
    });
}

function editService(id) {
    const s = servicesData.find(x => x.id == id);
    if (s) openServiceModal(s);
}

async function doDeleteService(id) {
    if (!confirm('Delete this service?')) return;
    const res = await api.deleteService(id);
    if (res.success) { showNotification('Service deleted', 'success'); await loadServices(); }
    else showNotification('Error: ' + (res.error || 'Unknown'), 'error');
}

function openServiceModal(service = null) {
    document.getElementById('serviceForm').reset();
    document.getElementById('serviceId').value = '';
    document.getElementById('serviceModalTitle').textContent = service ? 'Edit Service' : 'Add Service';
    if (service) {
        document.getElementById('serviceId').value          = service.id;
        document.getElementById('serviceName').value        = service.name        || '';
        document.getElementById('serviceCategory').value    = service.category    || '';
        document.getElementById('servicePrice').value       = service.price       || '';
        document.getElementById('serviceDuration').value    = service.duration    || '';
        document.getElementById('serviceDescription').value = service.description || '';
        document.getElementById('serviceStatus').value      = service.status      || 'active';
    }
    document.getElementById('serviceModal').classList.add('open');
}

function closeServiceModal() {
    document.getElementById('serviceModal').classList.remove('open');
}

document.getElementById('serviceForm').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('serviceId').value;
    const data = {
        name:        document.getElementById('serviceName').value,
        category:    document.getElementById('serviceCategory').value,
        price:       document.getElementById('servicePrice').value,
        duration:    document.getElementById('serviceDuration').value,
        description: document.getElementById('serviceDescription').value,
        status:      document.getElementById('serviceStatus').value
    };
    const res = id ? await api.updateService(id, data) : await api.createService(data);
    if (res.success) {
        showNotification('Service saved', 'success');
        closeServiceModal();
        await loadServices();
    } else {
        showNotification('Error: ' + (res.error || 'Unknown'), 'error');
    }
});

// ─── Portfolio ────────────────────────────────────────────
async function loadPortfolio() {
    const res = await api.getPortfolio();
    if (res.success) {
        portfolioData = res.data;
        renderPortfolioGrid(res.data);
        renderPortfolioCategories(res.data);
    }
}

function renderPortfolioGrid(items) {
    const grid = document.getElementById('portfolioGrid');
    if (!items.length) {
        grid.innerHTML = '<p style="grid-column:1/-1;text-align:center;color:var(--taupe);padding:2rem;">No portfolio items yet. Click "+ Add Portfolio Item" to get started.</p>';
        return;
    }
    grid.innerHTML = items.map(item => `
        <div style="position:relative;border-radius:8px;overflow:hidden;background:var(--pearl);">
            <img src="../${item.image_path}" alt="${item.alt_text || item.title}" style="width:100%;aspect-ratio:1;object-fit:cover;">
            <div style="padding:0.75rem;">
                <h4 style="font-size:0.875rem;margin-bottom:0.25rem;">${item.title}</h4>
                <span class="badge badge-${item.status === 'active' ? 'success' : 'error'}">${item.status}</span>
            </div>
            <div style="position:absolute;top:0.5rem;right:0.5rem;display:flex;gap:0.25rem;">
                <button class="btn btn-sm btn-secondary" onclick="editPortfolioItem(${item.id})" style="padding:0.3rem 0.5rem;"><i class="fas fa-edit"></i></button>
                <button class="btn btn-sm btn-secondary" onclick="doDeletePortfolioItem(${item.id})" style="padding:0.3rem 0.5rem;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
    `).join('');
}

function renderPortfolioCategories(items) {
    const filter = document.getElementById('portfolioFilter');
    const cats = [...new Set(items.map(i => i.category))];
    filter.innerHTML = '<option value="">All Categories</option>' +
        cats.map(c => `<option value="${c}">${c}</option>`).join('');
}

function filterPortfolio() {
    const cat = document.getElementById('portfolioFilter').value;
    renderPortfolioGrid(cat ? portfolioData.filter(i => i.category === cat) : portfolioData);
}

function editPortfolioItem(id) {
    const item = portfolioData.find(p => p.id == id);
    if (item) openPortfolioModal(item);
}

async function doDeletePortfolioItem(id) {
    if (!confirm('Delete this portfolio item?')) return;
    const res = await api.deletePortfolio(id);
    if (res.success) { showNotification('Portfolio item deleted', 'success'); await loadPortfolio(); }
    else showNotification('Error: ' + (res.error || 'Unknown'), 'error');
}

function openPortfolioModal(item = null) {
    document.getElementById('portfolioForm').reset();
    document.getElementById('portfolioId').value = '';
    document.getElementById('portfolioModalTitle').textContent = item ? 'Edit Portfolio Item' : 'Add Portfolio Item';
    const imgInput = document.getElementById('portfolioImage');
    imgInput.required = !item;

    if (item) {
        document.getElementById('portfolioId').value          = item.id;
        document.getElementById('portfolioTitle').value       = item.title         || '';
        document.getElementById('portfolioCategory').value    = item.category      || '';
        document.getElementById('portfolioDescription').value = item.description   || '';
        document.getElementById('portfolioAltText').value     = item.alt_text      || '';
        document.getElementById('portfolioOrder').value       = item.display_order || 0;
        document.getElementById('portfolioStatus').value      = item.status        || 'active';
    }

    document.getElementById('portfolioModal').classList.add('open');
}

function closePortfolioModal() {
    document.getElementById('portfolioModal').classList.remove('open');
}

document.getElementById('portfolioForm').addEventListener('submit', async e => {
    e.preventDefault();
    const id        = document.getElementById('portfolioId').value;
    const imageFile = document.getElementById('portfolioImage').files[0];

    const fd = new FormData();
    fd.append('title',         document.getElementById('portfolioTitle').value);
    fd.append('category',      document.getElementById('portfolioCategory').value);
    fd.append('description',   document.getElementById('portfolioDescription').value);
    fd.append('alt_text',      document.getElementById('portfolioAltText').value);
    fd.append('display_order', document.getElementById('portfolioOrder').value);
    fd.append('status',        document.getElementById('portfolioStatus').value);
    if (imageFile) fd.append('image', imageFile);

    let res;
    if (id && !imageFile) {
        // Text-only update
        res = await api.updatePortfolio(id, Object.fromEntries(fd));
    } else {
        if (id) fd.append('id', id);
        res = await api.createPortfolio(fd);
    }

    if (res.success) {
        showNotification('Portfolio item saved', 'success');
        closePortfolioModal();
        await loadPortfolio();
    } else {
        showNotification('Error: ' + (res.error || 'Unknown'), 'error');
    }
});

// ─── Pricing Management ────────────────────────────────────
async function loadPricing() {
    const res = await api.getPricing();
    if (res.success) {
        pricingData = res.data;
        renderPricingTable(res.data);
        loadPricingCategories(res.data);
    }
}

function renderPricingTable(data) {
    const tbody = document.getElementById('pricingTableBody');
    tbody.innerHTML = '';
    if (!data.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--taupe);">No pricing items found.</td></tr>';
        return;
    }
    data.forEach(item => {
        const tr = tbody.insertRow();
        tr.innerHTML = `
            <td>${item.category}</td>
            <td>${item.service_name}</td>
            <td>${item.description || ''}</td>
            <td>${item.price}</td>
            <td>${item.display_order}</td>
            <td><span class="badge badge-${item.status === 'active' ? 'success' : 'error'}">${item.status}</span></td>
            <td>
                <div class="actions-cell">
                    <button class="btn btn-sm btn-secondary" onclick="editPricing('${item.id}')">Edit</button>
                    <button class="btn btn-sm btn-secondary" onclick="deletePricing('${item.id}')">Delete</button>
                </div>
            </td>
        `;
    });
}

function loadPricingCategories(items) {
    const filter = document.getElementById('pricingCategoryFilter');
    const cats = [...new Set(items.map(i => i.category))];
    filter.innerHTML = '<option value="">All Categories</option>' +
        cats.map(c => `<option value="${c}">${c}</option>`).join('');
}

function filterPricing() {
    const cat = document.getElementById('pricingCategoryFilter').value;
    renderPricingTable(cat ? pricingData.filter(i => i.category === cat) : pricingData);
}

function editPricing(id) {
    const item = pricingData.find(p => p.id == id);
    if (item) openPricingModal(item);
}

async function deletePricing(id) {
    if (!confirm('Delete this pricing item?')) return;
    const res = await api.deletePricing(id);
    if (res.success) { showNotification('Pricing item deleted', 'success'); await loadPricing(); }
    else showNotification('Error: ' + (res.error || 'Unknown'), 'error');
}

function openPricingModal(item = null) {
    document.getElementById('pricingForm').reset();
    document.getElementById('pricingId').value = '';
    document.getElementById('pricingModalTitle').textContent = item ? 'Edit Pricing Item' : 'Add Pricing Item';
    
    if (item) {
        document.getElementById('pricingId').value             = item.id;
        document.getElementById('pricingCategory').value       = item.category       || '';
        document.getElementById('pricingServiceName').value    = item.service_name   || '';
        document.getElementById('pricingDescription').value     = item.description     || '';
        document.getElementById('pricingPrice').value           = item.price           || '';
        document.getElementById('pricingOrder').value           = item.display_order   || 0;
        document.getElementById('pricingStatus').value          = item.status          || 'active';
    }
    
    document.getElementById('pricingModal').classList.add('open');
}

function closePricingModal() {
    document.getElementById('pricingModal').classList.remove('open');
}

document.getElementById('pricingForm').addEventListener('submit', async e => {
    e.preventDefault();
    const id = document.getElementById('pricingId').value;
    const data = {
        category:       document.getElementById('pricingCategory').value,
        service_name:   document.getElementById('pricingServiceName').value,
        description:    document.getElementById('pricingDescription').value,
        price:          document.getElementById('pricingPrice').value,
        display_order:  document.getElementById('pricingOrder').value,
        status:         document.getElementById('pricingStatus').value
    };
    const res = id ? await api.updatePricing(id, data) : await api.createPricing(data);
    if (res.success) {
        showNotification('Pricing item saved', 'success');
        closePricingModal();
        await loadPricing();
    } else {
        showNotification('Error: ' + (res.error || 'Unknown'), 'error');
    }
});

// ─── Settings ─────────────────────────────────────────────
async function loadSettings() {
    const res = await api.getSettings();
    if (res.success) {
        const s = res.data;
        document.getElementById('salonName').value           = s.salon_name           || '';
        document.getElementById('contactEmail').value        = s.contact_email        || '';
        document.getElementById('contactPhone').value        = s.contact_phone        || '';
        document.getElementById('address').value             = s.address              || '';
        document.getElementById('pricingDescriptionText').value = s.pricing_description || '';
    }
}

document.getElementById('settingsForm').addEventListener('submit', async e => {
    e.preventDefault();
    const res = await api.updateSettings({
        salon_name:          document.getElementById('salonName').value,
        contact_email:       document.getElementById('contactEmail').value,
        contact_phone:       document.getElementById('contactPhone').value,
        address:             document.getElementById('address').value,
        pricing_description: document.getElementById('pricingDescriptionText').value
    });
    if (res.success) showNotification('Settings saved', 'success');
    else showNotification('Error saving settings', 'error');
});

// ─── Utilities ────────────────────────────────────────────
function getStatusClass(status) {
    return { confirmed: 'success', pending: 'warning', completed: 'info', cancelled: 'error' }[status] || 'info';
}

function showNotification(message, type = 'info') {
    const colors = { success: 'var(--success)', error: 'var(--error)', info: 'var(--info)', warning: 'var(--warning)' };
    const el = document.createElement('div');
    el.style.cssText = `
        position:fixed; top:1.25rem; right:1.25rem; max-width:calc(100vw - 2.5rem);
        padding:0.875rem 1.25rem; background:${colors[type]||colors.info};
        color:#fff; border-radius:8px; z-index:10000; font-size:0.875rem;
        box-shadow:0 4px 16px rgba(0,0,0,0.2); opacity:0;
        transform:translateX(100%); transition:all 0.3s ease;
        font-family:'Jost',sans-serif; word-break:break-word;
    `;
    el.textContent = message;
    document.body.appendChild(el);
    requestAnimationFrame(() => { el.style.opacity = '1'; el.style.transform = 'translateX(0)'; });
    setTimeout(() => {
        el.style.opacity = '0'; el.style.transform = 'translateX(100%)';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

// ─── Init ─────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    navigate('dashboard');
    // Auto-refresh dashboard every 30s
    setInterval(() => { if (currentPage === 'dashboard') loadDashboard(); }, 30000);
});
</script>
</body>
</html>