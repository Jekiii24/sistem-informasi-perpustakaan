<!DOCTYPE html>
<html>
<head>
    <title>Upload Test</title>
</head>
<body>
    <h1>Upload Test</h1>
    <form action="/books" method="POST" enctype="multipart/form-data">
        <input type="file" name="cover_image" accept="image/*">
        <button type="submit">Upload</button>
    </form>
</body>
</html>