<!-- ./wrapper -->
   <footer class="main-footer">
       <div class="float-right d-none d-sm-block">
           <b>Version</b> 2.0.0
       </div>
       <strong>Copyright &copy; {{ date('Y') }} <a target="__blank" href="https://notionhive.com">Notionhive</a>.</strong> All rights
       reserved.
   </footer>




   <!-- Control Sidebar -->
   <aside class="control-sidebar control-sidebar-dark">
       <!-- Control sidebar content goes here -->
   </aside>
   <!-- /.control-sidebar -->
   </div>
   <!-- Main Footer -->
   </div>


   {{-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script> --}}
   <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
   <!-- jQuery -->
   <script src="{{ URL::asset('/styles/admin/plugins/jquery/jquery.min.js') }}"></script>
   <!-- Bootstrap -->
   <script src="{{ URL::asset('/styles/admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

   <script src="{{ URL::asset('/styles/admin/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>


   <!-- overlayScrollbars -->
   <script src="{{ URL::asset('/styles/admin/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
   <!-- AdminLTE App -->
   <script src="{{ URL::asset('/styles/admin/dist/js/adminlte.js') }}"></script>

   <!-- dropzone -->
   <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js" integrity="sha256-uCdT6FLkY6+68Xzm4f9O0usHnJPdKv0Q0rsoXvLchP4=" crossorigin="anonymous"></script>


   <!-- Select2 -->
   <script src="{{ asset('/vendor/laravel-filemanager/js/stand-alone-button.js') }}"></script>

   <script src="{{ URL::asset('styles/admin/plugins/select2/js/select2.full.min.js') }}"></script>


   <!-- Summernote -->
   <script src="{{ URL::asset('styles/admin/plugins/summernote/summernote-bs4.js') }}"></script>

   <!-- Datatables -->

   <script src="https://cdn.datatables.net/1.10.7/js/jquery.dataTables.min.js" integrity="sha256-ehAboWaOBDId0VrLR4VG3oK+oFyIh3SchTJCdXfl33o=" crossorigin="anonymous"></script>
   <script src="https://cdn.datatables.net/buttons/2.3.2/js/dataTables.buttons.min.js" integrity="sha256-jnbRKkUmgfjJ09Q/O1Mn80GON97QkQdz7MiNEkouJoU=" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js" integrity="sha256-RbP/rbx4XeYJH6eYUniR63Jk5NEV48Gjestg49cNSWY=" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js" integrity="sha256-Xon5hF/CqTXIN9zXCJpZrwnN6P/b8YZt//YhFS/HRpA=" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js" integrity="sha256-UsYCHdwExTu9cZB+QgcOkNzUCTweXr5cNfRlAAtIlPY=" crossorigin="anonymous"></script>
   <script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.html5.min.js" integrity="sha256-AWmhrClEjtFyLHhclZ381uXwM/+RLuU/QjBwsOFBkfE=" crossorigin="anonymous"></script>
   <script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.print.min.js" integrity="sha256-wku2g1wjQDufFTYucPCfQ3jKfeWzH7V7AtrHC2IfVrU=" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js" integrity="sha256-skap9xfySMjeSbzN4U+i+9/P0tCwxJUp+l/O4ntMI2Y=" crossorigin="anonymous"></script>
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10" integrity="sha256-LV+lMeMKw9661nMAMSjxyprTyWTvF7VHN35+0JvUUE8=" crossorigin="anonymous"></script>

   <script src="{{ asset('js/builder.js') }}"></script>
   <script src="{{ asset('js/components.js') }}"></script>

   <script src="{{ asset('js/drag.js') }}"></script>
   <script src="{{ asset('js/modal.js') }}"></script>
   <script src="{{ asset('js/editor.js') }}"></script>
   <script src="{{ asset('js/filemanager.js') }}"></script>
   <script src="{{ asset('js/editor-settings.js') }}"></script>

   <script src="{{ asset('js/app.js') }}"></script>Í

   <!-- Page specific script -->
   <script>
       $(function() {



       });
   </script>

   <!-- Custom JS -->
   <script src="{{ URL::asset('styles/admin/dist/js/custom.js') }}"></script>
   @stack('scripts')

   <!-- PAGE PLUGINS -->
   </body>

   </html>
