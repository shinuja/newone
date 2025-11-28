<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMVIEWLARAVEL</title>
</head>
<body>
    <table border=1>
        <thead>
            <tr>
                 <th>id</th>
            <th>name</th>
            <th>age</th>
           
        </tr>
     </thead>
    <tbody>
     @foreach($res as $result)
        <tr>
            <td>{{$result->id}}</td>
            <td>{{$result->name}}</td>
            <td>{{$result->age}}</td>
           
            <td><a href="{{url('fedit',[$result->id])}}">Edit</a></td>
            <td><a href="{{url('fdelete',[$result->id])}}">delete</a></td>
        </tr>
        @endforeach
    </tbody>
   </table>
</body>
</html>