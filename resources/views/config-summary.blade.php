@extends('layouts.app')
@section('content')
    <div class="main-wrapper">
        <section class="antenna-content config-product define_float summary-main-section">
            <div class="container">
                <div class="row">
                    <h2>PCTEL Cable Configuration Summary</h2>
                </div>

                <div class="row summary-top-boxes">
                    <div class="col-md-4">
                        <div class="part-box text-center">
                            <div class="part-title">
                                <span>Part Number</span>
                            </div>
                            <p>{{ $config_summary->part_number }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="part-box text-center">
                            <div class="part-title">
                                <span>List Price</span>
                            </div>
                            <p>${{ $config_summary->unit_list_price }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <h4 class="cable-assembly-heading">Cable Assembly Details:</h4>
                </div>

                <div class="row config-product-details">
                    <div class="pro-details-cont">
                        <div class="images-section">
                            <div class="cable-images">
                                @if ($config_summary->cableType?->image)
                                    <img src="{{ asset('public/images/cables/' . $config_summary->cableType->image) }}"
                                        alt="{{ $config_summary->cableType->name }}">
                                @endif
                            </div>
                            <div class="cable-connector">
                                <input type="hidden" id="connector_right_exist"
                                    value="{{ $config_summary->connector_right_id }}">
                                @php
                                    $leftConnectorImg = $config_summary->left_connector
                                        ? $config_summary->left_connector->cableTypes->where('id', $config_summary->cable_type_id)->first()?->pivot?->connector_part_image
                                        : null;
                                    $rightConnectorImg = $config_summary->right_connector
                                        ? $config_summary->right_connector->cableTypes->where('id', $config_summary->cable_type_id)->first()?->pivot?->connector_part_image
                                        : null;
                                    $cableLengthText = $config_summary->cable_raw_length
                                        ?: trim(($config_summary->cable_length ?? '') . ' ' . ($config_summary->measurement_unit ?? ''));
                                @endphp
                                @if ($leftConnectorImg)
                                    <img id="left_connector_img"
                                        src="{{ asset('public/images/connectors/' . $leftConnectorImg) }}"
                                        alt="{{ $config_summary->left_connector->name }}">
                                @endif
                                @if ($config_summary->connector_right_id && $rightConnectorImg)
                                    <img src="{{ asset('public/images/connectors/' . $rightConnectorImg) }}"
                                        alt="{{ $config_summary->right_connector->name }}">
                                @endif
                            </div>
                        </div>
                        <ul>
                            @if ($config_summary->cableType)
                                <li><i class="fa-solid fa-caret-right"></i><strong>Cable:</strong>
                                    {{ $config_summary->cableType->name }}</li>
                                <hr>
                            @endif
                            @if ($config_summary->left_connector)
                                <li><i class="fa-solid fa-caret-right"></i><strong>Connector 1:</strong>
                                    {{ $config_summary->left_connector->name }}</li>
                                <hr>
                            @endif
                            <li><i class="fa-solid fa-caret-right"></i><strong>Connector 2:
                                </strong>{{ $config_summary->right_connector ? $config_summary->right_connector->name : 'No Connector' }}
                            </li>
                            <hr>
                            <li><i class="fa-solid fa-caret-right"></i><strong>Cable Length:</strong>
                                {{ $cableLengthText }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="cnfig-total-cost">
            <div class="container">
                <div class="row">
                    <div class="cost-text text-center">
                        <div class="order-quantity-summary">Order Quantity: {{ $config_summary->product_qty }}</div>
                        <h3>Order Total: ${{ $config_summary->cable_price }}</h3>
                        <p>Please click "Submit An Order To Begin" to request more information from PCTEL or begin an order
                            for this custom cable.</p>

                        @if ($distributors->isNotEmpty())
                            <div class="distributor-selector-wrapper" id="distributorSelectorWrapper">
                                <div class="distributor-header-row">
                                    <span class="distributor-selector-label">Choose a distributor</span>
                                    <span class="distributor-info-wrap" tabindex="0"
                                        aria-label="Choose a distributor, then submit to begin an order. The selected distributor will receive this configuration.">
                                        <span class="distributor-info-icon" aria-hidden="true">i</span>
                                        <span class="distributor-tooltip-box" role="tooltip">
                                            Choose a distributor, then submit to begin an order. The selected distributor will receive this configuration.
                                        </span>
                                    </span>
                                </div>
                                <div class="distributor-grid" role="radiogroup" aria-label="Choose a distributor">
                                    @foreach ($distributors as $distributor)
                                        <button type="button"
                                            class="distributor-card {{ old('distributor_id') == $distributor->id ? 'selected' : '' }}"
                                            data-distributor-id="{{ $distributor->id }}"
                                            data-distributor-name="{{ $distributor->name }}"
                                            aria-pressed="{{ old('distributor_id') == $distributor->id ? 'true' : 'false' }}">
                                            <span class="distributor-check" aria-hidden="true">
                                                <i class="fa-solid fa-check"></i>
                                            </span>
                                            <div class="distributor-logo-box">
                                                @if ($distributor->logo)
                                                    <img src="{{ asset('public/images/distributors/' . $distributor->logo) }}"
                                                        alt="{{ $distributor->name }}">
                                                @else
                                                    <img src="{{ asset('public/images/no_image.jpg') }}"
                                                        alt="{{ $distributor->name }}">
                                                @endif
                                            </div>
                                            <span class="distributor-name">{{ $distributor->name }}</span>
                                        </button>
                                    @endforeach
                                </div>
                                <div class="distributor-error-msg" id="distributorErr">
                                    @error('distributor_id')
                                        {{ $message }}
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <div class="global-btn">
                            <button type="button" class="btn btn-primary" id="submitOrderBtn"
                                @if ($distributors->isNotEmpty() && !old('distributor_id')) disabled @endif>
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
                            please submit your contact information below. <span id="modalRepresentativeName">A PCTEL</span> sales
                            representative will contact you to create a purchase order.</p>
                    </div>
                    <div class="modal-body">
                        <form id="userInformationForm" method="POST" action="{{ route('user.submit.order') }}">
                            @csrf
                            <div class="form-group">
                                <input type="hidden" name="config_summary_id" value="{{ request()->id }}">
                                <input type="hidden" name="distributor_id" id="selected_distributor_id"
                                    value="{{ old('distributor_id') }}">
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
    <style>
        .summary-main-section {
            padding-bottom: 32px !important;
        }
        .summary-top-boxes {
            margin-bottom: 28px;
        }
        .summary-top-boxes .part-box p {
            font-size: 16px;
            color: #4b5563;
            font-weight: 600;
        }
        .cable-assembly-heading {
            font-size: 18px;
            font-weight: 700;
            color: #000000;
            margin: 0 0 14px 0;
        }
        .pro-details-cont ul hr {
            margin: 10px 0;
        }
        .order-quantity-summary {
            font-size: 22px;
            font-weight: 400;
            color: #000000;
            margin: 0 0 6px 0;
            line-height: 1.35;
        }
        .distributor-selector-wrapper {
            margin: 22px auto 24px;
            max-width: 820px;
        }
        .distributor-selector-wrapper span,
        #modalRepresentativeName {
            margin-left: 0;
        }
        .distributor-header-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 14px;
        }
        .distributor-selector-label {
            font-size: 18px;
            font-weight: 500;
            color: #1f2937;
        }
        .distributor-info-wrap {
            position: relative;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
            outline: none;
        }
        .distributor-info-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #1373c5;
            color: #ffffff;
            font-family: Georgia, serif;
            font-size: 13px;
            font-weight: 700;
            line-height: 1;
        }
        .distributor-tooltip-box {
            position: absolute;
            top: calc(100% + 10px);
            left: 50%;
            transform: translateX(-50%);
            width: 290px;
            padding: 12px 14px;
            border-radius: 6px;
            background: #0c3b6e;
            color: #ffffff;
            font-size: 13px;
            line-height: 1.45;
            text-align: left;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.15s ease, visibility 0.15s ease;
            z-index: 30;
        }
        .distributor-tooltip-box::before {
            content: "";
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 6px;
            border-style: solid;
            border-color: transparent transparent #0c3b6e transparent;
        }
        .distributor-info-wrap:hover .distributor-tooltip-box,
        .distributor-info-wrap:focus .distributor-tooltip-box,
        .distributor-info-wrap.open .distributor-tooltip-box {
            opacity: 1;
            visibility: visible;
        }
        #submitOrderBtn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: #7eb8da;
        }
        .distributor-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
        }
        .distributor-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 170px;
            min-height: 120px;
            padding: 14px 12px;
            background: #ffffff;
            border: 2px solid #d5e2ec;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .distributor-card:hover {
            border-color: #009be1;
            box-shadow: 0 4px 12px rgba(0, 155, 225, 0.15);
        }
        .distributor-card.selected {
            border-color: #009be1;
            background: #eef8fd;
            box-shadow: 0 4px 14px rgba(0, 155, 225, 0.22);
        }
        .distributor-check {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #009be1;
            color: #ffffff;
            font-size: 12px;
            display: none;
            align-items: center;
            justify-content: center;
        }
        .distributor-card.selected .distributor-check {
            display: flex;
        }
        .distributor-logo-box {
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        .distributor-logo-box img {
            max-height: 54px;
            max-width: 140px;
            object-fit: contain;
        }
        .distributor-name {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            text-align: center;
            line-height: 1.3;
        }
        .distributor-error-msg {
            margin-top: 10px;
            color: #dc3545;
            font-size: 14px;
            font-weight: 600;
            min-height: 20px;
        }
    </style>
    <script>
        $(document).ready(function() {
            function syncSelectedDistributor(card) {
                const distributorId = card.data("distributor-id");
                const distributorName = card.data("distributor-name");

                $(".distributor-card").removeClass("selected").attr("aria-pressed", "false");
                card.addClass("selected").attr("aria-pressed", "true");
                $("#selected_distributor_id").val(distributorId);
                $("#distributorErr").text("");
                $("#modalRepresentativeName").text(distributorName);
                $("#submitOrderBtn").prop("disabled", false);
            }

            const preselectedCard = $(".distributor-card.selected").first();
            if (preselectedCard.length) {
                syncSelectedDistributor(preselectedCard);
            }

            $(".distributor-card").on("click", function() {
                syncSelectedDistributor($(this));
            });

            $(".distributor-info-wrap").on("click", function(e) {
                e.stopPropagation();
                $(this).toggleClass("open");
            });

            $(document).on("click", function() {
                $(".distributor-info-wrap").removeClass("open");
            });

            $("#submitOrderBtn").on("click", function() {
                const hasDistributors = $(".distributor-card").length > 0;
                const selectedDistributorId = $("#selected_distributor_id").val();

                if (hasDistributors && !selectedDistributorId) {
                    $("#distributorErr").text("Please select a distributor first.");
                    return;
                }

                const modalEl = document.getElementById("exampleModalCenter");
                if (typeof bootstrap !== "undefined" && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else {
                    $("#exampleModalCenter").modal("show");
                }
            });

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
