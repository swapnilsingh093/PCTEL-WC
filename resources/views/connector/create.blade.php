@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
                @if(Session::has('message'))
                    <div class="alert alert-{{ Session::get('message_type') }}">
                        {{ Session::get('message') }}
                    </div>
                @endif
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center bg-primary text-white">
                        <h3>{{ request()->id ? __('Update A Connector') : __('Create A Connector') }}</h3>
                    </div>

                    <div class="card-body p-4">
                        <!-- Navigation bar for other actions -->
                        <nav class="navbar navbar-expand-lg navbar-light mb-4">
                            <ul class="navbar-nav">
                                <p><a href="javascript:void(0);" onclick="window.history.back();">Back</a></p>
                                &nbsp;&nbsp;
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('connector.index') }}">View All Connectors</a>
                                </li>
                            </ul>
                        </nav>

                        <!-- Form to create a new antenna -->
                        <form id="connectorForm" method="POST" enctype="multipart/form-data"
                            action="{{ request()->id ? route('connector.update') : route('connector.store') }}">
                            @csrf
                            @method('POST')

                            <!-- Connector Name Input -->
                            <div class="mb-3">
                                <input type="hidden" name="id" value="{{ request()->id ? $connector->id : null }}">
                                <label for="name" class="form-label">{{ __('Name') }}</label>
                                <input id="name" type="text"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ request()->id ? $connector->name : null }}" required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Code') }}</label>
                                <input id="name" type="text"
                                    class="form-control @error('code') is-invalid @enderror" name="code"
                                    value="{{ request()->id ? $connector->code : null }}" required>
                                @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            {{-- image --}}
                            {{-- <div class="mb-3">
                                <label for="image" class="form-label">{{ __('Picture') }}</label><br>
                                @if (request()->id)
                                    <img src="{{ asset('public/images/connectors/' . $connector->image) }}" alt=""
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
                            </div> --}}
                            <!-- Series -->
                            <div class="mb-3">
                                <label for="series" class="form-label">{{ __('Series') }}</label>
                                <select name="series_id" id="series_id" class="form-control">
                                    <option value="">Choose series</option>
                                    @foreach ($series as $item)
                                        <option value="{{ $item->id }}"
                                            {{ request()->id ? ($connector->series_id == $item->id ? 'selected' : null) : null }}>
                                            {{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('series')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            {{-- cables
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Choose cable types') }}</label>
                                <select name="cables[]" id="cables" class="form-control" multiple>
                                    @foreach ($cables as $cable)
                                        <option value="{{ $cable->id }}" id="cableOption_{{ $cable->id }}"
                                            {{ request()->id ? (in_array($cable->id, $connector->cableTypes->pluck('id')->toArray()) ? 'selected' : null) : null }}>
                                            {{ $cable->name }}</option>
                                    @endforeach
                                </select>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div> --}}

                            <div id="selectedItemsContainer"></div>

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
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $("#connectorForm").validate({
                rules: {
                    name: {
                        required: true
                    },
                    series_id: {
                        required: true
                    },
                    code: {
                        required: true
                    }
                },
                messages: {
                    name: {
                        required: "Please provide the connector name."
                    },
                    series_id: {
                        required: "Please provide series for the connector."
                    },
                    code: {
                        required: "Please provide code for the connector."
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

            // //check selected cables and add the appropriate columns
            // let selected = $("#cables").val();
            // if (selected.length > 0) {
            //     let connector = {!! json_encode($connector) !!};
            //     $('#selectedItemsContainer').html('');
            //     selected.forEach(function(value) {
            //         let hh, amphenol, times_microwave, rosenberger, other, comments, part;
            //         connector.cable_types.forEach(element => {
            //             if (element.id == value) {
            //                 name = element.name ?? ''
            //                 hh = element.pivot.hh ?? '';
            //                 amphenol = element.pivot.amphenol ?? '';
            //                 times_microwave = element.pivot.times_microwave ?? '';
            //                 rosenberger = element.pivot.rosenberger ?? '';
            //                 other = element.pivot.other ?? '';
            //                 comments = element.pivot.comments ?? '';
            //             }
            //         });
            //         $('#selectedItemsContainer').append(`
            //         <div class="selectItemChild mt-4">
            //             <h4>Cable : ${name}</h4>
            //             <div class="mb-3">
            //                 <label for="hh" class="form-label">{{ __('HH') }}</label>
            //                 <input type="text" class="form-control" name="hh[]" value="${hh}">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Amphenol') }}</label>
            //                 <input type="text" class="form-control" name="amphenol[]" value="${amphenol}">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Times Microwave') }}</label>
            //                 <input type="text" class="form-control" name="times_microwave[]" value="${times_microwave}">    
            //             </div>
            //             <div class="mb-3">
            //                 <label for="rosenberger" class="form-label">{{ __('Rosenberger') }}</label>
            //                 <input id="rosenberger" type="text" class="form-control" name="rosenberger[]" value="${rosenberger}">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Other') }}</label>
            //                 <input type="text" class="form-control" name="other[]" value="${other}">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Comments') }}</label>
            //                 <input type="text" class="form-control" name="comments[]" value="${comments}">    
            //             </div>
            //         </div>
            //     `);
            //     });
            // }

            // //on change
            // $("#cables").change(function(e) {
            //     let selected = $(this).val();
            //     $('#selectedItemsContainer').html('');
            //     selected.forEach(function(value) {
            //         const optionText = $(`#cableOption_${value}`).text();
            //         $('#selectedItemsContainer').append(`
            //         <div class="selectItemChild mt-4">
            //             <h4>Cable : ${optionText}</h4>
            //             <div class="mb-3">
            //                 <label for="hh" class="form-label">{{ __('HH') }}</label>
            //                 <input type="text" class="form-control" name="hh[]">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Amphenol') }}</label>
            //                 <input type="text" class="form-control" name="amphenol[]">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Times Microwave') }}</label>
            //                 <input type="text" class="form-control" name="times_microwave[]">    
            //             </div>
            //             <div class="mb-3">
            //                 <label for="rosenberger" class="form-label">{{ __('Rosenberger') }}</label>
            //                 <input id="rosenberger" type="text" class="form-control" name="rosenberger[]">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Other') }}</label>
            //                 <input type="text" class="form-control" name="other[]">    
            //             </div>
            //             <div class="mb-3">
            //                 <label class="form-label">{{ __('Comments') }}</label>
            //                 <input type="text" class="form-control" name="comments[]">    
            //             </div>
            //         </div>
            //     `);
            //     });
            // });


        });
    </script>
@endsection
