<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Student Management'; ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; color: #333; }

        /* Navbar */
        nav { background: #fff; border-bottom: 1px solid #ddd; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-weight: bold; font-size: 18px; color: #333; text-decoration: none; }
        nav .links { display: flex; gap: 16px; align-items: center; }
        nav .links a { color: #555; text-decoration: none; font-size: 14px; }
        nav .links a:hover { color: #000; }
        nav .links .user { color: #2e7d32; font-weight: 600; font-size: 14px; }

        /* Layout */
        .container { max-width: 800px; margin: 32px auto; padding: 0 16px; }

        /* Card */
        .card { background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 24px; }
        .card h2 { font-size: 20px; margin-bottom: 16px; }

        /* Forms */
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px; color: #555; }
        .form-group input { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .form-group input:focus { outline: none; border-color: #4a90d9; }

        /* Buttons */
        .btn { display: inline-block; padding: 8px 16px; border: none; border-radius: 4px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #4a90d9; color: #fff; }
        .btn-primary:hover { background: #3a7bc8; }
        .btn-danger { background: #d9534f; color: #fff; padding: 5px 12px; font-size: 13px; }
        .btn-danger:hover { background: #c9302c; }
        .btn-success { background: #5cb85c; color: #fff; }
        .btn-success:hover { background: #4cae4c; }

        /* Alerts */
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; font-size: 14px; }
        .alert-danger { background: #fce4e4; border: 1px solid #f5c6cb; color: #a94442; }
        .alert-success { background: #dff0d8; border: 1px solid #d0e9c6; color: #3c763d; }

        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th { background: #f9f9f9; text-align: left; padding: 10px; font-size: 13px; border-bottom: 2px solid #ddd; color: #555; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 14px; }

        /* Helpers */
        .text-center { text-align: center; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mb-2 { margin-bottom: 16px; }
        .row-between { display: flex; justify-content: space-between; align-items: center; }
        a.link { color: #4a90d9; text-decoration: none; }
        a.link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<nav>
    <a href="<?php echo BASE_URL; ?>" class="brand">Student Management</a>
    <div class="links">
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="user"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="<?php echo BASE_URL; ?>student/index">Students</a>
            <a href="<?php echo BASE_URL; ?>student/create">Add Student</a>
            <a href="<?php echo BASE_URL; ?>user/logout">Logout</a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>user/login">Login</a>
            <a href="<?php echo BASE_URL; ?>user/register">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
