<form action="{{ route('unit.destroy', $data->id) }}" method="post">
    {{ csrf_field() }}
    {{ method_field('DELETE') }}
    <a class="btn btn-xs btn-primary" href="{{ route('unit.edit', $data->id) }}"><i class="fas fa-edit"></i> Ubah</a>
    <button class="btn btn-xs btn-danger" type="submit" onclick="return confirm('Yakin ingin menghapus data?')"><i class="fas fa-trash-alt"></i> Hapus</button>
</form>
