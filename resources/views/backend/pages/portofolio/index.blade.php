@extends('backend.layouts.main')

    @section('content')

    
            {{-- CONTENT --}}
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
                      <h4 class="card-title">Multi Filter</h4>
                      <button class="btn btn-info btn-round ms-auto" data-bs-toggle="modal" data-bs-target="#addData">
                        <i class="fa fa-plus"></i> Add Portofolio</button>
                    </div>
                  </div>

                  <div class="card-body">
                    <div class="table-responsive">
                      <table id="multi-filter-select" class="display table table-striped table-hover">
                        <thead>
                          <tr>
                            <th>Title</th>
                            <th>Field</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Tech</th>
                            <th style="width: fit-content">Img</th>
                            <th style="width: 5%">Act</th
                          </tr>
                        </thead>
                        <tfoot>
                          <tr>
                            <th>Title</th>
                            <th>Field</th>
                            <th>Role</th>
                            <th>Status</th>
                          </tr>
                        </tfoot>
                        <tbody>
                           @foreach($portofolios as $p)
                          <tr>
                            <td>{{ $p->title }}</td>
                            <td>{{ $p->fieldExperience->title ?? '-' }}</td>
                            <td>{{ $p->role }}</td>
                            <td>{{ ucfirst($p->status) }}</td>
                            <td>
                                @foreach($p->techs->take(3) as $t)
                                    <span class="badge bg-info">{{ $t->name }}</span>
                                @endforeach

                                @if($p->techs->count() > 3)
                                    <span class="badge bg-dark">+{{ $p->techs->count() - 3 }}</span>
                                @elseif ($p->techs->count() < 1)
                                  <span class="text-muted">Unset</span>
                                @endif
                            </td>


                            {{-- Bagian Image --}}
                            <td style="width: 5%">
                              <div class="avatar-group">
                                @foreach($p->images->take(2) as $img)
                                  <div class="avatar">
                                    <a href="{{ asset('storage/'.$img->url_path) }}" target="_blank">
                                      <img src="{{ asset('storage/'.$img->url_path) }}" 
                                          alt="{{ $p->title }}" 
                                          class="avatar-img rounded-circle border border-white">
                                    </a>
                                  </div>
                                @endforeach

                                @if($p->images->count() > 2)
                                  <div class="avatar">
                                    <span class="avatar-title rounded-circle border border-white bg-dark text-white">
                                      +{{ $p->images->count() - 2 }}
                                    </span>
                                  </div>
                                  @else
                                  <span class="text-muted">No Image</span>
                                @endif
                              </div>
                            </td>




                            <td>
                              <div class="dropdown">
                                <button class="btn btn-icon btn-clean me-0" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown">
                                  <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                  <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editData{{ $p->id_portofolio }}">Edit</a>
                                  <a class="dropdown-item text-danger" href="{{ route('admin.portofolio.delete', $p->id_portofolio) }}" onclick="return confirm('Yakin ingin hapus?')">Delete</a>
                                </div>
                              </div>
                            </td>

                          </tr>

                          <!-- Modal Edit -->
                          <div class="modal fade" id="editData{{ $p->id_portofolio }}" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-xl" role="document">
                              <div class="modal-content bg-light">
                                <div class="modal-header border-0">
                                  <h5 class="modal-title">
                                    <span class="fw-mediumbold"> Edit</span>
                                    <span class="fw-light"> Portofolio </span>
                                  </h5>
                                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>

                                <div class="modal-body">
                                  <form action="{{ route('admin.portofolio.update', $p->id_portofolio) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Project Title</label>
                                          <input name="title" type="text" class="form-control" value="{{ $p->title }}"/>
                                        </div>
                                      </div>
                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Role</label>
                                          <input name="role" type="text" class="form-control" value="{{ $p->role }}"/>
                                        </div>
                                      </div>

                                      <div class="col-12">
                                        <div class="form-group form-group-default">
                                          <label>Deskripsi</label>
                                          <textarea name="description" class="form-control">{{ $p->description }}</textarea>
                                        </div>
                                      </div>

                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Status</label>
                                          <select class="form-select" name="status">
                                            <option value="ongoing" {{ $p->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                            <option value="completed" {{ $p->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="paused" {{ $p->status == 'paused' ? 'selected' : '' }}>Paused</option>
                                          </select>
                                        </div>
                                      </div>

                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Field Experience</label>
                                          <select class="form-select" name="id_fieldExperience">
                                            @foreach($fieldExperiences as $exp)
                                              <option value="{{ $exp->id_fieldExperience }}" {{ $p->id_fieldExperience == $exp->id_fieldExperience ? 'selected' : '' }}>
                                                {{ $exp->title }}
                                              </option>
                                            @endforeach
                                          </select>
                                        </div>
                                      </div>

                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Start Date</label>
                                          <input name="start" type="date" class="form-control" value="{{ $p->start }}"/>
                                        </div>
                                      </div>
                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>End Date</label>
                                          <input name="end" type="date" class="form-control" value="{{ $p->end }}"/>
                                        </div>
                                      </div>

                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>Project Url</label>
                                          <input name="url_project" type="url" class="form-control" value="{{ $p->url_project }}"/>
                                        </div>
                                      </div>
                                      <div class="col-12 col-md-6">
                                        <div class="form-group form-group-default">
                                          <label>GitHub Url</label>
                                          <input name="url_github" type="url" class="form-control" value="{{ $p->url_github }}"/>
                                        </div>
                                      </div>

                                      <div class="col-12">
                                        <div class="form-group form-group-default">
                                          <label>Project Image (Upload baru jika ingin tambah)</label>
                                          <input name="images[]" type="file" class="form-control" multiple />

                                          <div class="mt-2 d-flex flex-wrap gap-2">
                                            @foreach($p->images as $img)
                                              <div class="position-relative d-inline-block">

                                                <a href="{{ asset('storage/'.$img->url_path) }}" target="_blank">
                                                  <img src="{{ asset('storage/'.$img->url_path) }}" class="img-thumbnail" style="height:60px;">
                                                </a>
                                                <!-- Tombol hapus -->
                                                <a href="{{ route('admin.portofolio.image.delete', $img->id_portofImage) }}"
                                                  class="btn btn-sm btn-danger p-1 position-absolute top-0 start-100 translate-middle"
                                                  onclick="return confirm('Hapus gambar ini?')">×</a>
                                              </div>
                                            @endforeach
                                          </div>
                                        </div>
                                      </div>


                                      <div class="col-12">
                                        <div class="form-group">
                                          <label class="form-label">Technology Used</label>
                                          <div class="selectgroup selectgroup-pills">
                                            @foreach($techs as $tech)
                                            <label class="selectgroup-item">
                                              <input type="checkbox" name="techs[]" value="{{ $tech->id_tech }}" class="selectgroup-input"
                                                {{ $p->techs->contains($tech->id_tech) ? 'checked' : '' }}>
                                              <span class="selectgroup-button">{{ $tech->name }}</span>
                                            </label>
                                            @endforeach
                                          </div>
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

            <!-- Modal -->
            <div class="modal fade" id="addData" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content bg-light">

                  <div class="modal-header border-0">
                    <h5 class="modal-title">
                      <span class="fw-mediumbold"> Add</span>
                      <span class="fw-light"> Portofolio </span>
                    </h5>
                    <button
                      type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>

                  <div class="modal-body">
                    <form action="{{ route('admin.portofolio.store') }}" method="POST" enctype="multipart/form-data">
                      @csrf
                      <div class="row">

                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Project Title</label>
                            <input name="title" type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Role</label>
                            <input name="role" type="text" class="form-control"/>
                          </div>
                        </div>

                        <div class="col-12">
                          <div class="form-group form-group-default">
                            <label>Deskripsi</label>
                            <textarea name="description" type="text" class="form-control"></textarea>
                          </div>
                        </div>
                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Status</label>
                            <select class="form-select" name="status">
                               <option value="ongoing">Ongoing</option>
                              <option value="completed">Completed</option>
                              <option value="paused">Paused</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Field Experience</label>
                            <select class="form-select" name="id_fieldExperience">
                              @foreach($fieldExperiences as $exp)
                                  <option value="{{ $exp->id_fieldExperience }}">{{ $exp->title }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>

                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Start Date</label>
                            <input name="start" type="date" class="form-control"/>
                          </div>
                        </div>
                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>End Date</label>
                            <input name="end" type="date" class="form-control" placeholder="fill name"/>
                          </div>
                        </div>
                        
                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>Project Url</label>
                            <input name="url_project" type="url" class="form-control"/>
                          </div>
                        </div>
                        <div class="col-12 col-md-6">
                          <div class="form-group form-group-default">
                            <label>GitHub Url</label>
                            <input name="url_github" type="url" class="form-control" />
                          </div>
                        </div>

                        <div class="col-12">
                          <div class="form-group form-group-default">
                            <label>Project Image</label>
                            <input name="images[]" type="file" class="form-control" multiple />
                          </div>
                        </div>
                        
                        <div class="col-12">
                          <div class="form-group">
                            <label class="form-label">Technology Used</label>
                            <div class="selectgroup selectgroup-pills">
                              @foreach($techs as $tech)
                              <label class="selectgroup-item">
                                <input type="checkbox" name="techs[]" value="{{ $tech->id_tech }}" class="selectgroup-input"/>
                                <span class="selectgroup-button">{{ $tech->name }}</span>
                              </label>
                              @endforeach
                            </div>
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
                    $("#basic-datatables").DataTable({});

                    $("#multi-filter-select").DataTable({
                      pageLength: 5,
                      initComplete: function () {
                        this.api()
                          .columns()
                          .every(function () {
                            var column = this;
                            var select = $(
                              '<select class="form-select"><option value=""></option></select>'
                            )
                              .appendTo($(column.footer()).empty())
                              .on("change", function () {
                                var val = $.fn.dataTable.util.escapeRegex($(this).val());

                                column
                                  .search(val ? "^" + val + "$" : "", true, false)
                                  .draw();
                              });

                            column
                              .data()
                              .unique()
                              .sort()
                              .each(function (d, j) {
                                select.append(
                                  '<option value="' + d + '">' + d + "</option>"
                                );
                              });
                          });
                      },
                    });

                    // Add Row
                    $("#add-row").DataTable({
                      pageLength: 5,
                    });

                    var action =
                      '<td> <div class="form-button-action"> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-primary btn-lg" data-original-title="Edit Task"> <i class="fa fa-edit"></i> </button> <button type="button" data-bs-toggle="tooltip" title="" class="btn btn-link btn-danger" data-original-title="Remove"> <i class="fa fa-times"></i> </button> </div> </td>';

                    $("#addRowButton").click(function () {
                      $("#add-row")
                        .dataTable()
                        .fnAddData([
                          $("#addName").val(),
                          $("#addPosition").val(),
                          $("#addOffice").val(),
                          action,
                        ]);
                      $("#addRowModal").modal("hide");
                    });
                  });
                </script>

@endsection