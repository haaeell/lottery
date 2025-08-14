@extends('layouts.dashboard')

@section('title', 'Settings')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Manage Settings</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Value</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($settings as $setting)
                                @if ($setting->key !== 'vip_coupon' || auth()->user()->role === 'admin')
                                    <tr>
                                        <td>{{ ucwords(str_replace('_', ' ', $setting->key)) }}</td>
                                        <td>
                                            @if ($setting->type === 'file' && $setting->value)
                                                <img src="{{ asset('storage/' . $setting->value) }}" alt="Preview"
                                                    style="max-height:50px; border-radius:5px;">
                                            @else
                                                {{ $setting->value }}
                                            @endif
                                        </td>
                                        <td>{{ $setting->description ?? '-' }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-warning edit-setting"
                                                data-id="{{ $setting->id }}" data-key="{{ $setting->key }}"
                                                data-value="{{ $setting->value }}"
                                                data-description="{{ $setting->description ?? '' }}"
                                                data-type="{{ $setting->type }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk Edit Setting -->
    <div class="modal fade" id="editSettingModal" tabindex="-1" aria-labelledby="editSettingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editSettingForm" method="POST" action="{{ route('settings.update') }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editSettingModalLabel">Edit Setting</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="settingId">
                        <input type="hidden" name="type" id="type">

                        <div class="mb-3">
                            <label for="key" class="form-label">Key</label>
                            <input type="text" class="form-control" id="key" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="value" class="form-label">Value</label>
                            <div id="valueInputWrapper">
                                <input type="text" class="form-control" id="value" name="value" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" readonly
                                rows="4"></input>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            $(document).ready(function() {
                $('.edit-setting').click(function() {
                    const id = $(this).data('id');
                    const key = $(this).data('key');
                    const value = $(this).data('value');
                    const description = $(this).data('description');
                    const type = $(this).data('type');

                    $('#settingId').val(id);
                    $('#key').val(key);
                    $('#description').val(description);
                    $('#type').val(type);

                    let inputHtml = '';
                    switch (type) {
                        case 'number':
                            inputHtml =
                                `<input type="number" class="form-control" id="value" name="value" value="${value}" required>`;
                            break;
                        case 'date':
                            inputHtml =
                                `<input type="date" class="form-control" id="value" name="value" value="${value}" required>`;
                            break;
                        case 'color':
                            inputHtml =
                                `<input type="color" class="form-control form-control-color" id="value" name="value" value="${value}">`;
                            break;
                        case 'checkbox':
                            let checked = (value === 'true' || value === '1') ? 'checked' : '';
                            inputHtml = `<div class="form-check">
                                            <input type="hidden" name="value" value="false">
                                            <input type="checkbox" class="form-check-input" id="value" name="value" value="true" ${checked}>
                                            <label class="form-check-label" for="value">Aktifkan</label>
                                        </div>`;
                            break;
                        case 'select':
                            inputHtml = `<select class="form-control" id="value" name="value" required>
                                            <option value="yes" ${value === 'yes' ? 'selected' : ''}>Yes</option>
                                            <option value="no" ${value === 'no' ? 'selected' : ''}>No</option>
                                        </select>`;
                            break;
                        case 'enum':
                            inputHtml = `<select class="form-control" id="value" name="value" required>
                                            <option value="manual" ${value === 'manual' ? 'selected' : ''}>Manual</option>
                                            <option value="otomatis" ${value === 'otomatis' ? 'selected' : ''}>Otomatis</option>
                                        </select>`;
                            break;
                        case 'file':
                            let preview = value ?
                                `<div class="mb-2" id="imagePreview">
                                    <img src="{{ asset('storage') }}/${value}" alt="Background" class="img-fluid rounded border" style="max-height:150px;">
                                    <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImageBtn">Hapus Gambar</button>
                                </div>` : '';
                            inputHtml = `${preview}
                                <input type="file" class="form-control" id="value" name="value" accept="image/*">
                                <input type="hidden" id="removeImage" name="remove_image" value="0">`;
                            break;
                        default:
                            inputHtml =
                                `<input type="text" class="form-control" id="value" name="value" value="${value}" required>`;
                    }
                    $('#valueInputWrapper').html(inputHtml);

                    $('#editSettingModal').modal('show');
                });

                $(document).on('click', '#removeImageBtn', function() {
                    $('#imagePreview').remove();
                    $('#value').val('');
                    $('#removeImage').val('1');
                });

                $('#editSettingForm').submit(function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);
                    formData.append('_method', 'PUT');
                    $.ajax({
                        url: $(this).attr('action'),
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire('Success!', response.message, 'success').then(() =>
                                    location.reload());
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'An error occurred while updating the setting.',
                                'error');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
