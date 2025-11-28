<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>laravel form </title>
</head>
<body>

<h1>LARAVEL FORM</h1>

<form action="{{url('view')}}" method="post">

        @csrf

<input type="text" name="name" id="name" placeholder='name'><br><br>
        <!-- validation also -->
        @error('name')
        <div>{{$message}}</div>
        @enderror

<input tyype="number" name="age" id="age"  placeholder='age'><br><br>
        @error('age')
        <div>{{$message}}</div>
        @enderror
        




<input type="submit" name="submit" value="submit">
<a href="{{route('fview')}}">View</a>

</html>