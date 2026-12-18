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
                            <a href="#">Manage Users</a>
                        </li>
                    </ol>
                </nav>
            </header>
            <div class="page-section">

                <div class="card">
                    <div class="card-header">
                        <h3>Manage Users</h3>
                    </div>
                    <div class="card-body">
                        @include('backend.includes.message')
                        <div class="row ">
                            @if (isset($editUsers))
                                <div class="col-md-4">
                                    {{-- <div class="text-center text-white py-1 mb-2" style="background-color: #2B7DBC; font-weight:700;">
                                Update User
                            </div> --}}
                                    <div class="pl-2 mt-4 pt-2">
                                        <form method="POST" action="{{ route('user.update', $editUsers->id) }}">
                                            @csrf
                                            @method('PUT')

                                            <div class="form-group row mb-1 ">
                                                <label for="name" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Name</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="name" id="name"
                                                        class="form-control custominput @error('name') is-invalid @enderror"
                                                        value="{{ old('name') ?? $editUsers->name }}">
                                                    <span class="text-danger">
                                                        @error('name')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="username" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Username</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="username" id="username"
                                                        class="form-control custominput @error('username') is-invalid @enderror"
                                                        value="{{ old('username') ?? $editUsers->username }}">
                                                    <span class="text-danger">
                                                        @error('username')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>


                                            <div class="form-group row mb-1">
                                                <label for="email" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Email</label>
                                                <div class="col-sm-9">
                                                    <input type="email" name="email" id="email"
                                                        class="form-control custominput @error('email') is-invalid @enderror"
                                                        value="{{ old('email') ?? $editUsers->email }}">
                                                    <span class="text-danger">
                                                        @error('email')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>


                                            <div class="form-group row  mb-1">
                                                <label for="password" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="password" id="password"
                                                        class="form-control form-control-sm @error('password') is-invalid @enderror"
                                                        placeholder="Password" autofocus>
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="password_confirmation" style="font-size:12px;"
                                                    class="col-sm-3 p-0 col-form-label">Confirm
                                                    Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="password_confirmation"
                                                        id="password_confirmation" class="form-control form-control-sm"
                                                        placeholder="Confirm Password">
                                                    @error('password_confirmation')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group d-flex justify-content-end">
                                                <button class="btn btn-sm btn-primary " type="submit">Update User</button>
                                            </div>
                                            {{-- <div class="form-group d-flex justify-content-between align-items-center">

                                <p class="mb-0">
                                    Already registered?
                                    <a href="{{ route('login') }}">Login</a>
                                </p>

                                <a href="{{ route('password.request') }}" class="link">Forgot Password?</a>
                            </div> --}}


                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="col-md-4">
                                    {{-- <div class="text-center text-white py-1 mb-2"
                                style="background-color: #2B7DBC; font-weight:700;">
                                Create User
                            </div> --}}
                                    <div class="pl-2 pt-2 mt-4">
                                        <form method="POST" action="{{ route('register') }}">
                                            @csrf

                                            <div class="form-group row mb-1">
                                                <label for="name" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Name</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="name" id="name"
                                                        class="form-control custominput @error('name') is-invalid @enderror">
                                                    <span class="text-danger">
                                                        @error('name')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="username" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Username</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="username" id="username"
                                                        class="form-control custominput @error('username') is-invalid @enderror">
                                                    <span class="text-danger">
                                                        @error('username')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="email" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Email</label>
                                                <div class="col-sm-9">
                                                    <input type="email" name="email" id="email"
                                                        class="form-control custominput @error('email') is-invalid @enderror">
                                                    <span class="text-danger">
                                                        @error('email')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="password" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="password" id="password"
                                                        class="form-control custominput @error('password') is-invalid @enderror">
                                                    <span class="text-danger">
                                                        @error('password')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-1">
                                                <label for="password_confirmation" class="col-sm-3 p-0 col-form-label"
                                                    style="font-size:12px;">Confirm Password</label>
                                                <div class="col-sm-9">
                                                    <input type="password" name="password_confirmation"
                                                        id="password_confirmation"
                                                        class="form-control custominput @error('password_confirmation') is-invalid @enderror">
                                                    <span class="text-danger">
                                                        @error('password_confirmation')
                                                            {{ $message }}
                                                        @enderror
                                                    </span>
                                                </div>
                                            </div>


                                            <div class="form-group d-flex justify-content-end">
                                                <button class="btn btn-sm btn-primary " type="submit">Create
                                                    User</button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            @endif

                            <div class="col-md-8 ">
                                <div class="text-center" style="">
                                    <h4>User List</h4>
                                </div>
                                <div class="table-responsive">
                                    <table id="myTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th> #sl </th>
                                                <th> Name </th>
                                                <th> UserName </th>
                                                <th> Email </th>
                                                <th class="text-nowrap"> Action</th>
                                            </tr>
                                        </thead>
                                        @foreach ($users as $user)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ $user->email }}</td>

                                                {{-- <td><img height="60" width="80"
                                                        src="{{ asset('Backend/projectimage/' . $project->image) }}"></td> --}}
                                                <td class="text-nowrap"><a href="{{ route('user.edit', $user->id) }}"
                                                        class="custom_button"><i class="fa fa-edit"></i></a>
                                                    <button class="custom_button1"><i class="fa fa-trash"
                                                            data-target='#delete{{ $user->id }}'
                                                            data-toggle="modal"></i></button>
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <div class="modal fade" id="delete{{ $user->id }}" tabindex="-1"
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
                                                            Are you sure want to delete this User?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>

                                                            <form action="{{ route('user.delete', $user->id) }}"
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
            @if (session('success'))
                $('#successToast').toast({
                    delay: 3000
                });
                $('#successToast').toast('show');
            @endif

            @if (session('error'))
                $('#errorToast').toast({
                    delay: 3000
                });
                $('#errorToast').toast('show');
            @endif
        });
    </script>
@endpush
