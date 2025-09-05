@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
<h2 class="mb-3">Dashboard Sistem Iuran Desa</h2>
<p class="text-muted">Ringkasan data sistem iuran warga untuk bulan {{ date('F Y') }}</p>

<div class="row g-4 mb-4">
  <div class="col-lg-4 col-md-6 col-sm-12">
    <div class="card shadow-sm rounded">
      <div class="card-body">
        <h4 class="text-primary">{{ $total_rw }}</h4>
        <p class="text-muted mb-0">Total RW</p>
      </div>
    </div>
  </div>
  <div class="col-lg-4 col-md-6 col-sm-12">
    <div class="card shadow-sm rounded">
      <div class="card-body">
        <h4 class="text-success">{{ $total_rt }}</h4>
        <p class="text-muted mb-0">Total RT</p>
      </div>
    </div>
  </div>
  <div class="col-lg-4 col-md-6 col-sm-12">
    <div class="card shadow-sm rounded">
      <div class="card-body">
        <h4 class="text-info">{{ $total_warga }}</h4>
        <p class="text-muted mb-0">Jumlah Warga Aktif</p>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header">
    <h5 class="card-title mb-0">Grafik Pemasukan Iuran per RW (Bulan Ini)</h5>
  </div>
  <div class="card-body">
    @if(empty($chart_data))
      <div class="alert alert-warning text-center">Belum ada data pemasukan untuk bulan ini.</div>
    @else
      <canvas id="iuranChart" style="height: 300px;"></canvas>
    @endif
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('iuranChart')?.getContext('2d');
  if (ctx) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: {!! json_encode($chart_labels) !!},
        datasets: [{
          label: 'Iuran Terkumpul (Rp)',
          data: {!! json_encode($chart_data) !!},
          backgroundColor: 'rgba(67, 97, 238, 0.8)',
          borderColor: 'rgba(67, 97, 238, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value)
            }
          }
        }
      }
    });
  }
</script>
@endsection