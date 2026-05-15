<h1>Edit Nilai</h1>

<form action="/nilai/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

Nama Mahasiswa <br>
<input type="text" name="nama_mahasiswa" value="{{ $data->nama_mahasiswa }}"><br><br>

Mata Kuliah <br>
<input type="text" name="mata_kuliah" value="{{ $data->mata_kuliah }}"><br><br>

Nilai <br>
<input type="number" name="nilai" value="{{ $data->nilai }}"><br><br>

<button type="submit">Update</button>
</form>