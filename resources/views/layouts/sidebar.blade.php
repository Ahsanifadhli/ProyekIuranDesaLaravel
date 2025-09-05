<div id="sidebar-wrapper" class="bg-dark text-white p-3">
  <div class="text-center mb-4">
    <img src="https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=4361ee&color=fff"
         alt="Foto Profil"
         class="img-fluid rounded-circle mb-2"
         style="width: 80px; height: 80px; object-fit: cover; border: 3px solid #0d6efd;">
    <h6 class="mb-0">{{ $name }}</h6>
    <small class="text-white-50">Admin</small>
    <div class="mt-2">
      <a href="#" class="btn btn-sm btn-outline-light"><i class="fas fa-edit me-1"></i>Edit Profil</a>
    </div>
  </div>
  <hr>
  <a href="/dashboard" class="d-block text-white mb-2"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
  <a href="#" class="d-block text-white mb-2"><i class="fas fa-users-cog me-2"></i>Manajemen Pengguna</a>
  <a href="#" class="d-block text-white mb-2"><i class="fas fa-map-marked-alt me-2"></i>Manajemen Wilayah</a>
  <a href="#" class="d-block text-white mb-2"><i class="fas fa-file-invoice-dollar me-2"></i>Laporan Keuangan</a>
  <a href="#" class="d-block text-white mb-2"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>