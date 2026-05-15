<h1>Data Jadwal</h1>

<a href="/jadwal/create">Tambah Jadwal</a>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Mata Kuliah</th>
    <th>Hari</th>
    <th>Jam</th>
    <th>Ruangan</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->mata_kuliah }}</td>
<td>{{ $d->hari }}</td>
<td>{{ $d->jam }}</td>
<td>{{ $d->ruangan }}</td>
<td>

<a href="/jadwal/{{ $d->id }}/edit">Edit</a>

<form action="/jadwal/{{ $d->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button type="submit">Hapus</button>
</form>

</td>
</tr>
@endforeach

</table>