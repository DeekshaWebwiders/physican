@extends('admin.layout.layout')

@push('title')
    Team Management
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">

        <h6 class="fw-semibold mb-0">
            Team Management
        </h6>

        <a
            href="{{ route('admin.team.create') }}"
            class="btn btn-primary">

            Add Team Member

        </a>

    </div>

    <div class="card">

        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="teamTable"
                    class="table bordered-table mb-0">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Image</th>

                            <th>Name</th>

                            <th>Email</th>

                            <th>Description</th>

                            <th>Status</th>

                            <th width="180">
                                Action
                            </th>

                        </tr>

                    </thead>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

    $(document).ready(function () {

        $('#teamTable').DataTable({

            processing: true,

            serverSide: true,

            ajax: "{{ route('admin.team.list') }}",

            columns: [

                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    searchable: false,
                    orderable: false
                },

                {
                    data: 'image',
                    name: 'image',
                    searchable: false,
                    orderable: false
                },

                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'email',
                    name: 'email'
                },
                 {
                    data: 'description',
                    name: 'description'
                },

                {
                    data: 'status',
                    name: 'status'
                },

                {
                    data: 'action',
                    name: 'action',
                    searchable: false,
                    orderable: false
                }

            ]

        });

    });

    /**
     * Common Delete
     */
    function commonDelete(url)
    {
        confirmAndAjax({

            url: url,

            type: "DELETE",

            confirmTitle: "Delete Team Member",

            confirmText: "Are you sure you want to delete this member?",

            confirmButtonText: "Yes Delete",

            onSuccess: function (res) {

                $('#teamTable').DataTable().ajax.reload(null, false);

            }
        });
    }

</script>

@endpush

