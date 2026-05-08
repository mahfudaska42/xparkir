<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir - Template Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: #0f172a;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            text-align: center;
            padding: 40px;
            background: #1e293b;
            border-radius: 24px;
            border: 1px solid #334155;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h1 {
            margin-bottom: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #818cf8, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .role-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .role-card {
            padding: 24px;
            border-radius: 16px;
            background: #0f172a;
            border: 1px solid #334155;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
        }

        .role-card:hover {
            transform: translateY(-8px);
            border-color: #6366f1;
            background: #1e293b;
        }

        .role-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
            display: block;
        }

        .role-name {
            font-weight: 600;
            font-size: 1.125rem;
        }
    </style>
</head>

<body>
    <div class="container fade-in">
        <h1>Pilih Dashboard Template</h1>
        <div class="role-grid">
            <a href="<?= base_url('dashboard?role=Admin') ?>" class="role-card">
                <span class="role-icon">🛡️</span>
                <span class="role-name">Admin</span>
            </a>
            <a href="<?= base_url('dashboard?role=Petugas') ?>" class="role-card">
                <span class="role-icon">🔧</span>
                <span class="role-name">Petugas</span>
            </a>
            <a href="<?= base_url('dashboard?role=Owner') ?>" class="role-card">
                <span class="role-icon">💼</span>
                <span class="role-name">Owner</span>
            </a>
        </div>
        <p style="margin-top: 32px; color: #94a3b8; font-size: 0.875rem;">Template ini disesuaikan dengan fitur yang
            diminta.</p>
    </div>
</body>

</html>