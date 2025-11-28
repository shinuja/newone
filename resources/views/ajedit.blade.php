<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{ asset('js3/jquery-3.6.1.min.js') }}"></script>
</head>
<body>
    
<h1>Edit data</h1>
   <form  >
    @csrf
    <input type="text" name="name" id="name" placeholder="name" value="{{$res->name}}">
        <br>
        <input type="number" name="age" id="age" placeholder="age" value="{{$res->age}}">
        <br>
        <input type="text" name="place" id="place" placeholder="place" value="{{$res->place}}">
        <br>
        <br>
        <button type="submit" id="submit">submit</button>
   </form> 
</body>
</html>



<script>
    $(document).ready(function(){
        let userId = "{{ $res->id }}";
        console.log("inside edit")
    $("#submit").click(function(e){
        
        e.preventDefault()

        var n=$('#name').val();
        var a=$('#age').val();
        var p=$('#place').val();

        $.ajax({
            type:'post',
            url:"{{url('ajeditt')}}/"+userId,
            data:{
                _token:"{{csrf_token()}}",
                name:n,
                age:a,
                place:p
            },
            success:function(data){
                alert("data edited successfully")
                window.location.href="{{url('ajview')}}"
            },
            error:function(data){
                alert(data)
            }

        })

    })

})
</script>