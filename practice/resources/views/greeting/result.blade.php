<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
<div class="container">
    <div class="alert alert-success">
        <h4>Greeting:</h4>
        <p>{{ $greeting }}</p>
    </div>
    <a href="{{ route('greeting.form') }}" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
