@extends('layouts.dashboard')

@section('title', 'Kupon')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Data Kupon</h5>
            <div>
                <a href="{{ route('coupons.template.download') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Template
                </a>
                <button class="btn btn-info" id="btnImport"><i class="bi bi-upload"></i> Import</button>
                <button class="btn btn-primary" id="btnAdd"><i class="bi bi-plus"></i> Tambah</button>
            </div>
        </div>

        <div class="modal fade" id="modalImport" tabindex="-1">
            <div class="modal-dialog">
                <form id="formImport" class="modal-content" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Import Kupon</h5>
                        <button type="button" class="close" data-bs-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="couponTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Form --}}
    <div class="modal fade" id="modalForm" tabindex="-1">
        <div class="modal-dialog">
            <form id="formKupon" class="modal-content">
                @csrf
                <input type="hidden" id="coupon_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kupon</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode</label>
                        <input type="text" name="code" id="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="username" id="username" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="address" id="address" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus --}}
    <div class="modal fade" id="modalHapus" tabindex="-1">
        <div class="modal-dialog">
            <form id="formHapus" class="modal-content">
                @csrf @method('DELETE')
                <input type="hidden" id="delete_id">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus kupon ini?
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            let table = $('#couponTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('coupons.data') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'username',
                        name: 'username',
                        defaultContent: '-'
                    },
                    {
                        data: 'address',
                        name: 'address',
                        defaultContent: '-'
                    },
                    {
                        data: 'id',
                        render: function(id) {
                            return `
                        <button class="btn btn-warning btn-sm btnEdit" data-id="${id}"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-danger btn-sm btnDelete" data-id="${id}"><i class="bi bi-trash"></i></button>
                    `;
                        }
                    }
                ]
            });

            $('#btnAdd').click(function() {
                $('#modalForm .modal-title').text('Tambah Kupon');
                $('#formKupon')[0].reset();
                $('#coupon_id').val('');
                $('#modalForm').modal('show');
            });

            $('#couponTable').on('click', '.btnEdit', function() {
                let id = $(this).data('id');
                $.get(`/coupons/${id}/edit`, function(data) {
                    $('#modalForm .modal-title').text('Edit Kupon');
                    $('#coupon_id').val(data.id);
                    $('#code').val(data.code);
                    $('#username').val(data.username);
                    $('#address').val(data.address);
                    $('#modalForm').modal('show');
                });
            });

            $('#formKupon').submit(function(e) {
                e.preventDefault();
                let id = $('#coupon_id').val();
                let method = id ? 'PUT' : 'POST';
                let url = id ? `/coupons/${id}` : '{{ route('coupons.store') }}';

                $.ajax({
                    url: url,
                    method: method,
                    data: $(this).serialize(),
                    success: function(res) {
                        $('#modalForm').modal('hide');
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: id ? 'Kupon berhasil diperbarui!' :
                                'Kupon berhasil ditambahkan!',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Terjadi kesalahan saat menyimpan kupon.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            $('#couponTable').on('click', '.btnDelete', function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Yakin mau hapus?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/coupons/${id}`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(res) {
                                $('#couponTable').DataTable().ajax.reload();
                                Swal.fire('Terhapus!', res.message, 'success');
                            },
                            error: function() {
                                Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus.',
                                    'error');
                            }
                        });
                    }
                });
            });

            $('#btnImport').click(function() {
                $('#modalImport').modal('show');
            });

            $('#formImport').submit(function(e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: '{{ route('coupons.import') }}',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        $('#modalImport').modal('hide');
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Kupon berhasil diimpor!',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(err) {
                        let errorMessage = 'Gagal mengimpor data. Pastikan format file benar.';
                        if (err.responseJSON && err.responseJSON.errors) {
                            errorMessage = Object.values(err.responseJSON.errors).flat().join(
                                '<br>');
                        } else if (err.status === 405) {
                            errorMessage =
                                'Metode HTTP tidak diizinkan. Pastikan route mendukung POST.';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            html: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });
        });
    </script>
@endpush
