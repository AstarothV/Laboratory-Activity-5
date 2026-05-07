<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Mono', monospace;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-attachment: fixed;
            color: #fff;
            padding: 40px 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 20% 50%, rgba(120, 40, 200, 0.15) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(0, 180, 255, 0.1) 0%, transparent 50%);
            pointer-events: none; z-index: 0;
        }

        .container {
            position: relative; z-index: 1;
            max-width: 1000px; margin: 0 auto;
        }

        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
            margin-bottom: 24px;
        }

        .badge {
            display: inline-block;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            font-size: 0.7rem;
            padding: 4px 12px;
            border-radius: 20px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Fraunces', serif;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: rgba(255,255,255,0.4);
            font-size: 0.78rem;
            margin-bottom: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        }

        .stat-number {
            font-family: 'Fraunces', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #a78bfa;
        }

        .stat-label {
            color: rgba(255,255,255,0.4);
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 4px;
        }

        .card-header {
            margin-bottom: 24px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            font-size: 0.82rem;
        }

        .info-row:last-child { border-bottom: none; }
        .info-label { color: rgba(255,255,255,0.4); }
        .info-value { color: #fff; }

        .logout-btn {
            display: inline-block;
            padding: 12px 28px;
            background: rgba(255,80,80,0.15);
            border: 1px solid rgba(255,80,80,0.3);
            color: #ff6b6b;
            border-radius: 10px;
            font-family: 'DM Mono', monospace;
            font-size: 0.82rem;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: rgba(255,80,80,0.25);
            transform: translateY(-1px);
        }

        /* Table Styles */
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 0.82rem;
        }
        .user-table th {
            text-align: left;
            color: rgba(255,255,255,0.4);
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .user-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .status-pill {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.65rem;
            font-weight: 500;
            text-transform: uppercase;
            background: rgba(255,255,255,0.1);
        }
        .status-active {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .status-inactive {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .action-btn {
            padding: 6px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.7rem;
            transition: all 0.2s ease;
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.8);
            margin-left: 4px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .action-btn:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            transform: translateY(-1px);
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="badge">Admin</div>
            <h1 style="display: flex; align-items: center; gap: 12px;"><i class="fas fa-shield-halved" style="color: #a78bfa;"></i> Admin Dashboard</h1>
            <p class="subtitle">Welcome back, <?= session()->get('username') ?></p>
        </div>

        <?php
            $allUsers = (isset($users) && is_iterable($users)) ? $users : [];
            $totalCount = count($allUsers);
            $adminCount = 0;

            if ($totalCount > 0) {
                foreach ($allUsers as $u) {
                    $uData = (array)$u;
                    // Use ?? '' to prevent "Undefined array key"
                    $role = $uData['role'] ?? '';
                    if (strtolower((string)$role) === 'admin') {
                        $adminCount++;
                    }
                }
            }
            $regularCount = $totalCount - $adminCount;
            ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $totalCount ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $adminCount ?></div>
                <div class="stat-label">Admins</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $regularCount ?></div>
                <div class="stat-label">Regular Users</div>
            </div>
        </div>

        <div class="card">
            <div class="info-row">
                <span class="info-label"><i class="fas fa-id-badge" style="margin-right: 8px;"></i> Logged in as</span>
                <span class="info-value" style="font-weight: 600;"><?= session()->get('username') ?></span>
            </div>
            <div class="info-row">
                <span class="info-label"><i class="fas fa-user-tag" style="margin-right: 8px;"></i> Role Access</span>
                <span class="info-value"><span class="badge" style="margin-bottom: 0; padding: 2px 10px;"><?= strtoupper(session()->get('role')) ?></span></span>
            </div>
            <div class="info-row" style="justify-content: flex-start; gap: 8px;">
                <span class="info-label" style="display: flex; align-items: center; white-space: nowrap; flex: none;">
                    <i class="fas fa-fingerprint" style="margin-right: 8px;"></i> Session ID:
                </span>
                <span class="info-value" style="font-size: 0.75rem; opacity: 0.5; font-family: 'DM Mono', monospace; flex: none;"><?= session_id() ?></span>
            </div>
            <a href="<?= site_url('auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt" style="width: 16px;"></i>
                Logout
            </a>
        </div>

        <!-- User Management Table -->
        <div class="card">
            <h2 style="font-family: 'Fraunces', serif; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;"><i class="fas fa-address-book" style="width: 24px;"></i> User Directory</h2>
            <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users) && is_array($users)): ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= esc($user['username']) ?></td>
                            <td><span style="opacity: 0.6;"><?= ucfirst(esc($user['role'])) ?></span></td>
                            <td>
                                <span class="status-pill <?= $user['status'] === 'active' ? 'status-active' : 'status-inactive' ?>">
                                    <?= esc($user['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                            <td style="text-align: right;">
                                <a href="<?= site_url('admin/toggle-status/'.$user['id']) ?>" class="action-btn">
                                    <i class="fas fa-sync" style="width: 14px; height: 14px;"></i> Toggle
                                </a>
                                <a href="<?= site_url('admin/delete-user/'.$user['id']) ?>" 
                                   class="action-btn" 
                                   style="color: #ff6b6b; border-color: rgba(255,107,107,0.2);"
                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="fas fa-trash" style="width: 14px; height: 14px;"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <?= view('partials/settings') ?>
</body>
</html>