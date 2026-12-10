@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="card shadow-lg rounded-lg">
                    @if (session()->has('message'))
                        <div class="alert alert-{{session()->get('message_type')}}">
                            {{ session('message') }}
                        </div>
                    @endif
                    <div class="card-header text-center bg-primary text-white">
                        @if (request()->id)
                            <h3>{{ __('Update Series') }}</h3>
                        @else
                            <h3>{{ __('Create New Series') }}</h3>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('series.index') }}">View All Series</a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Form to create a new antenna -->
                        <form id="cablesForm" method="POST" enctype="multipart/form-data"
                            action="{{ request()->id ? route('series.update') : route('series.store') }}">
                            @csrf
                            @method('POST')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="part" class="form-label">{{ __('Name') }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ request()->id ? $series->name : old('name') }}" required>
                                @error('part')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <input id="description" type="text"
                                    class="form-control @error('description') is-invalid @enderror" name="description"
                                    value="{{ request()->id ? $series->description : old('description') }}">
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Submit Button -->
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

    <!-- jQuery Validation Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.rawgit.com/jquery-validation/jquery-validation/1.19.3/dist/jquery.validate.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#cablesForm").validate({
                rules: {
                    name: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Please provide series name."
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
