@extends('layouts.app')

@section('title', 'Data Kategori')
    

@section('content')
    <div class="pt-2 pb-4">
        <h3 class="fw-bold mb-3">Data Kategori</h3>
    </div>

    <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3"><span class="fas fa-plus"></span> Tambah Baru</a>
    
    <div class="card card-body">
        <div class="table-responsive">
            <table class=" table table-hover datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>
                                    {{-- @if($item->id == 1)
                                        <span class="text-muted">Tidak dapat diubah</span>
                                    @else --}}
                                
                                        <a href="{{ route('kategori.edit', $item->id) }}" class="btn text-primary btn-link py-0 px-2 text-decoration-none"><span class="fas fa-edit"></span> Edit</a>
                                        <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin mau hapus?')" style="color:red; border:none; background:none;">
                                                Hapus
                                            </button>
                                        </form>

                                    {{-- @endif --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
            </table>
        </div>
    </div>

    <form action="" method="post" id="form-delete">
        @csrf
        @method('delete')
    </form>
@endsection

{{-- @push('scripts')
    <script src="{{ asset('/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            $('.datatable').DataTable();
        });

        function actionToDelete(url) {
            swal({
                title: "Apakah Anda yakin?",
                text: "Data yang sudah dihapus tidak dapat dikembalikan!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
                buttons: ["Batal", "Ya, Hapus!"]
            })
            .then((confirm) => {
                if (confirm) {
                    $('#form-delete').attr('action', url);
                    $('#form-delete').submit();
                }
            });
        }
    </script>

     @if (session('success'))
            <script>
                swal({
                    title: "success",
                    text: "{{ session('success') }}",
                    icon: "success",
                });
            </script>

        @endif
@endpush --}}