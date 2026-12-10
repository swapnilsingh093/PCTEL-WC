@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="card shadow-lg rounded-lg">
                    @if(session()->has('message'))
                        <div class="alert alert-{{session()->get('message_type')}}" role="alert">
                           {{session()->get('message')}}
                        </div>
                    @endif
                    <div class="card-header text-center bg-primary text-white">
                        <h3>{{request()->cable_id ? 'Update' : 'Add new'}} {{ ucfirst($connector->name) }} Cable</h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light mb-4">
                            <a href="javascript:void(0);" onclick="window.history.back();">Back</a> &nbsp;
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('connector_cable.index', ['id' => request()->id]) }}">View All Connector Cables</a>
                                </li>
                            </ul>
                        </nav>
                        <!-- Form to create a new antenna -->
                        <form id="cablesForm" method="POST" enctype="multipart/form-data" action="{{ request()->cable_id ? route('connector_cable.update') : route('connector_cable.store') }}">
                            @csrf
                            @method('POST')
                            <!-- Name -->
                            <div class="mb-3">
                                <input type="hidden" name="connector_id" value="{{request()->id}}">
                                <input type="hidden" name="connector_cable_id" value="{{isset($cable_type) ? $cable_type->pivot->id : ''}}">
                                <label for="name" class="form-label">{{ __('Cable types') }}</label>
                                <select name="cable_id" id="cable_id" class="form-control">
                                    <option value="">Choose Cable</option>
                                    @foreach ($cable_types as $cable)
                                        @if(!in_array($cable->id,$connector_cables))
                                            <option value="{{ $cable->id }}" {{isset($cable_type) ? ($cable->id == $cable_type->pivot->cable_type_id ? 'selected' : ''):'' }}>{{ $cable->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <!-- Part -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Part name') }}</label>
                                <input id="part" type="text"
                                    class="form-control @error('part') is-invalid @enderror" name="part" value="{{isset($cable_type) ? $cable_type->pivot->part:''}}" required>
                                @error('part')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('On Hand') }}</label>
                                <input id="on_hand" type="text"
                                    class="form-control @error('on_hand') is-invalid @enderror" name="on_hand" value="{{isset($cable_type) ? $cable_type->pivot->on_hand : ''}}" required>
                                @error('on_hand')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Cable Size') }}</label>
                                <input id="cable_size" type="text" class="form-control @error('cable_size') is-invalid @enderror" name="cable_size" value="{{isset($cable_type) ? $cable_type->pivot->cable_size : ''}}" required>
                                @error('cable_size')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Price') }}</label>
                                <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{isset($cable_type) ? $cable_type->pivot->price : ''}}" required>
                                @error('price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('UPH') }}</label>
                                <input id="uph" type="text" class="form-control @error('price') is-invalid @enderror" name="uph" value="{{isset($cable_type) ? $cable_type->pivot->uph : ''}}" required>
                                @error('uph')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="connector_part_image" class="form-label">{{ __('Connector Part Image') }}</label><br>
                                @if (request()->cable_id)
                                    <img src="{{ asset('public/images/connectors/' . $cable_type->pivot->connector_part_image) }}" alt=""
                                        height="100px" width="200px">
                                @endif
                                <input id="connector_part_image" type="file"
                                    class="form-control {{ request()->cable_id ? 'editable' : '' }} @error('connector_part_image') is-invalid @enderror"
                                    name="connector_part_image" value="{{ old('image') }}">
                                @error('connector_part_image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-primary">{{ request()->cable_id ? __('Update') :__('Save') }}</button>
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
                    cable_id: {
                        required: true
                    },
                    part: {
                        required: true
                    },
                    on_hand: {
                        required: true
                    },
                    cable_size: {
                        required: true
                    },
                    price: {
                        required: true
                    },
                    uph: {
                        required: true
                    },
                    connector_part_image: {
                        required: true,
                    }
                },
                messages: {
                    cable_id: {
                        required: "Please provide cable type."
                    },
                    part: {
                        required: "Please provide part name."
                    },
                    on_hand: {
                        required: "Please provide On Hand detail."
                    },
                    cable_size: {
                        required: "Please provide Cable Size detail."
                    },
                    price: {
                        required: "Please provide price."
                    },
                    uph: {
                        required: "Please provide UPH."
                    },
                    connector_part_image: {
                        required: "Please provide a Connector part image."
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
