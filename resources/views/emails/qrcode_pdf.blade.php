<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>German-Nigerian Green Hydrogen Forum 2025</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body style="margin: 0; padding: 0; min-height: 100vh; width: 100%; font-family: Arial, sans-serif;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 10px;">
                <table role="presentation" style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 45%; text-align: left; padding-right: 10px;">
                            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('landing/assets/img/footer.png'))) }}"
                                style="width: 350px; height: 150px;">
                        </td>

                        <td style="width: 45%; text-align: right;">
                            <img src="data:image/png;base64,{{ $user['base64QRCode'] }}" alt="QR Code"
                                style="width: 130px; height: 130px;">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body Section with Message -->
        <tr>
            <td style="padding: 20px;">

                <p>
                    Dear <b>{{ ucwords(strtolower($user['name'])) }}</b>, <br><br>
                    We are delighted to confirm that your registration for the German-Nigerian Green Hydrogen Symposium 2025 has been successfully completed.
                    <br>
                    Please present the attached QR code upon arrival at the Event Centre to collect your official event
                    badge.
                    <br>
                    Date: 26th-27th November 2025<br>
                    Venue: Abuja Continental Hotel Nigeria   <br>
                    We look forward to welcoming you to this Outstanding event and an engaging experience of networking,
                    innovation, and regional collaboration.


                    <br><br>

                    Best regards,<br>
                    H2 diplo Secretariat
                </p>
            </td>
        </tr>

        <!-- Footer Section -->
        <tr>
            <td style="text-align: center; padding: 10px; background-color: #042729; color: #fff;">
                <h6 style="margin: 0;">Copyright @ <?php echo date('Y'); ?> H2 diplo, All Right Reserved.</h6>
               
            </td>
        </tr>


        <tr>
            <td style="padding: 10px;">
                <table role="presentation" style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 35%; text-align: left; padding-right: 10px;">
                            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('brevity.png'))) }}"
                                style="width: 150px; height: 150px;">
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

    </table>
</body>

</html>
