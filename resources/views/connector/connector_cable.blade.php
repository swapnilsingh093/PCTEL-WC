@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-lg rounded-lg">
                    @if (session()->has('message'))
                        <div class="alert alert-{{ session()->get('message_type') }}" role="alert">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                    <div class="card-header text-center text-black">
                        <h3>{{ ucfirst($connector->name) }} Connector Cables</h3>
                    </div>
                    <div class="card-body p-4">
                        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
                            <ul class="navbar-nav">
                               <li class="mr-2">
                                <a href="javascript:void(0);" onclick="window.history.back();">Back</a>
                               </li>
                                <li class="nav-item ">
                                    <a class="nav-link"
                                        href="{{ route('connector_cable.create', ['id' => request()->id]) }}">Add New
                                        Connector
                                        Cable</a>
                                </li>
                            </ul>
                        </nav>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Cable Name</th>
                                        <th>Part</th>
                                        <th>On Hand</th>
                                        <th>Cable Size</th>
                                        <th>Price</th>
                                        <th>UPH</th>
                                        <th>Connector Part Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($connector->cableTypes as $connector_cable)
                                        <tr class="cable-row">
                                            <td>{{ $connector_cable->name ?? '' }}</td>
                                            <td>{{ $connector_cable->pivot->part }}</td>
                                            <td>{{ $connector_cable->pivot->on_hand }}</td>
                                            <td>{{ $connector_cable->pivot->cable_size }}</td>
                                            <td>$ {{ $connector_cable->pivot->price }}</td>
                                            <td>{{ $connector_cable->pivot->uph }}</td>
                                            <td> <img src="../../../public/images/connectors/{{$connector_cable->pivot->connector_part_image}}" alt="Connector Part" width="100" height="100"></td>
                                            <td class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('connector_cable.edit', ['id' => $connector->id, 'cable_id' => $connector_cable->pivot->cable_type_id]) }}"><i
                                                        class="fas fa-edit editIcon"></i></a>
                                                <a href="javascript::void()" class="btn btn-danger btn-sm"
                                                    onclick="setDeleteAction('{{ route('connector_cable.destroy',['connector_id' => $connector->id ,'cable_id'=>$connector_cable->pivot->cable_type_id]) }}')">
                                                    <i class="far fa-trash-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center">
                                <li class="page-item @if ($connectors->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $connectors->previousPageUrl() }}"
                                        tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item disabled">
                                    <a class="page-link" href="javascript:void(0);" tabindex="-1">Current Page:
                                        <strong>{{ $connectors->currentPage() }}</strong></a>
                                </li>
                                <li class="page-item @if (!$connectors->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $connectors->nextPageUrl() }}">Next</a>
                                </li>
                            </ul>
                        </nav> --}}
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
                                        Are you sure you want to delete this? This will also delete the records related to
                                        connector cables.?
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function setDeleteAction(actionUrl) {
        document.getElementById('deleteForm').action = actionUrl;
        $('#deleteModal').modal('show');
    }
    // JavaScript to toggle the description in each row
    function toggleDescription(button) {
        // Find the row containing the description
        var row = button.closest('tr');

        // Find the description elements in this row
        var fullDescription = row.querySelector('.full-description');
        var shortDescription = row.querySelector('.short-description');

        // Toggle between showing full description and short description
        if (fullDescription.style.display === "none") {
            fullDescription.style.display = "inline";
            shortDescription.style.display = "none";
            button.textContent = "Load Less";
        } else {
            fullDescription.style.display = "none";
            shortDescription.style.display = "inline";
            button.textContent = "Load More";
        }
    }
</script>
