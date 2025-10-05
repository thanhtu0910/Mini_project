<?php
include __DIR__ . "/../Model/connectDB.php";

class TodoController {

    public function add(){
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $text = $_POST['text'] ?? null;

            if($text){
                $td = new Todo();
                $td->add($text);

                // Sau khi add xong thì redirect về trang hiển thị danh sách
                header("Location: ../../index.php");
                exit();
            }
        }
    }

    

    public function view(){
        $td = new Todo();
        return $td->all(); // Lấy toàn bộ todo từ DB
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $id = $_POST['id'] ?? null;
            $text = $_POST['text'] ?? null;

            if ($id && $text) {
                $up = new Todo();
                $up->update($id, $text);
            }
            header("Location: ../../index.php");
            exit();
        }
    }

    public function delete(){
        if($_SERVER['REQUEST_METHOD'] == "POST"){
            $id = $_POST['id'] ?? null;

            if($id){
                $td = new Todo();
                $td->delete($id);

                // Sau khi delete xong thì redirect về trang hiển thị danh sách
                header("Location: ../../index.php");
                exit();
            }
        }
    }
}

    $controller = new TodoController();
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update') {
            $controller->update();
        } elseif ($_POST['action'] === 'delete') {
            $controller->delete();
        } else {
            $controller->add();
        }
    } else {
        $controller->add();
    }
}


