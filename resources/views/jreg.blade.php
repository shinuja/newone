<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>join registration</h1>

    <form action="{{url('add')}}" method="post">
        @csrf
        <input type="text" name="name" placeholder="enter your name..">
        <br>
        <input type="number" name="age" id="age" placeholder="enter age.." >
        <br>
        <input type="string" name="place" id="place" placeholder="enter place.."><br>
        <input type="number" name="maths" id="maths" placeholder="enter marks of Maths.." ><br>
        <input type="number" name="english" id="english" placeholder="enter marks of English.." ><br>
        <input type="submit" value="submit">


    </form>
    <a href="{{url('jview')}}">View</a>
</body>
</html>