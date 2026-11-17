<!DOCTYPE html>
<html>
<head>
    <title>Upload Excel</title>
</head>
<body>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form action="{{ url('/import') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="file" name="file" required>
    <br><br>

    <button type="submit">Upload Excel</button>
</form>

</body>
</html>
