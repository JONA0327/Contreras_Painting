<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Free Estimate Request</title>
</head>
<body style="margin:0; padding:24px; background-color:#E1E4E5; font-family:Arial, Helvetica, sans-serif; color:#101840;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:620px; margin:0 auto; background:#FFFFFF; border-radius:16px; overflow:hidden; border:1px solid #d5dae0;">
        <tr>
            <td style="background:#101840; padding:24px 28px; color:#FFFFFF;">
                <p style="margin:0; font-size:11px; letter-spacing:2px; text-transform:uppercase; color:#F8B4BE; font-weight:bold;">
                    Contreras Painting Services &bull; Website Lead
                </p>
                <h1 style="margin:6px 0 0; font-size:22px; color:#FFFFFF;">
                    New Free Estimate Request (#{{ $lead->id }})
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding:28px;">
                <p style="margin:0 0 18px; font-size:14px; color:#5A6070;">
                    A San Antonio homeowner just submitted a quote request on <strong>contreraspaintingservices.com</strong>.
                </p>

                <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse; font-size:14px;">
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td width="35%" style="font-weight:bold; color:#101840;">Full Name</td>
                        <td style="color:#333333;">{{ $lead->full_name }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">Phone</td>
                        <td><a href="tel:{{ preg_replace('/[^0-9+]/', '', $lead->phone) }}" style="color:#B60F26; font-weight:bold; text-decoration:none;">{{ $lead->phone }}</a></td>
                    </tr>
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">Email</td>
                        <td><a href="mailto:{{ $lead->email }}" style="color:#3F488E;">{{ $lead->email }}</a></td>
                    </tr>
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">ZIP Code</td>
                        <td>{{ $lead->zip_code }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">Service Needed</td>
                        <td style="font-weight:bold; color:#B60F26;">{{ $lead->service_type }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">Uploaded Photos</td>
                        <td>{{ count($lead->photos ?? []) }} file(s) attached</td>
                    </tr>
                    @if($lead->source_page)
                    <tr style="border-bottom:1px solid #edf0f2;">
                        <td style="font-weight:bold; color:#101840;">Source Page</td>
                        <td style="font-size:12px; color:#5A6070;">{{ $lead->source_page }}</td>
                    </tr>
                    @endif
                </table>

                <div style="margin-top:20px; padding:16px; background:#F4F6F7; border-left:4px solid #B60F26; border-radius:8px;">
                    <p style="margin:0 0 6px; font-size:12px; font-weight:bold; text-transform:uppercase; color:#101840;">Project Details</p>
                    <p style="margin:0; font-size:14px; line-height:1.6; color:#333333; white-space:pre-line;">{{ $lead->project_details }}</p>
                </div>

                <p style="margin:24px 0 0; font-size:12px; color:#888888;">
                    Submitted on {{ $lead->created_at?->timezone('America/Chicago')->format('M j, Y g:i A T') }}
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
