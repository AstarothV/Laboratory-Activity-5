<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access Denied</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Mono', monospace;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            background-attachment: fixed;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(ellipse at 50% 50%, rgba(255, 80, 80, 0.1) 0%, transparent 50%);
            pointer-events: none; z-index: 0;
        }

        .card {
            position: relative; z-index: 1;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,80,80,0.2);
            border-radius: 20px;
            padding: 48px 40px;
            width: 400px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
        }

        .error-code {
            font-family: 'Fraunces', serif;
            font-size: 5rem;
            font-weight: 700;
            color: #ff6b6b;
            line-height: 1;
            margin-bottom: 8px;
        }

        h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        p {
            color: rgba(255,255,255,0.4);
            font-size: 0.78rem;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .back-btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #7c3aed, #4f46e5);
            color: white;
            border-radius: 10px;
            font-family: 'DM Mono', monospace;
            font-size: 0.82rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
        }

        .back-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.6);
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="error-code">403</div>
        <h2>Access Denied</h2>
        <p>You don't have permission to view this page. Please log in with the appropriate account.</p>
        <a href="<?= site_url('auth/login') ?>" class="back-btn">Back to Login</a>
    </div>
    <?= view('partials/settings') ?>
</body>
</html>