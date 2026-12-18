 @extends('frontend.layouts.main')
 @section('content')
     <div class="section-title mt-2">
         <h3 style="font-weight:600;"><a class="text-black" href="{{ route('front.home') }}">Home /</a>Notice Details</h3>
         {{-- <p>Need Help? Contact Us</p> --}}
     </div>
     <div class="container my-4">
         <div class="row justify-content-center">
             <div class="col-lg-10">


                 <div class="card shadow-sm border-0">

                     <img src="{{ asset('Backend/images/noticeimage/' . $notice->image) }}" class="img-fluid w-100"
                         alt="Event Image" style="height: 350px; object-fit: cover; border-radius: 0;">
                     <div class="card-body">
                         <h3 class="card-title">{{ $notice->title }}</h3>
                         <small class="text-muted">Published on
                             {{ \Carbon\Carbon::createFromFormat('Y-m-d', $notice->published_date)->format('d-M-y') }}
                         </small>
                         <p class="card-text text-muted">
                             {!! $notice->description !!}
                         </p>
                     </div>
                 </div>


             </div>
         </div>
     </div>
 @endsection

