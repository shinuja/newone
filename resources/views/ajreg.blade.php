<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJREG</title>

  <script src="{{ asset('js3/jquery-3.6.1.min.js') }}"></script>
   
</head>
<body>
    <form>
        @csrf
    <input type="text" name="name" id="name" placeholder="enter your name"><br><br>
    <input type="number" name="age" id="age" placeholder="enter your age"><br><br>
    <input type="text" name="place" id="place" placeholder="enter your place"><br><br>
    <input type="submit" name="submit" value="submit" id="submit">
</form>
<a href="{{url('ajview')}}"> VIEW</a>
<!-- <a href="{{url('ajview')}}">view users</a> -->
</body>
</html>
<script>
   $('#submit').click(function(){

    var n = $('#name').val();
    var a = $('#age').val();
    var p = $('#place').val();

    $.ajax({
        type: "POST",
        url: "{{ url('ajadd') }}",
        data: {
            name: n,
            age: a,
            place: p,
            // above csrf here pass to controller
            _token: "{{ csrf_token() }}"
        },
        success: function(data) {
            alert("Data saved!");
        },
        error: function() {
            alert("Error: " );
        }
    });
});

</script>