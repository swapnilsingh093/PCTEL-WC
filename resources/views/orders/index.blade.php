@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            @if(session()->has('message'))
                <div class="alert alert-{{session()->get('message_type')}}" role="alert">
                    {{session()->get('message')}}
              </div>
            @endif
            <div class="col-lg-10 col-md-12">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center text-black">
                        <h3>{{ __('All Orders') }}</h3>
                    </div>
                    <div class="card-body p-4">

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="cable-table">
                                <thead class="thead-dark">
                                    <tr>
										<th>Order ID</th>
										<th>Part Number</th>
                                        <th>User name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Distributor</th>
                                        <th>Distributor Price</th>
                                        <th>Distributor Margin (34%)</th>
                                        <th>Cable Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order_details as $order)
                                        <tr class="cable-row">
											<td>PCT-0000{{ $order->id ?? ''}}</td>
											<td>{{$order->configuration_summary->part_number ?? '-'}}</td>
                                            <td>{{ $order->first_name?? ''}} {{ $order->last_name  ?? ''}}</td>
                                            <td>{{ $order->user_email ?? ''}}</td>
                                            <td>{{ $order->phone_number ?? ''}}</td>
                                            <td>{{ $order->distributor->name ?? '-' }}</td>
                                            <td>${{ $order->distributor_price }}</td>
                                            <td>${{ $order->distributor_margin }}</td>
                                            <td>${{ $order->cable_price }}</td>
                                            <td>Success</td>
                                            <td class="d-flex justify-content-around">
                                                <a class="btn btn-info btn-sm"
                                                    href="{{ route('logs.show', ['id' => $order->id]) }}"><i
                                                        class="fas fa-eye"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-center">
                                <li class="page-item @if ($order_details->onFirstPage()) disabled @endif">
                                    <a class="page-link" href="{{ $order_details->previousPageUrl() }}" tabindex="-1">Previous</a>
                                </li>
                                <li class="page-item disabled">
                                    <a class="page-link" href="javascript:void(0);" tabindex="-1">Current Page:
                                        <strong>{{ $order_details->currentPage() }}</strong></a>
                                </li>
                                <li class="page-item @if (!$order_details->hasMorePages()) disabled @endif">
                                    <a class="page-link" href="{{ $order_details->nextPageUrl() }}">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
