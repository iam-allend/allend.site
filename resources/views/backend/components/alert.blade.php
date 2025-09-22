@if(session('notify'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            $.notify({
                icon: "{{ session('notify.icon') }}",
                title: "<strong>{{ session('notify.title') }}</strong><br>",
                message: "{{ session('notify.message') }}"
            },{
                type: "{{ session('notify.type') }}", // success, danger, warning, info
                placement: {
                    from: "top",
                    align: "right"
                },
                time: 2000,
                delay: 10000,
                allow_dismiss: true,
            });
        });
    </script>
@endif
