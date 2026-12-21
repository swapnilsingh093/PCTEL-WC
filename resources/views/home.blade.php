@extends('layouts.app')
@section('content')
    <div class="main-wrapper">
        <section class="config-sec">
            <div class="container">
                <h2>PCTEL Cable Configurator</h2>
                <form action="{{ route('user.Configsummary') }}" method="post" id="cableConfigForm">
                    <div class="row">
                        @csrf
                        <div class="col-md-4" id="connector_left_section" style="display:none">
                            <div class="box">
                                <h3>Connector 1</h3>
                                <div class="slect-box-items">
                                    <select class="form-control selector" name="series_left" id="series_left">
                                        <option value="">All Series</option>
                                    </select>
                                    <span class="error" id="series_left_error" style="display:none;"></span>
                                </div>
                                <div class="slect-box-items">
                                    <select class="form-control selector" name="connector_left" id="connector_left">
                                        <option value="">Select connector 1</option>
                                    </select>
                                    <span class="error" id="connector_left_error" style="display:none"></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4" id="cable_section">
                            <div class="box">
                                <h3>cable</h3>
                                <div class="slect-box-items">
                                    <select class="form-control selector" name="cable_type" id="cable_type">
                                        <option value="">Choose Cable Type</option>
                                        @foreach ($cable_types as $cable)
                                            <option value="{{ $cable->id }}" data-image="{{ $cable->image }}">
                                                {{ $cable->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" id="cable_type_error" style="display:none"></span>
                                </div>

                                <div class="d-flex lenth-div">
                                    <div class="cable_length_contain">
                                        <input type="number" placeholder="Enter Cable Length" class="form-control"
                                            name="cable_length" id="cable_length" min="1" step="any">
                                        <span id="cable_length_error" class="error" style="display:none"></span>
                                    </div>
                                    <div class="cable_unit_contain">
                                        <select name="cable_unit" id="cable_unit" class="form-control">
                                            <option value="">Choose Length Unit</option>
                                            <option value="FT">Feet</option>
                                            <option value="IN">Inches</option>
                                            <option value="M">Meter</option>
                                        </select>
                                        <span id="cable_unit_error" class="error" style="display:none"></span>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-4" id="connector_right_section" style="display:none">

                            <div class="box">
                                <h3>Connector 2</h3>
                                <div class="slect-box-items">
                                    <select class="form-control selector" name="series_right" id="series_right">
                                        <option>All Series</option>
                                    </select>
                                    <span id="series_right_error" class="error" style="display:none"></span>
                                </div>
                                <div class="slect-box-items">
                                    <select class="form-control selector" name="connector_right" id="connector_right">
                                        <option>Select connector 2</option>
                                    </select>
                                    <span id="connector_right_error" class="error" style="display:none"></span>
                                </div>

                                <div class="check d-flex">
                                    <input type="checkbox" name="right_blunt" id="right_blunt"
                                        aria-label="Checkbox for following text input">
                                    <span>Blunt/No Connector</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box cable_div" id="all_connectors_cables_imgs_container" style="display:none;">
                        <h3>Your Customized Cable</h3>
                        <div class="row d-flex">
                            <div class="col-md-3 comon-style">
                                <div class="inner left_connector_detail">
                                    <div id="left_connector_image">
                                    </div>
                                    <div class="discription">
                                        <h5 id="">Connector 1</h5>
                                        <p id="left_connector_name"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 middle-div" id="cable_image_container">
                                <div class="inner" id="cable_image">
                                </div>
                            </div>

                            <div class="col-md-3 comon-style">
                                <div class="inner right_connector_detail">
                                    <div id="right_connector_img">
                                    </div>
                                    <div class="discription">
                                        <h5>Connector 2</h5>
                                        <p id="right_connector_name"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="last-sec" id="last_section" style="display: none">
                        <div class="row d-flex justify-content-between align-items-center">
                            <div class="col-md-4 d-flex align-items-center last_config">
                            </div>
                            <div class="col-md-8 d-flex align-items-center last_config">
                                <div class="price d-flex align-items-center">
                                    <label for="product_qty" class="order-qty-label" style="margin: 0; font-weight: 600; font-size: 16px; color: #1f2937; white-space: nowrap;">Order Quantity</label>
                                    <span id="product_qty_error" class="error" style="display:none"></span>
                                    <div class="qty-input">
                                        <button id="minus_qty" class="qty-count qty-count--minus" data-action="minus"
                                            type="button">-</button>
                                        <input class="product-qty" type="number" id="product_qty" name="product_qty"
                                            min="1" value="1">
                                        <button id="plus_qty" class="qty-count qty-count--add" data-action="add"
                                            type="button">+</button>
                                    </div>
                                </div>
                                <div class="button">
                                    <button type="submit">View Configuration Summary</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

         {{-- Image View Modal  --}}
        <div id="imageModal" class="image-modal">
            <span class="close">&times;</span>
            <img class="modal-content" id="fullImage">
        </div>
  

    </div>
@endsection
@section('script')
    <script>

        // Cable Image Clicked
        $(document).on('click', '#cable_image img', function() {
            const imgUrl = $('#cable_image img').attr('src');
            console.log(imgUrl);
            $('#fullImage').attr('src',imgUrl);
            $('#imageModal').fadeIn();
        });
        // Close modal when 'X' is clicked
        $('.close').on('click', function() {
            $('#imageModal').fadeOut();
        });
        // When Click outside the image should close
        $('#imageModal').on('click', function(e) {
            if (e.target.id === 'imageModal') {
                $('#imageModal').fadeOut();
            }
        });
        
        $(document).ready(function() {

            //change the cable type
            $('#cable_type').change(function(e) {
                const cable_type_id = e.target.value;
                const baseURL = "{{ asset('') }}";
                if (cable_type_id == "") {
                    $("#cable_image").empty();
                    $("#left_connector_name").empty();
                    $("#left_connector_image").empty();
                    $("#right_connector_name").empty();
                    $("#right_connector_image").empty();
                    $("#all_connectors_cables_imgs_container").css("display", "none");
                    $("#connector_left_section").css("display", "none");
                    $("#connector_right_section").css("display", "none");
                    return;
                }
                const cableConnectorUrl = "{{ route('cable.connectorSeries') }}";
                getConnectorSeries(cableConnectorUrl, cable_type_id);

                //managing cable and connector images
                $("#all_connectors_cables_imgs_container").css("display", "block");
                var selectedImage = $(this).find('option:selected').attr('data-image');
                $("#cable_image").empty().append(
                    `<img src='${baseURL}/public/images/cables/${selectedImage}' alt='Cable Image'>`);

                $("#connector_left_section").css("display", "block");
                $("#connector_right_section").css("display", "block");
                $("#last_section").css("display", "block");
            });

            function getConnectorSeries(cableConnectorUrl, cable_id) {
                $.ajax({
                    headers: {
                        "Accept": "application/json",
                    },
                    url: `${cableConnectorUrl}?cable_type_id=${cable_id}`,
                    success: function(response) {

                        //for right series
                        $('#series_right').children().remove();
                        $('#series_right').append('<option value="">All Series</option>');
                        $("#connector_right").empty().append(
                            '<option value="">Select connector 2</option>');

                        //append in series
                        response.connector_series.forEach(item => {
                            $('#series_right').append(
                                `<option value=${item.id}>${item.name}</option>`);
                        });

                        //for left series
                        $('#series_left').children().remove();
                        $('#series_left').append('<option value="">All Series</option>');
                        $("#connector_left").empty().append(
                            '<option value="">Select connector 1</option>');
                        //append in series
                        response.connector_series.forEach(item => {
                            $('#series_left').append(
                                `<option value=${item.id}>${item.name}</option>`);
                        });
                    }
                });
            }

            function getRightConnectorSeries(cableConnectorUrl, cable_id) {
                $.ajax({
                    headers: {
                        "Accept": "application/json",
                    },
                    url: `${cableConnectorUrl}?cable_type_id=${cable_id}`,
                    success: function(response) {
                        //for right series
                        $('#series_right').children().remove();
                        $('#series_right').append('<option value="">All Series</option>');
                        $("#connector_right").empty().append(
                            '<option value="">Select connector 2</option>');

                        //append in series
                        response.connector_series.forEach(item => {
                            $('#series_right').append(
                                `<option value=${item.id}>${item.name}</option>`);
                        });

                    }
                });
            }

            //on select of left series of connector
            $("#series_left").change(function(e) {
                const series_left = $(this).find(":selected").val();
                $("#left_connector_name").empty();
                $("#left_connector_image").empty();
                if (series_left == "") {
                    $('#connector_left').children().remove();
                    $('#connector_left').append('<option value="">Select connector 1</option>');
                    return;
                }

                $("#connector_left").empty().append('<option value="">Select connector 1</option>');
                let cable_type_id = $("#cable_type").find(':selected').val();
                const seriesCableConnectors = "{{ route('series.cableConnectors') }}";
                $.ajax({
                    headers: {
                        "Accept": "application/json",
                    },
                    url: `${seriesCableConnectors}?series_id=${series_left}&cable_type_id=${cable_type_id}`,
                    success: function(response) {
                        console.log(response);
                        $('#connector_left').children().remove();
                        $('#connector_left').append(
                            '<option value="">Select connector 1</option>');
                        response.connectors.forEach(item => {
                            $('#connector_left').append(
                                `<option value=${item.connector_id} data-image="${item.connector_part_image}">${item.name}</option>`
                            );
                        });
                    }
                });
            });

            //change the right connector
            $("#series_right").change(function() {
                let series_id = $("#series_right").find(':selected').val();
                let cable_type_id = $("#cable_type").find(':selected').val();
                const seriesCableConnectors = "{{ route('series.cableConnectors') }}";
                $("#right_connector_name").empty();
                $("#right_connector_img").empty();
                if (series_id == "") {
                    $('#connector_right').children().remove();
                    $('#connector_right').append('<option value="">Select connector 2</option>');
                    return;
                }
                $.ajax({
                    headers: {
                        "Accept": "application/json",
                    },
                    url: `${seriesCableConnectors}?series_id=${series_id}&cable_type_id=${cable_type_id}`,
                    success: function(response) {
                        console.log(response);
                        $('#connector_right').children().remove();
                        $('#connector_right').append(
                            '<option value="">Select connector 2</option>');
                        response.connectors.forEach(item => {
                            $('#connector_right').append(
                                `<option value=${item.connector_id} data-image="${item.connector_part_image}">${item.name}</option>`
                            );
                        });
                    }
                });
            });

            $("#connector_left").change(function() {
                if ($(this).val() == "") {
                    $("#left_connector_name").empty();
                    $("#left_connector_image").empty();
                    return;
                }
                const baseURL = "{{ asset('') }}";
                const connector_left_part_img = $(this).find('option:selected').attr('data-image');
                const connector_left_name = $(this).find('option:selected').text();
                $("#left_connector_image").empty().append(
                    `<img src='${baseURL}/public/images/connectors/${connector_left_part_img}' alt='Connector Image'>`
                );
                $("#left_connector_name").empty().append(`${connector_left_name}`);
            });

            $("#connector_right").change(function() {
                if ($(this).val() == "") {
                    $("#right_connector_name").empty();
                    $("#right_connector_img").empty();
                    return;
                }
                const baseURL = "{{ asset('') }}";
                const connector_right_part_img = $(this).find('option:selected').attr('data-image');
                console.log('connector_right_part_img', connector_right_part_img);
                const connector_right_name = $(this).find('option:selected').text();
                $("#right_connector_img").empty().append(
                    `<img src='${baseURL}/public/images/connectors/${connector_right_part_img}' alt='Connector Image'>`
                );
                $("#right_connector_name").empty().append(`${connector_right_name}`);
            });

            $("#right_blunt").change(function() {
                if ($(this).is(":checked")) {
                    $("#series_right").empty().append('<option value="">All Series</option>');
                    $("#connector_right").empty().append(
                        '<option value="">Select connector 2</option>');
                    $("#right_connector_img").empty();
                    $("#right_connector_name").empty();
                    $(".right_connector_detail").css('display', 'none');
                } else {
                    let cables_type_id = $("#cable_type").find(':selected').val();
                    let cableConnectorUrl = "{{ route('cable.connectorSeries') }}";
                    getRightConnectorSeries(cableConnectorUrl, cables_type_id);
                    $(".right_connector_detail").css('display', 'block');
                }
            });

            $("#cableConfigForm").submit(function(e) {
                $(".error").css("display", 'none');
                let error = false;
                let errors = {};
                
                let product_qty = $("#product_qty").val();
                if(product_qty == "" || product_qty < 1){
					error = true;
					$("#product_qty_error").css('display', 'block').text("Please add quantity");
					return false;	
				}

                let cable_type = $("#cable_type").find(":selected").val();    
                   
                if (cable_type == "") {
                    error = true;
                    $("#cable_type_error").css('display', 'block').text("Please choose cable type");
                    return false;
                } else {
                    const cable_length = $("#cable_length").val();
                    const cable_unit = $("#cable_unit").find(":selected").val();
                   
                    if (cable_length == "") {
                        $("#cable_length_error").css('display', 'block').text("Please enter cable length");
                        error = true;
                        return false;
                    } else if (cable_length < 1) {
                        error = true;
                        $("#cable_length_error").css('display', 'block').text("Please enter valid length");
                        return false;
                    } else if (cable_length > 500 && cable_unit == 'FT'){
                        error = true;
                        $("#cable_length_error").css('display', 'block').text("Maximum cable length cannot be above 500 feet");
                        return false;
                    } else if (cable_length > 6000 && cable_unit == 'IN'){
                        error = true;
                        $("#cable_length_error").css('display', 'block').text("Maximum length cannot be above 6000 inches");
                        return false;
                    } else if (cable_length > 152.3 && cable_unit == 'M'){
                        error = true;
                        $("#cable_length_error").css('display', 'block').text("Maximum length cannot be above 152.3 meters");
                        return false;
                    }

                    else {
                        const cable_unit = $("#cable_unit").find(":selected").val();
                        if (cable_unit == "") {
                            error = true;
                            $("#cable_unit_error").css('display', 'block').text(
                                "Please choose length unit");
                            return false;
                        }
                    }
                }

                const series_left = $("#series_left").find(":selected").val();
                if (series_left == "") {
                    error = true;
                    $("#series_left_error").css("display", "block").text(
                        "Please choose connector series");
                    return false;
                } else {
                    const connector_left = $("#connector_left").find(":selected").val();
                    if (connector_left == "") {
                        error = true;
                        $("#connector_left_error").css("display", "block").text(
                            "Please choose connector 1");
                        return false;
                    }
                }

                const right_blunt = $("#right_blunt").is(":checked");
                if (!right_blunt) {
                    const series_right = $("#series_right").find(":selected").val();
                    if (series_right == "") {
                        error = true;
                        $("#series_right_error").css("display", "block").text(
                            "Please choose connector series");
                        return false;
                    } else {
                        const connector_right = $("#connector_right").find(":selected").val();
                        if (connector_right == "") {
                            error = true;
                            $("#connector_right_error").css("display", "block").text(
                                "Please choose connector 2");
                            return false;
                        } else {
                            return true;
                        }
                    }
                }
            });


            $("#plus_qty").click(function() {
                let product_qty = $("#product_qty").val();
                //if (Number(product_qty) < 5) {
                    $("#product_qty").val(Number(product_qty) + 1);
                //}
            });

            $("#minus_qty").click(function() {
                let product_qty = $("#product_qty").val();
                if (Number(product_qty) > 1) {
                    $("#product_qty").val(Number(product_qty) - 1);
                }
            });
        });
    </script>
@endsection
