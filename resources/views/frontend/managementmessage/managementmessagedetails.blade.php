 @extends('frontend.layouts.main')
 @section('content')
 <div class="container section-title aos-init aos-animate" data-aos="fade-up">
            <h3 style="font-weight:600;"><a class="text-black" href="{{route('front.home')}}">Home /</a>{{$mmessages->designation}} Message</h3>
           
        </div>
     <div class="container">
         <div class="management-header">
             <h2>Message from {{$mmessages->designation}}</h2>
             <p style=" border:1px solid #5f727c; width:40px;"></p>
         </div>
         <div class="row">
             <div class="col-md-4">
                 <div class="management-img">
                     <img src="{{ asset('Backend/managementimage/'.$mmessages->image) }}" alt="">
                 </div>

             </div>
             <div class="col-md-8">
                 <div class="managment-details">
                     <h4 class="name">{{$mmessages->name}}</h4>
                     <h5 class="">{{$mmessages->designation}}</h5>
                     <h6 class="">{{$mmessages->organization}}</h6>
                     <h6 class="">Email:{{$mmessages->email}}</h6>
                     <h6 class="">Phone:{{$mmessages->phone}}</h6>
                     <p style="text-align: justify">
                        {!!$mmessages->message !!}
                     </p>

                 </div>
             </div>
         </div>
     </div>
 @endsection
