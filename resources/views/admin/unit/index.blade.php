@extends('admin.layouts.app')
@include('__partial.datatable')

@section('content_admin')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Unit</h3>
                <div class="card-tools">
                    <a href="{{ route('unit.create') }}" class="btn btn-sm btn-pill btn-primary"><i class="fas fa-plus"></i> Tambah Unit</a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-icon alert-success alert-dismissible" role="alert">
                        <i class="fe fe-check mr-2" aria-hidden="true"></i>
                        <button type="button" class="close" data-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-icon alert-danger alert-dismissible" role="alert">
                        <i class="fe fe-info mr-2" aria-hidden="true"></i>
                        <button type="button" class="close" data-dismiss="alert"></button>
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="table-data" style="width: 100% !important">
                        <thead>
                            <tr>
                                <th>No. </th>
                                <th>Nama</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $no=>$item)
                                <tr>
                                    <td>{{ $no+1 }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                              Action
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                <a class="dropdown-item" href="{{ route('unit.show', $item->id) }}"><i class="fas fa-eye mr-2"></i> Detail</a>
                                                <a class="dropdown-item" href="{{ route('unit.edit', $item->id) }}"><i class="fas fa-pen mr-2"></i> Edit</a>
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('unit.destroy', $item->id) }}" method="post">
                                                    {{ csrf_field() }}
                                                    {{ method_field('DELETE') }}
                                                    <button class="dropdown-item text-danger" type="submit" onclick="return confirm('Yakin ingin menghapus data?')"><i class="fas fa-trash-alt"></i> Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
