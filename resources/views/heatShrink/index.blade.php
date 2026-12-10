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
                        <h3>{{ __('All Heat Shrink Part') }}</h3>
                    </div>

                    <div class="card-body p-4">
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('heat_shrink.create') }}">Add New Heat Shrink Part</a>
                                </li>
                            </ul>
                        </nav>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Part</th>
                                        <th>Cost</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($heat_shrinks as $item)
                                        <tr class="cable-row">
                                            <td>{{ $item->part }}</td>
                                            <td>{{ $item->cost }}</td>
                                            <td class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('heat_shrink.edit', ['id' => $item->id]) }}"><i
                                                        class="fas fa-edit editIcon"></i></a>
                                                <a href="#" class="btn btn-danger btn-sm"
                                                    onclick="setDeleteAction('{{ route('heat_shrink.destroy', $item->id) }}')">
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
                                <li class="page-item @if ($heat_shrinks->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $heat_shrinks->previousPageUrl() }}" tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item disabled">
                                    <a class="page-link" href="javascript:void(0);" tabindex="-1">Current Page:
                                        <strong>{{ $heat_shrinks->currentPage() }}</strong></a>
                                </li>
                                <li class="page-item @if (!$heat_shrinks->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $heat_shrinks->nextPageUrl() }}">Next</a>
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
    <script>
        function setDeleteAction(actionUrl) {
            document.getElementById('deleteForm').action = actionUrl;
            $('#deleteModal').modal('show');
        }
    </script>
@endsection
