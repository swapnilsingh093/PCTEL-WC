@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                @if (session()->has('message'))
                    <div class="alert alert-{{ session()->get('message_type') }}" role="alert">
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center bg-primary text-white">
                        @if (request()->id)
                            <h3>{{ __('Update Cable Type') }}</h3>
                        @else
                            <h3>{{ __('Create A New Cable Type') }}</h3>
                        @endif
                    </div>
                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light mb-4">
                            <a href="{{ route('cable_types.index') }}">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('cable_types.index') }}">View All Cables Types</a>
                                </li>
                            </ul>
                        </nav>
                        <!-- Form to create a new antenna -->
                        <form id="cablesForm" method="POST" enctype="multipart/form-data"
                            action="{{ request()->id ? route('cable_types.update') : route('cable_types.store') }}">
                            @csrf
                            @method('POST')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input type="hidden" name="id" value="{{ request()->id }}">
                                <input id="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ request()->id ? $cable->name : old('name') }}" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- Part -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Part name') }}</label>
                                <input id="part" type="text"
                                    class="form-control @error('part') is-invalid @enderror" name="part"
                                    value="{{ request()->id ? $cable->part : old('part') }}" required>
                                @error('part')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <!-- Part -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Code') }}</label>
                                <input id="code" type="text"
                                    class="form-control @error('code') is-invalid @enderror" name="code"
                                    value="{{ request()->id ? $cable->code : '' }}" required>
                                @error('code')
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
                                    value="{{ request()->id ? $cable->description : old('description') }}" required>
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">{{ __('Price') }}</label>
                                <input id="price" type="text"
                                    class="form-control @error('price') is-invalid @enderror" name="price"
                                    value="{{ request()->id ? $cable->price : old('price') }}" required>
                                @error('price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="heat_shrink_id" class="form-label">{{ __('Heat Shrink') }}</label>
                                <select name="heat_shrink_id" id="heat_shrink_id" class="form-control">
                                    <option value="">Choose Heat Shrink</option>
                                    @foreach ($heatShrink as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request()->id ? ($cable->heat_shrink_id == $item->id ? 'selected' : null) : null }}>
                                            {{ $item->part }}</option>
                                    @endforeach
                                </select>
                                @error('heat_shrink_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <label for="image" class="form-label">{{ __('Image') }}</label><br>
                                @if (request()->id)
                                    <img src="{{ asset('public/images/cables/' . $cable->image) }}" alt=""
                                        height="100px" width="200px">
                                @endif
                                <input id="image" type="file"
                                    class="form-control {{ request()->id ? 'editable' : '' }} @error('image') is-invalid @enderror"
                                    name="image" value="{{ old('image') }}">
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <h4 class="packaging">Packaging</h4>
                            <div class="mb-3">
                                <label for="250_uph" class="form-label">250 UPH</label>
                                <select name="250_uph" id="250_uph" class="form-control">
                                    <option value="">Select Range</option>
                                    @foreach($cable_lengths as $key => $item)
                                         <option value="{{$key}}" @if(isset($cable) && $cable['250_uph'] == $key) selected="selected" @endif>{{$item}}</option>
                                    @endforeach
                                </select>
                                @error('250_uph')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="140_uph" class="form-label">140 UPH</label>
                                <select name="140_uph" id="140_uph" class="form-control">
                                    <option value="">Select Range</option>
                                    @foreach($cable_lengths as $key => $item)
                                        <option value="{{$key}}" @if(isset($cable) && $cable['140_uph'] == $key) selected="selected" @endif>{{$item}}</option>
                                    @endforeach
                                </select>
                                @error('140_uph')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="50_uph" class="form-label">50 UPH</label>
                                <select name="50_uph" id="50_uph" class="form-control">
                                    <option value="">Select Range</option>
                                    @foreach($cable_lengths as $key => $item)
                                        <option value="{{$key}}" @if(isset($cable) && $cable['50_uph'] == $key) selected="selected" @endif>{{$item}}</option>
                                    @endforeach
                                </select>
                                @error('50_uph')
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
@endsection
@section('script')
    <!-- jQuery Validation Script -->
    <script>
        $(document).ready(function() {
            $("#cablesForm").validate({
                ignore: ".editable",
                rules: {
                    name: {
                        required: true
                    },
                    part: {
                        required: true
                    },
                    description: {
                        required: true
                    },
                    price: {
                        required: true
                    },
                    heat_shrink_id: {
                        required: true
                    },
                    image: {
                        required: true,
                    }
                },
                messages: {
                    name: {
                        required: "Please provide cable type name."
                    },
                    part: {
                        required: "Please provide part name."
                    },
                    description: {
                        required: "Please provide cable type description."
                    },
                    price: {
                        required: "Please provide part price."
                    },
                    heat_shrink_id: {
                        required: "Please choose Heat shrink used in this."
                    },
                    image: {
                        required: "Please provide a cable image."
                    },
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
