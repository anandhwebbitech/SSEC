@extends('admin.app')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<div class="container mt-4">

    <!-- Add Banner Button -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addPopupModal">
        Add Popup
    </button>
    {{-- ✅ Success / Error messages --}}
        @if (session('success'))
            <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('danger'))
            <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
        @endif

    <div class="modal fade" id="addPopupModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <form action="{{ route('admin.popupstore') }}" method="POST" enctype="multipart/form-data" class="modal-content" id="newsform">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Blog</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3 align-items-center">

                        <!-- Title -->
                        <div class="col-md-4">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter title">
                        </div>

                        <!-- Image -->
                        <div class="col-md-4">
                            <label class="form-label"> Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>
                       
                        <!-- Description -->
                        <div class="col-12 mt-3">
                            <label class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="7" required></textarea>
                        </div>
                       
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger">Save</button>
                </div>

            </form>
        </div>
    </div>

    <!-- Edit Blog Modal -->
    <div class="modal fade" id="editPopupModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <form id="editPopupForm"  method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pop Up</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" id="edit_id">

                        <div class="row g-3">

                            <div class="col-md-3">
                                <label class="form-label">Title</label>
                                <input type="text" id="edit_title" name="title" class="form-control" required>
                            </div>
                              
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select id="edit_status" name="status" class="form-control">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label"> Image</label>
                                <input type="file" name="image" class="form-control" onchange="previewEditImage(event)">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label d-block">Current Image</label>
                                <img id="editPreview" width="250" height="150" class="border rounded">
                            </div>
                            <!-- Description -->
                            <div class="col-8 mt-3">
                                <label class="form-label">Description</label>
                                <textarea id="editdescription" name="editdescription" class="form-control" rows="7" required></textarea>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update Pop Up</button>
                    </div>

                </form>

            </div>
        </div>
    </div>


    <!--  Table -->
     <div class="table-responsive">

        <table id="blogTable" class="table table-bordered table-striped w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Popup Image</th>
                    <th>Popup Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>


</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<!-- additional methods provides extension() -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/additional-methods.min.js"></script>

<script>
    $(document).ready(function () {
        setTimeout(() => $('#successMessage').fadeOut('slow'), 5000);
        setTimeout(() => $('#dangerMessage').fadeOut('slow'), 5000);
        function newsFormValidation(formId, isEdit = false) {

            $(formId).validate({
                rules: {
                    title: { required: true },

                    image: {
                        required: !isEdit,  // Add = required, Edit = optional
                        extension: "jpg|jpeg|png|webp"
                    }
                },

                messages: {
                    title: {
                        required: "Please enter Pop up title"
                    },
                    image: {
                        required: "Please select an image",
                        extension: "Only JPG, JPEG, PNG files are allowed"
                    }
                },

                errorPlacement: function(error, element) {
                    error.addClass('text-danger mt-1 d-block');
                    error.insertAfter(element);
                }
            });
        }
        // CALL VALIDATION
        newsFormValidation("#newsform", false);   // Add form
        newsFormValidation("#editPopupForm", true); // Edit form


        $('#blogTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            scrollX: true, 
            ajax: "{{ route('admin.getpopupdata') }}",

            columns: [
                { data: 'id', name: 'id' },

                {
                    data: 'image',
                    name: 'image',
                    render: function(data) {
                        return `<img src="{{ url('public/uploads/popup') }}/${data}" width="120">`;
                    }
                },

                { data: 'title', name: 'title' },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let badge = (data == 1)
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>';
                        return badge;
                    }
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

    function previewEditImage(event, id) {
        let output = document.getElementById('editPreview' + id);
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function () {
            URL.revokeObjectURL(output.src);
        }
    }
    $(document).on('click', '.editBtn', function () {

        let id = $(this).data('id');
        let title = $(this).data('title');
        let status = $(this).data('status');
        let image = $(this).data('image');
        let description = $(this).data('description');

        $("#edit_id").val(id);
        $("#edit_title").val(title);
        $("#editdescription").val(description);
        $("#edit_status").val(status);
        // $("#editPreview").attr("src", "public/uploads/blogs/" + image);
        $("#editPreview").attr("src", "{{ url('public/uploads/popup') }}/" + image);
        const popupUpdateRoute = "{{ route('admin.popupupdate', ':id') }}";
        $("#editPopupForm").attr("action", popupUpdateRoute.replace(':id', id));
        $("#editPopupModal").modal("show");
    });
</script>
@endpush