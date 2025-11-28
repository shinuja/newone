<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body><h1>View Users</h1> 
   <table>
    <thead>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>image</th>
            <th></th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($result as $res)
        <tr>
            <td>{{$res->id}}</td>
            <td>{{$res->name}}</td>
            <td><img src="{{url('images/',$res->image)}}" alt="" style="height:150px;width:150px;"></td>
            <td><a href="{{url('filedit',$res->id)}}">Edit</a></td> 
            <td><a href="{{url('filedlt',$res->id)}}">Delete</a></td> 
        </tr>
        @endforeach
    </tbody>
   </table>
</body>
</html>
    
