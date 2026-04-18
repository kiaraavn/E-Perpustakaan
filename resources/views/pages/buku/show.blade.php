@extends('layouts.app')
@section('title', 'Detail Buku')

@section('content')
    <div class="pt-2 pb-4">
        <h3 class="fw-bold mb-3">Detail Buku</h3>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-body">
                <table class="table table-sm table-striped">
                    <tr>
                        <th width="25%">JUDUL</th>
                        <td>{{ $buku->judul }}</td>
                    </tr>
                    <tr>
                        <th>PENULIS</th>
                        <td>{{ $buku->penulis }}</td>
                    </tr>
                    <tr>
                        <th>PENERBIT</th>
                        <td>{{ $buku->penerbit }}</td>
                    </tr>
                    <tr>
                        <th>TAHUN TERBIT</th>
                        <td>{{ $buku->tahun_terbit }}</td>
                    </tr>
                    <tr>
                        <th>KATEGORI</th>
                        <td>{{ $buku->kategori->nama_kategori }}</td>
                    </tr>
                    <tr>
                        <th>DITAMBAHKAN PADA</th>
                        <td>{{ \Carbon\Carbon::parse($buku->created_at)->isoFormat('DD/MM/YYYY  HH:mm') }}</td>
                    </tr>
                    <tr>
                        <th>TERAKHIR DIUPDATE</th>
                        <td>{{ \Carbon\Carbon::parse($buku->updated_at)->isoFormat('DD/MM/YYYY  HH:mm') }}</td>
                    </tr>
                </table>

                <div class="d-glex gap-2">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary "><span class="fas fa-arrow-left"></span> Kembali</a>
                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-primary"><span class="fas fa-edit"></span> Edit</a>
                <a href="#" class="btn btn-danger" onclick="actionToDelete('{{ route('buku.destroy', $buku->id) }}')"><span class="fas fa-trash"></span> Hapus</a>
                </div>
            </div>
    </div>

    <form action="" method="post" id="form-delete">
        @csrf
        @method('delete')
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script type="text/javascript">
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
@endpush