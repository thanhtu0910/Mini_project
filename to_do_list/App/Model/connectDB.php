<?php 


class Todo{
    public $text;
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
    // echo "Kết nối thành công";
    // Thực hiện các truy vấn và công việc khác ở đây
    // Đóng kết nối
    // $conn = null;
    } catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
    }
    }

    public function add($text){
        $stmt = $this->conn->prepare("INSERT INTO to_do_list(text) VALUES (:text)");
        $stmt ->bindParam(':text',$text);
        $stmt ->execute();
    }

    public function update($id,$text){
        $stmt = $this->conn->prepare(" UPDATE to_do_list SET text = :text WHERE id = :id");
        $stmt ->bindParam(':id',$id);
        $stmt ->bindParam(':text',$text);
        $stmt ->execute();
    }

    public function delete($id){
        $stmt = $this->conn->prepare(" DELETE FROM to_do_list WHERE id = :id");
        $stmt ->bindParam(':id',$id);
        $stmt ->execute();
    }

    public function all(){
        $stmt = $this->conn->prepare(" SELECT * FROM to_do_list ORDER BY id DESC");
        $stmt -> execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}