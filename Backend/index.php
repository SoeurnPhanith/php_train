<?php 
    session_start();
    if(!empty($_SESSION['is_login'])){
        if($_SESSION['role']==0){
            echo '<script>window.location.href="../Frontend/index.php"</script>';
        }
    }else{
        echo '<script>window.location.href="../Auth/login.php"</script>';
    } 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome to Dashboard</h1>
</body>
</html>