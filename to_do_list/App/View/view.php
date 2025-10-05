<?php
require_once __DIR__ . '/../Controller/toDoController.php';

$controller = new TodoController();
$todos = $controller->view();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>To Do List</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px;
    }

    .todo-container {
      background: #fff;
      padding: 32px 36px;
      border-radius: 18px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.12);
      width: 420px;
    }

    h1 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }

    ul {
      list-style: none;
      padding: 0;
      margin: 0 0 20px 0;
    }

    ul li {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      padding: 14px 0;
      border-bottom: 1px solid #eee;
      position: relative;
      flex-direction: column;
      gap: 8px;
      border-radius: 10px;
      transition: background 0.2s;
    }
    ul li:hover {
      background: #f0f4ff;
    }

    .todo-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
    }

    input[type="checkbox"] {
      margin-right: 12px;
      transform: scale(1.3);
      accent-color: #007bff;
    }

    form {
      display: flex;
      gap: 10px;
    }

    label {
      display: none;
    }

    input[type="text"] {
      flex: 1;
      padding: 10px 12px;
      border: 1.5px solid #b3d1ff;
      border-radius: 8px;
      outline: none;
      font-size: 16px;
      transition: border-color 0.3s;
    }

    input[type="text"]:focus {
      border-color: #007bff;
      background: #f0f8ff;
    }

    button {
      padding: 8px 18px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(90deg, #007bff 60%, #00c6ff 100%);
      color: #fff;
      cursor: pointer;
      font-weight: 600;
      box-shadow: 0 2px 8px rgba(0,123,255,0.08);
      transition: background 0.2s, box-shadow 0.2s;
    }

    button:hover {
      background: linear-gradient(90deg, #0056b3 60%, #0099cc 100%);
      box-shadow: 0 4px 16px rgba(0,123,255,0.16);
    }

    summary {
      list-style: none;
      cursor: pointer;
      font-size: 20px;
      user-select: none;
    }

    summary::-webkit-details-marker {
      display: none;
    }

    .dropdown-menu {
      position: absolute;
      right: 0;
      top: 30px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.08);
      padding: 0;
      margin: 0;
      z-index: 10;
    }

    .dropdown-menu li {
      list-style: none;
      padding: 10px 18px;
      font-size: 15px;
    }

    .dropdown-menu li:hover {
      background: #f5f5f5;
    }

    /* Form update nhỏ */
    .update-form {
      display: none;
      width: 100%;
      gap: 6px;
      margin-top: 5px;
    }

    .cancel-btn {
      background: #ccc;
    }

    .cancel-btn:hover {
      background: #ff0000ff;
    }

    .strikethrough {
      text-decoration: line-through;
      color: #bbb;
      font-style: italic;
      opacity: 0.7;
    }
  </style>
</head>
<body>
  <div class="todo-container">
    <h1>To Do List</h1>

    <ul>
      <?php foreach ($todos as $todo): ?>
        <li>
          <div class="todo-row">
            <div style="display:flex; align-items:center; gap:10px;">
              <input type="checkbox">
              <span class="todo-text"><?= htmlspecialchars($todo['text']) ?></span>
            </div>

            <details>
              <summary>⋮</summary>
              <ul class="dropdown-menu">
                <li class="update-btn" data-id="<?= $todo['id'] ?>">Update</li>
                <li>
                  <form action="/mini_project/to_do_list/App/Controller/toDoController.php" method="POST" style="margin:0;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                    <button type="submit" style="all:unset; cursor:pointer;">Delete</button>
                  </form>
                </li>
              </ul>
            </details>
          </div>

          <!-- Form update nhỏ -->
          <form class="update-form" action="/mini_project/to_do_list/App/Controller/toDoController.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $todo['id'] ?>">
            <input type="text" name="text" value="<?= htmlspecialchars($todo['text']) ?>">
            <button type="submit">Save</button>
            <button type="button" class="cancel-btn">Cancel</button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>

    <!-- Form thêm công việc -->
    <form action="/mini_project/to_do_list/App/Controller/toDoController.php" method="POST">
      <input type="hidden" name="action" value="add">
      <input type="text" name="text" placeholder="Thêm công việc...">
      <button type="submit">Add</button>
    </form>
  </div>

  <script>
    // Mở form update khi nhấn nút Update
    document.querySelectorAll('.update-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const li = e.target.closest('li');
        const form = li.parentElement.parentElement.parentElement.nextElementSibling;
        form.style.display = 'flex';
        e.target.closest('details').removeAttribute('open');
      });
    });

    // Ẩn form update khi nhấn Cancel
    document.querySelectorAll('.cancel-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const form = e.target.closest('.update-form');
        form.style.display = 'none';
      });
    });

    // Gạch ngang khi tick checkbox
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        const todoText = this.parentElement.querySelector('.todo-text');
        if (this.checked) {
          todoText.classList.add('strikethrough');
        } else {
          todoText.classList.remove('strikethrough');
        }
      });
    });
  </script>
</body>
</html>
