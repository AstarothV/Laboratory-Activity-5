<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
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
            background: radial-gradient(ellipse at 20% 50%, rgba(0, 180, 255, 0.12) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(120, 40, 200, 0.1) 0%, transparent 50%);
            pointer-events: none; z-index: 0;
        }

        .container {
            position: relative; z-index: 1;
            max-width: 800px; margin: 0 auto;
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
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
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

        .notice {
            background: rgba(14, 165, 233, 0.1);
            border: 1px solid rgba(14, 165, 233, 0.25);
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 24px;
        }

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

        /* New Feature Styles */
        .user-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .activity-item {
            padding: 12px;
            border-left: 2px solid #0ea5e9;
            background: rgba(255,255,255,0.03);
            margin-bottom: 10px;
            border-radius: 0 8px 8px 0;
        }

        .activity-date {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.3);
            display: block;
        }

        .activity-text {
            font-size: 0.8rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 640px) {
            body { padding: 20px 15px; }
            
            .user-grid {
                grid-template-columns: 1fr;
            }

            .card { padding: 24px; }

            h1 { font-size: 1.8rem; }

            .info-row { font-size: 0.75rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="badge">User</div>
            <h1 style="display: flex; align-items: center; gap: 12px;"><i class="fas fa-th-large" style="color: #0ea5e9;"></i> User Dashboard</h1>
            <p class="subtitle">Welcome back, <?= session()->get('username') ?></p>
        </div>

        <div class="user-grid">
            <div class="card" style="margin-bottom: 0;">
                <h3 style="font-family: 'Fraunces', serif; font-size: 1rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-shield-alt" style="width: 18px;"></i> Account Overview</h3>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value" style="color: #10b981;">● Active</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Member Since</span>
                    <span class="info-value"><?= date('M Y') ?></span>
                </div>
            </div>
            
        <div class="card" style="margin-bottom: 0;">
                <h3 style="font-family: 'Fraunces', serif; font-size: 1rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-lock" style="width: 18px;"></i> Security</h3>
                <div class="info-row">
                    <span class="info-label">Last Login</span>
                    <span class="info-value">Just now</span>
                </div>
                <div class="info-row">
                    <span class="info-label">2FA Status</span>
                    <span class="info-value" style="opacity: 0.5;">Disabled</span>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-family: 'Fraunces', serif; font-size: 1rem; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-server" style="width: 18px;"></i> Session Information</h3>
            <div class="info-row">
                <span class="info-label">Session ID</span>
                <span class="info-value" style="font-size: 0.75rem; word-break: break-all;"><?= session_id() ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">User ID</span>
                <span class="info-value"><?= session()->get('user_id') ?? 'N/A' ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Session Started</span>
                <span class="info-value"><?= date('M d, Y H:i:s') ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">IP Address</span>
                <span class="info-value"><?= request()->getIPAddress() ?></span>
            </div>
        </div>

        <div class="card">
            <h3 style="font-family: 'Fraunces', serif; font-size: 1.1rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-clock" style="width: 20px;"></i> Recent Activity</h3>
            <div class="activity-item">
                <span class="activity-date">Today at <?= date('H:i') ?></span>
                <span class="activity-text">Successful login from IP: <?= request()->getIPAddress() ?></span>
            </div>
            <div class="activity-item" style="border-left-color: rgba(255,255,255,0.1);">
                <span class="activity-date">Yesterday</span>
                <span class="activity-text">Profile information updated</span>
            </div>
        </div>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <a href="<?= site_url('auth/logout') ?>" class="logout-btn">
                <i class="fas fa-sign-out-alt" style="width: 16px;"></i>
                Logout
            </a>
        </div>
    </div>
    <?= view('partials/settings') ?>
</body>
</html>