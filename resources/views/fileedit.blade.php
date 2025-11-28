<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit File </h1>
    <form action="{{url('fileditt',[$result->id])}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" id="name" placeholder="enter your name.." value="{{$result->name}}">
        <br>
        <img src="{{url('images/',$result->image)}}" height="150px" width="200px" alt="">
        <br>
        <input type="file" name="img" id="img" value="{{$result->image}}">
        <input type="submit" value="submit">
    </form>
    <br>

</body>
</html>