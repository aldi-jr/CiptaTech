<h2>Edit Anggota</h2>

<form action="{{ route('it_support.update', $data['id']) }}" method="POST">
    @csrf
    
    <label>Nama</label>
    <input type="text" name="nama" value="{{ $data['nama'] }}" required>

    <label>Jabatan</label>
    <input type="text" name="jabatan" value="{{ $data['jabatan'] }}" required>

    <button type="submit">Update</button>
</form>
