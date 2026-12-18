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
                            <a href="#">Services</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @include('backend.includes.message')
                            @if (isset($editService))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Services Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('service.update', $editService->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput" value="{{ $editService->title }}">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1">{!! $editService->description !!}</textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="icon" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Icon</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="icon"
                                                        id="tf3">
                                                    <label class="custom-file-label" for="tf3">Choose Icon</label>
                                                    <span class="text-danger">
                                                        @error('icon')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                                @if ($editService->icon)
                                                    <img src="{{ asset('Backend/serviceicon/' . $editService->icon) }}"
                                                        alt="" width="80" class="mt-2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end">
                                            <div class="m-1">
                                                <a href="{{ route('service.index') }}"
                                                    class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                                <button class="btn btn-primary btn-sm mr-1" type="submit">Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            @else
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Services Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('service.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput">
                                                <span class="text-danger">
                                                    @error('title')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1"></textarea>
                                                <span class="text-danger">
                                                    @error('description')
                                                        {{ $message }}
                                                    @enderror
                                                </span>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="icon" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Icon</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="icon"
                                                        id="tf3">
                                                    <label class="custom-file-label" for="tf3">Choose a Icon</label>
                                                    <span class="text-danger">
                                                        @error('icon')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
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
                                <span class="mr-1"><i class="fas fa-list"></i></span> Services List
                            </div>
                            <div class="card-body">
                                
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered text-center align-middle">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Title </th>
                                                <th> Description </th>
                                                <th> Icon </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($services as $service)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $service->title }}</td>
                                                <td>{!! $service->description !!}</td>
                                                <td><img height="30" width="30"
                                                        src="{{ asset('Backend/serviceicon/' . $service->icon) }}"></td>
                                                <td class="text-nowrap"><a
                                                        href="{{ route('service.edit', $service->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <button class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $service->id }}'
                                                            data-toggle="modal"></i></button>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $service->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this Service?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('service.delete', $service->id) }}"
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
        $(document).ready(function() {
            $('#myTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "ordering": true,
                "searching": true
            });
        });
    </script>
    <script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>

    <script>
        CKEDITOR.replace('description', {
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
