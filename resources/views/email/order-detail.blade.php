<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>PCTEL Cable Configurator - New Submission</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
    <div
        style="max-width:600px; margin:0 auto; background-color:#ffffff; border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.1); overflow:hidden;">
        <!-- Header -->
        <div style="background-color:#005bac; color:#ffffff; padding:20px; text-align:center;">
            <h1 style="margin:0; font-size:24px;">PCTEL Cable Configurator</h1>
        </div>

        <!-- Body -->
        <div style="padding:30px 20px; color:#333333; font-size:16px; line-height:1.6;">
            <p>Hello {{ $orderDetail->distributor ? $orderDetail->distributor->name : 'Admin' }},</p>
            <p>A new cable configuration has been submitted using the <strong>PCTEL Cable Configurator</strong>. Below
                are the details:</p>

            <!-- User Details Table (Improved Layout) -->
            <h3 style="margin-top:30px; margin-bottom:10px; text-align:center;">User Details</h3>
            <table cellpadding="10" cellspacing="0" border="0" width="100%"
                style="border-collapse:collapse; text-align:left; background-color:#f9f9f9; border:1px solid #ddd; font-size:14px;">
                <tr style="background-color:#e6f0fa;">
                    <th style="padding:10px; border:1px solid #ddd;">Name</th>
                    <th style="padding:10px; border:1px solid #ddd;">Email</th>
                    <th style="padding:10px; border:1px solid #ddd;">Company</th>
                    <th style="padding:10px; border:1px solid #ddd;">Phone</th>
                    <th style="padding:10px; border:1px solid #ddd;">Submitted At</th>
                </tr>
                <tr>
                    <td style="padding:10px; border:1px solid #ddd;">{{ $orderDetail->first_name }}
                        {{ $orderDetail->last_name }}</td>
                    <td style="padding:10px; border:1px solid #ddd;">{{ $orderDetail->user_email }}</td>
                    <td style="padding:10px; border:1px solid #ddd;">{{ $orderDetail->company_name }}</td>
                    <td style="padding:10px; border:1px solid #ddd;">{{ $orderDetail->phone_number }}</td>
                    <td style="padding:10px; border:1px solid #ddd;">{{ $formatted_date }}</td>
                </tr>
            </table>

            <!-- Cable Configuration Table -->
            <h3 style="margin-top:30px;text-align:center;">Cable Configuration</h3>
            <table cellpadding="10" cellspacing="0" border="0" width="100%"
                style="border-collapse:collapse; margin-top:10px; font-size:14px;">
                <tr style="background-color:#f0f0f0;">
                    <td style="font-weight:bold; width:40%; padding:10px;">Order ID</td>
                    <td style="padding:10px;">PCT-000000{{ $orderDetail->id }}</td>
                </tr>
                @if ($orderDetail->distributor)
                <tr>
                    <td style="font-weight:bold; width:40%; padding:10px;">Distributor</td>
                    <td style="padding:10px;">{{ $orderDetail->distributor->name }} ({{ $orderDetail->distributor->email }})</td>
                </tr>
                @endif
                <tr style="background-color:#f0f0f0;">
                    <td style="font-weight:bold; width:40%; padding:10px;">Part number</td>
                    <td style="padding:10px;">{{ $orderDetail->configuration_summary->part_number }}</td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding:10px;">Cable Type</td>
                    <td style="padding:10px;">{{ $orderDetail->configuration_summary->cableType->name }}</td>
                </tr>
                <tr style="background-color:#f0f0f0;">
                    <td style="font-weight:bold; padding:10px;">Connector 1</td>
                    <td style="padding:10px;">{{ $orderDetail->configuration_summary->left_connector->name }} ({{ $orderDetail->configuration_summary->left_connector->cableTypes->where('id',$orderDetail->configuration_summary->cableType->id)->first()->pivot->part }}) </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding:10px;">Connector 2</td>
                    <td style="padding:10px;">
						{{ $orderDetail->configuration_summary->right_connector ? $orderDetail->configuration_summary->right_connector->name : '' }} {{ $orderDetail->configuration_summary->right_connector ? '('.$orderDetail->configuration_summary->right_connector->cableTypes->where('id',$orderDetail->configuration_summary->cableType->id)->first()->pivot->part.')' : '' }}
                    </td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding:10px;">Cable Length</td>
                    <td style="padding:10px;">{{ $orderDetail->configuration_summary->cable_length }}
                        {{ $orderDetail->configuration_summary->measurement_unit }}</td>
                </tr>
                <tr>
                    <td style="font-weight:bold; padding:10px;">Quantity</td>
                    <td style="padding:10px;">{{ $orderDetail->configuration_summary->product_qty }}</td>
                </tr>
                <tr style="background-color:#f0f0f0;">
                  <td style="font-weight:bold; padding:10px;">Distributor Price</td>
                  <td style="padding:10px;">${{ $orderDetail->distributor_price }}</td>
                </tr>
                <tr>
                  <td style="font-weight:bold; padding:10px;">Distributor Margin</td>
                  <td style="padding:10px;">${{ $orderDetail->distributor_margin }} (34% of the cable price)</td>
                </tr>
                <tr style="background-color:#f0f0f0;">
                  <td style="font-weight:bold; padding:10px;">Cable Price (Customer Price)</td>
                  <td style="padding:10px;">${{ $orderDetail->cable_price }}</td>
                </tr>
            </table>

            <p style="margin-top:30px;">Please review the configuration and take any necessary actions.</p>
            <p>Regards,<br><strong>PCTEL Configurator System</strong></p>
        </div>

        <!-- Footer -->
        <div style="background-color:#e9ecef; padding:20px; text-align:center; font-size:13px; color:#555555;">
            © 2025 PCTEL, Inc. All rights reserved.<br>
            <a href="https://www.pctel.com" style="color:#005bac; text-decoration:none;">www.pctel.com</a>
        </div>

    </div>
</body>

</html>
