@extends('backend.layouts.main')

@section('content')
<div class="container-fluid mt-5 pt-5">
  <div class="page-inner">

    <div class="d-flex align-items-left align-items-md-center  flex-column flex-md-row pt-2">
      <div class="page-header py-0 my-0">
        <h3 class="fw-bold">Data CV</h3>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <button class="btn btn-info btn-round" data-bs-toggle="modal" data-bs-target="#addData">
          <i class="fa fa-plus"></i> Upload CV
        </button>
      </div>
    </div>

    <div class="card mt-4">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>File</th>
                <th>Uploaded At</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($cvs as $cv)
              <tr>
                <td>
                  @if(Str::endsWith($cv->url_path, '.pdf'))
                    <!-- Tombol preview -->
                    <a href="#" data-bs-toggle="modal" data-bs-target="#previewCv{{ $cv->id_cv }}">
                      {{ basename($cv->url_path)  }}
                    </a>
                  @else
                    <span class="text-muted">Preview not supported</span>
                  @endif
                </td>
                <td>{{ $cv->created_at->format('d M Y H:i') }}</td>
                <td>
                  @if($cv->is_active)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-secondary">Inactive</span>
                  @endif
                </td>
                <td>
                  <div class="dropdown">
                    <button class="btn btn-icon btn-clean me-0" type="button" id="dropdownMenuButton{{ $cv->id_cv }}" data-bs-toggle="dropdown">
                      <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $cv->id_cv }}">
                      <a class="dropdown-item" href="{{ route('admin.cv.download', $cv->id_cv) }}">Download</a>
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editData{{ $cv->id_cv }}">Edit</a>

                      @if(!$cv->is_active)
                        <a class="dropdown-item text-success"
                          href="{{ route('admin.cv.activate', $cv->id_cv) }}">
                          Set Active
                        </a>

                          <a class="dropdown-item text-danger alert_demo_8"
                            href="{{ route('admin.cv.delete', $cv->id_cv) }}"
                            data-title="Are You Sure?"
                            data-text="This will permanently delete the CV!">
                            Delete
                          </a>
                      @else
                        <span class="dropdown-item text-muted">Active</span>
                      @endif
                    </div>
                  </div>
                </td>
              </tr>

              <!-- Modal Preview (hanya untuk PDF) -->
              <div class="modal fade" id="previewCv{{ $cv->id_cv }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content bg-light">
                    <div class="modal-header">
                      <h5 class="modal-title">Preview CV</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <iframe src="{{ route('admin.cv.preview', $cv->id_cv) }}" frameborder="0" width="100%" height="600px"></iframe>
                    </div>
                    <div class="modal-footer border-0">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Modal Edit -->
              <div class="modal fade" id="editData{{ $cv->id_cv }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content bg-light">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit CV</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <iframe src="{{ route('admin.cv.preview', $cv->id_cv) }}" frameborder="0" width="100%" height="600px"></iframe>
                      <form action="{{ route('admin.cv.update', $cv->id_cv) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="my-3">
                          <label>Select New CV (PDF, DOC, DOCX)</label>
                          <input type="file" name="cv_file" class="form-control" required>
                        </div>
                        <div class="modal-footer border-0">
                          <button type="submit" class="btn btn-primary">Update</button>
                          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <tr>
                <td colspan="3" class="text-center text-muted">No CV uploaded</td>
              </tr>
              @endforelse
            </tbody>

          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Add -->
<div class="modal fade" id="addData" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content bg-light">
      <div class="modal-header">
        <h5 class="modal-title">Upload CV</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.cv.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label>Select CV (PDF, DOC, DOCX)</label>
            <input type="file" name="cv_file" class="form-control" required>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-primary">Upload</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
