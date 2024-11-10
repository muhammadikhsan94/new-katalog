@extends('admin.layouts.app')
@include('__partial.select2')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus"></i> Ubah Unit</h3>
                <div class="card-tools">
                    <a href="{{ route('unit.index') }}" class="btn btn-sm btn-pill btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
            <form action="{{ route('unit.update', $data->id) }}" method="POST">
                @csrf
                {{ method_field('PATCH') }}
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Nama Unit</label>
                        <input type="text" name="name" class="form-control{{ $errors->has('nama') ? ' is-invalid' : '' }}" value="{{ old('nama', $data->name) }}" placeholder="Masukkan nama unit" required>
                        @if ($errors->has('nama'))
                            <span class="invalid-feedback">{{ $errors->first('nama') }}</span>
                        @endif
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Update Unit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
