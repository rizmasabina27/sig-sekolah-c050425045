<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>{{ $sekolah->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-6">
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold">{{ $sekolah->nama }}</h1>
    <p class="text-gray-600">NPSN {{ $sekolah->npsn }} - {{ $sekolah->jenjang }} {{ $sekolah->status }}</p>
    <p class="mt-3">{{ $sekolah->alamat }}, {{ $sekolah->kecamatan }}</p>
    @if ($sekolah->profil)
        <p class="mt-3">Kepala sekolah: {{ $sekolah->profil->kepala_sekolah ?? '-' }}</p>
        <p>Akreditasi: {{ $sekolah->profil->akreditasi ?? '-' }}</p>
        <p>Siswa: {{ $sekolah->profil->jumlah_siswa ?? '-' }} | Guru: {{ $sekolah->profil->jumlah_guru ?? '-' }}</p>
        <p class="mt-3">{{ $sekolah->profil->deskripsi }}</p>
    @endif
    <a href="{{ url('/') }}" class="block mt-4 text-blue-700">Kembali ke peta</a>
</div>
</body>
</html>