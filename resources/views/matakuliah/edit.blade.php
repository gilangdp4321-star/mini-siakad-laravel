<h1>Edit Mata Kuliah</h1>

<form action="/matakuliah/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Kode Mata Kuliah</label><br>
    <input type="text" name="kode" value="{{ $data->kode }}"><br><br>

    <label>Nama Mata Kuliah</label><br>
    <input type="text" name="nama" value="{{ $data->nama }}"><br><br>

    <label>Jumlah SKS</label><br>
    <input type="number" name="sks" value="{{ $data->sks }}"><br><br>

    <button type="submit">Update</button>
</form>

<br>

<a href="/matakuliah">Kembali</a>