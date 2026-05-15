<h1>Edit Jadwal</h1>

<form action="/jadwal/{{ $data->id }}" method="POST">
@csrf
@method('PUT')

Mata Kuliah <br>
<input type="text" name="mata_kuliah" value="{{ $data->mata_kuliah }}"><br><br>

Hari <br>
<input type="text" name="hari" value="{{ $data->hari }}"><br><br>

Jam <br>
<input type="text" name="jam" value="{{ $data->jam }}"><br><br>

Ruangan <br>
<input type="text" name="ruangan" value="{{ $data->ruangan }}"><br><br>

<button type="submit">Update</button>
</form>