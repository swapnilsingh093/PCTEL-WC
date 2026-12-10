@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                @if (session()->has('message'))
                    <div class="alert alert-{{ session()->get('message_type') }}" role="alert">
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center text-black">
                        <h3>{{ __('All Cables Types') }}</h3>
                    </div>

                    <div class="card-body p-4">
                        <nav class="navbar navbar-expand-lg navbar-light mb-4">
                            <ul class="navbar-nav">
                                <li class="nav-item bg-light">
                                    <a class="nav-link" href="{{ route('cable_types.create') }}">Add New Cable Type</a>
                                </li>
                            </ul>
                        </nav>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Name</th>
                                        <th>Part</th>
                                        <th>Code</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Heat Shrink Used</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cable_types as $type)
                                        <tr class="cable-row">
                                            <td>{{ $type->name }}</td>
                                            <td>{{ $type->part }}</td>
                                            <td>{{ $type->code }}</td>
                                            <td>{{ $type->description }}</td>
                                            <td>{{$type->price}}</td>
                                            <td>{{$type->heatshrink->part}}</td>
                                            <td> <img src="{{ asset('/public/images/cables/' . $type->image) }}"
                                                    alt="cable" height="100px" width="200px"> </td>
                                            <td class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('cable_types.edit', ['id' => $type->id]) }}"><i
                                                        class="fas fa-edit editIcon"></i></a>
                                                <a href="#" class="btn btn-danger btn-sm"
                                                    onclick="setDeleteAction('{{ route('cable_types.destroy', $type->id) }}')">
                                                    <i class="far fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center">
                                <li class="page-item @if ($cable_types->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $cable_types->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item disabled">
                                    <a class="page-link" href="javascript:void(0);" tabindex="-1">Current Page:
                                        <strong>{{ $cable_types->currentPage() }}</strong></a>
                                </li>
                                <li class="page-item @if (!$cable_types->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $cable_types->nextPageUrl() }}">Next</a>
                                </li>
                            </ul>
                        </nav>
                        <!-- Delete Confirmation Modal -->
                        <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                            aria-labelledby="deleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel">Confirm!</h5>
                                        <!-- Correct Close Button for Bootstrap 5 -->
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete this record?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <form id="deleteForm" action="" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        function setDeleteAction(actionUrl) {
            document.getElementById('deleteForm').action = actionUrl;
            $('#deleteModal').modal('show');
        }
    </script>
@endsection
