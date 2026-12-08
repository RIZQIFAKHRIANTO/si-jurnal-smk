<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login &bull; SI Jurnal Mengajar SMK</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body { background: linear-gradient(135deg, #1e1b4b, #0f172a); min-height: 100vh; display: grid; place-items: center; }
        .login-card-body { border-radius: 16px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
    </style>
</head>
<body class="hold-transition login-page">
<div class="login-box" style="width: 400px;">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h3 class="font-weight-bold text-primary mb-0"><i class="fas fa-book-reader mr-2"></i>SI-JURNAL SMK</h3>
            <small class="text-muted">Agenda & Presensi Mengajar Digital Guru</small>
        </div>
        <div class="card-body login-card-body p-4">
            <p class="login-box-msg pb-2">Masukkan kredensial akun Anda</p>

            @if($errors->any())
                <div class="alert alert-danger py-2 px-3 small mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success py-2 px-3 small mb-3">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="post">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email Akun" value="{{ old('email') }}" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Kata Sandi" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <div class="row align-items-center mb-3">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember" class="font-weight-normal small">Ingat Saya</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block font-weight-bold">Masuk</button>
                    </div>
                </div>
            </form>

            <div class="mt-3 p-2 bg-light rounded border small">
                <strong>Demo Akun (Password: password123):</strong><br>
                &bull; Kurikulum: <code>kurikulum@smkn1bangil.sch.id</code><br>
                &bull; Kajur PPLG: <code>kajur.pplg@smkn1bangil.sch.id</code><br>
                &bull; Walas: <code>walas.pplg1@smkn1bangil.sch.id</code><br>
                &bull; Guru: <code>shobirin@smkn1bangil.sch.id</code>
            </div>
        </div>
    </div>
</div>
</body>
</html>
