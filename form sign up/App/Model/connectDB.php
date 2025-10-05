<?php

class User{
    public $name;
    public $email;
    public $password;
    public $conn;

    public function __construct(){
        $server = "localhost"; // IP hoặc domain kết nối để CSDL
    $username = "root"; // Người dùng sử dụng để kết nối đến CSDL với PHP
    $dbPassword = ""; // Mật khẩu sử dụng để kết nối đến CSDL với PHP
    $database = "self_learn"; // Tên database
    try {
    // Kết nối đến MySQL với PHP sử dụng PDO

    $this->conn = new PDO("mysql:host=$server;dbname=$database", $username, $dbPassword); // Thiết lập chế độ lỗi và ngoại lệ
    $this->conn->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Kết nối thành công";
    // Thực hiện các truy vấn và công việc khác ở đây
    // Đóng kết nối
    // $conn = null;
    } catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
    }
    }

    public function insert($name,$email,$password){
        $stmt = $this->conn->prepare('INSERT INTO users(name,email,password) VALUES (:name,:email,:password)');
        $stmt->bindParam(':name',$name);
        $stmt->bindParam(':email',$email);
        $stmt->bindParam(':password',$password);

        $stmt->execute();
        
        return true;

        
    }
}


 


