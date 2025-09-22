@extends('backend.layouts.main')

@section('content')
<div class="container-fluid mt-5 pt-5">
  <div class="page-inner">

    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2">
      <div class="page-header py-0 my-0">
        <h3 class="fw-bold">Tech Management</h3>
        <ul class="breadcrumbs py-0 my-0">
          <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="#">Tables</a></li>
          <li class="separator"><i class="icon-arrow-right"></i></li>
          <li class="nav-item"><a href="#">Tech</a></li>
        </ul>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="#" class="btn btn-info btn-round" data-bs-toggle="modal" data-bs-target="#addData">
          <i class="fa fa-plus"></i> Add Tech
        </a>
      </div>
    </div>
    <h6 class="op-7 mb-2 mb-5">Kelola data teknologi yang digunakan</h6>

    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Data Tech</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table id="multi-filter-select" class="display table table-striped table-hover">
            <thead>
              <tr>
                <th>Name</th>
                <th>Skill Type</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($techs as $t)
              <tr>
                <td>{{ $t->name }}</td>
                <td>
                  <span class="badge bg-primary">
                    {{ $t->skillType->name ?? '-' }}
                  </span>
                </td>
                <td>
                  <div class="dropdown">
                    <button class="btn btn-icon btn-clean me-0" type="button" id="dropdownMenuButton{{ $t->id_tech }}" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $t->id_tech }}">
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editData{{ $t->id_tech }}">Edit</a>
                      <a class="dropdown-item text-danger alert_demo_8"
                        href="{{ route('admin.tech.delete', $t->id_tech) }}" 
                        data-title="Are You Sure?" 
                        data-text="This operation will permanently delete the data!">
                        Delete
                      </a>
                    </div>
                  </div>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editData{{ $t->id_tech }}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog">
                  <div class="modal-content bg-light">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Tech</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <form action="{{ route('admin.tech.update', $t->id_tech) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-3">
                          <label>Name</label>
                          <input type="text" name="name" value="{{ $t->name }}" class="form-control">
                        </div>
                        <div class="mb-3">
                          <label>Skill Type</label>
                          <select name="id_skillType" class="form-select">
                            @foreach($skillTypes as $s)
                              <option value="{{ $s->id_skillType }}" {{ $t->id_skillType == $s->id_skillType ? 'selected' : '' }}>
                                {{ $s->name }}
                              </option>
                            @endforeach
                          </select>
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
        <h5 class="modal-title">Add Tech</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.tech.store') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
          </div>
          <div class="mb-3">
            <label>Skill Type</label>
            <select name="id_skillType" class="form-select">
              @foreach($skillTypes as $s)
                <option value="{{ $s->id_skillType }}">{{ $s->name }}</option>
              @endforeach
            </select>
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

<script>
  $(document).ready(function () {
    $("#multi-filter-select").DataTable({
      pageLength: 5,
      initComplete: function () {
        this.api()
          .columns()
          .every(function () {
            var column = this;
            var select = $('<select class="form-select"><option value=""></option></select>')
              .appendTo($(column.footer()).empty())
              .on("change", function () {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                column.search(val ? "^" + val + "$" : "", true, false).draw();
              });
            column.data().unique().sort().each(function (d, j) {
              select.append('<option value="' + d + '">' + d + "</option>");
            });
          });
      },
    });
  });

</script>
@endsection
