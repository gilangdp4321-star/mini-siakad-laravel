<h1>Tambah Nilai</h1>

<form action="/nilai" method="POST">
@csrf

Nama Mahasiswa <br>
<input type="text" name="nama_mahasiswa"><br><br>

Mata Kuliah <br>
<input type="text" name="mata_kuliah"><br><br>

Nilai <br>
<input type="number" name="nilai"><br><br>

<button type="submit">Simpan</button>
</form>