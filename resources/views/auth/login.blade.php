<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PinjamAlat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f4ff;
        }
        /* Left panel */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #6d28d9 0%, #4f46e5 50%, #2563eb 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            top: -80px; left: -80px;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -60px; right: -60px;
        }
        .left-content { position: relative; z-index: 1; text-align: center; }
        .left-content h2 { font-size: 28px; font-weight: 800; color: #fff; margin-bottom: 12px; }
        .left-content p  { font-size: 14px; color: rgba(255,255,255,0.75); line-height: 1.7; max-width: 280px; }

        /* Right panel */
        .right-panel {
            width: 420px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
        }
        .form-wrap { width: 100%; }
        .logo-wrap {
            display: flex; align-items: center; gap: 10px; margin-bottom: 32px;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg,#7c3aed,#2563eb);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 12px rgba(124,58,237,0.3);
        }
        .form-title { font-size: 22px; font-weight: 800; color: #111827; margin-bottom: 4px; }
        .form-sub   { font-size: 13px; color: #6b7280; margin-bottom: 28px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        input[type=text], input[type=password] {
            width: 100%; border: 1.5px solid #e5e7eb; border-radius: 10px;
            padding: 10px 14px; font-size: 13.5px; font-family: inherit;
            outline: none; transition: all 0.15s; margin-bottom: 16px;
            color: #111827;
        }
        input:focus { border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124,58,237,0.1); }
        .btn-login {
            width: 100%; background: linear-gradient(135deg,#7c3aed,#2563eb);
            color: #fff; border: none; border-radius: 10px;
            padding: 12px; font-size: 14px; font-weight: 700;
            cursor: pointer; font-family: inherit;
            box-shadow: 0 4px 14px rgba(124,58,237,0.35);
            transition: all 0.15s;
        }
        .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }
        .error-box {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #b91c1c; padding: 10px 14px; border-radius: 8px;
            font-size: 13px; margin-bottom: 16px;
        }
        .hint { font-size: 12px; color: #9ca3af; text-align: center; margin-top: 20px; }

        @media (max-width: 700px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; }
        }
    </style>
</head>
<body>

{{-- Left Illustration Panel --}}
<div class="left-panel">
    <div class="left-content">
        {{-- SVG Ilustrasi --}}
        <svg width="220" height="200" viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="margin-bottom:28px;">
            <!-- Rak/shelf -->
            <rect x="20" y="140" width="180" height="10" rx="5" fill="rgba(255,255,255,0.3)"/>
            <rect x="20" y="90" width="180" height="8" rx="4" fill="rgba(255,255,255,0.2)"/>
            <!-- Alat di rak bawah -->
            <rect x="35" y="110" width="28" height="30" rx="6" fill="rgba(255,255,255,0.25)"/>
            <rect x="40" y="115" width="18" height="4" rx="2" fill="rgba(255,255,255,0.5)"/>
            <rect x="40" y="122" width="14" height="4" rx="2" fill="rgba(255,255,255,0.4)"/>
            <rect x="40" y="129" width="16" height="4" rx="2" fill="rgba(255,255,255,0.3)"/>
            <!-- Laptop -->
            <rect x="80" y="108" width="40" height="28" rx="4" fill="rgba(255,255,255,0.3)"/>
            <rect x="84" y="112" width="32" height="20" rx="2" fill="rgba(255,255,255,0.15)"/>
            <rect x="75" y="136" width="50" height="4" rx="2" fill="rgba(255,255,255,0.2)"/>
            <!-- Kamera -->
            <rect x="140" y="112" width="36" height="24" rx="6" fill="rgba(255,255,255,0.25)"/>
            <circle cx="158" cy="124" r="8" fill="rgba(255,255,255,0.15)"/>
            <circle cx="158" cy="124" r="5" fill="rgba(255,255,255,0.25)"/>
            <rect x="148" y="108" width="12" height="6" rx="3" fill="rgba(255,255,255,0.3)"/>
            <!-- Alat di rak atas -->
            <rect x="35" y="60" width="22" height="26" rx="5" fill="rgba(255,255,255,0.2)"/>
            <circle cx="46" cy="73" r="7" fill="rgba(255,255,255,0.15)"/>
            <circle cx="46" cy="73" r="4" fill="rgba(255,255,255,0.25)"/>
            <rect x="75" y="62" width="30" height="24" rx="5" fill="rgba(255,255,255,0.2)"/>
            <rect x="80" y="67" width="20" height="3" rx="1.5" fill="rgba(255,255,255,0.4)"/>
            <rect x="80" y="73" width="15" height="3" rx="1.5" fill="rgba(255,255,255,0.3)"/>
            <rect x="80" y="79" width="18" height="3" rx="1.5" fill="rgba(255,255,255,0.3)"/>
            <!-- Orang kecil -->
            <circle cx="175" cy="55" r="10" fill="rgba(255,255,255,0.35)"/>
            <rect x="168" y="67" width="14" height="20" rx="5" fill="rgba(255,255,255,0.25)"/>
            <rect x="162" y="69" width="8" height="3" rx="1.5" fill="rgba(255,255,255,0.3)"/>
            <rect x="178" y="69" width="8" height="3" rx="1.5" fill="rgba(255,255,255,0.3)"/>
            <!-- Clipboard di tangan -->
            <rect x="183" y="65" width="14" height="18" rx="3" fill="rgba(255,255,255,0.4)"/>
            <rect x="186" y="69" width="8" height="2" rx="1" fill="rgba(255,255,255,0.6)"/>
            <rect x="186" y="73" width="6" height="2" rx="1" fill="rgba(255,255,255,0.5)"/>
            <rect x="186" y="77" width="7" height="2" rx="1" fill="rgba(255,255,255,0.5)"/>
            <!-- Bintang dekorasi -->
            <circle cx="30" cy="40" r="3" fill="rgba(255,255,255,0.4)"/>
            <circle cx="195" cy="30" r="2" fill="rgba(255,255,255,0.3)"/>
            <circle cx="60" cy="25" r="2" fill="rgba(255,255,255,0.3)"/>
            <circle cx="140" cy="45" r="2.5" fill="rgba(255,255,255,0.25)"/>
        </svg>

        <h2>Sistem Peminjaman Alat</h2>
        <p>Kelola peminjaman alat dengan mudah, cepat, dan terorganisir 🚀</p>

        <div style="display:flex;gap:16px;margin-top:28px;justify-content:center;">
            <div style="background:rgba(255,255,255,0.15);border-radius:12px;padding:12px 18px;text-align:center;">
                <p style="font-size:20px;font-weight:800;color:#fff;">8+</p>
                <p style="font-size:11px;color:rgba(255,255,255,0.7);">Jenis Alat</p>
            </div>
            <div style="background:rgba(255,255,255,0.15);border-radius:12px;padding:12px 18px;text-align:center;">
                <p style="font-size:20px;font-weight:800;color:#fff;">3</p>
                <p style="font-size:11px;color:rgba(255,255,255,0.7);">Role Pengguna</p>
            </div>
            <div style="background:rgba(255,255,255,0.15);border-radius:12px;padding:12px 18px;text-align:center;">
                <p style="font-size:20px;font-weight:800;color:#fff;">24/7</p>
                <p style="font-size:11px;color:rgba(255,255,255,0.7);">Akses Sistem</p>
            </div>
        </div>
    </div>
</div>

{{-- Right Form Panel --}}
<div class="right-panel">
    <div class="form-wrap">
        <div class="logo-wrap">
            <div class="logo-icon">
                <i class="fa-solid fa-wrench" style="color:#fff;font-size:16px;"></i>
            </div>
            <span style="font-size:18px;font-weight:800;color:#111827;">PinjamAlat</span>
        </div>

        <p class="form-title">Selamat Datang! 👋</p>
        <p class="form-sub">Masuk ke akun Anda untuk melanjutkan</p>

        @if($errors->any())
            <div class="error-box">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username') }}"
                placeholder="Masukkan username" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <button type="submit" class="btn-login">Masuk →</button>
        </form>

        <p class="hint">💡 Demo: admin / password</p>
    </div>
</div>

</body>
</html>
