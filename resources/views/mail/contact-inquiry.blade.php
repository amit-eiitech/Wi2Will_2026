<!doctype html>
<html lang="en">
<body>
    <h1>New contact inquiry</h1>

    <p><strong>Name:</strong> {{ $name }}</p>
    <p><strong>Email:</strong> {{ $email }}</p>
    <p><strong>Company:</strong> {{ $company ?: 'Not provided' }}</p>
    <p><strong>Phone:</strong> {{ $phone ?: 'Not provided' }}</p>
    <p><strong>Message:</strong></p>
    <pre>{{ $inquiryMessage }}</pre>
</body>
</html>
