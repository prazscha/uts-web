<x-app-layout>
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Welcome to Our Website</h1>
                <p class="col-md-8 fs-4">Ini adalah halaman Home utama yang bersifat publik.</p>
                <a href="{{ route('login') }}" class="btn btn-dark btn-lg">Go to Admin Login</a>
            </div>
        </div>
    </div>
</x-app-layout>