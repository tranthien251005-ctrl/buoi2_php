<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Đăng Ký - Phương thức POST</title>
</head>
<body>
    <div class="container">        
        <h1>Form Đăng Ký (Phương thức POST)</h1>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Tên người dùng:</label>
                <input type="text" id="name" name="name" placeholder="Nhập tên của bạn...">
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" placeholder="Nhập mật khẩu...">
            </div>
            <input type="submit" value="Đăng ký">
        </form>
        
        <?php
        // Kiểm tra xem có dữ liệu được gửi bằng phương thức POST không
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ form
            $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
            $password = isset($_POST['password']) ? htmlspecialchars($_POST['password']) : '';
            
            echo '<div class="result">';
            echo '<h3>Thông tin đã nhận:</h3>';
            
            if (!empty($name)) {
                echo "<p><strong>Đã nhận thông tin của:</strong> <em>$name</em></p>";
                
                if (!empty($password)) {
                    // Hiển thị mật khẩu đã mã hóa (trong thực tế không nên hiển thị mật khẩu)
                    $password_masked = str_repeat('*', strlen($password));
                    echo "<p><strong>Mật khẩu (đã được ẩn):</strong> $password_masked</p>";
                }
            } else {
                echo "<p>Vui lòng nhập tên của bạn!</p>";
            }
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>