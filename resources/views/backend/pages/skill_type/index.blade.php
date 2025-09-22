@extends('backend.layouts.main')

@section('content')
<div class="container-fluid mt-5 pt-5">
  <div class="page-inner">

    <div class="d-flex align-items-left align-items-md-center  flex-column flex-md-row pt-2">
      <div class="page-header py-0 my-0">
        <h3 class="fw-bold">DataTables.Net</h3>
        <ul class="breadcrumbs py-0 my-0">
          <li class="nav-home">
            <a href="#">
              <i class="icon-home"></i>
            </a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Tables</a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Datatables</a>
          </li>
        </ul>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
        <a href="#" class="btn btn-info btn-round">Add Customer</a>
      </div>
    </div>
    <h6 class="op-7 mb-2 mb-5">Free Bootstrap 5 Admin Dashboard</h6>

    <div class="card">
      <div class="card-header">
        <div class="d-flex align-items-center">
          <h4 class="card-title">Data Skill Type</h4>
          <button class="btn btn-info btn-round ms-auto"
                  data-bs-toggle="modal"
                  data-bs-target="#addData">
            <i class="fa fa-plus"></i> Add Skill Types
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="table-responsive">

          <table id="multi-filter-select" class="display table table-striped table-hover">
            <thead>
              <tr>
                <th>Name</th>
                <th>Total Tech</th>
                <th>Description</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($skillTypes as $s)
              <tr>
                <td>{{ $s->name }}</td>
                <td>
                  <span class="badge bg-info fw-bold">
                    {{ $s->techs->count() }} Tech
                  </span>
                </td>
                <td>{{ $s->description ?? '-' }}</td>

                <td>
                  <div class="dropdown">
                    <button class="btn btn-icon btn-clean me-0" type="button" id="dropdownMenuButton{{ $s->id_skillType }}" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $s->id_skillType }}">
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editData{{ $s->id_skillType }}">Edit</a>

                      <!-- Delete link: menggunakan atribut data-method="delete" -->
                      <a class="dropdown-item text-danger alert_demo_8"
                        href="{{ route('admin.skilltype.delete', $s->id_skillType) }}"
                        data-title="Are You Sure"
                        data-text="This operation will permanently delete the data!">
                        Delete
                      </a>
                    </div>
                  </div>
                </td>

              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editData{{ $s->id_skillType }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog">
                  <div class="modal-content bg-light">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Skill Type</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <form action="{{ route('admin.skilltype.update', $s->id_skillType) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-3">
                          <label>Name</label>
                          <input type="text" name="name" value="{{ $s->name }}" class="form-control">
                        </div>
                        <div class="mb-3">
                          <label>Description</label>
                          <textarea name="description" class="form-control">{{ $s->description }}</textarea>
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
              @endforeach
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
        <h5 class="modal-title">Add Skill Type</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.skilltype.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
          </div>
          <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-primary">Add</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
