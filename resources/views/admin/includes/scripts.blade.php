{{-- DataTables --}}
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>

{{-- Core template (urutan penting) --}}
<script src="{{ asset('admin-panel/assets/libs/popper.js/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('admin-panel/assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('admin-panel/assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
<script src="{{ asset('admin-panel/assets/extra-libs/sparkline/sparkline.js') }}"></script>
<script src="{{ asset('admin-panel/dist/js/waves.js') }}"></script>
<script src="{{ asset('admin-panel/dist/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('admin-panel/dist/js/custom.min.js') }}"></script>

{{-- Calendar --}}
<script src="{{ asset('admin-panel/assets/libs/moment/min/moment.min.js') }}"></script>
<script src="{{ asset('admin-panel/dist/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('admin-panel/assets/libs/fullcalendar/dist/fullcalendar.min.js') }}"></script>
<script src="{{ asset('admin-panel/dist/js/pages/calendar/cal-init.js') }}"></script>

{{-- Toastr --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
{!! Toastr::message() !!}