@extends('backend.layouts.main')
@section('content')
    <div class="page">
        <div class="page-inner">
            <header class="page-title-bar">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Members</li>
                    </ol>
                </nav>
                <h1 class="page-title">Manage members and registration page</h1>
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
                        <i class="fas fa-user-plus mr-1"></i> Public registration page
                    </div>
                    <div class="card-body">
                        <form action="{{ route('member.registration-page.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="registration-eyebrow">Eyebrow</label>
                                    <input id="registration-eyebrow" class="form-control" name="eyebrow"
                                        maxlength="80" required
                                        value="{{ old('eyebrow', $registrationPage->eyebrow) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="registration-heading">Heading</label>
                                    <input id="registration-heading" class="form-control" name="heading"
                                        maxlength="120" required
                                        value="{{ old('heading', $registrationPage->heading) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="registration-highlight">Highlighted words</label>
                                    <input id="registration-highlight" class="form-control" name="highlight"
                                        maxlength="80" required
                                        value="{{ old('highlight', $registrationPage->highlight) }}">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-lg-6">
                                    <label for="registration-description">Introduction</label>
                                    <textarea id="registration-description" class="form-control" name="description"
                                        rows="3" maxlength="1000" required>{{ old('description', $registrationPage->description) }}</textarea>
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="registration-form-heading">Form heading</label>
                                    <input id="registration-form-heading" class="form-control" name="form_heading"
                                        maxlength="120" required
                                        value="{{ old('form_heading', $registrationPage->form_heading) }}">
                                </div>
                                <div class="form-group col-lg-3">
                                    <label for="registration-submit-label">Submit button</label>
                                    <input id="registration-submit-label" class="form-control" name="submit_label"
                                        maxlength="80" required
                                        value="{{ old('submit_label', $registrationPage->submit_label) }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="registration-privacy-note">Form note</label>
                                <input id="registration-privacy-note" class="form-control" name="privacy_note"
                                    maxlength="255"
                                    value="{{ old('privacy_note', $registrationPage->privacy_note) }}">
                            </div>
                            <button class="btn btn-primary" type="submit">Save registration page</button>
                        </form>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-sliders-h mr-1"></i> Our members section
                    </div>
                    <div class="card-body">
                        <form action="{{ route('member.section.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="member-section-eyebrow">Eyebrow</label>
                                    <input id="member-section-eyebrow" class="form-control" name="eyebrow"
                                        maxlength="80" required
                                        value="{{ old('eyebrow', $memberSection->eyebrow) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-section-heading">Heading</label>
                                    <input id="member-section-heading" class="form-control" name="heading"
                                        maxlength="120" required
                                        value="{{ old('heading', $memberSection->heading) }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="member-section-highlight">Highlighted words</label>
                                    <input id="member-section-highlight" class="form-control" name="highlight"
                                        maxlength="80" required
                                        value="{{ old('highlight', $memberSection->highlight) }}">
                                </div>
                            </div>
                            <div class="form-row align-items-end">
                                <div class="form-group col-lg-6">
                                    <label for="member-section-description">Description</label>
                                    <textarea id="member-section-description" class="form-control" name="description"
                                        rows="3" maxlength="1000">{{ old('description', $memberSection->description) }}</textarea>
                                </div>
                                <div class="form-group col-sm-6 col-lg-2">
                                    <label for="member-section-button">Link label</label>
                                    <input id="member-section-button" class="form-control" name="button_label"
                                        maxlength="80" required
                                        value="{{ old('button_label', $memberSection->button_label) }}">
                                </div>
                                <div class="form-group col-sm-6 col-lg-2">
                                    <label for="member-section-count">Profiles to show</label>
                                    <select id="member-section-count" class="form-control" name="display_count" required>
                                        @for ($count = 1; $count <= 12; $count++)
                                            <option value="{{ $count }}"
                                                {{ (int) old('display_count', $memberSection->display_count) === $count ? 'selected' : '' }}>
                                                {{ $count }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group col-sm-12 col-lg-2">
                                    <input type="hidden" name="is_visible" value="0">
                                    <div class="custom-control custom-checkbox mb-2">
                                        <input id="member-section-visible" class="custom-control-input"
                                            type="checkbox" name="is_visible" value="1"
                                            {{ old('is_visible', $memberSection->is_visible) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="member-section-visible">
                                            Show section
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary" type="submit">Save section</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-users mr-1"></i> Member profiles</span>
                        <a class="btn btn-primary btn-sm" href="{{ route('member.create') }}">
                            <i class="fas fa-plus mr-1"></i> Add member
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myTable" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Organization</th>
                                        <th>Homepage</th>
                                        <th>Order</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $member)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img class="mr-2 rounded-circle" width="38" height="38"
                                                        style="object-fit:cover"
                                                        src="{{ $member->image ? asset('Frontend/assets/img/memberimage/' . $member->image) : asset('defaultimage/default1.jpeg') }}"
                                                        alt="">
                                                    <div>
                                                        <strong>{{ $member->name }}</strong>
                                                        <div class="text-muted small">{{ $member->position }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $member->email ?: $member->login_email }}</td>
                                            <td>{{ $member->phone }}</td>
                                            <td>{{ $member->organization }}</td>
                                            <td>
                                                @if ($member->is_homepage_visible)
                                                    <span class="badge badge-success">Visible</span>
                                                @else
                                                    <span class="badge badge-secondary">Hidden</span>
                                                @endif
                                            </td>
                                            <td>{{ $member->homepage_order }}</td>
                                            <td class="text-nowrap">
                                                <a class="btn btn-sm btn-outline-primary"
                                                    href="{{ route('member.edit', $member->id) }}">Edit</a>
                                                <form class="d-inline" action="{{ route('member.delete', $member->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Delete this member profile?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: true,
                searching: true
            });
        });
    </script>
@endpush
