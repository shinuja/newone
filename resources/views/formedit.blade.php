<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit User</h1>

     
<form action="{{url('feditt',[$res->id])}}" method="post">
    @csrf
    
    <input type="text" name="name" id="name" value="{{$res->name}}"  placeholder="enter your name ">

    <br>
    <input type="number"  value="{{$res->age}}" name="age" id="age" placeholder="enter your age ">
    <br>
    
  
   

    <input type="submit" value="submit">

    <!-- <a href="{{route('fview')}}">View</a> -->

</form>
    
</body>
</html>