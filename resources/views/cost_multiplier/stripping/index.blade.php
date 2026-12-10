@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center"> 
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-lg rounded-lg">
                    @if (session()->has('message'))
                        <div class="alert alert-{{ session()->get('message_type') }}">
                            {{ session('message') }}
                        </div>
                    @endif
                    <div class="card-header text-center text-black">
                        <h3>{{ ('Stripping Management') }}</h3>
                    </div>

                    <div class="card-body p-4">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="text-align: center;">Name</th>
                                        <th style="text-align: center;">Value</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($strippings as $item)
                                        <tr class="cable-row">
                                            <td style="text-align: center;">{{ $item->name }}</td>
                                            <td style="text-align: center;">{{ $item->value }}</td>
                                            <td style="text-align: center;" class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('cost_multiplier.stripping-edit', ['id' => $item->id]) }}"><i
                                                        class="fas fa-edit editIcon"></i></a>
                                            </td> 
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
