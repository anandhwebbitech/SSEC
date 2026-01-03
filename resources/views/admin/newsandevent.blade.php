@extends('admin.app')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="container mt-4">

    <!-- Add Banner Button -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addNewsandEventModal">
        Add News and Event's
    </button>
    {{-- ✅ Success / Error messages --}}
    @if (session('success'))
    <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('danger'))
    <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
    @endif

    <!-- Add News and Event's Modal -->
    <div class="modal fade" id="addNewsandEventModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <form action="{{ route('admin.newsstore') }}" method="POST" enctype="multipart/form-data" class="modal-content" id="newsform">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add News and Event's</h5>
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
                        <!-- Image -->
                        <div class="col-md-4">
                            <label for="eventdate">Event Date</label>
                            <input type="date" name="eventdate" class="form-control" required>
                        </div>

                        <!-- Description -->
                        <div class="col-12 mt-3">
                            <label class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="7" required></textarea>
                        </div>
                        <!-- Additional Event Images -->
                        <div class="col-md-4">
                            <label class="form-label">Event Images (optional)</label>
                            <input type="file" name="event_images[]" class="form-control" multiple>
                            <small class="text-muted">You can select multiple images</small>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-danger">Save</button>
                </div>

            </form>
        </div>
    </div>

    <!-- Edit Banner Modal -->
    <div class="modal fade" id="editBannerModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">

                <form id="editBannerForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Banner</h5>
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
                                <label for="eventdate">Event Date</label>
                                <input type="date" name="edit_eventdate" id="edit_eventdate" class="form-control" required>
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
                            <!-- Additional Event Images -->
                            <div class="col-md-4">
                                <label class="form-label">Event Images (optional)</label>
                                <input type="file" name="edit_event_images[]" class="form-control" multiple>
                                <small class="text-muted">You can select multiple images</small>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update News</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="eventImagesModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Event Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="140">Image</th>
                                <th>File Name</th>
                                <th width="100">Action</th>
                            </tr>
                        </thead>

                        <tbody id="viewEventImagesTable">
                            <!-- Loaded by JS -->
                        </tbody>
                    </table>

                </div>

            </div>
        </div>
    </div>

    <!-- Banner Table -->
    <div class="table-responsive">

        <table id="bannerTable" class="table table-bordered table-striped w-100">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event Image</th>
                    <th>Title</th>
                    <th>Event Date</th>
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
    $(document).ready(function() {
        setTimeout(() => $('#successMessage').fadeOut('slow'), 5000);
        setTimeout(() => $('#dangerMessage').fadeOut('slow'), 5000);
         // CSRF setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

        function newsFormValidation(formId, isEdit = false) {
            $(formId).validate({
                rules: {
                    title: {
                        required: true
                    },
                    image: {
                        required: !isEdit, // Required on Add, optional on Edit
                        accept: "image/*" // Accept all image types
                    }
                },
                messages: {
                    title: {
                        required: "Please enter a title"
                    },
                    image: {
                        required: "Please select an image",
                        accept: "Only image files are allowed"
                    }
                },
                errorPlacement: function(error, element) {
                    error.addClass('text-danger mt-1 d-block');
                    error.insertAfter(element);
                }
            });
        }

        // Call validation
        newsFormValidation("#newsform", false); // Add form
        newsFormValidation("#editBannerForm", true); // Edit form

        $('#bannerTable').DataTable({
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
            ajax: "{{ route('admin.getnewsdata') }}",

            columns: [{
                    data: 'id',
                    name: 'id'
                },

                {
                    data: 'image',
                    name: 'image',
                    render: function(data) {
                        return `<img src="{{ url('public/uploads/events') }}/${data}" width="120" 
                     height="80" 
                     style="object-fit: cover; border-radius: 5px;">>`;

                    }
                },

                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'event_date',
                    name: 'event_date'
                },

                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let badge = (data == 1) ?
                            '<span class="badge bg-success">Active</span>' :
                            '<span class="badge bg-danger">Inactive</span>';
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
        output.onload = function() {
            URL.revokeObjectURL(output.src);
        }
    }
    $(document).on('click', '.editBtn', function() {

        let id = $(this).data('id');
        let title = $(this).data('title');
        let status = $(this).data('status');
        let image = $(this).data('image');
        let description = $(this).data('description');
        let eventdate = $(this).data('eventdate');

        $("#edit_id").val(id);
        $("#edit_title").val(title);
        // $("#edit_eventdate").val(eventdate);
        eventdate = new Date(eventdate).toISOString().split('T')[0];
        $("#edit_eventdate").val(eventdate);
        $("#editdescription").val(description);
        $("#edit_status").val(status);
        $("#editPreview").attr("src", "{{ url('public/uploads/events') }}/" + image);

        const newsUpdateRoute = "{{ route('admin.newsupdate', ':id') }}";
        $("#editBannerForm").attr("action", newsUpdateRoute.replace(':id', id));

        $("#editBannerModal").modal("show");
    });
  $(document).on("click", ".viewImagesBtn", function () {
    let id = $(this).data("id");

    // Show loading row
    $("#viewEventImagesTable").html(
        `<tr><td colspan="3" class="text-center">Loading...</td></tr>`
    );

    // Fetch images via GET
    $.get("{{ url('admin/event-images') }}/" + id, function (res) {
        $("#viewEventImagesTable").empty();

        if (res.length === 0) {
            $("#viewEventImagesTable").html(
                `<tr><td colspan="3" class="text-center text-muted">No images found</td></tr>`
            );
            return;
        }
            const baseURL = "{{ asset('public/uploads/event_images') }}";


        res.forEach(function (img) {
            $("#viewEventImagesTable").append(`
                <tr id="row-${img.id}">
                    <td>
                        <img src="${baseURL}/${img.image}" 
                         width="120" height="90" class="border rounded" alt="Event Image">
                    </td>
                    <td>${img.image}</td>
                    <td>
                        <button class="btn btn-danger btn-sm deleteEventImage" 
                                data-id="${img.id}">
                            Remove
                        </button>
                    </td>
                </tr>
            `);
        });

        // Show the modal
        $("#eventImagesModal").modal("show");
    });
});

// Delete Event Image


$(document).on('click', '.deleteEventImage', function() {
        let id = $(this).data('id');
        if(confirm('Are you sure you want to delete this image?')){
            $.ajax({
                url: "{{ url('admin/event-image') }}/" + id,
                type: 'DELETE',
                success: function(res){
                    $(`#row-${id}`).remove();
                    alert(res.message);
                },
                error: function(xhr){
                    alert(xhr.responseJSON?.message || 'Something went wrong');
                }
            });
        }
    });
</script>
@endpush