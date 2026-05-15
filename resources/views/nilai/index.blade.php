<h1>Data Nilai</h1>

<a href="/nilai/create">Tambah Nilai</a>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Mahasiswa</th>
    <th>Mata Kuliah</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->nama_mahasiswa }}</td>
<td>{{ $d->mata_kuliah }}</td>
<td>{{ $d->nilai }}</td>
<td>
<a href="/nilai/{{ $d->id }}/edit">Edit</a>

<form action="/nilai/{{ $d->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">Hapus</button>
</form>

</td>
</tr>
@endforeach

</table>