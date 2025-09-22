
      </div>

    </div>
    
    <script src="{{ asset('storage/backend/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/core/bootstrap.min.js') }}"></script>

    <script src="{{ asset('storage/backend/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/plugin/jsvectormap/world.js') }}"></script>
    {{-- <script src="{{ asset('storage/backend/js/plugin/sweetalert/sweetalert.min.js') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('storage/backend/js/kaiadmin.min.js') }}"></script>
    <script src="{{ asset('storage/backend/js/setting-demo.js') }}"></script>
    <script src="{{ asset('storage/backend/js/demo.js') }}"></script>

    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>

    <script>
      $("#displayNotif").on("click", function () {
        var placementFrom = $("#notify_placement_from option:selected").val();
        var placementAlign = $("#notify_placement_align option:selected").val();
        var state = $("#notify_state option:selected").val();
        var style = $("#notify_style option:selected").val();
        var content = {};

        content.message =
          'Turning standard Bootstrap alerts into "notify" like notifications';
        content.title = "Bootstrap notify";
        if (style == "withicon") {
          content.icon = "fa fa-bell";
        } else {
          content.icon = "none";
        }
        content.url = "index.html";
        content.target = "_blank";

        $.notify(content, {
          type: state,
          placement: {
            from: placementFrom,
            align: placementAlign,
          },
          time: 1000,
          delay: 1000,
        });
      });
    </script>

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
        
      });
    </script>
    
    <script>
    var SweetAlert2Demo = (function () {
      var initDemos = function () {
        $(".alert_demo_8").click(function (e) {
          e.preventDefault();

          var title = $(this).data("title");
          var text = $(this).data("text");
          var url = $(this).attr("href");

          Swal.fire({
            title: title,
            text: text,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            customClass: {
              confirmButton: "btn btn-info mb-3 me-2",
              cancelButton: "btn btn-dark mb-3"
            },
            buttonsStyling: false
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = url;
            } else {
              Swal.fire({
                title: "Cancelled",
                text: "Data deletion canceled!",
                icon: "info",
                confirmButtonText: "OK",
                customClass: {
                  confirmButton: "btn btn-info mb-3"
                },
                buttonsStyling: false
              });
            }
          });
        });
      };

      return {
        init: function () {
          initDemos();
        },
      };
    })();

    // Panggil init di sini
    jQuery(document).ready(function () {
      SweetAlert2Demo.init();
    });
  </script>


    
  </body>
</html>
