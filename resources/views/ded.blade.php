<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
</head>

<body>
    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    {{-- Alert error umum --}}
    @if (session('error'))
        <div style="color: red;">{{ session('error') }}</div>
    @endif

    {{-- Alert error validasi --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="container login-container d-flex justify-content-center align-items-center">
        <div class="row w-75 shadow-lg card overflow-hidden">

            <!-- Bagian Gambar -->
            <div class="col-md-6 login-image d-none d-md-block">
                <img  src="" alt="" style="width:150px;">
            </div>
                
            <!-- Bagian Form -->
            <div class="col-md-6 p-5 bg-white">
                <h2 class="text-center mb-4">Login</h2>
                <form action="{{ Route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" placeholder="Masukkan email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan password"
                            required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    <div class="text-center mt-3">
                        <small>Belum punya akun? <a href="">Daftar</a></small>
                    </div>
                </form>
            </div>

        </div>
    </div>
</body>

</html>
