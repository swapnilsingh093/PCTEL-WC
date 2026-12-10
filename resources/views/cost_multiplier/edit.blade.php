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
                        <h3>Update {{ ucfirst($cost_multiplier->name) }}</h3>
                    </div>

                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('cost_multiplier.index') }}">View Cost Management</a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Form to create a new antenna -->
                        <form id="cablesForm" method="POST" enctype="multipart/form-data"
                            action="{{ route('cost_multiplier.update') }}">
                            @csrf
                            @method('POST')
                            <!-- Name -->
                            <div class="mb-3">
                                <label for="part" class="form-label">{{ $cost_multiplier->name }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="cost_multiplier" type="text" class="form-control @error('cost_multiplier') is-invalid @enderror"
                                    name="value" value="{{ $cost_multiplier->value }}" 
                                    required>
                                @error('cost_multiplier')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                
                                @if ($cost_multiplier->key == 'labor_overhead_rate')    
                                    <br>
                                    <label for="part" class="form-label">Multiplication Value</label>
                                    <input id="cost_multiplier" type="text" class="form-control @error('cost_multiplier') is-invalid @enderror"
                                        name="multiplier" value="{{ $cost_multiplier->multiplier }}" 
                                    required>
                                @endif

                            </div>
                            <!-- Submit Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit"
                                    class="btn btn-primary">Update</button>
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
                    cost_multiplier: {
                        required: true
                    }
                },
                messages: {
                    cost_multiplier: {
                        required: "Please provide cost multiplier."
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
