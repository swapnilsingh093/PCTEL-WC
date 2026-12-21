<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>PCTEL Cable Configurator Order # {{ $orderDetail->formatted_order_number }}</title>
</head>

<body style="margin:0; padding:24px; background-color:#ffffff; font-family:Arial, sans-serif; color:#222222; font-size:14px; line-height:1.5;">
@php
    $summary = $orderDetail->configuration_summary;
    $cableTypeId = $summary?->cableType?->id;

    $leftPart = $summary?->left_connector && $cableTypeId
        ? $summary->left_connector->cableTypes->where('id', $cableTypeId)->first()?->pivot?->part
        : null;
    $leftConnectorText = $summary?->left_connector
        ? $summary->left_connector->name . ($leftPart ? ' (' . $leftPart . ')' : '')
        : '-';

    $rightPart = $summary?->right_connector && $cableTypeId
        ? $summary->right_connector->cableTypes->where('id', $cableTypeId)->first()?->pivot?->part
        : null;
    $rightConnectorText = $summary?->right_connector
        ? $summary->right_connector->name . ($rightPart ? ' (' . $rightPart . ')' : '')
        : 'Blunt / No Connector';

    $cableLengthText = $summary?->cable_raw_length
        ?: trim(($summary?->cable_length ?? '') . ' ' . ($summary?->measurement_unit ?? ''));
@endphp

    <div style="max-width:600px;">
        <p style="margin:0 0 18px 0; font-size:15px; font-weight:bold; text-decoration:underline;">
            PCTEL Cable Configuration Order Details
        </p>

        <table cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:560px; border-collapse:collapse; font-size:14px; color:#222222;">
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Order #:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $orderDetail->formatted_order_number }}</td>
            </tr>
            <tr><td colspan="2" style="height:14px;"></td></tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">First Name:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $orderDetail->first_name }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Last Name:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $orderDetail->last_name }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Company:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $orderDetail->company_name }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Email:</td>
                <td style="padding:3px 0; vertical-align:top;">
                    <a href="mailto:{{ $orderDetail->user_email }}" style="color:#1155cc; text-decoration:underline;">{{ $orderDetail->user_email }}</a>
                </td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Phone:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $orderDetail->phone_number }}</td>
            </tr>
            <tr><td colspan="2" style="height:14px;"></td></tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">PO Part #:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $summary?->part_number ?? '-' }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Cable Type:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $summary?->cableType?->name ?? '-' }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Connector 1:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $leftConnectorText }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Connector 2:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $rightConnectorText }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Cable Length:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $cableLengthText ?: '-' }}</td>
            </tr>
            <tr><td colspan="2" style="height:14px;"></td></tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">Order Quantity:</td>
                <td style="padding:3px 0; vertical-align:top;">{{ $summary?->product_qty ?? '-' }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top;">List Price:</td>
                <td style="padding:3px 0; vertical-align:top;">${{ $orderDetail->unit_list_price }}</td>
            </tr>
            <tr>
                <td style="width:210px; padding:3px 16px 3px 0; vertical-align:top; font-weight:bold;">Order Total:</td>
                <td style="padding:3px 0; vertical-align:top; font-weight:bold;">${{ $orderDetail->cable_price }}</td>
            </tr>
        </table>

        <p style="margin:22px 0 8px 0;">Thank you</p>
        <img src="{{ asset('public/images/pctel-logo.png') }}" alt="PCTEL an Amphenol company"
            style="display:block; width:170px; max-width:100%; height:auto; border:0;">
    </div>
</body>

</html>
