<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ajview</title>
    <script src="{{ asset('js3/jquery-3.6.1.min.js') }}"></script>

</head>
<body>
    <table>
        <thead>
            <tr>
                  <th>id</th>
                <th>name</th>
                <th>age</th>
                <th>place</th>
</tr>
</thead>
<tbody id="tb">

</body>
</html>
<script>
    $(document).ready(function(){
        $.ajax({
            type:"get",
            url:"{{url('ajvieww')}}",
            success:function(data){
                console.log(data)
                $.each(data,function(key,value)
                {
                    var data1="<tr><td>"+value['id']+"</td><td>"+value['name']+"</td><td>"+value['age']+"</td><td>"+value['place']+"</td><td><a href='{{url('ajedit')}}/"+value['id']+"'>Edit</a></td><td><a href='{{url('ajdlt')}}/"+value['id']+"'>Delete</a></td><tr>";
                    $('#tb').append(data1)
                })
            },
            error:function(data){
                alert(data);
            }
        })
    })


</script>