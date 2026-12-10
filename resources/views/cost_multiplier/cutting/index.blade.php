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
                        <h3>{{ ('Cutting Management') }}</h3>
                    </div>

                    <div class="card-body p-4">
						<nav class="navbar navbar-expand-lg navbar-light mb-4">
                            <ul class="navbar-nav">
                                <li class="nav-item bg-light">
                                    <a class="nav-link" href="{{route('cost_multiplier.cutting-create')}}">Add New Cutting</a>
                                </li>
                            </ul>
                        </nav>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
										<th style="text-align: center;">Id</th>
                                        <th style="text-align: center;">Top</th>
                                        <th style="text-align: center;">Bottom</th>
                                        <th style="text-align: center;">Time Per Run (Sec.)</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cuttings as $item)
                                        <tr class="cable-row">
                                            <td style="text-align: center;">{{ $item->id }}</td>
                                            <td style="text-align: center;">{{ $item->top }}</td>
                                            <td style="text-align: center;">{{ $item->bottom }}</td>
                                            <td style="text-align: center;">{{ $item->time_per_run }} </td>
                                            <td style="text-align: center;" class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('cost_multiplier.cutting-edit', ['id' => $item->id]) }}"><i
                                                        class="fas fa-edit editIcon"></i></a>
												<a class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');"
											href="{{ route('cost_multiplier.cutting-delete', ['id' => $item->id]) }}"><i class="far fa-trash-alt"></i></a>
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
