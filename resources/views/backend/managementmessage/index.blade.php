@extends('backend.layouts.main')
@section('content')
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active">
                            <a href="#"> <i class="fa fa-home mr-1"></i>Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">Management Message</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @include('backend.includes.message')
                            @if (isset($editmmessage))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Management Message Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('mmessage.update', $editmmessage->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group row mb-1">
                                            <label for="name" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Name</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="name" id="name"
                                                    class="form-control custominput" value="{{ $editmmessage->name }}">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="email" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Email</label>
                                            <div class="col-sm-9">

                                                <input type="email" name="email" id="email"
                                                    class="form-control custominput" value="{{ $editmmessage->email }}">
                                                @error('email')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>


                                        <div class="form-group row mb-1">
                                            <label for="phone" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Phone</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="phone" id="phone"
                                                    class="form-control custominput" value="{{ $editmmessage->phone }}">
                                                @error('phone')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                          <div class="form-group row mb-1">
                                            <label for="designation" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Designation</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="designation" id="designation"
                                                    class="form-control custominput" value="{{ $editmmessage->designation }}">
                                                @error('designation')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                         <div class="form-group row mb-1">
                                            <label for="organization" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Organization</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="organization" id="organization"
                                                    class="form-control custominput" value="{{ $editmmessage->organization }}">
                                                @error('organization')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>


                                        <div class="form-group row mb-1">
                                            <label for="message" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Message</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="message" id="message" class="form-control form-control-sm" rows="1">{!! $editmmessage->message !!}</textarea>
                                                @error('message')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="image" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Image</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="image"
                                                        id="tf3">
                                                    <label class="custom-file-label" for="tf3">Choose Image</label>
                                                </div>
                                                @if ($editmmessage->image)
                                                    <img src="{{ asset('Backend/managementimage/' . $editmmessage->image) }}"
                                                        alt="" width="80" height="80" class="mt-2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end">
                                            <div class="m-1">
                                                <a href="{{ route('home.index') }}"
                                                    class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                                <button class="btn btn-primary btn-sm mr-1" type="submit">Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            @else
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Management Message Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('mmessage.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group row mb-1">
                                            <label for="name" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Name</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="name" id="name"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('name')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="email" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Email</label>
                                            <div class="col-sm-9">
                                                <input type="email" name="email" id="email"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('email')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="phone" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Phone</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="phone" id="phone"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('phone')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="designation" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Designation</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="designation" id="designation"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('designation')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="organization" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Organization</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="organization" id="organization"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('organization')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="message" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Message</label>
                                            <div class="col-sm-9">
                                                <textarea name="message" id="message" class="form-control custominput" rows="1"></textarea>
                                                <span class="text-danger">
                                                    @error('message')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="image" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Image</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="image"
                                                        id="tf3">
                                                    <label class="custom-file-label" for="tf3">Choose Image</label>
                                                </div>
                                            </div>
                                        </div>

                                </div>
                                <div class="card-footer d-flex justify-content-end">
                                    <div class="m-1">
                                        <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                        <button class="btn btn-primary btn-sm mr-1" type="submit">Save
                                        </button>
                                    </div>
                                </div>
                                </form>
                            @endif
                        </div>



                    </div>
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header"style="font-size: 17px; font-weight: normal;">
                                <span class="mr-1"><i class="fas fa-list"></i></span> Slider List
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Name </th>
                                                <th> Email </th>
                                                <th> Phone </th>
                                                <th> Designation </th>
                                                <th> Organization </th>
                                                <th> Message </th>
                                                <th> Image </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($managementmessages as $message)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $message->name }}</td>
                                                <td>{{ $message->email }}</td>
                                                <td>{{ $message->phone }}</td>
                                                <td>{{ $message->designation }}</td>
                                                <td>{{ $message->organization }}</td>
                                                <td>{!! Str::words($message->message, 3, '...') !!}</td>
                                                <td><img height="30" width="30"
                                                        src="{{ asset('Backend/managementimage/' . $message->image) }}"></td>
                                                <td class="text-nowrap"><a href="{{ route('mmessage.edit', $message->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <a class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $message->id }}'
                                                            data-toggle="modal"></i></a>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $message->id }}" tabindex="-1"
                                                role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="exampleModalLabel">Confirmation
                                                                Message</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure want to delete this Message?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('mmessage.delete', $message->id) }}"
                                                                method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Confirm</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
                                    </table><!-- /.table -->
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        let table = new DataTable('#myTable');
    </script>
    <script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('message', {
            height: 100
        });
    </script>
    <script>
        $(document).ready(function() {
            @if (session('success'))
                $('#successToast').toast({
                    delay: 3000
                }); // 3 sec
                $('#successToast').toast('show');
            @endif
        });
    </script>
@endpush
