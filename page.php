<head>
    <title>A</title>
</head>
<?php
    $in = false;
    $string = "Welcome to my page!";
    if (!empty($_POST['message'])) {
        $message = $_POST['message'];
        $newfile = fopen($message,"w");
        fwrite($newfile,$message);
        $in = true;
    }
    else{
        echo "You didn't input any information!";
        $in = false;
    }
    echo "<h2> Hey </h2>";
    echo "Did u get my message? <br>";
?>
<script>
    var inp = "<?php echo $in ?>";
    alert(inp);
    if (inp == "1"){
        window.location.href = "/input.html";
    }else if (inp == ""){
        window.location.href = "/noinput.html";
    }
</script>
