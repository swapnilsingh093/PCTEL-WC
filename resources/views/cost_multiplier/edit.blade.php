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
                                <label for="cost_multiplier" class="form-label">{{ $cost_multiplier->name }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="cost_multiplier" type="number" step="any"
                                    @if ($cost_multiplier->key === 'distributor_margin') min="0" max="99.99" @endif
                                    class="form-control @error('value') is-invalid @enderror"
                                    name="value" value="{{ old('value', $cost_multiplier->value) }}" 
                                    required>
                                @if ($cost_multiplier->key === 'distributor_margin')
                                    <small class="form-text text-muted">
                                        Enter percentage (0 to 99.99), e.g. 34 for 34%. List Price = Distributor Price / (1 - Margin%).
                                    </small>
                                @endif
                                @error('value')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                
                                @if ($cost_multiplier->key == 'labor_overhead_rate')    
                                    <br>
                                    <label for="cost_multiplier_factor" class="form-label">Multiplication Value</label>
                                    <input id="cost_multiplier_factor" type="number" step="any" class="form-control @error('multiplier') is-invalid @enderror"
                                        name="multiplier" value="{{ old('multiplier', $cost_multiplier->multiplier) }}" 
                                    required>
                                    @error('multiplier')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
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
                    value: {
                        required: true,
                        number: true
                    },
                    multiplier: {
                        required: true,
                        number: true
                    }
                },
                messages: {
                    value: {
                        required: "Please provide a value.",
                        number: "Please enter a valid number."
                    },
                    multiplier: {
                        required: "Please provide a multiplication value.",
                        number: "Please enter a valid number."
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
