@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="card shadow-lg rounded-lg">
                    @if (session()->has('message'))
                        <div class="alert alert-{{ session()->get('message_type') }}">
                            {{ session('message') }}
                        </div>
                    @endif
                    <div class="card-header text-center bg-primary text-white">
                        @if (request()->id)
                            <h3>{{ __('Update Distributor') }}</h3>
                        @else
                            <h3>{{ __('Add a Distributor') }}</h3>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('distributors.index') }}">View All Distributors</a>
                                </li>
                            </ul>
                        </nav>

                        <form id="distributorForm" method="POST" enctype="multipart/form-data"
                            action="{{ request()->id ? route('distributors.update') : route('distributors.store') }}">
                            @csrf
                            @method('POST')

                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ request()->id ? $distributor->name : old('name') }}">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('Email') }}</label>
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ request()->id ? $distributor->email : old('email') }}">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="logo" class="form-label">{{ __('Logo') }}</label>
                                <input id="logo" type="file"
                                    class="form-control @error('logo') is-invalid @enderror" name="logo"
                                    accept=".png,.jpg,.jpeg,.webp,.svg">
                                @error('logo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                @if (request()->id && !empty($distributor->logo))
                                    <div class="mt-2">
                                        <img src="{{ asset('public/images/distributors/' . $distributor->logo) }}"
                                            alt="{{ $distributor->name }}" height="80" width="80"
                                            style="object-fit: contain;">
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit"
                                    class="btn btn-primary">{{ request()->id ? __('Update') : __('Save') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.rawgit.com/jquery-validation/jquery-validation/1.19.3/dist/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#distributorForm").validate({
                rules: {
                    name: {
                        required: true
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    logo: {
                        required: {{ request()->id ? 'false' : 'true' }}
                    }
                },
                messages: {
                    name: {
                        required: "Please provide distributor name."
                    },
                    email: {
                        required: "Please provide distributor email.",
                        email: "Please enter a valid email."
                    },
                    logo: {
                        required: "Please upload a logo."
                    }
                },
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass("invalid-feedback");
                    element.closest(".mb-3").append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass("is-invalid").removeClass("is-valid");
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass("is-invalid").addClass("is-valid");
                }
            });
        });
    </script>
@endsection
