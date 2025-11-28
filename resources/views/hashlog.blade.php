<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASHLOGIN</title>
</head>
<body>
    <form action="{{url('hloggg')}}" method="post">
        @csrf
        <input type="email" name="email" id="email" placeholder="enter your email"><br><Br>
        <input type="password" name="password" id="password" placeholder="enter your password"><br><Br>
        <input type="submit">

</form>
</body>
</html>