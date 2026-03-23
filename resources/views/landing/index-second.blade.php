@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header d-flex justify-content-between align-items-center">
        <h2><strong>Manage Landing Pages</strong></h2>
      
    </div>
{{-- Success Alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade in show" role="alert"
         style="position:absolute; right:20px; top:20px; min-width:250px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        {{ session('success') }}
    </div>
@endif

{{-- Error Alert --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade in show" role="alert"
         style="position:absolute; right:20px; top:20px; min-width:250px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        {{ session('error') }}
    </div>
@endif

{{-- Validation Errors --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade in show" role="alert"
         style="position:absolute; right:20px; top:20px; min-width:300px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <ul class="mb-0" style="padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



    <!-- Tab Menu -->
    <div class="row mt-3" style="margin-left:0px;margin-bottom:10px;">
        <div class="col">
            <ul class="custom-tabs">
                <li><button type="button" class="tab-link active" data-tab="speakers">Speakers</button></li>
                <li><button type="button" class="tab-link" data-tab="agenda">Agenda</button></li>
                <li><button type="button" class="tab-link" data-tab="sponsors">Sponsors</button></li>
            </ul>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content mt-3">

        <!-- SPEAKERS -->
        <div id="speakers" class="tab-pane active">
            <div class="card p-3">
                <h4 class="d-flex justify-content-between">
                    Speakers
                    <button class="btn btn-primary btn-sm open-modal" data-entity="speaker" data-target="addModal">Add Speaker</button>
                </h4>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                      	<th>Image</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th>Biography</th>
                        <th>Placement</th>
                        <th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach($speakers as $speaker)
                        <tr >
                            <td><img src="{{ asset($speaker->image) }}" width="50"></td>
                            <td>{{ $speaker->name }}</td>
                            <td>{{ $speaker->designation }}</td>
                            <td>{{ $speaker->organization }}</td>
                            <td>{{ $speaker->placement }}</td>
                            <td style="display:flex; justify-content:center; align-items:center; gap:8px;height:80px">
                                <button class="btn btn-sm btn-warning open-modal"
                                        data-target="editModal"
                                        data-entity="speaker"
                                        data-id="{{ $speaker->id }}"
                                        data-name="{{ $speaker->name }}"
                                        data-designation="{{ $speaker->designation }}"
                                        data-organization="{{ $speaker->organization }}"
                                        data-placement="{{ $speaker->placement }}"
                                        data-image="{{ asset($speaker->image) }}">
                                    Edit
                                </button>
                                <form action="{{ route('deletespeaker') }}" method="POST">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $speaker->id }}">
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
        </div>

        <!-- AGENDA -->
        <div id="agenda" class="tab-pane">
            <div class="card p-3">
                <h4 class="d-flex justify-content-between">
                    Agenda
                    <button class="btn btn-primary btn-sm open-modal" data-entity="agenda" data-target="addModal">Add Agenda</button>
                    <button class="btn btn-primary btn-sm open-modal" data-entity="uploadagenda" data-target="uploadModal">Upload Agenda</button>
                    @if($agendaza->count())
                        <a href="{{ asset('storage/' . $agendaza->pdf_path) }}" target="_blank" class="btn btn-primary btn-sm">View Current Agenda</a>
                        <span class="small">Last updated: {{ $agendaza->updated_at->diffForHumans() }}</span>
                    @endif 
                </h4>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                       <th>Day</th><th>Start Time</th><th>End Time</th><th>Speaker</th><th>Session</th><th>Description</th><th>Image</th><th>Placement</th><th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach($agenda as $item)
                        <tr>
                            <td>{{ $item->day }}</td>
                            <td>{{ $item->start_time }}</td>
                            <td>{{ $item->end_time }}</td>
                            <td>{{ $item->speaker_name }}</td>
                            <td>{{ $item->session_name }}</td>
                            <td>{{ $item->session_description }}</td>
                            <td><img src="{{ asset($item->image) }}" width="50"></td>
                            <td>{{ $item->placement }}</td>
                            <td style="display:flex; justify-content:center; align-items:center; gap:8px;height:80px">
                                <button class="btn btn-sm btn-warning open-modal "
                                        data-target="editModal"
                                        data-entity="agenda"
                                        data-id="{{ $item->id }}"
                                        data-day="{{ $item->day }}"
                                        data-start_time="{{ $item->start_time }}"
                                        data-end_time="{{ $item->end_time }}"

                                        data-speaker="{{ $item->speaker_name }}"
                                        data-session="{{ $item->session_name }}"
                                        data-description="{{ $item->session_description }}"
                                        data-image="{{ asset($item->image) }}"
                                        data-placement="{{ $item->placement }}">
                                    Edit
                                </button>
                                <form action="{{ route('deleteagenda') }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
        </div>

        <!-- SPONSORS -->
        <div id="sponsors" class="tab-pane">
            <div class="card p-3">
                <h4 class="d-flex justify-content-between">
                    Sponsors
                    <button class="btn btn-primary btn-sm open-modal" data-entity="sponsor" data-target="addModal">Add Sponsor</button>
                </h4>
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead>
                       <th>Image</th><th>Title</th><th>Link</th><th>Placement</th><th>Actions</th>
                    </thead>
                    <tbody>
                        @foreach($sponsors as $sponsor)
                        <tr>
                            <td><img src="{{ asset($sponsor->image) }}" width="50"></td>
                            <td>{{ $sponsor->title }}</td>
                            <td>{{ $sponsor->link }}</td>
                            <td>{{ $sponsor->placement }}</td>
                            <td style="display:flex; justify-content:center; align-items:center; gap:8px;height:80px">
                                <button class="btn btn-sm btn-warning open-modal "
                                        data-target="editModal"
                                        data-entity="sponsor"
                                        data-id="{{ $sponsor->id }}"
                                        data-title="{{ $sponsor->title }}"
                                        data-link="{{ $sponsor->link }}"
                                        data-image="{{ $sponsor->image }}"
                                        data-placement="{{ $sponsor->placement }}">
                                    Edit
                                </button>
                                <form action="{{ route('deletesponsor') }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $sponsor->id }}">
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                  </table>
                </div>
            </div>
        </div>

          
    </div>
</div>

<!-- Dynamic Add Modal -->
<div id="addModal" class="custom-modal">
  <div class="custom-modal-content">
    <form method="POST" id="addForm" enctype="multipart/form-data">
        @csrf
        <h5 id="addModalTitle">Add</h5>
        <div id="addFormFields"></div>
        <div class="modal-actions">
            <button class="btn btn-primary">Save</button>
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
        </div>
    </form>
  </div>
</div>

<!-- Dynamic Edit Modal -->
<div id="editModal" class="custom-modal">
  <div class="custom-modal-content">
    <form method="POST" id="editForm" enctype="multipart/form-data">
        @csrf @method('PUT')
        <input type="hidden" name="id" id="editId">
        <h5 id="editModalTitle">Edit</h5>
        <div id="editFormFields"></div>
        <div class="modal-actions">
            <button class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
        </div>
    </form>
  </div>
</div>


<!-- Upload Agenda PDF Modal -->
<div id="uploadModal" class="custom-modal">
  <div class="custom-modal-content">
    <form method="POST" id="uploadForm" enctype="multipart/form-data">
        @csrf
        <h5>Upload Agenda PDF</h5>
        <div id="uploadFormFields">
            <input type="text" name="title" class="form-control mb-2" placeholder="Agenda Title" required>
            
            <!-- Drag and Drop File Upload Area -->
            <div class="file-upload-area mb-2" id="fileUploadArea">
                <div class="file-upload-placeholder">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 24px; margin-bottom: 10px;"></i>
                    <p>Drag & drop your PDF file here</p>
                    <p class="small text-muted">or click to browse</p>
                </div>
                <input type="file" name="pdf" id="pdfFile" class="form-control" accept=".pdf" hidden required>
                <div class="file-preview" id="filePreview" style="display: none;">
                    <p><strong>Selected file:</strong> <span id="fileName"></span></p>
                    <button type="button" class="btn btn-sm btn-danger" id="removeFile">Remove</button>
                </div>
            </div>
        </div>
        <div class="modal-actions">
            <button type="submit" class="btn btn-primary">Upload</button>
            <button type="button" class="btn btn-secondary close-modal">Cancel</button>
        </div>
    </form>
  </div>
</div>


<style>
.custom-tabs { display:flex; gap:8px; list-style-type: none; }
.tab-link { padding:6px 12px; border:none; cursor:pointer; background:#eee; border-radius:6px; }
.tab-link.active { background:#319db5; color:#fff; }
.tab-pane { display:none; }
.tab-pane.active { display:block; }

/* Custom modal */
.custom-modal {
  display:none;
  position:fixed; top:0; left:0; width:100%; height:100%;
  background:rgba(0,0,0,0.5);
  justify-content:center  !important; align-items:center  !important;
  z-index:9999;
}
.custom-modal.show { display:flex  !important;  }
.custom-modal-content {
  background:#fff;
  padding:20px;
  border-radius:8px;
  width:400px;
  max-height:90vh;
  overflow:auto;
}
.modal-actions { margin-top:15px; text-align:right; }
  input, textarea{margin-bottom:10px}



/* Additional styles for drag and drop */
.file-upload-area {
    border: 2px dashed #ccc;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.file-upload-area:hover {
    border-color: #319db5;
    background: #f0f8ff;
}

.file-upload-area.dragover {
    border-color: #319db5;
    background: #e3f2fd;
}

.file-upload-placeholder {
    color: #6c757d;
}

.file-preview {
    margin-top: 10px;
    padding: 10px;
    background: #e9ecef;
    border-radius: 4px;
}
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Tab switching
        document.querySelectorAll(".tab-link").forEach(btn => {
            btn.addEventListener("click", function() {
                document.querySelectorAll(".tab-link").forEach(b => b.classList.remove("active"));
                document.querySelectorAll(".tab-pane").forEach(p => p.classList.remove("active"));
                this.classList.add("active");
                document.getElementById(this.dataset.tab).classList.add("active");
            });
        });

        // Open modal
        document.querySelectorAll(".open-modal").forEach(btn => {
            btn.addEventListener("click", function() {
                const target = document.getElementById(this.dataset.target);
                target.classList.add("show");
                const entity = this.dataset.entity;

                if(target.id === "addModal") {
                    const form = document.getElementById('addForm');
                    const fields = document.getElementById('addFormFields');
                    const title = document.getElementById('addModalTitle');

                if(entity === 'speaker') {
                        form.action = "{{ route('storespeaker')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Add Speaker";
                        fields.innerHTML = `
                            <input type="text" name="name" class="form-control mb-2" placeholder="Name">
                            <input type="text" name="designation" class="form-control mb-2" placeholder="Designation">
                            <textarea type="text" name="organization" class="form-control mb-2" placeholder="Speaker Biography"></textarea>
                            <input type="number" name="placement" class="form-control mb-2" placeholder="Placement">
                            <input type="file" name="image" class="form-control mb-2">
                        `;
                    }
                    if(entity === 'agenda') {
                        form.action = "{{ route('storeagenda')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Add Agenda";
                        fields.innerHTML = `
                            <input type="number" name="day" class="form-control mb-2" placeholder="Day">
                            <input type="time" name="start_time" class="form-control mb-2" placeholder="Start Time">
                            <input type="time" name="end_time" class="form-control mb-2" placeholder="End Time">
                            <input type="text" name="speaker_name" class="form-control mb-2" placeholder="Speaker Name">
                            <input type="text" name="session_name" class="form-control mb-2" placeholder="Session Name">
                            <textarea name="session_description" class="form-control mb-2" placeholder="Session Description"></textarea>
                            <input type="number" name="placement" class="form-control mb-2" placeholder="Placement">
                            <input type="file" name="image" class="form-control mb-2">
                        `;
                    }
                    if(entity === 'sponsor') {
                        form.action = "{{ route('storesponsor')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Add Sponsor";
                        fields.innerHTML = `
                            <input type="text" name="title" class="form-control mb-2" placeholder="Title">
                            <input type="text" name="link" class="form-control mb-2" placeholder="Link">
                            <input type="number" name="placement" class="form-control mb-2" placeholder="Placement">
                            <input type="file" name="image" class="form-control mb-2">
                        `;
                    }

                }

                if(target.id === "editModal") {
                    const form = document.getElementById('editForm');
                    const fields = document.getElementById('editFormFields');
                    const title = document.getElementById('editModalTitle');
                    const idField = document.getElementById('editId');

                    idField.value = this.dataset.id;

                    if(entity === 'speaker') {
                        form.action = "{{ route('updatespeaker')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Edit Speaker";
                        fields.innerHTML = `
                            <input type="text" name="name" value="${this.dataset.name}" class="form-control mb-2" placeholder="Name">
                            <input type="text" name="designation" value="${this.dataset.designation}" class="form-control mb-2" placeholder="Designation">
                            <textarea type="text" name="organization" value="" class="form-control mb-2" placeholder="Speaker Biography">${this.dataset.organization}</textarea>
                            <input type="number" name="placement" value="${this.dataset.placement}" class="form-control mb-2" placeholder="Placement">
                            <div class="mb-2">
                                <small>Current Image:</small><br>
                                <img src="${this.dataset.image}" width="80" class="mb-2">
                                <input type="file" name="image" class="form-control">
                            </div>
                        `;
                    }
                    if(entity === 'agenda') {
                        form.action = "{{ route('updateagenda')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Edit Agenda";
                        fields.innerHTML = `
                            <input type="number" name="day" value="${this.dataset.day}" class="form-control mb-2" placeholder="Day">
                            <input type="time" name="start_time" value="${this.dataset.start_time}" class="form-control mb-2" placeholder="Start Time">
                            <input type="time" name="end_time" value="${this.dataset.end_time}" class="form-control mb-2" placeholder="End Time">
                            <input type="text" name="speaker_name" value="${this.dataset.speaker}" class="form-control mb-2" placeholder="Speaker Name">
                            <input type="text" name="session_name" value="${this.dataset.session}" class="form-control mb-2" placeholder="Session Name">
                            <textarea name="session_description" class="form-control mb-2" placeholder="Session Description">${this.dataset.description}</textarea>
                            <input type="number" name="placement" value="${this.dataset.placement}" class="form-control mb-2" placeholder="Placement">
                            <div class="mb-2">
                                <small>Current Image:</small><br>
                                <img src="${this.dataset.image}" width="80" class="mb-2">
                                <input type="file" name="image" class="form-control">
                            </div>
                        `;
                    }
                    if(entity === 'sponsor') {
                        form.action = "{{ route('updatesponsor')}}";
                        form.enctype = "multipart/form-data";
                        title.innerText = "Edit Sponsor";
                        fields.innerHTML = `
                            <input type="text" name="title" value="${this.dataset.title}" class="form-control mb-2" placeholder="Title">
                            <input type="text" name="link" value="${this.dataset.link}" class="form-control mb-2" placeholder="Link">
                            <input type="number" name="placement" value="${this.dataset.placement}" class="form-control mb-2" placeholder="Placement">
                            <div class="mb-2">
                                <small>Current Image:</small><br>
                                <img src="${this.dataset.image}" width="80" class="mb-2">
                                <input type="file" name="image" class="form-control">
                            </div>
                        `;
                    }

                }
            });
        });

        // Upload Agenda PDF Modal functionality
        const uploadModal = document.getElementById('uploadModal');
        const fileUploadArea = document.getElementById('fileUploadArea');
        const pdfFileInput = document.getElementById('pdfFile');
        const filePreview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');
        const removeFileBtn = document.getElementById('removeFile');
        const uploadForm = document.getElementById('uploadForm');

        // Set form action for upload
        uploadForm.action = "{{ route('uploadagenda') }}";

        // Open upload modal
        document.querySelectorAll('.open-modal[data-entity="uploadagenda"]').forEach(btn => {
            btn.addEventListener('click', function() {
                uploadModal.classList.add('show');
            });
        });

        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            fileUploadArea.classList.add('dragover');
        }

        function unhighlight() {
            fileUploadArea.classList.remove('dragover');
        }

        fileUploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                const file = files[0];
                if (file.type === 'application/pdf') {
                    pdfFileInput.files = files;
                    showFilePreview(file.name);
                } else {
                    alert('Please upload only PDF files.');
                }
            }
        }

        // Click to browse
        fileUploadArea.addEventListener('click', () => {
            pdfFileInput.click();
        });

        // File input change
        pdfFileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                if (file.type === 'application/pdf') {
                    showFilePreview(file.name);
                } else {
                    alert('Please upload only PDF files.');
                    resetFileInput();
                }
            }
        });

        // Remove file
        removeFileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            resetFileInput();
        });

        function showFilePreview(name) {
            fileName.textContent = name;
            filePreview.style.display = 'block';
            fileUploadArea.querySelector('.file-upload-placeholder').style.display = 'none';
        }

        function resetFileInput() {
            pdfFileInput.value = '';
            filePreview.style.display = 'none';
            fileUploadArea.querySelector('.file-upload-placeholder').style.display = 'block';
        }

        // Form submission validation
        uploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
        
            if (!pdfFileInput.files.length) {
                alert('Please select a PDF file to upload.');
                return false;
            }
            
            const file = pdfFileInput.files[0];
            if (file.type !== 'application/pdf') {
                alert('Please upload only PDF files.');
                return false;
            }

            // Create FormData and submit via AJAX
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Agenda PDF uploaded successfully!');
                    uploadModal.classList.remove('show');
                    resetFileInput();
                    // Optionally refresh the page or update UI
                    location.reload();
                } else {
                    alert('Error uploading file: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error uploading file. Please try again.');
            });
        });

        // Close upload modal
        uploadModal.querySelector('.close-modal').addEventListener('click', function() {
            uploadModal.classList.remove('show');
            resetFileInput();
        });


        // Close modal
        document.querySelectorAll(".close-modal").forEach(btn => {
            btn.addEventListener("click", function() {
                this.closest(".custom-modal").classList.remove("show");
            });
        });

    
    });
</script>
@endsection