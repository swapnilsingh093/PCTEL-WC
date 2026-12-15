@extends('theme.default')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header text-center bg-primary text-white">
                        <h3>PCT-0000{{ $order_detail->id }}</h3>
                    </div>
                    <div class="card-body p-4">
                        <!-- Navigation Bar -->
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <p><a href="javascript:void(0);" onclick="window.history.back();">Back</a> </p>
                            </li>
                        </ul>
                        <!-- antenna Details -->
                        <h3 class="text-center"><strong>Order Description</strong> </h3>
                        <div class="jumbotron text-center p-4 bg-light rounded shadow-sm">
                            <h2 class="display-4"></h2>
                            <div class="table-responsive mt-2">
                                <table class="table table-striped table-bordered table-hover" id="cable-table">
                                    <thead class="thead-dark">
                                        <tr>
											<th>Part Number</th>
                                            <th>User name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Company</th>
                                            <th>Distributor</th>
                                             <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="cable-row"> 
											<td>{{ $order_detail->configuration_summary->part_number?? ''}}</td>
                                            <td>{{ $order_detail->first_name?? ''}} {{ $order_detail->last_name  ?? ''}}</td>
                                            <td>{{ $order_detail->user_email ?? ''}}</td>
                                            <td>{{ $order_detail->phone_number ?? ''}}</td>
                                             <td>{{ $order_detail->company_name ?? ''}}</td>
                                             <td>{{ $order_detail->distributor ? $order_detail->distributor->name . ' (' . $order_detail->distributor->email . ')' : '-' }}</td>
                                             <td>{{ $order_detail->created_at ?? ''}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive mt-2">
                                <table class="table table-striped table-bordered table-hover" id="cable-table">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Connector Left</th>
                                            <th>Cable</th>
                                            <th>Connector Right</th>
                                            <th>Cable Length</th>
                                            <th>Quantity</th>
                                            <th>Distributor Price</th>
                                            <th>Distributor Margin (34%)</th>
                                            <th>Cable Price (Customer Price)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="cable-row">
                                            <td><a href="{{ $order_detail->configuration_summary->left_connector ? route('connector.show', ['id' => $order_detail->configuration_summary->left_connector->id]) : 'javascript:void(0)' }}">
													{{ $order_detail->configuration_summary->left_connector ? $order_detail->configuration_summary->left_connector->name : '-' }}
												</a>
											 </td>
											  <td><a href="{{ $order_detail->configuration_summary->cableType ? route('cable_types.edit', ['id' => $order_detail->configuration_summary->cableType->id]) : 'javascript:void(0)' }}">
													{{ $order_detail->configuration_summary->cableType ?  $order_detail->configuration_summary->cableType->name :'-'}}
												</a>
											 </td>
											   <td><a href="{{ $order_detail->configuration_summary->right_connector ? route('connector.show', ['id' => $order_detail->configuration_summary->right_connector->id]) : 'javascript:void(0)' }}">
													{{ $order_detail->configuration_summary->right_connector ?  $order_detail->configuration_summary->right_connector->name :'-'}}
												</a>
											 </td>
                                             <td>{{ $order_detail->configuration_summary->cable_length ?? '-' }} {{$order_detail->configuration_summary->measurement_unit ?? '-'}}</td>
                                            <td>{{ $order_detail->configuration_summary->product_qty ?? '-' }}</td>
                                            <td>${{ $order_detail->distributor_price }}</td>
                                            <td>${{ $order_detail->distributor_margin }}</td>
                                            <td>${{ $order_detail->cable_price }}</td>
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
