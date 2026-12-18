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
                            <a href="#">Notice</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @include('backend.includes.message')
                            @if (isset($editNotice))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('notice.update', $editNotice->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput" value="{{ $editNotice->title }}">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="published_date" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Published Date</label>
                                            <div class="col-sm-9">

                                                <input type="date" name="published_date" id="published_date"
                                                    class="form-control custominput"
                                                    value="{{ $editNotice->published_date }}">
                                                @error('published_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1">{!! $editNotice->description !!}</textarea>
                                                @error('description')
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
                                                    <label class="custom-file-label" for="tf3">Choose image</label>
                                                    <span class="text-danger">
                                                        @error('image')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                                @if ($editNotice->image)
                                                    <img src="{{ asset('Backend/images/noticeimage/' . $editNotice->image) }}"
                                                        alt="" width="80" class="mt-2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end">
                                            <div class="m-1">
                                                <a href="{{ route('notice.index') }}"
                                                    class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                                <button class="btn btn-primary btn-sm mr-1" type="submit">Notice Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            @else
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Notice Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('notice.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <label for="published_date" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Published date</label>
                                            <div class="col-sm-9">

                                                <input type="date" name="published_date" id="published_date"
                                                    class="form-control custominput">
                                                @error('published_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1"></textarea>
                                                @error('description')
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
                                                    <label class="custom-file-label" for="tf3">Choose image</label>
                                                    <span class="text-danger">
                                                        @error('image')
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
                                <span class="mr-1"><i class="fas fa-list"></i></span>Notice List
                            </div>
                            <div class="card-body">

                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered text-center align-middle">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Title </th>
                                                <th> Published Date </th>
                                                <th> Description </th>
                                                <th> Image </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($notices as $notice)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ Str::words($notice->title, 3, '...') }}</td>
                                                <td>{{ $notice->published_date }}</td>
                                                <td>{!! Str::words($notice->description, 3, '...') !!}</td>
                                                <td><img height="30" width="30"
                                                        src="{{ asset('Backend/images/noticeimage/' . $notice->image) }}">
                                                </td>

                                                <td class="text-nowrap"><a href="{{ route('notice.edit', $notice->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <button class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $notice->id }}'
                                                            data-toggle="modal"></i></button>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $notice->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this notice?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('notice.delete', $notice->id) }}"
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
