<h1>Tambah Jadwal</h1>

<form action="/jadwal" method="POST">
@csrf

Mata Kuliah <br>
<input type="text" name="mata_kuliah"><br><br>

Hari <br>
<input type="text" name="hari"><br><br>

Jam <br>
<input type="text" name="jam"><br><br>

Ruangan <br>
<input type="text" name="ruangan"><br><br>

<button type="submit">Simpan</button>
</form>