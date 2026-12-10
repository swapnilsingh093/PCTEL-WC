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
                            <h3>{{ __('Update Heat Shrink Part') }}</h3>
                        @else
                            <h3>{{ __('Add a Heat Shrink Part') }}</h3>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('heat_shrink.index') }}">View Heat Shrink Parts</a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Form to create a new antenna -->
                        <form id="heatForm" method="POST" enctype="multipart/form-data"
                            action="{{ request()->id ? route('heat_shrink.update') : route('heat_shrink.store') }}">
                            @csrf
                            @method('POST')

                            <!-- Part -->
                            <div class="mb-3">
                                <label for="part" class="form-label">{{ __('Part') }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="part" type="text"
                                    class="form-control @error('part') is-invalid @enderror" name="part"
                                    value="{{ request()->id ? $heatShrink->part : old('part') }}">
                                @error('part')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Cost -->
                            <div class="mb-3">
                                <label for="cost" class="form-label">{{ __('Cost') }}</label>
                                <input id="cost" type="text"
                                    class="form-control @error('cost') is-invalid @enderror" name="cost"
                                    value="{{ request()->id ? $heatShrink->cost : old('cost') }}">
                                @error('cost')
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
            $("#heatForm").validate({
                rules: {
                    part: {
                        required: true
                    },
                    cost:{
                        required: true
                    }
                },
                messages: {
                    part: {
                        required: "Please provide series name."
                    },
                    cost:{
                        required: true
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
