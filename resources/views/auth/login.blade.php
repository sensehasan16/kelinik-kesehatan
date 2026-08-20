<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Klinik Kesehatan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        * { font-family: 'Poppins', sans-serif; }

        body.login-page {
            background: none !important;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-cover {
            position: fixed;
            inset: 0;
            background-image: url('/images/12345.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: blur(5px) brightness(0.55);
            transform: scale(1.05);
            z-index: 0;
        }

        .login-box {
            position: relative;
            z-index: 10;
            width: 420px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .card {
            border-radius: 20px !important;
            border: 1px solid rgba(255,255,255,0.25) !important;
            background: rgba(255,255,255,0.15) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4) !important;
        }

        .card-body { padding: 2rem !important; }

        .form-control {
            border-radius: 10px !important;
            border: 1px solid rgba(255,255,255,0.35) !important;
            background: rgba(255,255,255,0.2) !important;
            color: #fff !important;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.6) !important; }

        .form-control:focus {
            background: rgba(255,255,255,0.28) !important;
            border-color: rgba(255,255,255,0.6) !important;
            box-shadow: none !important;
            color: #fff !important;
        }

        .input-group-text {
            background: rgba(255,255,255,0.2) !important;
            border: 1px solid rgba(255,255,255,0.35) !important;
            border-left: none !important;
            border-radius: 0 10px 10px 0 !important;
            color: rgba(255,255,255,0.8) !important;
        }

        .btn-login {
            background: linear-gradient(90deg, #4e73df, #667eea) !important;
            border: none !important;
            border-radius: 10px !important;
            font-weight: 600 !important;
            padding: 0.75rem !important;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 20px rgba(78,115,223,0.5) !important;
            transition: all 0.3s ease !important;
            color: #fff !important;
        }

        .btn-login:hover { transform: translateY(-2px); }
        .label-text { color: rgba(255,255,255,0.9); font-size: 0.85rem; font-weight: 500; }
    </style>
</head>
<body class="hold-transition login-page">

    {{-- Layer Background Blur --}}
    <div class="bg-cover"></div>

    <div class="login-box">
        <div class="login-logo">
            <i class="fas fa-clinic-medical" style="color:#667eea;font-size:2.8rem"></i>
            <h4 style="color:#fff;font-weight:700;margin-top:8px;text-shadow:0 2px 10px rgba(0,0,0,0.4)">
                Klinik Kesehatan
            </h4>
            <p style="color:rgba(255,255,255,0.65);font-size:0.85rem;margin:0">
                Sistem Informasi Manajemen Klinik
            </p>
        </div>

        <div class="card">
            <div class="card-body">
                <p class="text-center mb-4" style="color:rgba(255,255,255,0.8);font-size:0.88rem">
                    Masukkan kredensial Anda untuk melanjutkan
                </p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="form-group mb-3">
                        <label class="label-text"><i class="fas fa-envelope me-1"></i> Email</label>
                        <div class="input-group">
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Masukkan email"
                                   value="{{ old('email') }}" autofocus>
                            <div class="input-group-append">
                                <div class="input-group-text"><i class="fas fa-envelope"></i></div>
                            </div>
                        </div>
                        @error('email')
                            <small style="color:#ffb3b3">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label class="label-text"><i class="fas fa-lock me-1"></i> Password</label>
                        <div class="input-group">
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password">
                            <div class="input-group-append">
                                <div class="input-group-text"><i class="fas fa-lock"></i></div>
                            </div>
                        </div>
                        @error('password')
                            <small style="color:#ffb3b3">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-login btn-block">
                        <i class="fas fa-sign-in-alt me-2"></i> Login Sekarang
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center mt-3" style="color:rgba(255,255,255,0.45);font-size:0.78rem">
            Crafted by Sense Hasan Ananditya
        </p>
    </div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>