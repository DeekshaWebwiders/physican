@extends('admin.layout.layout')

@push('title')
Contact Us Management
@endpush

@section('content')

<div class="dashboard-main-body">

    <div class="card">

        <div class="card-body">

            <table id="contactTable"
                   class="table table-bordered">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Name</th>

                        <th>Email</th>

                        <th>Phone</th>

                        <th>Subject</th>

                        <th>Country</th>

                        <th>Message</th>

                        <th>Action</th>

                    </tr>

                </thead>

            </table>

        </div>

    </div>

</div>



{{-- VIEW MODAL --}}
<div class="modal fade"
     id="viewContactModal"
     tabindex="-1">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Contact Details
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <table class="table table-bordered">

                    <tr>
                        <th>Name</th>
                        <td id="view_name"></td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td id="view_email"></td>
                    </tr>

                    <tr>
                        <th>Phone</th>
                        <td id="view_phone"></td>
                    </tr>

                    <tr>
                        <th>Subject</th>
                        <td id="view_subject"></td>
                    </tr>

                    <tr>
                        <th>Country</th>
                        <td id="view_country"></td>
                    </tr>

                    <tr>
                        <th>City</th>
                        <td id="view_city"></td>
                    </tr>

                    <tr>
                        <th>State</th>
                        <td id="view_state"></td>
                    </tr>

                    <tr>
                        <th>Message</th>
                        <td id="view_message"></td>
                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

$(function () {

    $('#contactTable').DataTable({

        processing: true,

        serverSide: true,

        ajax: "{{ route('admin.contact.us.list') }}",

        columns: [

            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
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
                data: 'phone',
                name: 'phone'
            },

            {
                data: 'subject',
                name: 'subject'
            },

            {
                data: 'country',
                name: 'country'
            },

            {
                data: 'message',
                name: 'message'
            },

            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }

        ]

    });

});


// VIEW CONTACT
$(document).on('click', '.viewContactBtn', function () {

    $('#view_name').text($(this).data('name'));

    $('#view_email').text($(this).data('email'));

    $('#view_phone').text($(this).data('phone'));

    $('#view_subject').text($(this).data('subject'));

    $('#view_country').text($(this).data('country'));

    $('#view_city').text($(this).data('city'));

    $('#view_state').text($(this).data('state'));

    $('#view_message').text($(this).data('message'));

    $('#viewContactModal').modal('show');

});

    /**
     * Common Delete
     */
    function commonDelete(url)
    {
        confirmAndAjax({

            url: url,

            type: "DELETE",

            confirmTitle: "Delete Contact Us Info",

            confirmText: "Are you sure you want to delete this contact Us Info?",

            confirmButtonText: "Yes Delete",

            onSuccess: function (res) {

                $('#contactTable').DataTable().ajax.reload(null, false);

            }
        });
    }

</script>

@endpush