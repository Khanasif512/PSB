 @extends('frontend.layouts.main')
 @section('content')
     <div class="section-title mt-2">
         <h3 style="font-weight:600;"><a class="text-black" href="{{ route('front.home') }}">Home /</a>Notice</h3>
         {{-- <p>Need Help? Contact Us</p> --}}
     </div>
     <div class="container my-4">
         <div class="row justify-content-center">
             <div class="col-lg-10">
                 <div class="card">
                     <div class="card-header" style="font-size: 17px; font-weight: normal;">
                         <span class="mr-1"><i class="fas fa-list"></i></span> Notice List
                     </div>
                     <div class="card-body">
                         <div class="table-responsive">
                             <table id="myTable" class="table table-striped table-bordered">
                                 <table id="myTable" class="table table-striped table-bordered">
                                     <thead>
                                         <tr>
                                             <th> Id </th>
                                             <th> Title </th>
                                             <th> Published date </th>
                                             <th class="text-nowrap text-center"> Action</th>
                                         </tr>
                                     </thead>
                                     @foreach ($notices as $notice)
                                         <tr>
                                             <td class="p-1">{{ $loop->iteration }}</td>
                                             <td class="p-1"><a href="{{route('notice.details',$notice->slug)}}">{{ $notice->title }}</a></td>
                                             <td class="p-1">{{ $notice->published_date }}</td>
                                           
                                           
                                             <td class="text-center p-1">
                                                 @if ($notice->image)
                                                     <a href="{{ asset('Backend/images/noticeimage/' . $notice->image) }}"
                                                         target="_blank" class="text-dark mr-2">
                                                         <i class="fas fa-eye"></i>
                                                     </a>

                                                     <!-- Download PDF -->
                                                     <a href="{{ asset('Backend/images/noticeimage/' . $notice->image) }}" download
                                                         class="text-success">
                                                         <i class="fas fa-download"></i>
                                                     </a>
                                                 @endif
                                             </td>
                                         </tr>
                                       
                                     @endforeach

                                     {{-- <tfoot>
                                        <tr>
                                            <th> Name </th>
                                            <th> Position </th>
                                            <th> Office </th>
                                            <th> Extn. </th>
                                            <th> Start date </th>
                                            <th> Salary </th>
                                        </tr>
                                    </tfoot> --}}
                                 </table>
                             </table>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
 @push('js')
     <script>
         $(document).ready(function() {
             $('#myTable').DataTable({
                 "pageLength": 5,
                 "lengthMenu": [5, 10, 25, 50],
                 "ordering": true,
                 "searching": true
             });
         });
     </script>
 @endpush
