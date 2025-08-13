<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>{{ config('app.name') }}</title>

  <!-- Tailwind CSS (CDN) + Flowbite + Icons -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.1/dist/flowbite.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    html,body{font-family: 'Poppins', sans-serif;}
    .glass{ backdrop-filter: blur(8px); background: rgba(255,255,255,.7); }
    .gradient{ background: linear-gradient(135deg,#2563eb 0%,#22c55e 100%); }
  </style>
</head>
<body class="bg-slate-100">
  <!-- Navbar -->
  <nav class="gradient text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl bg-white/20 grid place-content-center shadow">
          <i class='bx bxs-graduation text-2xl'></i>
        </div>
        <div>
          <div class="text-lg font-semibold leading-tight">SD NEGERI 060862 MEDAN TIMUR</div>
          <div class="text-xs opacity-90">Sistem Prediksi Kelulusan (SVM)</div>
        </div>
      </div>
      <div class="hidden md:flex items-center gap-6 text-sm">
        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
        <a href="{{ route('training.index') }}" class="hover:underline">Data Latih</a>
        <a href="{{ route('predict.index') }}" class="hover:underline">Prediksi</a>
        <a target="_blank" href="https://maps.google.com/?q=SD+NEGERI+060862+Medan+Timur" class="hover:underline">Lokasi</a>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <header class="bg-[url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1400&auto=format&fit=crop')] bg-cover bg-center">
    <div class="max-w-7xl mx-auto px-4 py-10">
      <div class="glass rounded-3xl p-6 md:p-10 shadow-xl">
        <h1 class="text-2xl md:text-3xl font-semibold text-slate-800">
          Prediksi Kelulusan Siswa Berbasis SVM
        </h1>
        <p class="text-slate-600 mt-2">
          Gunakan data raport, aktivitas ekstrakurikuler, dan kehadiran untuk memprediksi status kelulusan secara cepat, akurat, dan elegan.
        </p>
      </div>
    </div>
  </header>

  <!-- Content -->
  <main class="max-w-7xl mx-auto px-4 py-8">
    @if (session('ok'))
      <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl">{{ session('ok') }}</div>
    @endif
    @if (session('err'))
      <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl">{{ session('err') }}</div>
    @endif

    @yield('content')
  </main>

  <footer class="py-8 text-center text-sm text-slate-500">
    © {{ date('Y') }} SDN 060862 Medan Timur — SVM Kelulusan. Create By Cindy Angeline Situmeang.
  </footer>
</body>
</html>
