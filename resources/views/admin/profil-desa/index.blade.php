<!DOCTYPE html>
<html>
<head>
    <title>Admin - Profil Desa</title>
</head>
<body>

<h1>Profil Desa</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8">
<tr>
        <th>Nama Desa</th>
        <td>{{ $desa?->nama_desa }}</td>
    </tr>
    <tr>
        <th>Alamat</th>
        <td>{{ $desa?->alamat }}</td>
    </tr>
    <tr>
        <th>Kecamatan</th>
        <td>{{ $desa?->kecamatan }}</td>
    </tr>
    <tr>
        <th>Kabupaten</th>
        <td>{{ $desa?->kabupaten }}</td>
    </tr>
    <tr>
        <th>Provinsi</th>
        <td>{{ $desa?->provinsi }}</td>
    </tr>
</table>

<br>
<a href="{{ route('admin.profil-desa.edit') }}">✏️ Edit Profil Desa</a>

</body>
</html>
