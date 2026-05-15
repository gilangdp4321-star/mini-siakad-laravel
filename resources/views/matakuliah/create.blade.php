<h1>Tambah Mata Kuliah</h1>

<form action="/matakuliah" method="POST">
    @csrf

    <label>Kode Mata Kuliah</label><br>
    <input type="text" name="kode"><br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama"><br><br>

    <label>Jumlah SKS</label><br>
    <input type="number" name="sks"><br><br>

    <button type="submit">Simpan</button>
</form>

<br>

<a href="/matakuliah">Kembali</a>