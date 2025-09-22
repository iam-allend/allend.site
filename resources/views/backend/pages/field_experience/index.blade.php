@extends('backend.layouts.main')

@section('content')

<div class="container-fluid mt-5 pt-5">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2">
        <div class="page-header py-0 my-0">
            <h3 class="fw-bold">Field Experience</h3>
            <ul class="breadcrumbs py-0 my-0">
            <li class="nav-home">
                <a href="#"><i class="icon-home"></i></a>
            </li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Tables</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="#">Field Experience</a></li>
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
          <h4 class="card-title">Data Field Experience</h4>
          <button class="btn btn-info btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addData">
            <i class="fa fa-plus"></i> Add Field Experience
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table id="multi-filter-select" class="display table table-striped table-hover">
            <thead>
              <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Years</th>
                <th>Projects</th>
                <th style="width: 5%">Act</th>
              </tr>
            </thead>
            <tfoot>
              <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Years</th>
                <th>Projects</th>
              </tr>
            </tfoot>
            <tbody>
              @foreach($experiences as $exp)
              <tr>
                <td>{{ $exp->title }}</td>
                <td>{{ $exp->description }}</td>
                <td>{{ $exp->years }}</td>
                <td>{{ $exp->portofolios_count }}</td>
                <td>
                  <div class="dropdown">
                    <button class="btn btn-icon btn-clean me-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                      <i class="fas fa-ellipsis-h"></i>
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editData{{ $exp->id_fieldExperience }}">Edit</a>
                      <a class="dropdown-item text-danger alert_demo_8"
                        href="{{ route('admin.field-experience.delete', $exp->id_fieldExperience) }}" 
                        data-title="Are You Sure?" 
                        data-text="This operation will permanently delete the data!">
                        Delete
                      </a>

                    </div>
                  </div>
                </td>
              </tr>

              <!-- Modal Edit -->
              <div class="modal fade" id="editData{{ $exp->id_fieldExperience }}" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                  <div class="modal-content bg-light">
                    <div class="modal-header border-0">
                      <h5 class="modal-title">
                        <span class="fw-mediumbold"> Edit</span>
                        <span class="fw-light"> Experience </span>
                      </h5>
                      <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <form action="{{ route('admin.field-experience.update', $exp->id_fieldExperience) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                          <div class="col-12 col-md-6">
                            <div class="form-group form-group-default">
                              <label>Title</label>
                              <input name="title" type="text" class="form-control" value="{{ $exp->title }}"/>
                            </div>
                          </div>
                          <div class="col-12 col-md-6">
                            <div class="form-group form-group-default">
                              <label>Years</label>
                              <input name="years" type="number" class="form-control" value="{{ $exp->years }}"/>
                            </div>
                          </div>
                          <div class="col-12">
                            <div class="form-group form-group-default">
                              <label>Description</label>
                              <textarea name="description" class="form-control">{{ $exp->description }}</textarea>
                            </div>
                          </div>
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
<div class="modal fade" id="addData" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content bg-light">
      <div class="modal-header border-0">
        <h5 class="modal-title">
          <span class="fw-mediumbold"> Add</span>
          <span class="fw-light"> Experience </span>
        </h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{ route('admin.field-experience.store') }}" method="POST">
          @csrf
          <div class="row">
            <div class="col-12 col-md-6">
              <div class="form-group form-group-default">
                <label>Title</label>
                <input name="title" type="text" class="form-control" required/>
              </div>
            </div>
            <div class="col-12 col-md-6">
              <div class="form-group form-group-default">
                <label>Years</label>
                <input name="years" type="number" class="form-control" required/>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group form-group-default">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
              </div>
            </div>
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
