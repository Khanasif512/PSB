@extends('backend.layouts.main')

@section('content')
    @php($editing = isset($editVideo))
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Videos</li>
                    </ol>
                </nav>
                <h1 class="page-title">Video library</h1>
            </header>

            <div class="page-section">
                @include('backend.includes.message')
                <div class="row">
                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-header">{{ $editing ? 'Edit video' : 'Add a video' }}</div>
                            <form action="{{ $editing ? route('video.update', $editVideo) : route('video.store') }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                @if ($editing)
                                    @method('PUT')
                                @endif
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="video-title">Title</label>
                                        <input id="video-title" class="form-control" name="title" required maxlength="255"
                                            value="{{ old('title', $editing ? $editVideo->title : '') }}">
                                        @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="video-presenter">Presented by</label>
                                        <input id="video-presenter" class="form-control" name="presenter" required maxlength="255"
                                            value="{{ old('presenter', $editing ? $editVideo->presenter : 'Professionals Society of Bangladesh presents') }}">
                                        @error('presenter')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="video-description">Subtitle / description</label>
                                        <textarea id="video-description" class="form-control" name="description" rows="3"
                                            maxlength="2000">{{ old('description', $editing ? $editVideo->description : '') }}</textarea>
                                        @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="video-url">Video URL</label>
                                        <input id="video-url" type="url" class="form-control" name="video_url" required
                                            placeholder="https://youtu.be/..." value="{{ old('video_url', $editing ? $editVideo->video_url : '') }}">
                                        <small class="form-text text-muted">YouTube, Vimeo, or a direct MP4 URL.</small>
                                        @error('video_url')<small class="text-danger">{{ $message }}</small>@enderror
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="video-thumbnail">Poster still</label>
                                            <input id="video-thumbnail" type="file" class="form-control-file" name="thumbnail"
                                                accept="image/jpeg,image/png,image/webp">
                                            @if ($editing && $editVideo->thumbnail_url)
                                                <img class="mt-2" src="{{ $editVideo->thumbnail_url }}" alt="" width="180">
                                            @endif
                                            @error('thumbnail')<small class="text-danger d-block">{{ $message }}</small>@enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="video-secondary-thumbnail">Alternate still (optional)</label>
                                            <input id="video-secondary-thumbnail" type="file" class="form-control-file"
                                                name="secondary_thumbnail" accept="image/jpeg,image/png,image/webp">
                                            <small class="form-text text-muted">Crossfades with the poster on the homepage.</small>
                                            @if ($editing && $editVideo->secondary_thumbnail_url)
                                                <img class="mt-2" src="{{ $editVideo->secondary_thumbnail_url }}" alt="" width="180">
                                            @endif
                                            @error('secondary_thumbnail')<small class="text-danger d-block">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="video-published-date">Published date</label>
                                            <input id="video-published-date" type="date" class="form-control" name="published_date"
                                                required value="{{ old('published_date', $editing ? $editVideo->published_date->format('Y-m-d') : now()->format('Y-m-d')) }}">
                                            @error('published_date')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="video-event-date">Event date</label>
                                            <input id="video-event-date" type="date" class="form-control" name="event_date"
                                                value="{{ old('event_date', $editing ? $editVideo->event_date?->format('Y-m-d') : '') }}">
                                            @error('event_date')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-8">
                                            <label for="video-venue">Venue</label>
                                            <input id="video-venue" class="form-control" name="venue" maxlength="255"
                                                value="{{ old('venue', $editing ? $editVideo->venue : '') }}">
                                            @error('venue')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="video-duration">Duration</label>
                                            <input id="video-duration" class="form-control" name="duration" maxlength="40"
                                                placeholder="2 min 21 s" value="{{ old('duration', $editing ? $editVideo->duration : '') }}">
                                            @error('duration')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-8">
                                            <label for="video-related-url">Related event URL</label>
                                            <input id="video-related-url" type="url" class="form-control" name="related_event_url"
                                                placeholder="https://..." value="{{ old('related_event_url', $editing ? $editVideo->related_event_url : '') }}">
                                            @error('related_event_url')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="video-related-label">Link label</label>
                                            <input id="video-related-label" class="form-control" name="related_event_label" maxlength="100"
                                                value="{{ old('related_event_label', $editing ? $editVideo->related_event_label : '') }}">
                                            @error('related_event_label')<small class="text-danger">{{ $message }}</small>@enderror
                                        </div>
                                    </div>
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input type="hidden" name="is_featured" value="0">
                                        <input id="video-featured" class="custom-control-input" type="checkbox" name="is_featured" value="1"
                                            @checked(old('is_featured', $editing ? $editVideo->is_featured : false))>
                                        <label class="custom-control-label" for="video-featured">Pin as homepage feature (otherwise the latest visible video is used)</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="is_visible" value="0">
                                        <input id="video-visible" class="custom-control-input" type="checkbox" name="is_visible" value="1"
                                            @checked(old('is_visible', $editing ? $editVideo->is_visible : true))>
                                        <label class="custom-control-label" for="video-visible">Show in the public video library</label>
                                    </div>
                                </div>
                                <div class="card-footer d-flex justify-content-end">
                                    @if ($editing)
                                        <a href="{{ route('video.index') }}" class="btn btn-secondary btn-sm mr-2">Cancel</a>
                                    @endif
                                    <button class="btn btn-primary btn-sm" type="submit">{{ $editing ? 'Update video' : 'Add video' }}</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header">Videos</div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Video</th>
                                                <th>Published</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($videos as $video)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if ($video->thumbnail_url)
                                                                <img src="{{ $video->thumbnail_url }}" alt="" width="88" class="mr-2">
                                                            @endif
                                                            <div>
                                                                <strong>{{ $video->title }}</strong>
                                                                @if ($video->is_featured)<span class="badge badge-primary ml-1">Featured</span>@endif
                                                                <div class="small text-muted">{{ $video->presenter }}</div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $video->published_date->format('d M Y') }}</td>
                                                    <td>{{ $video->is_visible ? 'Visible' : 'Hidden' }}</td>
                                                    <td class="text-nowrap">
                                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('video.edit', $video) }}">Edit</a>
                                                        <form class="d-inline" action="{{ route('video.delete', $video) }}" method="POST"
                                                            onsubmit="return confirm('Delete this video?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4" class="text-center text-muted">No videos have been added yet.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
