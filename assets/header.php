<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLog — IT Asset Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;600;700&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* =====================================================
           GEARLOG — Clean IT Dashboard Style
           Simple, readable, beginner-friendly CSS
        ===================================================== */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'IBM Plex Sans', sans-serif;
            background-color: #f0f2f5;
            color: #1a1a2e;
            min-height: 100vh;
        }

        /* ── Top Navigation Bar ─────────────────────────── */
        .navbar {
            background-color: #1a1a2e;
            padding: 0 32px;
            display: flex;
            align-items: center;
            height: 60px;
            gap: 32px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .navbar .logo {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.2rem;
            font-weight: 700;
            color: #f5a623;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .navbar .logo span {
            color: #ffffff;
        }

        .navbar a {
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background 0.2s, color 0.2s;
        }

        .navbar a:hover {
            background-color: rgba(255,255,255,0.08);
            color: #ffffff;
        }

        .navbar a.active {
            background-color: #f5a623;
            color: #1a1a2e;
            font-weight: 600;
        }

        /* ── Page Wrapper ───────────────────────────────── */
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 36px 24px;
        }

        /* ── Page Title ─────────────────────────────────── */
        .page-title {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .page-subtitle {
            font-size: 0.88rem;
            color: #718096;
            margin-bottom: 28px;
        }

        /* ── Cards ──────────────────────────────────────── */
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 28px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }

        /* ── Stats Row ──────────────────────────────────── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .stat-card .stat-label {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #a0aec0;
            margin-bottom: 8px;
        }

        .stat-card .stat-value {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 1.7rem;
            font-weight: 700;
            color: #1a1a2e;
            line-height: 1;
        }

        .stat-card.highlight .stat-value {
            color: #f5a623;
        }

        /* ── Table ──────────────────────────────────────── */
        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }

        thead th {
            background-color: #f7fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 16px;
            text-align: left;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #718096;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 16px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
            color: #2d3748;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f7fafc;
        }

        .serial-cell {
            font-family: 'IBM Plex Mono', monospace;
            font-size: 0.78rem;
            color: #718096;
        }

        .price-cell {
            font-family: 'IBM Plex Mono', monospace;
            font-weight: 600;
            color: #2d3748;
        }

        /* ── Status Badges ──────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
        }

        .badge-available {
            background-color: #c6f6d5;
            color: #22543d;
        }

        .badge-deployed {
            background-color: #bee3f8;
            color: #2a4a6b;
        }

        .badge-repair {
            background-color: #fed7d7;
            color: #742a2a;
        }

        /* ── Buttons ────────────────────────────────────── */
        .btn {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 5px;
            font-size: 0.85rem;
            font-weight: 600;
            font-family: 'IBM Plex Sans', sans-serif;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background-color: #f5a623;
            color: #1a1a2e;
        }

        .btn-edit {
            background-color: #4299e1;
            color: #ffffff;
            padding: 5px 12px;
            font-size: 0.78rem;
        }

        .btn-delete {
            background-color: #fc8181;
            color: #ffffff;
            padding: 5px 12px;
            font-size: 0.78rem;
        }

        .btn-back {
            background-color: #edf2f7;
            color: #4a5568;
        }

        /* ── Forms ──────────────────────────────────────── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 6px;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group select {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 0.9rem;
            font-family: 'IBM Plex Sans', sans-serif;
            color: #2d3748;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #f5a623;
            box-shadow: 0 0 0 3px rgba(245,166,35,0.15);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 24px;
        }

        /* ── Alert messages ─────────────────────────────── */
        .alert {
            padding: 12px 18px;
            border-radius: 5px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #38a169;
        }

        .alert-error {
            background-color: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #e53e3e;
        }

        /* ── Search bar ─────────────────────────────────── */
        .search-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .search-bar input {
            padding: 9px 14px;
            border: 1px solid #cbd5e0;
            border-radius: 5px;
            font-size: 0.88rem;
            font-family: 'IBM Plex Sans', sans-serif;
            width: 300px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus {
            border-color: #f5a623;
            box-shadow: 0 0 0 3px rgba(245,166,35,0.15);
        }

        /* ── Toolbar (above table) ──────────────────────── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* ── Responsive ─────────────────────────────────── */
        @media (max-width: 768px) {
            .stats-row { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .navbar { gap: 16px; padding: 0 16px; }
            .page-wrapper { padding: 20px 16px; }
        }

        @media (max-width: 480px) {
            .stats-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
    <a href="../assets/read.php" class="logo">Gear<span>Log</span></a>
    <a href="../assets/read.php" <?= basename($_SERVER['PHP_SELF']) === 'read.php' ? 'class="active"' : '' ?>>
        📋 All Assets
    </a>
    <a href="../assets/add.php" <?= basename($_SERVER['PHP_SELF']) === 'add.php' ? 'class="active"' : '' ?>>
        ➕ Add Asset
    </a>
</nav>

<div class="page-wrapper">