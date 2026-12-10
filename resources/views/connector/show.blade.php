@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center bg-primary text-white">
                        <h3>{{ $connector->name }}</h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Navigation Bar -->
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <p><a href="javascript:void(0);" onclick="window.history.back();">Back</a> </p>
                            </li>
                        </ul>
                        <!-- antenna Details -->
                        <h3 class="text-center"><strong>Connector Description</strong> </h3>
                        <div class="jumbotron text-center p-4 bg-light rounded shadow-sm">
                            <h2 class="display-4"></h2>
                            <div class="table-responsive mt-2">
                                <table class="table table-striped table-bordered table-hover" id="cable-table">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Name</th>
                                            <th>Code</th>
                                            <th>Series</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="cable-row">
                                            <td>{{ $connector->name }}</td>
                                            <td>{{ $connector->code }}</td>
                                            <td>{{ $connector->series ? $connector->series->name : '' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
