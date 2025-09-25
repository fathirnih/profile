<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Siswa</title>
  <link href="https://cdn.jsdelivr.net/gh/creativetimofficial/argon-dashboard/assets/css/argon-dashboard.min.css" rel="stylesheet">
</head>
<body class="bg-default">

<div class="main-content">
  <div class="container mt-4">
    <h2>Profil Siswa</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow border-0">
      <div class="card-body text-center">

        {{-- Foto Profil --}}
        <img src="{{ $user->foto ? asset('storage/' . $user->foto) : 'https://via.placeholder.com/150' }}"
             alt="Foto Profil"
             class="rounded-circle mb-3"
             width="150" height="150">

        {{-- Form Update --}}
        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Ganti Foto --}}
          <div class="mb-3 text-start">
            <label for="foto" class="form-label">Ganti Foto Profil</label>
            <input type="file" name="foto" id="foto" class="form-control">
          </div>
           {{-- Form Hapus (Pisah dari update) --}}
      


          {{-- Nama --}}
          <div class="mb-3 text-start">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name" class="form-control"
                   value="{{ Auth::user()->name }}" required>
          </div>

          {{-- Email --}}
          <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="{{ Auth::user()->email }}" required>
          </div>

          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
         <form action="{{ route('profil.destroy') }}" method="POST" 
      onsubmit="return confirm('Yakin mau reset profil ini?')" class="mt-3">
  @csrf
  <button type="submit" class="btn btn-warning">Reset Profil</button>
</form>

       

      </div>
    </div>
  </div>
</div>

</body>
</html>
