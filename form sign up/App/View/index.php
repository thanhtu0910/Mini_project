<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Center</title>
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

        label {
            display: inline-block;
            width: 80px;
        }

        input {
            padding: 5px;
            margin: 5px 0;
        }

        button {
            margin-top: 10px;
            padding: 8px 15px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="../Controller/formController.php" method="POST">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required>
            <br><br>
            <label for="email">Email</label>
            <input type="text" id="email" name="email" required>
            <br><br>
            <label for="pw">Password</label>
            <input type="password" id="pw" name="password" required>
            <br><br>
            <button>Submit</button>
        </form>
    </div>
</body>
</html>
