<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>join edit</h1>
    <form action="{{url('jeditt',[$res->id])}}" method="post">
        @csrf
        <input type="text" name="name" placeholder="enter your name.." value="{{$res->name}}">
        <br>
        <input type="number" name="age" id="age" placeholder="enter age.." value="{{$res->age}}">
        <br>
        <input type="string" name="place" id="place" placeholder="enter place.." value="{{$res->place}}"><br>
        <input type="number" name="maths" id="maths" placeholder="enter marks of Maths.." value="{{$res2->maths}}"><br>
        <input type="number" name="english" id="english" placeholder="enter marks of English.." value="{{$res2->english}}" ><br>
        <input type="submit" value="submit">


    </form>
</body>
</html>