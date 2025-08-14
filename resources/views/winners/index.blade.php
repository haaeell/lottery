@extends('layouts.dashboard')

@section('title', 'Pemenang')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5 class="mb-0">Data Pemenang</h5>
            <div>
                <a href="{{ route('winners.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="winnersTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Alamat</th>
                            <th>Kode Kupon</th>
                            <th>Hadiah</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#winnersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('winners.data') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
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
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'prize_name',
                        name: 'prize.name',
                        defaultContent: '-'
                    }
                ]
            });
        });
    </script>
@endpush
