<x-app-layout>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="p-5 bg-light rounded-3 shadow-sm">
                    <h1 class="display-5 fw-bold">Admin Dashboard</h1>
                    <p class="col-md-8 fs-4 text-muted">Selamat datang kembali! Silakan pilih menu manajemen di bawah ini untuk mengelola data aplikasi.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="card-title fw-bold text-primary mb-2">User Management</h3>
                            <p class="card-text text-muted">Kelola data pengguna, tambah admin baru, ubah informasi profil, atau hapus akun pengguna.</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('users.index') }}" class="btn btn-primary px-4 py-2 fw-semibold">Manage Users</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="card-title fw-bold text-success mb-2">Product Management</h3>
                            <p class="card-text text-muted">Kelola inventaris gudang, tambah data barang baru, perbarui harga, satuan, dan kode unik barang.</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-success px-4 py-2 fw-semibold">Manage Products</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>