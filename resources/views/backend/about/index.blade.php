@extends('backend.layouts.main')

@section('content')
    @php
        $aboutSections = [
            [
                'key' => 'hero',
                'title' => 'Hero section',
                'fields' => [
                    ['key' => 'title', 'label' => 'Page title'],
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                    ['key' => 'cta_label', 'label' => 'Purpose link label'],
                    ['key' => 'index_label', 'label' => 'Hero index caption'],
                ],
            ],
            [
                'key' => 'purpose',
                'title' => 'Purpose section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'aside', 'label' => 'Side note', 'type' => 'textarea'],
                ],
            ],
            [
                'key' => 'audience',
                'title' => 'Community section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'aside', 'label' => 'Side note', 'type' => 'textarea'],
                ],
                'repeater' => [
                    'key' => 'cards',
                    'label' => 'Audience card',
                    'fields' => [
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ],
                ],
            ],
            [
                'key' => 'journey',
                'title' => 'Focus areas section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                ],
                'repeater' => [
                    'key' => 'items',
                    'label' => 'Focus area',
                    'fields' => [
                        ['key' => 'label', 'label' => 'Small label'],
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ],
                ],
            ],
            [
                'key' => 'pillars',
                'title' => 'Values section',
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                ],
                'repeater' => [
                    'key' => 'items',
                    'label' => 'Value',
                    'fields' => [
                        ['key' => 'title', 'label' => 'Title'],
                        ['key' => 'description', 'label' => 'Description', 'type' => 'textarea'],
                    ],
                ],
            ],
            [
                'key' => 'place',
                'title' => 'Bangladesh section',
                'fields' => [
                    ['key' => 'art_label', 'label' => 'Artwork label'],
                    ['key' => 'eyebrow', 'label' => 'Eyebrow'],
                    ['key' => 'heading', 'label' => 'Heading'],
                    ['key' => 'highlight', 'label' => 'Highlighted heading'],
                    ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea'],
                    ['key' => 'location_label', 'label' => 'Address label'],
                    ['key' => 'linkedin_label', 'label' => 'LinkedIn link label'],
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
                    ['key' => 'button_label', 'label' => 'Membership button label'],
                    ['key' => 'events_label', 'label' => 'Events link label'],
                ],
            ],
        ];
    @endphp

    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="fa fa-home mr-1"></i>Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About page</li>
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

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-pen-to-square mr-1"></i> About page content
                    </div>
                    <div class="card-body">
                        <form action="{{ route('about.updateOrInsert') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="title" value="{{ old('title', $abouts?->title ?? 'About') }}">

                            <div class="form-row">
                                <div class="form-group col-12">
                                    <label for="about-image">Legacy About image</label>
                                    <input id="about-image" type="file" name="image" class="form-control-file"
                                        accept="image/jpeg,image/png,image/webp">
                                    @if ($abouts?->image)
                                        <img src="{{ asset('Backend/aboutimage/' . $abouts->image) }}" alt="Current About image"
                                            width="100" class="mt-2">
                                    @endif
                                    <small class="form-text text-muted">The hero visual uses the site logo configured in Settings.</small>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="description">Our story and purpose content</label>
                                <textarea name="description" id="description" class="form-control" rows="8" required>{{ old('description', $abouts?->description ?? '') }}</textarea>
                                <small class="form-text text-muted">This content builds the animated story timeline on the public About page.</small>
                            </div>

                            @foreach ($aboutSections as $section)
                                <details class="card mb-3" @if ($loop->first) open @endif>
                                    <summary class="card-header" style="cursor: pointer;">
                                        {{ $section['title'] }}
                                    </summary>
                                    <div class="card-body">
                                        <div class="form-row">
                                            @foreach ($section['fields'] as $field)
                                                @php
                                                    $path = $section['key'] . '.' . $field['key'];
                                                    $inputName = 'page_content[' . $section['key'] . '][' . $field['key'] . ']';
                                                    $inputId = 'about-' . str_replace('.', '-', $path);
                                                    $value = old('page_content.' . $path, data_get($aboutPageContent, $path));
                                                @endphp
                                                <div class="form-group {{ ($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-lg-6' }}">
                                                    <label for="{{ $inputId }}">{{ $field['label'] }}</label>
                                                    @if (($field['type'] ?? 'text') === 'textarea')
                                                        <textarea id="{{ $inputId }}" name="{{ $inputName }}" class="form-control" rows="3" maxlength="3000" required>{{ $value }}</textarea>
                                                    @else
                                                        <input id="{{ $inputId }}" type="text" name="{{ $inputName }}"
                                                            class="form-control" maxlength="3000" required value="{{ $value }}">
                                                    @endif
                                                    @error('page_content.' . $path)
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @endforeach
                                        </div>

                                        @if (isset($section['repeater']))
                                            @foreach (data_get($aboutPageContent, $section['key'] . '.' . $section['repeater']['key']) as $itemIndex => $item)
                                                <fieldset class="border rounded p-3 mb-3">
                                                    <legend class="w-auto px-2 mb-0">{{ $section['repeater']['label'] }} {{ $itemIndex + 1 }}</legend>
                                                    <div class="form-row">
                                                        @foreach ($section['repeater']['fields'] as $field)
                                                            @php
                                                                $path = $section['key'] . '.' . $section['repeater']['key'] . '.' . $itemIndex . '.' . $field['key'];
                                                                $inputName = 'page_content[' . $section['key'] . '][' . $section['repeater']['key'] . '][' . $itemIndex . '][' . $field['key'] . ']';
                                                                $inputId = 'about-' . str_replace('.', '-', $path);
                                                                $value = old('page_content.' . $path, data_get($aboutPageContent, $path));
                                                            @endphp
                                                            <div class="form-group {{ ($field['type'] ?? 'text') === 'textarea' ? 'col-12' : 'col-lg-6' }}">
                                                                <label for="{{ $inputId }}">{{ $field['label'] }}</label>
                                                                @if (($field['type'] ?? 'text') === 'textarea')
                                                                    <textarea id="{{ $inputId }}" name="{{ $inputName }}" class="form-control" rows="3" maxlength="3000" required>{{ $value }}</textarea>
                                                                @else
                                                                    <input id="{{ $inputId }}" type="text" name="{{ $inputName }}"
                                                                        class="form-control" maxlength="3000" required value="{{ $value }}">
                                                                @endif
                                                                @error('page_content.' . $path)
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

                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary" type="submit">Save About page</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');

        $(document).ready(function() {
            @if (session('success'))
                $('#successToast').toast({ delay: 3000 });
                $('#successToast').toast('show');
            @endif
        });
    </script>
@endpush
