<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RICONA - Ultra Premium 3D Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --accent-gradient: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%);
            --neon-gradient: linear-gradient(135deg, #00fff0 0%, #0080ff 100%);
            --dark-bg: #0a0b0f;
            --darker-bg: #05060a;
            --card-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --glass-hover: rgba(255, 255, 255, 0.12);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.7);
            --text-muted: rgba(255, 255, 255, 0.5);
            --sidebar-width: 300px;
            --glow-primary: rgba(102, 126, 234, 0.5);
            --glow-secondary: rgba(245, 87, 108, 0.4);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark-bg);
            background-image:
                radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(245, 87, 108, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 40% 60%, rgba(56, 249, 215, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 70% 30%, rgba(255, 154, 158, 0.1) 0%, transparent 40%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 10% 10%, rgba(102, 126, 234, 0.3) 0px, transparent 150px),
                radial-gradient(circle at 90% 90%, rgba(245, 87, 108, 0.2) 0px, transparent 150px);
            opacity: 0.6;
            animation: floatingBg 20s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: -1;
        }

        @keyframes floatingBg {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-20px, -20px) rotate(5deg); }
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: rgba(10, 11, 15, 0.95);
            backdrop-filter: blur(30px);
            border-right: 2px solid var(--glass-border);
            z-index: 1000;
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), width 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.8), 0 0 100px rgba(102, 126, 234, 0.1);
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 1px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, var(--glow-primary), transparent);
            animation: sidePulse 3s ease-in-out infinite alternate;
        }

        @keyframes sidePulse {
            0% { opacity: 0.3; }
            100% { opacity: 1; }
        }

        .sidebar-header {
            padding: 2.5rem 2rem;
            border-bottom: 1px solid var(--glass-border);
            position: relative;
        }

        .logo {
            font-size: 2.2rem;
            font-weight: 900;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            position: relative;
            animation: logoGlow 4s ease-in-out infinite alternate;
        }

        @keyframes logoGlow {
            0% { filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.5)); }
            100% { filter: drop-shadow(0 0 30px rgba(102, 126, 234, 0.8)); }
        }

        .logo i {
            font-size: 2.5rem;
            background: var(--neon-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: spin 10s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(360deg); }
        }

        .nav-menu {
            padding: 1.5rem 0;
        }

        .nav-item {
            margin: 0.5rem 1.5rem;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 1.25rem 1.75rem;
            border-radius: 16px;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            font-weight: 500;
            border: 1px solid transparent;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            transition: left 0.5s ease;
            z-index: -1;
        }

        .nav-link:hover {
            color: var(--text-primary);
            background: var(--glass-hover);
            transform: translateX(8px) scale(1.02);
            border: 1px solid var(--glass-border);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .nav-link:hover::before {
            left: 0;
        }

        .nav-link.active {
            color: var(--text-primary);
            background: var(--primary-gradient);
            box-shadow: 0 12px 40px var(--glow-primary);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: activeGlow 2s ease-in-out infinite alternate;
        }

        @keyframes activeGlow {
            0% { box-shadow: 0 12px 40px var(--glow-primary); }
            100% { box-shadow: 0 15px 50px var(--glow-primary); }
        }

        .nav-link i {
            margin-right: 1.25rem;
            font-size: 1.2rem;
            width: 24px;
            transition: transform 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.1);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2.5rem;
            min-height: 100vh;
            position: relative;
            transition: margin-left 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .floating-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(102, 126, 234, 0.4);
            border-radius: 50%;
            animation: float 10s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10px) rotate(360deg); opacity: 0; }
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3.5rem;
            padding: 0 0.5rem;
            position: relative;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff 0%, #667eea 50%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            animation: titleShine 3s ease-in-out infinite alternate;
        }

        @keyframes titleShine {
            0% { filter: brightness(1); }
            100% { filter: brightness(1.2); }
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 1.2rem;
            font-weight: 400;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .stat-card {
            background: var(--card-bg);
            backdrop-filter: blur(25px);
            border: 2px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: var(--primary-gradient);
            border-radius: 24px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.6s ease;
        }

        .stat-card:hover::after {
            left: 100%;
        }

        .stat-card.orders { border-top: 4px solid #667eea; }
        .stat-card.designs { border-top: 4px solid #f5576c; }
        .stat-card.customers { border-top: 4px solid #43e97b; }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            animation: iconPulse 3s ease-in-out infinite alternate;
        }

        @keyframes iconPulse {
            0% { transform: scale(1); }
            100% { transform: scale(1.05); }
        }

        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            line-height: 1;
            animation: countUp 2s ease-out;
        }

        @keyframes countUp {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .trend-positive {
            color: #4ade80;
            text-shadow: 0 0 10px rgba(74, 222, 128, 0.5);
        }

        .trend-neutral {
            color: #fbbf24;
            text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .chart-card {
            background: var(--card-bg);
            backdrop-filter: blur(25px);
            border: 2px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.25);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .chart-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .chart-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-chart {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-chart.active, .btn-chart:hover {
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .recent-designs-section {
            background: var(--card-bg);
            backdrop-filter: blur(25px);
            border: 2px solid var(--glass-border);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .recent-designs-section:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            padding: 1rem 2rem;
            border-radius: 16px;
            color: white;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .table-custom {
            background: transparent;
            border-radius: 20px;
            overflow: hidden;
        }

        .table-custom thead th {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            padding: 1.5rem;
            color: var(--text-secondary);
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .table-custom tbody td {
            border: none;
            padding: 1.5rem;
            color: var(--text-primary);
            vertical-align: middle;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        .order-id {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: var(--text-primary);
            background: rgba(102, 126, 234, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
        }

        .customization-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .customization-badge:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: scale(1.05);
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .customer-avatar {
            width: 45px;
            height: 45px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }

        .customer-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .chart-container {
            height: 320px;
            position: relative;
        }

        .doughnut-chart-container {
            height: 380px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Loading animations */
        @keyframes slideIn {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .stat-card, .chart-card, .recent-designs-section {
            animation: slideIn 0.8s ease-out forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .chart-card:nth-child(1) { animation-delay: 0.4s; }
        .chart-card:nth-child(2) { animation-delay: 0.5s; }
        .recent-designs-section { animation-delay: 0.6s; }

        /* Sidebar toggle button (desktop par hide rahega) */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 1001;
            background: var(--primary-gradient);
            color: var(--text-primary);
            border: none;
            padding: 1rem;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            transform: scale(1.1);
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .sidebar {
                width: 80px;
                padding: 1.5rem 0.5rem;
            }

            .sidebar-header .logo span,
            .sidebar .nav-link span {
                
            }

            .sidebar .nav-link {
                justify-content: center;
                padding: 1.25rem 0.5rem;
            }

            .sidebar .nav-link i {
                margin: 0;
            }

            .main-content {
                margin-left: 80px;
            }

            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            :root {
                --sidebar-width: 280px;
            }

            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }

            .menu-toggle {
                display: block;
            }

            /* Sidebar will be off-screen by default on small devices */
            .sidebar {
                width: var(--sidebar-width);
                transform: translateX(-100%);
                transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            }

            /* This class is added by JavaScript to show the sidebar */
            .sidebar.open {
                transform: translateX(0);
            }

            .page-title {
                font-size: 2.2rem;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="floating-particles" id="particles"></div>

<button class="menu-toggle" id="menu-toggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-cube"></i>
            <span>RICONA</span>
        </div>
    </div>

    <nav class="nav-menu">
        <div class="nav-item">
            <a class="nav-link active" href="#">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-magic"></i>
                <span>3D Designs</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-box-open"></i>
                <span>Categories</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-box-open"></i>
                <span>Products</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-shopping-bag"></i>
                <span>Orders</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>
        <div class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</div>

<main class="main-content">
    <div class="header-section">
        <div>
            <h1 class="page-title">Dashboard Overview</h1>
            <p class="page-subtitle">Welcome back! Experience the future of 3D customization analytics</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card orders">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
            </div>
            <div class="stat-value" data-target="5250">0</div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up trend-positive"></i>
                <span class="trend-positive">+8.3% from last month</span>
            </div>
        </div>

        <div class="stat-card designs">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-paint-brush"></i>
                </div>
            </div>
            <div class="stat-value" data-target="1890">0</div>
            <div class="stat-label">Custom Designs</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up trend-positive"></i>
                <span class="trend-positive">+15.7% from last month</span>
            </div>
        </div>

        <div class="stat-card customers">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            <div class="stat-value" data-target="850">0</div>
            <div class="stat-label">New Customers</div>
            <div class="stat-trend">
                <i class="fas fa-minus trend-neutral"></i>
                <span class="trend-neutral">-2.1% from last month</span>
            </div>
        </div>
    </div>

    <div class="charts-section">
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Revenue Analytics</h3>
                <div class="chart-actions">
                    <button class="btn-chart active">7D</button>
                    <button class="btn-chart">30D</button>
                    <button class="btn-chart">90D</button>
                    <button class="btn-chart">1Y</button>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Popular Customizations</h3>
            </div>
            <div class="doughnut-chart-container">
                <canvas id="customizationChart"></canvas>
            </div>
        </div>
    </div>

    <div class="recent-designs-section">
        <div class="section-header">
            <h2 class="section-title">Recent Custom Orders</h2>
            <button class="btn btn-primary-custom">
                <i class="fas fa-eye"></i>
                View All Orders
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product</th>
                        <th>Customization</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="order-id">#87391</span></td>
                        <td>Premium T-Shirt</td>
                        <td>
                            <span class="customization-badge">
                                <i class="fas fa-images"></i>
                                Image Upload
                            </span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">JD</div>
                                Jane Doe
                            </div>
                        </td>
                        <td>Aug 30, 2025</td>
                        <td><span class="badge bg-success">Completed</span></td>
                    </tr>
                    <tr>
                        <td><span class="order-id">#87392</span></td>
                        <td>Luxury Jewelry</td>
                        <td>
                            <span class="customization-badge">
                                <i class="fas fa-font"></i>
                                Text Engraving
                            </span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">JS</div>
                                John Smith
                            </div>
                        </td>
                        <td>Aug 29, 2025</td>
                        <td><span class="badge bg-warning">Processing</span></td>
                    </tr>
                    <tr>
                        <td><span class="order-id">#87393</span></td>
                        <td>Ceramic Mug</td>
                        <td>
                            <span class="customization-badge">
                                <i class="fas fa-palette"></i>
                                Color Variant
                            </span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">AJ</div>
                                Alice Johnson
                            </div>
                        </td>
                        <td>Aug 29, 2025</td>
                        <td><span class="badge bg-info">Designing</span></td>
                    </tr>
                    <tr>
                        <td><span class="order-id">#87394</span></td>
                        <td>Canvas Print</td>
                        <td>
                            <span class="customization-badge">
                                <i class="fas fa-crop"></i>
                                Custom Size
                            </span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-avatar">MB</div>
                                Mike Brown
                            </div>
                        </td>
                        <td>Aug 28, 2025</td>
                        <td><span class="badge bg-primary">Printed</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Create floating particles
    function createParticles() {
        const particlesContainer = document.getElementById('particles');
        const particleCount = 20;
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = `${Math.random() * 100}vw`;
            particle.style.animationDuration = `${10 + Math.random() * 10}s`;
            particle.style.animationDelay = `-${Math.random() * 10}s`;
            particlesContainer.appendChild(particle);
        }
    }

    // Function to animate number counting
    function animateValue(obj, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            obj.innerText = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Check if element is in viewport
    const isInViewport = (element) => {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    };

    // Animate stats when visible
    function checkVisibilityAndAnimate() {
        const stats = document.querySelectorAll('.stat-value');
        stats.forEach(stat => {
            if (isInViewport(stat) && !stat.dataset.animated) {
                const target = +stat.dataset.target;
                animateValue(stat, 0, target, 2000);
                stat.dataset.animated = true;
            }
        });
    }

    // Initialize Charts
    function initializeCharts() {
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Revenue',
                    data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                    backgroundColor: 'rgba(102, 126, 234, 0.2)',
                    borderColor: '#667eea',
                    borderWidth: 3,
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)',
                            borderDash: [5, 5],
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)',
                            callback: function(value, index, values) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)',
                        }
                    }
                },
            }
        });

        // Customization Doughnut Chart
        const customizationCtx = document.getElementById('customizationChart').getContext('2d');
        const customizationChart = new Chart(customizationCtx, {
            type: 'doughnut',
            data: {
                labels: ['Image Uploads', 'Text Engraving', '3D Models', 'Color Changes'],
                datasets: [{
                    data: [35, 25, 20, 20],
                    backgroundColor: [
                        '#667eea',
                        '#f5576c',
                        '#43e97b',
                        '#f093fb'
                    ],
                    hoverOffset: 10,
                    borderWidth: 2,
                    borderColor: 'rgba(10, 11, 15, 0.95)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: 'rgba(255, 255, 255, 0.8)',
                            font: {
                                size: 14,
                                weight: '500'
                            },
                            boxWidth: 20,
                            padding: 20
                        }
                    },
                }
            }
        });
    }

    // Main event listener
    document.addEventListener('DOMContentLoaded', function() {
        createParticles();
        initializeCharts();
        checkVisibilityAndAnimate();

        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });

        window.addEventListener('scroll', checkVisibilityAndAnimate);
    });
</script>

</body>
</html>