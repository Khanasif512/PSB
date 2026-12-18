@extends('backend.layouts.main')
@section('content')
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Homepage Sections</li>
                    </ol>
                </nav>
                <h1 class="page-title">Manage homepage sections</h1>
                <p class="text-muted">Edit the Membership story and Bangladesh feature shown on the homepage.</p>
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
                        <i class="fas fa-users mr-1"></i> Membership and audience cards
                    </div>
                    <div class="card-body">
                        <form action="{{ route('homepage-sections.audience.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="audience-eyebrow">Eyebrow</label>
                                    <input id="audience-eyebrow" class="form-control" name="eyebrow" maxlength="80"
                                        required value="{{ old('eyebrow', $audienceSection->eyebrow) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="audience-heading">Heading</label>
                                    <input id="audience-heading" class="form-control" name="heading" maxlength="120"
                                        required value="{{ old('heading', $audienceSection->heading) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="audience-highlight">Highlighted phrase</label>
                                    <input id="audience-highlight" class="form-control" name="highlight" maxlength="80"
                                        required value="{{ old('highlight', $audienceSection->highlight) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="audience-description">Description</label>
                                <textarea id="audience-description" class="form-control" name="description" rows="2"
                                    maxlength="1000">{{ old('description', $audienceSection->description) }}</textarea>
                            </div>

                            <hr>
                            <h2 class="h5">Industry wheel</h2>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="sector-label">Intro label</label>
                                    <input id="sector-label" class="form-control" name="sector_label" maxlength="80"
                                        required value="{{ old('sector_label', $audienceSection->sector_label) }}">
                                </div>
                                <div class="form-group col-md-8">
                                    <label for="sector-note">Supporting note</label>
                                    <input id="sector-note" class="form-control" name="sector_note" maxlength="255"
                                        value="{{ old('sector_note', $audienceSection->sector_note) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="sectors">Industry labels <span class="text-muted">(one per line, up to 16)</span></label>
                                <textarea id="sectors" class="form-control" name="sectors" rows="5" maxlength="3000"
                                    required>{{ old('sectors', implode("\n", $audienceSection->sectors ?? [])) }}</textarea>
                            </div>

                            <hr>
                            <h2 class="h5">For HR professionals</h2>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="professionals-label">Card label</label>
                                    <input id="professionals-label" class="form-control" name="professionals_label"
                                        maxlength="80" required
                                        value="{{ old('professionals_label', $audienceSection->professionals_label) }}">
                                </div>
                                <div class="form-group col-md-8">
                                    <label for="professionals-heading">Card heading</label>
                                    <input id="professionals-heading" class="form-control" name="professionals_heading"
                                        maxlength="120" required
                                        value="{{ old('professionals_heading', $audienceSection->professionals_heading) }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-lg-6">
                                    <label for="professionals-points">Card points <span class="text-muted">(one per line, up to 8)</span></label>
                                    <textarea id="professionals-points" class="form-control" name="professionals_points"
                                        rows="4" maxlength="2000" required>{{ old('professionals_points', implode("\n", $audienceSection->professionals_points ?? [])) }}</textarea>
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="professionals-button">Button label</label>
                                    <input id="professionals-button" class="form-control" name="professionals_button_label"
                                        maxlength="80" required
                                        value="{{ old('professionals_button_label', $audienceSection->professionals_button_label) }}">
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="professionals-action">Button destination</label>
                                    <select id="professionals-action" class="form-control" name="professionals_action" required>
                                        @foreach ($actionLabels as $value => $label)
                                            <option value="{{ $value }}" @selected(old('professionals_action', $audienceSection->professionals_action) === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <hr>
                            <h2 class="h5">For organizations</h2>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="organizations-label">Card label</label>
                                    <input id="organizations-label" class="form-control" name="organizations_label"
                                        maxlength="80" required
                                        value="{{ old('organizations_label', $audienceSection->organizations_label) }}">
                                </div>
                                <div class="form-group col-md-8">
                                    <label for="organizations-heading">Card heading</label>
                                    <input id="organizations-heading" class="form-control" name="organizations_heading"
                                        maxlength="120" required
                                        value="{{ old('organizations_heading', $audienceSection->organizations_heading) }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-lg-6">
                                    <label for="organizations-points">Card points <span class="text-muted">(one per line, up to 8)</span></label>
                                    <textarea id="organizations-points" class="form-control" name="organizations_points"
                                        rows="4" maxlength="2000" required>{{ old('organizations_points', implode("\n", $audienceSection->organizations_points ?? [])) }}</textarea>
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="organizations-button">Button label</label>
                                    <input id="organizations-button" class="form-control" name="organizations_button_label"
                                        maxlength="80" required
                                        value="{{ old('organizations_button_label', $audienceSection->organizations_button_label) }}">
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="organizations-action">Button destination</label>
                                    <select id="organizations-action" class="form-control" name="organizations_action" required>
                                        @foreach ($actionLabels as $value => $label)
                                            <option value="{{ $value }}" @selected(old('organizations_action', $audienceSection->organizations_action) === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" name="is_visible" value="0">
                            <div class="custom-control custom-checkbox mb-3">
                                <input id="audience-visible" class="custom-control-input" type="checkbox"
                                    name="is_visible" value="1"
                                    @checked(old('is_visible', $audienceSection->is_visible))>
                                <label class="custom-control-label" for="audience-visible">Show Membership section</label>
                            </div>
                            <button class="btn btn-primary" type="submit">Save Membership section</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-image mr-1"></i> Bangladesh feature
                    </div>
                    <div class="card-body">
                        <form action="{{ route('homepage-sections.bangladesh.update') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="feature-heading-one">First heading line</label>
                                    <input id="feature-heading-one" class="form-control" name="heading_line_1"
                                        maxlength="120" required
                                        value="{{ old('heading_line_1', $bangladeshFeature->heading_line_1) }}">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="feature-heading-two">Second heading line</label>
                                    <input id="feature-heading-two" class="form-control" name="heading_line_2"
                                        maxlength="120" required
                                        value="{{ old('heading_line_2', $bangladeshFeature->heading_line_2) }}">
                                </div>
                            </div>
                            <div class="form-row align-items-end">
                                <div class="form-group col-md-6">
                                    <label for="feature-image">Feature image <span class="text-muted">(JPG, PNG or WebP; up to 5 MB)</span></label>
                                    <input id="feature-image" class="form-control-file" type="file" name="image"
                                        accept=".jpg,.jpeg,.png,.webp">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="feature-position">Image focal position</label>
                                    <select id="feature-position" class="form-control" name="image_position" required>
                                        @foreach (['center 42%' => 'Center', 'center top' => 'Top', 'center bottom' => 'Bottom', 'center center' => 'Middle'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('image_position', $bangladeshFeature->image_position) === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="feature-alt">Image description (alt text)</label>
                                <input id="feature-alt" class="form-control" name="image_alt" maxlength="255"
                                    value="{{ old('image_alt', $bangladeshFeature->image_alt) }}">
                            </div>

                            @if ($bangladeshFeature->image_path)
                                <div class="mb-3">
                                    <p class="mb-1">Current feature image</p>
                                    <img src="{{ asset('Frontend/assets/img/homepage/' . $bangladeshFeature->image_path) }}"
                                        alt="" style="max-width: 260px; max-height: 150px; object-fit: cover;">
                                    <input type="hidden" name="remove_image" value="0">
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input id="remove-feature-image" class="custom-control-input" type="checkbox"
                                            name="remove_image" value="1">
                                        <label class="custom-control-label" for="remove-feature-image">
                                            Remove custom image and use the latest gallery image
                                        </label>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted">
                                    @if ($galleryPreview)
                                        No custom image is set. The homepage currently uses the latest gallery image.
                                    @else
                                        No custom image is set. The homepage currently uses its built-in fallback image.
                                    @endif
                                </p>
                            @endif

                            <input type="hidden" name="is_visible" value="0">
                            <div class="custom-control custom-checkbox mb-3">
                                <input id="feature-visible" class="custom-control-input" type="checkbox"
                                    name="is_visible" value="1"
                                    @checked(old('is_visible', $bangladeshFeature->is_visible))>
                                <label class="custom-control-label" for="feature-visible">Show Bangladesh feature</label>
                            </div>
                            <button class="btn btn-primary" type="submit">Save Bangladesh feature</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
