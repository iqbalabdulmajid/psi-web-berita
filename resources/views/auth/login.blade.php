<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PSI Admin</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { psi: { red: '#DA251D', dark: '#9B1B15' } } } }
        }
    </script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo-psi2.png') }}" alt="Logo PSI" class="h-16 mx-auto mb-4">
            <h2 class="text-2xl font-bold text-gray-800">Admin Login</h2>
            <p class="text-sm text-gray-500">Silakan login untuk masuk ke panel admin</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email"
                    class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none"
                    placeholder="admin@psi.id" required value="admin@psi.id">
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none"
                    placeholder="••••••••" required value="password">
            </div>

            <button type="submit"
                class="w-full bg-psi-red text-white py-2 px-4 rounded hover:bg-psi-dark transition font-semibold">
                Masuk
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="{{ url('/') }}" class="text-sm text-psi-red hover:underline">&larr; Kembali ke Beranda</a>
        </div>
    </div>

    <script>
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#DA251D'
            });
        @endif
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#DA251D'
            });
        @endif
    </script>
</body>

</html>