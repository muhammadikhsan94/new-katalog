<h4>Users</h4>
<div class="table-responsive">
  <table class="table table-striped table-sm">
    <thead>
      <tr>
        {{-- <th scope="col">#</th> --}}
        <th scope="col">Photo</th>
        <th scope="col">Title</th>
        <th scope="col">Created at</th>
        <th scope="col">Last Updated</th>
        <th scope="col">Creator</th>
        <th scope="col"></th>
      </tr>
    </thead>
    <tbody class="">
      <a href="/admin/categories/create"> <button class="btn btn-warning rounded-0 px-3 float-end mb-3"><i class="fas fa-plus-lg"></i><span class="ms-2">Add Category</span></button></a>
      @foreach ($data as $item)
        <tr role="button">
            @if(!is_null($item->photo_url))
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")><img src="{{ $item->photo_url }}" width="50px" class="rounded-circle img-thumbnail" alt="photo-user"></td>
            @else
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>-</td>
            @endif
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->title }}</td>
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->created_at }}</td>
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->updated_at }}</td>
            <td class="py-3" onclick=redirectTo("/admin/categories/show/{{ $item->id }}")>{{ $item->creator->name }}</td>
            <td class="py-3 front">
                <div class="btn-group dropend pointer" role="button">
                <div class="bg-transparent" data-bs-toggle="dropdown">
                    <i class="fas fa-three-dots-vertical"></i>
                </div>
                <ul class="dropdown-menu">
                    <!-- Dropdown menu links -->
                    <li><a class="dropdown-item" href="/admin/categories/show/{{ $item->id }}"><i class="fas fa-eye-fill me-2"></i> Detail</a></li>
                    <li><a class="dropdown-item" href="/admin/categories/edit/{{ $item->id }}"><i class="fas fa-pen-fill me-2"></i> Edit</a></li>
                    <li class="dropdown-divider"></li>
                    <form action="/admin/categories/delete/{{ $item->id }}" method="post">
                        {{ csrf_field() }}
                        {{ method_field('DELETE') }}
                        <li><button class="dropdown-item text-danger" type="submit" onclick="return confirm('Yakin ingin menghapus kategori berikut?')"><i class="fas fa-trash-fill me-2"></i> Delete</button></li>
                    </form>
                </ul>
                </div>
            </td>
        </tr>
      @endforeach

    </tbody>
  </table>
  @if ($data->hasPages())
    <div class="card-footer">
      {{ $data->links() }}
    </div>
  @endif
</div>
