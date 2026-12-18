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
                            <a href="#">Homepage Hero &amp; Backgrounds</a>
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
                        <i class="fas fa-heading mr-1"></i> Homepage hero content and display
                    </div>
                    <div class="card-body">
                        <form action="{{ route('home.hero.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="hero-eyebrow">Eyebrow</label>
                                    <input id="hero-eyebrow" class="form-control" name="eyebrow" maxlength="120"
                                        required value="{{ old('eyebrow', $heroSection->eyebrow) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="hero-heading-one">Headline line 1</label>
                                    <input id="hero-heading-one" class="form-control" name="heading_line_1"
                                        maxlength="140" required
                                        value="{{ old('heading_line_1', $heroSection->heading_line_1) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="hero-heading-two">Headline line 2</label>
                                    <input id="hero-heading-two" class="form-control" name="heading_line_2"
                                        maxlength="140" required
                                        value="{{ old('heading_line_2', $heroSection->heading_line_2) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="hero-description">Intro text</label>
                                <textarea id="hero-description" class="form-control" name="description" rows="2"
                                    maxlength="2000" required>{{ old('description', $heroSection->description) }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="hero-full-description">Expandable introduction</label>
                                <textarea id="hero-full-description" class="form-control" name="full_description" rows="3"
                                    maxlength="5000" required>{{ old('full_description', $heroSection->full_description) }}</textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="hero-details-label">Expandable introduction label</label>
                                    <input id="hero-details-label" class="form-control" name="details_label"
                                        maxlength="100" required
                                        value="{{ old('details_label', $heroSection->details_label) }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-read-more-label">About link label</label>
                                    <input id="hero-read-more-label" class="form-control" name="read_more_label"
                                        maxlength="100" required
                                        value="{{ old('read_more_label', $heroSection->read_more_label) }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-read-more-route">About link destination</label>
                                    <select id="hero-read-more-route" class="form-control" name="read_more_route" required>
                                        @foreach ($heroRoutes as $routeName => $routeLabel)
                                            <option value="{{ $routeName }}" @selected(old('read_more_route', $heroSection->read_more_route) === $routeName)>
                                                {{ $routeLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-visual-label">Logo/visual text and accessible label</label>
                                    <input id="hero-visual-label" class="form-control" name="visual_label"
                                        maxlength="120" required
                                        value="{{ old('visual_label', $heroSection->visual_label) }}">
                                </div>
                            </div>
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-6">
                                    <label for="hero-visual-logo">Custom hero logo</label>
                                    <input id="hero-visual-logo" class="form-control-file" type="file"
                                        name="visual_logo" accept=".jpg,.jpeg,.png,.webp">
                                    <small class="form-text text-muted">
                                        Optional, JPG/PNG/WebP up to 5 MB. This logo is independent of Company Profile.
                                    </small>
                                </div>
                                <div class="form-group col-md-6">
                                    @if ($heroSection->visual_logo_path)
                                        <p class="mb-1">Current custom hero logo</p>
                                        <img src="{{ asset('Backend/homeimage/' . $heroSection->visual_logo_path) }}"
                                            alt="" style="max-width: 180px; max-height: 100px; object-fit: contain;">
                                        <input type="hidden" name="remove_visual_logo" value="0">
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input id="remove-hero-visual-logo" class="custom-control-input"
                                                type="checkbox" name="remove_visual_logo" value="1">
                                            <label class="custom-control-label" for="remove-hero-visual-logo">
                                                Remove custom logo and use the Company Profile logo
                                            </label>
                                        </div>
                                    @else
                                        <small class="form-text text-muted">
                                            If no custom logo is set, the Company Profile logo is used when enabled.
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="hero-slide-interval">Seconds per background image</label>
                                <input id="hero-slide-interval" class="form-control" type="number" min="3"
                                    max="20" name="slide_interval" required
                                    value="{{ old('slide_interval', $heroSection->slide_interval) }}">
                                <small class="form-text text-muted">Applies when more than one visible background image is enabled.</small>
                            </div>

                            <hr>
                            <h2 class="h5">Primary action</h2>
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="hero-primary-label">Guest button label</label>
                                    <input id="hero-primary-label" class="form-control" name="primary_button_label"
                                        maxlength="100" required
                                        value="{{ old('primary_button_label', $heroSection->primary_button_label) }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-primary-route">Guest destination</label>
                                    <select id="hero-primary-route" class="form-control" name="primary_route" required>
                                        @foreach ($heroRoutes as $routeName => $routeLabel)
                                            <option value="{{ $routeName }}" @selected(old('primary_route', $heroSection->primary_route) === $routeName)>
                                                {{ $routeLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-member-label">Member button label</label>
                                    <input id="hero-member-label" class="form-control" name="member_button_label"
                                        maxlength="100" required
                                        value="{{ old('member_button_label', $heroSection->member_button_label) }}">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="hero-member-route">Member destination</label>
                                    <select id="hero-member-route" class="form-control" name="member_route" required>
                                        @foreach ($heroRoutes as $routeName => $routeLabel)
                                            <option value="{{ $routeName }}" @selected(old('member_route', $heroSection->member_route) === $routeName)>
                                                {{ $routeLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <h2 class="h5">Secondary action</h2>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="hero-secondary-label">Button label</label>
                                    <input id="hero-secondary-label" class="form-control" name="secondary_button_label"
                                        maxlength="100" required
                                        value="{{ old('secondary_button_label', $heroSection->secondary_button_label) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="hero-secondary-route">Button destination</label>
                                    <select id="hero-secondary-route" class="form-control" name="secondary_route" required>
                                        @foreach ($heroRoutes as $routeName => $routeLabel)
                                            <option value="{{ $routeName }}" @selected(old('secondary_route', $heroSection->secondary_route) === $routeName)>
                                                {{ $routeLabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <hr>
                            <h2 class="h5">Hero visibility</h2>
                            <div class="form-row">
                                @foreach ([
                                    'is_visible' => 'Show hero section',
                                    'show_eyebrow' => 'Show eyebrow',
                                    'show_description' => 'Show intro text',
                                    'show_full_description' => 'Show expandable introduction',
                                    'show_read_more' => 'Show about link',
                                    'show_primary_action' => 'Show primary action',
                                    'show_secondary_action' => 'Show secondary action',
                                    'show_visual' => 'Show right-side visual',
                                    'show_site_logo' => 'Show logo in visual',
                                ] as $field => $label)
                                    <div class="form-group col-md-4 col-lg-3">
                                        <input type="hidden" name="{{ $field }}" value="0">
                                        <div class="custom-control custom-checkbox">
                                            <input id="hero-{{ $field }}" class="custom-control-input"
                                                type="checkbox" name="{{ $field }}" value="1"
                                                @checked(old($field, $heroSection->{$field}))>
                                            <label class="custom-control-label" for="hero-{{ $field }}">{{ $label }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <p class="text-muted small">
                                Upload a separate logo for the hero visual here. Background images and their order are managed below.
                            </p>
                            <button class="btn btn-primary" type="submit">Save hero content</button>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="card">
                            @if (isset($editHome))
                                <div class="card-header "style="font-size: 17px; font-weight: normal;">
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Slider Update
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('home.update', $editHome->id) }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group row mb-1">
                                            <label for="title" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Title</label>
                                            <div class="col-sm-9">

                                                <input type="text" name="title" id="title"
                                                    class="form-control custominput" value="{{ $editHome->title }}">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="description" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Description</label>
                                            <div class="col-sm-9 ">
                                                <textarea name="description" id="description" class="form-control form-control-sm" rows="1">{!! $editHome->description !!}</textarea>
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
                                                    <label class="custom-file-label" for="tf3">Choose Image</label>
                                                </div>
                                                @if ($editHome->image)
                                                    <img src="{{ asset('Backend/homeimage/' . $editHome->image) }}"
                                                        alt="" width="80" class="mt-2">
                                                @endif
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="hero-order-edit" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Slide order</label>
                                            <div class="col-sm-9">
                                                <input id="hero-order-edit" type="number" min="0" max="65535"
                                                    name="hero_order" class="form-control custominput"
                                                    value="{{ old('hero_order', $editHome->hero_order) }}">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="hero-position-edit" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Image focus</label>
                                            <div class="col-sm-9">
                                                <select id="hero-position-edit" class="form-control" name="hero_position" required>
                                                    @foreach (['center' => 'Center', 'center top' => 'Top', 'center bottom' => 'Bottom'] as $value => $label)
                                                        <option value="{{ $value }}" @selected(old('hero_position', $editHome->hero_position) === $value)>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <div class="col-sm-9 offset-sm-3">
                                                <input type="hidden" name="hero_visible" value="0">
                                                <div class="custom-control custom-checkbox">
                                                    <input id="hero-visible-edit" class="custom-control-input"
                                                        type="checkbox" name="hero_visible" value="1"
                                                        @checked(old('hero_visible', $editHome->hero_visible))>
                                                    <label class="custom-control-label" for="hero-visible-edit">
                                                        Show this image in the homepage hero
                                                    </label>
                                                </div>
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
                                    <span class="mr-1"><i class="fa fa-cube"></i></span>Slider Entry
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('home.store') }}" method="POST" enctype="multipart/form-data">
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
                                                <textarea name="description" id="description" class="form-control custominput" rows="1"></textarea>
                                                <span class="text-danger">
                                                    @error('description')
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
                                        <div class="form-group row mb-1">
                                            <label for="hero-order-new" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Slide order</label>
                                            <div class="col-sm-9">
                                                <input id="hero-order-new" type="number" min="0" max="65535"
                                                    name="hero_order" class="form-control custominput" value="0">
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <label for="hero-position-new" class="col-sm-3 p-0 pl-2 col-form-label"
                                                style="font-size:12px;">Image focus</label>
                                            <div class="col-sm-9">
                                                <select id="hero-position-new" class="form-control" name="hero_position" required>
                                                    <option value="center">Center</option>
                                                    <option value="center top">Top</option>
                                                    <option value="center bottom">Bottom</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-1">
                                            <div class="col-sm-9 offset-sm-3">
                                                <input type="hidden" name="hero_visible" value="0">
                                                <div class="custom-control custom-checkbox">
                                                    <input id="hero-visible-new" class="custom-control-input"
                                                        type="checkbox" name="hero_visible" value="1" checked>
                                                    <label class="custom-control-label" for="hero-visible-new">
                                                        Show this image in the homepage hero
                                                    </label>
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
                                                <th> Title </th>
                                                <th> Description </th>
                                                <th> Image </th>
                                                <th> Hero display </th>
                                                <th> Order </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($homes as $home)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $home->title }}</td>
                                                <td>{!! $home->description !!}</td>
                                                <td><img height="30" width="30"
                                                        src="{{ asset('Backend/homeimage/' . $home->image) }}"></td>
                                                <td>
                                                    @if ($home->hero_visible)
                                                        <span class="badge badge-success">Visible</span>
                                                    @else
                                                        <span class="badge badge-secondary">Hidden</span>
                                                    @endif
                                                </td>
                                                <td>{{ $home->hero_order }}</td>
                                                <td class="text-nowrap"><a href="{{ route('home.edit', $home->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <a class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $home->id }}'
                                                            data-toggle="modal"></i></a>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $home->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this Slider?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('home.delete', $home->id) }}"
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
