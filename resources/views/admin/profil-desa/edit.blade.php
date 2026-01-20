<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>


    <h1>Edit Profil Desa</h1>

    <form action="{{ route('admin.profil-desa.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Desa</label><br>
        <input type="text" name="nama_desa" value="{{ $desa?->nama_desa }}"><br><br>

        <label>Sejarah</label><br>
        <textarea name="sejarah">{{ $desa?->sejarah }}</textarea><br><br>

        <label>Visi</label><br>
        <textarea name="visi">{{ $desa?->visi }}</textarea><br><br>

        <label>Misi</label><br>
        <textarea name="misi">{{ $desa?->misi }}</textarea><br><br>

        <label>Alamat</label><br>
        <input type="text" name="alamat" value="{{ $desa?->alamat }}"><br><br>

        <label>Kecamatan</label><br>
        <input type="text" name="kecamatan" value="{{ $desa?->kecamatan }}"><br><br>

        <label>Kabupaten</label><br>
        <input type="text" name="kabupaten" value="{{ $desa?->kabupaten }}"><br><br>

        <label>Provinsi</label><br>
        <input type="text" name="provinsi" value="{{ $desa?->provinsi }}"><br><br>

        <button type="submit">💾 Simpan</button>
    </form>

    <br>
    <a href="{{ route('admin.profil-desa.index') }}">⬅️ Kembali</a>

</body>

</html>
