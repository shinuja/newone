<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>join view</h1>

<table>
        <thead>
            <tr>
                <th>id</th>
                <th>Name</th>
                <th>Age</th>
                <th>Place</th>
                <th>Maths</th>
                <th>English</th>
            </tr>
        </thead>
        <tbody>
        @foreach($res as $result)

            <tr>
                <td>{{$result->studid}}</td>
                <td>{{$result->name}}</td>
                <td>{{$result->age}}</td>
                <td>{{$result->place}}</td>
                <td>{{$result->maths}}</td>
                <td>{{$result->english}}</td>
                <td><a href="{{url('jedit',[$result->studid])}}">Edit</a></td>
                <td><a href="{{url('jdelete',[$result->studid])}}">Delete</a></td> 
            </tr>
            @endforeach
        </tbody>
    </table>









</body>
</html>