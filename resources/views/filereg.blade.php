<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>File Add</h1>
    <form action="{{url('fileadd')}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" id="name" placeholder="enter your name..">
        <br>
        <input type="file" name="img" id="img">
        <input type="submit" value="submit">
    </form>
    <a href="{{url('fileview')}}">View Users</a>
</body>
</html>