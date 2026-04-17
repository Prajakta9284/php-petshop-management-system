<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/functions.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: Arial, sans-serif;
            color: #1f2937;
        }

        a {
            text-decoration: none;
        }

        .main-navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 18px rgba(0,0,0,0.06);
            padding: 12px 0;
        }

        .navbar-brand {
            font-size: 26px;
            font-weight: 800;
            color: #2563eb !important;
        }

        .navbar-brand span {
            color: #10b981;
        }

        .nav-link {
            color: #374151 !important;
            font-weight: 600;
            margin-left: 10px;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #2563eb !important;
        }

        .nav-btn {
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .page-section {
            min-height: 70vh;
        }

        .badge-cart {
            background: #ef4444;
            color: white;
            font-size: 11px;
            padding: 4px 7px;
            border-radius: 50px;
            position: relative;
            top: -8px;
            left: -4px;
        }
    </style>
</head>
<body>

<?php include(__DIR__ . '/navbar.php'); ?>

<div class="page-section">