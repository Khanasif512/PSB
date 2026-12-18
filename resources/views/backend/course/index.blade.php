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
                            <a href="#">Training</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">
                @include('backend.includes.message')
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-pen-to-square mr-1"></i> Public training page
                    </div>
                    <div class="card-body">
                        <form action="{{ route('course.page-content.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="course-page-eyebrow">Eyebrow</label>
                                    <input id="course-page-eyebrow" class="form-control" name="eyebrow"
                                        maxlength="80" required value="{{ old('eyebrow', $coursePage->eyebrow) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="course-page-heading">Heading</label>
                                    <input id="course-page-heading" class="form-control" name="heading"
                                        maxlength="120" required value="{{ old('heading', $coursePage->heading) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="course-page-highlight">Highlighted words</label>
                                    <input id="course-page-highlight" class="form-control" name="highlight"
                                        maxlength="80" required value="{{ old('highlight', $coursePage->highlight) }}">
                                </div>
                            </div>
                            <div class="form-row align-items-end">
                                <div class="form-group col-lg-9">
                                    <label for="course-page-description">Introduction</label>
                                    <textarea id="course-page-description" class="form-control" name="description"
                                        rows="3" maxlength="1000" required>{{ old('description', $coursePage->description) }}</textarea>
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="course-page-button">Registration link label</label>
                                    <input id="course-page-button" class="form-control" name="button_label"
                                        maxlength="80" required value="{{ old('button_label', $coursePage->button_label) }}">
                                </div>
                            </div>
                            <button class="btn btn-primary" type="submit">Save training page</button>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @if (isset($editCourse))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Training Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('course.update', $editCourse->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput" value="{{ $editCourse->title }}">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1">{!! $editCourse->description !!}</textarea>
                                                @error('description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="start" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Starts</label>
                                            <div class="col-sm-9">
                                                <input type="date" name="start" id="start" class="form-control"
                                                    value="{{ old('start', $editCourse->start) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="end" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Ends</label>
                                            <div class="col-sm-9">
                                                <input type="date" name="end" id="end" class="form-control"
                                                    value="{{ old('end', $editCourse->end) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="file" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Resource file</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="file"
                                                        id="tf3" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.ppt,.pptx">
                                                    <label class="custom-file-label" for="tf3">Choose</label>
                                                </div>
                                                @if ($editCourse->file)
                                                    <a class="d-inline-block mt-2"
                                                        href="{{ asset('Backend/coursefile/' . $editCourse->file) }}"
                                                        target="_blank" rel="noopener">
                                                        Current file: {{ $editCourse->file }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end">
                                            <div class="m-1">
                                                <a href="{{ route('course.index') }}"
                                                    class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                                <button class="btn btn-primary btn-sm mr-1" type="submit">Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            @else
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Training Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data">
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
                                            <label for="start" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Starts</label>
                                            <div class="col-sm-9">
                                                <input type="date" name="start" id="start" class="form-control"
                                                    value="{{ old('start') }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="end" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Ends</label>
                                            <div class="col-sm-9">
                                                <input type="date" name="end" id="end" class="form-control"
                                                    value="{{ old('end') }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="file" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Resource file</label>
                                            <div class="col-md-9">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="file"
                                                        id="tf3" accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.ppt,.pptx">
                                                    <label class="custom-file-label" for="tf3">Choose </label>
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
                                <span class="mr-1"><i class="fas fa-list"></i></span> Training resources
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Title </th>
                                                <th> Description </th>
                                                <th> File </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($courses as $course)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $course->title }}</td>
                                                <td>{!! $course->description !!}</td>
                                                <td>
                                                    @if ($course->file)
                                                        <a href="{{ asset('Backend/coursefile/' . $course->file) }}"
                                                            target="_blank" rel="noopener">{{ $course->file }}</a>
                                                    @else
                                                        <span class="text-muted">No file</span>
                                                    @endif
                                                </td>
                                                <td class="text-nowrap"><a href="{{ route('course.edit', $course->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <button class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $course->id }}'
                                                            data-toggle="modal"></i></button>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $course->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this Training?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('course.delete', $course->id) }}"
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
