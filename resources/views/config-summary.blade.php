@extends('layouts.app')
@section('content')
    <div class="main-wrapper">
        <section class="antenna-content config-product define_float">
            <div class="container">
                <div class="row">
                    <h2>PCTEL Cable Configuration Summary</h2>
                </div>
                <div class="row config-product-details">
                    <div class="pro-details-cont">
                          <div class="images-section">
                            <div class="cable-images">
                                <img src={{ asset('public/images/cables/' . $config_summary->cableType->image) }}
                                    alt="">
                            </div>
                            <div class="cable-connector">
                                <input type="hidden" id="connector_right_exist"
                                    value="{{ $config_summary->connector_right_id }}">
                                <img id="left_connector_img" src={{ asset('public/images/connectors/' . $config_summary->left_connector->cableTypes->where('id', $config_summary->cable_type_id)->first()->pivot->connector_part_image) }}
                                    alt="">
                                @if ($config_summary->connector_right_id)
                                    <img src={{ asset('public/images/connectors/' . $config_summary->right_connector->cableTypes->where('id', $config_summary->cable_type_id)->first()->pivot->connector_part_image) }}
                                        alt="">
                                @endif
                            </div>
                        </div>
                        <ul>
                            @if ($config_summary->cableType)
                                <li><i class="fa-solid fa-caret-right"></i><strong>Cable:</strong>
                                    {{ $config_summary->cableType->name }}</li>
                            @endif
                            <hr>
                            @if ($config_summary->left_connector)
                                <li><i class="fa-solid fa-caret-right"></i><strong>Connector 1:</strong>
                                    {{ $config_summary->left_connector->name }}</li>
                            @endif
                            <hr>
                            </hr>
                            <li><i class="fa-solid fa-caret-right"></i><strong>Connector 2:
                                </strong>{{ $config_summary->right_connector ? $config_summary->right_connector->name : 'No Connector' }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="part-configuration">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="part-box text-center">
                            <div class="part-title">
                                <span>Part Number </span>
                            </div>
                            <p>{{ $config_summary->part_number }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="part-box text-center">
                            <div class="part-title">
                                <span>Cable Length </span>
                            </div>
                            <p>{{ $config_summary->cable_raw_length }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="part-box text-center">
                            <div class="part-title">
                                <span>Quantity</span>
                            </div>
                            <p>{{ $config_summary->product_qty }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cnfig-total-cost">
            <div class="container">
                <div class="row">
                    <div class="cost-text text-center">
                        <h3>Total Price: ${{ $config_summary->price }}</h3>
                        <p>Please click "Submit An Order To Begin" to request more information from PCTEL or begin an order
                            for this custom cable.</p>
                        <div class="global-btn">
                            <button type="button" class="btn btn-primary" id="submitOrderBtn" data-bs-toggle="modal"
                                data-bs-target="#exampleModalCenter">
                                SUBMIT TO BEGIN AN ORDER <i class="fa-solid fa-angle-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal -->
        <div class="form-modal modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenterTitle"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="exampleModalCenterTitle">CUSTOM CABLE
                            <br>
                            CONFIGURATION REQUEST
                        </h2>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                        <p>To process your custom cable configuration request,
                            please submit your contact information below. A PCTEL sales
                            representative will contact you to create a purchase order.</p>
                    </div>
                    <div class="modal-body">
                        <form id="userInformationForm" method="POST" action="{{ route('user.submit.order') }}">
                            @csrf
                            <div class="form-group">
                                <input type="hidden" name="config_summary_id" value="{{ request()->id }}">
                                <input type="text" class="form-control" name="first_name" id="first_name"
                                    placeholder="First Name*" required>
                                <span class="error" id="firstNameErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="last_name" id="last_name"
                                    placeholder="Last Name*" required>
                                <span class="error" id="lastNameErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" name="company_name" id="company_name"
                                    placeholder="Company Name*" required>
                                <span class="error" id="companyNameErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" name="user_email" id="user_email"
                                    placeholder="Email Address*" required>
                                <span class="error" id="userEmailErr"></span>
                            </div>
                            <div class="form-group">
                                <input type="number" class="form-control" name="phone_number" id="phone_number"
                                    placeholder="Phone*" required>
                                <span class="error" id="phoneNumberErr"></span>
                            </div>
                            <div class="global-btn green text-center">
                                <i>A terms & conditions about how contact info will be used.</i>
                                <button type="submit" class="btn btn-primary" id="submitOrder">Submit <i
                                        class="fa-solid fa-angle-right"></i></button>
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
            $("#userInformationForm").submit(function(e) {
                $(".error").text('');
                const firstName = $("#first_name").val();
                const lastName = $("#last_name").val();
                const companyName = $("#company_name").val();
                const userEmail = $("#user_email").val();
                const phone_number = $("#phone_number").val();

                let error = null;
                if (firstName == "" || firstName.trim().length < 3) {
                    $("#firstNameErr").text('Please enter a valid first name');
                    error = true;
                }
                if (lastName == "" || lastName.trim().length < 3) {
                    $("#lastNameErr").text('Please enter a valid last name');
                    error = true;
                }
                if (companyName == "" || companyName.trim().length < 3) {
                    $("#companyNameErr").text('Please enter a valid company name');
                    error = true;
                }
                if (userEmail == "" || userEmail.trim().length < 5) {
                    $("#userEmailErr").text('Please enter a valid email');
                    error = true;
                }
                if (phone_number == "" || phone_number.trim().length < 10 || phone_number.trim().length >
                    10) {
                    $("#phoneNumberErr").text('Please enter a valid phone number');
                    error = true;
                }
                return !error;
                // return !error

            });

                if($("#connector_right_exist").val() == "" || $("#connector_right_exist").val() == null){
                $("#left_connector_img").css("padding-top", "53px");
            }
        });
    </script>
@endsection
