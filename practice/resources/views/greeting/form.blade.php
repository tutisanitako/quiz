<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Greeting Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-5">
<div class="container">
    <h2>Greeting Form</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            Please fill in all fields correctly.
        </div>
    @endif

    <form action="{{ route('greeting.save') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label>Favorite Color:</label>
            <input type="text" name="color" class="form-control">
        </div>
        <div class="mb-3">
            <label>Favorite Activity:</label>
            <input type="text" name="activity" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>
