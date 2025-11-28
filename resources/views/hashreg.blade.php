<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASHVIEW</title>
</head>
<body>
    <form action="{{url('haddd')}}" method="post">
        @csrf
        <input type="text" name="name" id="name=" placeholder ="enteryourname"><br><Br>
        @error('name')
        {{$message}}
        @enderror

        <input type="email" name="email" id="email=" placeholder ="enteryour email"><br><Br>

        @error('email')
        {{$message}}
        @enderror

        <input type="password" name="password" id="password=" placeholder ="enteryour password"><br><Br>

        @error('password')
        {{$message}}
        @enderror

        <input type="submit" value ="submit">
</form>

<a href="{{url('hashlog')}}">login here</a>
</body>
</html>
<script>
    


