@extends('admin.layout.layout')

@push('title')
Service Management
@endpush

@push('styles')
<style>

.service-images-wrapper{
    display:flex;
    align-items:center;
    gap:8px;
    min-width:140px;
}

.service-thumb{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
    border:1px solid #ddd;
    cursor:pointer;
    transition:0.3s;
}

.service-thumb:hover{
    transform:scale(1.05);
}

</style>
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="d-flex justify-content-between mb-3">
        <h6>Service Management</h6>

        <a href="{{ route('admin.service.create') }}"
           class="btn btn-primary">
            Add Service
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="table-responsive">

                <table id="serviceTable" class="table bordered-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Images</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

<script>

$(document).ready(function () {

    $('#serviceTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: "{{ route('admin.service.list') }}",

        columns: [

            { data: 'DT_RowIndex', orderable: false, searchable: false },

            { data: 'images', orderable: false, searchable: false },

            { data: 'title' },

            { data: 'description' },

            { data: 'status' },

            { data: 'action', orderable: false, searchable: false },

        ]

    });

});


function commonDelete(url)
{
    confirmAndAjax({

        url: url,
        type: "DELETE",

        confirmTitle: "Delete Service",
        confirmText: "Are you sure you want to delete this service?",
        confirmButtonText: "Yes Delete",

        onSuccess: function (res) {
            $('#serviceTable').DataTable().ajax.reload(null, false);
        }

    });
}

</script>

@endpush