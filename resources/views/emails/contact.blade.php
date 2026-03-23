<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Contact submission</title>
</head>
<body>
    <h2>New contact form submission</h2>

    <p><strong>Name:</strong> {{ $data['first_name'] }} {{ $data['last_name'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Phone:</strong> {{ $data['phone'] ?? 'N/A' }}</p>
    <p><strong>Company:</strong> {{ $data['company_name'] }}</p>

    {{-- If you later add a message field: <p><strong>Message:</strong> {{ $data['message'] }}</p> --}}
</body>
</html>
