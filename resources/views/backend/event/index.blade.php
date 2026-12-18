@extends('backend.layouts.main')
@section('content')
    @php
        $eventPageSections = [
            [
                'key' => 'hero',
                'title' => 'Hero section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'title', 'label' => 'Page title'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                    ['key' => 'archive_link', 'label' => 'Archive link label'],
                    ['key' => 'visual_caption', 'label' => 'Visual caption'],
                    ['key' => 'footer_left', 'label' => 'Bottom-left caption'],
                    ['key' => 'footer_right', 'label' => 'Bottom-right caption'],
                ],
            ],
            [
                'key' => 'next',
                'title' => 'Next event section',
                'fields' => [
                    ['key' => 'label', 'label' => 'Section label'],
                    ['key' => 'details_label', 'label' => 'Event details link label'],
                    ['key' => 'media_caption', 'label' => 'Event image caption'],
                    ['key' => 'tba_label', 'label' => 'No-date label'],
                    ['key' => 'empty_heading', 'label' => 'Empty-state heading'],
                    ['key' => 'empty_intro', 'label' => 'Empty-state description', 'type' => 'textarea'],
                    ['key' => 'linkedin_label', 'label' => 'LinkedIn button label'],
                    ['key' => 'member_label', 'label' => 'Membership button label'],
                ],
            ],
            [
                'key' => 'formats',
                'title' => 'Event formats section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                ],
                'repeater' => [
                    'key' => 'items',
                    'label' => 'Format card',
                    'fields' => [
                        ['key' => 'meta', 'label' => 'Small category label'],
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ],
                ],
            ],
            [
                'key' => 'archive',
                'title' => 'Archive section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'count_singular', 'label' => 'Singular event-count label'],
                    ['key' => 'count_plural', 'label' => 'Plural event-count label'],
                    ['key' => 'count_suffix', 'label' => 'Event-count suffix'],
                    ['key' => 'date_unknown', 'label' => 'Missing-date label'],
                    ['key' => 'empty_heading', 'label' => 'Empty-state heading'],
                    ['key' => 'empty_intro', 'label' => 'Empty-state description', 'type' => 'textarea'],
                    ['key' => 'empty_link_label', 'label' => 'Empty-state link label'],
                ],
            ],
            [
                'key' => 'detail',
                'title' => 'Event detail page',
                'fields' => [
                    ['key' => 'default_type', 'label' => 'Default event type'],
                    ['key' => 'published_prefix', 'label' => 'Published-date prefix'],
                    ['key' => 'all_events_label', 'label' => 'All-events link label'],
                    ['key' => 'back_label', 'label' => 'Back link label'],
                    ['key' => 'stay_connected_eyebrow', 'label' => 'Stay-connected eyebrow'],
                    ['key' => 'stay_connected_heading', 'label' => 'Stay-connected heading'],
                    ['key' => 'stay_connected_intro', 'label' => 'Stay-connected description', 'type' => 'textarea'],
                    ['key' => 'join_label', 'label' => 'Membership button label'],
                    ['key' => 'description_fallback', 'label' => 'Missing-description message', 'type' => 'textarea'],
                ],
            ],
            [
                'key' => 'join',
                'title' => 'Join section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                    ['key' => 'linkedin_label', 'label' => 'LinkedIn link label'],
                    ['key' => 'member_label', 'label' => 'Membership button label'],
                ],
            ],
        ];
    @endphp

    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active">
                            <a href="#"> <i class="fa fa-home mr-1"></i>Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="#">Event</a>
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
                        <i class="fas fa-pen-to-square mr-1"></i> Public event page content
                    </div>
                    <div class="card-body">
                        <form action="{{ route('event.page-content.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            @foreach ($eventPageSections as $section)
                                <details class="card mb-3" @if ($loop->first) open @endif>
                                    <summary class="card-header" style="cursor: pointer;">{{ $section['title'] }}</summary>
                                    <div class="card-body">
                                        <div class="form-row">
                                            @foreach ($section['fields'] as $field)
                                                @php
                                                    $path = $section['key'] . '.' . $field['key'];
                                                    $inputName = 'content[' . $section['key'] . '][' . $field['key'] . ']';
                                                    $inputId = 'event-page-' . str_replace('.', '-', $path);
                                                    $value = old('content.' . $path, data_get($pageContent, $path));
                                                @endphp
                                                <div class="form-group {{ ($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-lg-6' }}">
                                                    <label for="{{ $inputId }}">{{ $field['label'] }}</label>
                                                    @if (($field['type'] ?? 'text') === 'textarea')
                                                        <textarea id="{{ $inputId }}" name="{{ $inputName }}" class="form-control" rows="3" maxlength="3000" required>{{ $value }}</textarea>
                                                    @else
                                                        <input id="{{ $inputId }}" type="text" name="{{ $inputName }}"
                                                            class="form-control" maxlength="3000" required value="{{ $value }}">
                                                    @endif
                                                    @error('content.' . $path)
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @endforeach
                                        </div>

                                        @if (isset($section['repeater']))
                                            @foreach (data_get($pageContent, $section['key'] . '.' . $section['repeater']['key']) as $itemIndex => $item)
                                                <fieldset class="border rounded p-3 mb-3">
                                                    <legend class="w-auto px-2 mb-0">{{ $section['repeater']['label'] }} {{ $itemIndex + 1 }}</legend>
                                                    <div class="form-row">
                                                        @foreach ($section['repeater']['fields'] as $field)
                                                            @php
                                                                $path = $section['key'] . '.' . $section['repeater']['key'] . '.' . $itemIndex . '.' . $field['key'];
                                                                $inputName = 'content[' . $section['key'] . '][' . $section['repeater']['key'] . '][' . $itemIndex . '][' . $field['key'] . ']';
                                                                $inputId = 'event-page-' . str_replace('.', '-', $path);
                                                                $value = old('content.' . $path, data_get($pageContent, $path));
                                                            @endphp
                                                            <div class="form-group {{ ($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-lg-6' }}">
                                                                <label for="{{ $inputId }}">{{ $field['label'] }}</label>
                                                                @if (($field['type'] ?? 'text') === 'textarea')
                                                                    <textarea id="{{ $inputId }}" name="{{ $inputName }}" class="form-control" rows="3" maxlength="3000" required>{{ $value }}</textarea>
                                                                @else
                                                                    <input id="{{ $inputId }}" type="text" name="{{ $inputName }}"
                                                                        class="form-control" maxlength="3000" required value="{{ $value }}">
                                                                @endif
                                                                @error('content.' . $path)
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </fieldset>
                                            @endforeach
                                        @endif
                                    </div>
                                </details>
                            @endforeach

                            <button class="btn btn-primary" type="submit">Save event page</button>
                        </form>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @if (isset($editEvent))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('event.update', $editEvent->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput" value="{{ $editEvent->title }}">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="event-type" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Type</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="type" id="event-type"
                                                    class="form-control custominput" maxlength="255"
                                                    value="{{ old('type', $editEvent->type) }}">
                                                @error('type')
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
                                                    value="{{ old('published_date', $editEvent->published_date) }}">
                                                @error('published_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="event-start-time" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Start</label>
                                            <div class="col-sm-9">
                                                <input type="datetime-local" name="start_time" id="event-start-time"
                                                    class="form-control"
                                                    value="{{ old('start_time', $editEvent->start_time ? \Illuminate\Support\Carbon::parse($editEvent->start_time)->format('Y-m-d\TH:i') : '') }}">
                                                @error('start_time')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="event-end-time" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">End</label>
                                            <div class="col-sm-9">
                                                <input type="datetime-local" name="end_time" id="event-end-time"
                                                    class="form-control"
                                                    value="{{ old('end_time', $editEvent->end_time ? \Illuminate\Support\Carbon::parse($editEvent->end_time)->format('Y-m-d\TH:i') : '') }}">
                                                @error('end_time')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1">{!! $editEvent->description !!}</textarea>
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
                                                @if ($editEvent->image)
                                                    <img src="{{ asset('Backend/images/eventimage/' . $editEvent->image) }}"
                                                        alt="" width="80" class="mt-2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex justify-content-end">
                                            <div class="m-1">
                                                <a href="{{ route('event.index') }}"
                                                    class="btn btn-secondary btn-sm mr-1">Cancel</a>
                                                <button class="btn btn-primary btn-sm mr-1" type="submit">Event Update
                                                </button>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            @else
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Event Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('event.store') }}" method="POST"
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
                                            <label for="event-type" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Type</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="type" id="event-type"
                                                    class="form-control custominput" maxlength="255"
                                                    value="{{ old('type') }}">
                                                @error('type')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="published_date" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Published date</label>
                                            <div class="col-sm-9">

                                                <input type="date" name="published_date" id="published_date"
                                                    class="form-control custominput" value="{{ old('published_date') }}">
                                                @error('published_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="event-start-time" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Start</label>
                                            <div class="col-sm-9">
                                                <input type="datetime-local" name="start_time" id="event-start-time"
                                                    class="form-control" value="{{ old('start_time') }}">
                                                @error('start_time')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group row mb-1">
                                            <label for="event-end-time" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">End</label>
                                            <div class="col-sm-9">
                                                <input type="datetime-local" name="end_time" id="event-end-time"
                                                    class="form-control" value="{{ old('end_time') }}">
                                                @error('end_time')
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
                                <span class="mr-1"><i class="fas fa-list"></i></span>Event List
                            </div>
                            <div class="card-body">

                                <div class="table-responsive">
                                    <table id="myTable" class="table table-bordered text-center align-middle">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Title </th>
                                                <th> Type </th>
                                                <th> Published Date </th>
                                                <th> Start </th>
                                                <th> Description </th>
                                                <th> Image </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($events as $event)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ Str::words($event->title, 3, '...') }}</td>
                                                <td>{{ $event->type ?: '—' }}</td>
                                                <td>{{ $event->published_date }}</td>
                                                <td>{{ $event->start_time ? \Illuminate\Support\Carbon::parse($event->start_time)->format('d M Y, g:i A') : '—' }}</td>
                                                <td>{!! Str::words($event->description, 3, '...') !!}</td>
                                                <td><img height="30" width="30"
                                                        src="{{ asset('Backend/images/eventimage/' . $event->image) }}">
                                                </td>

                                                <td class="text-nowrap"><a href="{{ route('event.edit', $event->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <button class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $event->id }}'
                                                            data-toggle="modal"></i></button>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $event->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this events?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('event.delete', $event->id) }}"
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
