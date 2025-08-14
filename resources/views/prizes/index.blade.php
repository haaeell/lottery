@extends('layouts.dashboard')

@section('title', 'Hadiah')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Data Hadiah</h5>
            <div>
                <a href="{{ route('prizes.template.download') }}" class="btn btn-success">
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
                        <h5 class="modal-title">Import Hadiah</h5>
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
                <table class="table table-bordered table-hover" id="prizeTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Gambar</th>
                            <th>Jumlah</th>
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
            <form id="formPrize" class="modal-content" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="prize_id">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Hadiah</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Urutan</label>
                        <input type="number" name="number" id="number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*">
                        <img id="image_preview" class="img-fluid mt-2" style="max-height: 100px; display: none;">
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="quantity" id="quantity" class="form-control" required min="0">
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
                    Yakin ingin menghapus hadiah ini?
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
            let table = $('#prizeTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('prizes.data') }}',
                columns: [{
                        data: 'number',
                        name: 'number'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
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
                $('#modalForm .modal-title').text('Tambah Hadiah');
                $('#formPrize')[0].reset();
                $('#prize_id').val('');
                $('#image_preview').hide();
                $('#modalForm').modal('show');
            });

            $('#image').change(function(e) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#image_preview').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(e.target.files[0]);
            });

            $('#prizeTable').on('click', '.btnEdit', function() {
                let id = $(this).data('id');
                $.get(`/prizes/${id}/edit`, function(data) {
                    $('#modalForm .modal-title').text('Edit Hadiah');
                    $('#prize_id').val(data.id);
                    $('#name').val(data.name);
                    $('#quantity').val(data.quantity);
                    $('#number').val(data.number);
                    if (data.image) {
                        $('#image_preview').attr('src', data.image).show();
                    } else {
                        $('#image_preview').hide();
                    }
                    $('#modalForm').modal('show');
                });
            });

            $('#formPrize').submit(function(e) {
                e.preventDefault();
                let id = $('#prize_id').val();
                let method = id ? 'POST' : 'POST';
                let url = id ? `/prizes/${id}` : '{{ route('prizes.store') }}';
                let formData = new FormData(this);
                if (id) {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        $('#modalForm').modal('hide');
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: id ? 'Hadiah berhasil diperbarui!' :
                                'Hadiah berhasil ditambahkan!',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function(err) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Terjadi kesalahan saat menyimpan hadiah.',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            $('#prizeTable').on('click', '.btnDelete', function() {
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
                            url: `/prizes/${id}`,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'DELETE'
                            },
                            success: function(res) {
                                $('#prizeTable').DataTable().ajax.reload();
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
                    url: '{{ route('prizes.import') }}',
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
                            text: res.message || 'Hadiah berhasil diimpor!',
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
