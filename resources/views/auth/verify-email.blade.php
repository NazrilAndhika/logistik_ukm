<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Logistik UKM Badminton</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            width: 100%;
            max-width: 450px; /* Sedikit lebih lebar untuk teks yang panjang */
        }
        .logo-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            background-color: white;
            padding: 35px 30px;
            border: 1px solid #eaeaea;
        }
        .btn-custom {
            background-color: #172a53;
            border-color: #172a53;
            border-radius: 8px;
            padding: 10px 20px;
        }
        .btn-custom:hover {
            background-color: #0f1c38;
            border-color: #0f1c38;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="login-wrapper">
        <div class="logo-container">
            <img src="{{ asset('img/logo-ukm.png') }}" alt="Logo UKM Badminton" width="90" class="mb-3">
            <h4 class="fw-bold mb-1" style="color: #172a53;">UKM Badminton</h4>
        </div>

        <div class="login-card">
            <h5 class="fw-bold mb-3" style="color: #172a53;">Verifikasi Email Anda</h5>
            <p class="text-secondary mb-4" style="font-size: 0.9rem; line-height: 1.6;">
                Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan ke email Anda. Jika Anda tidak menerima email tersebut, kami akan dengan senang hati mengirimkan ulang.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="font-size: 0.85rem;">
                    Tautan verifikasi yang baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mt-4">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-custom text-white fw-bold" style="font-size: 0.9rem;">
                        Kirim Ulang Tautan
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger text-decoration-none fw-semibold" style="font-size: 0.9rem;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>