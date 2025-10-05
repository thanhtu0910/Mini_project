<?php
$name = isset($_GET['name']) ? $_GET['name'] : "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <style>
        body {
            margin: 0;
            height: 100vh; /* Chiếm toàn màn hình */
            display: flex;
            justify-content: center; /* Căn giữa ngang */
            align-items: center;     /* Căn giữa dọc */
            background: #f2f2f2; /* màu nền nhẹ */
        }

        .container {
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            background: white;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
        }


    </style>
<body>
    <div class="container">
        <h1>Congratulation <?php echo $name ?></h1>
    </div>
</body>
</html>