<h1>Data Mata Kuliah</h1>

<a href="/matakuliah/create">Tambah Data</a>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>Nama</th>
    <th>SKS</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->kode }}</td>
    <td>{{ $d->nama }}</td>
    <td>{{ $d->sks }}</td>
    <td>

        <a href="/matakuliah/{{ $d->id }}/edit">Edit</a>

        <form action="/matakuliah/{{ $d->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>

    </td>
</tr>
@endforeach

</table>