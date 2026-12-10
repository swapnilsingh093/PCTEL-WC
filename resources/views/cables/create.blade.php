@extends('theme.default')

@extends('Users.layout')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center bg-primary text-white">
                        @if(request()->id)
                        <h3>{{ __('Update Cable') }}</h3>
                        @else
                            <h3>{{ __('Create A New Cable') }}</h3>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                        <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('cables.index') }}">View All Cables</a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Form to create a new antenna -->
                        <form id="cablesForm" method="POST" enctype="multipart/form-data" action="{{request()->id ? route('cables.update') : route('cables.store') }}">                  
                            @csrf
                            @method('POST')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="part" class="form-label">{{ __('Part name') }}</label>
                                <input type="hidden" name="id" value="{{request()->id}}">
                                <input id="part" type="text" class="form-control @error('part') is-invalid @enderror"
                                    name="part" value="{{ request()->id ? $cable->part : old('part') }}" required>
                                @error('part')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
        
                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">{{ __('Description') }}</label>
                                <input id="description" type="text" class="form-control @error('description') is-invalid @enderror"
                                    name="description" value="{{ request()->id ? $cable->description : old('description') }}" required>    
                                @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Image -->
                            <div class="mb-3">
                                <label for="image" class="form-label">{{ __('Image') }}</label><br>
                                @if(request()->id)
                                 <img src="{{asset('public/images/cables/' . $cable->image)}}" alt="" height="100px" width="200px">
                                @endif
                                <input id="image" type="file" class="form-control {{request()->id ? 'editable':''}} @error('image') is-invalid @enderror"
                                    name="image" value="{{ old('image') }}">    
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            {{-- Cable type --}}
                            <div class="mt-3 mb-3">
                                <label for="image" class="form-label">{{ __('Cable Types') }}</label><br>
                                <select name="cable_type" id="cable_type" class="form-control">
                                <option value="">Choose cable type</option>
                                    @foreach($cable_types as $type)
                                        <option value={{$type->id}} {{request()->id ? ($cable->cable_type->id == $type->id ? 'selected': ''):''}}>{{$type->name}}</option>
                                    @endforeach
                                </select>   
                                @error('cable_type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-primary">{{ request()->id ? __('Update') :__('Save') }}</button>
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
                ignore: ".editable",
                rules: {
                    part: {
                        required: true
                    },
                    description: {
                        required: true
                    },
                    image: {
                        required: true,
                    },
                    cable_type : {
                        required: true,
                    }
                },
                messages: {
                    part: {
                        required: "Please provide cable name."
                    },
                    description: {
                        required: "Please provide cable description."
                    },
                    image: {
                        required: "Please provide a cable image."
                    },
                    cable_type : {
                        required: "Please choose a cable type."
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
