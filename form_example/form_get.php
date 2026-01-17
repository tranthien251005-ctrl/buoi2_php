<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tìm Kiếm - Phương thức GET</title>
</head>
<body>
    <div class="container">
        <h1>Form Tìm Kiếm (Phương thức GET)</h1>
        
        <form method="GET" action="">
            <div class="form-group">
                <label for="keyword">Từ khóa tìm kiếm:</label>
                <input type="text" id="keyword" name="keyword" placeholder="Nhập từ khóa cần tìm...">
            </div>
            <input type="submit" value="Tìm kiếm">
        </form>
        
        <?php
        // Kiểm tra xem có dữ liệu được gửi bằng phương thức GET không
        if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
            $keyword = htmlspecialchars($_GET['keyword']);
            
            echo '<div class="result">';
            echo '<h3>Kết quả tìm kiếm:</h3>';
            echo "<p><strong>Bạn đang tìm kiếm từ khóa:</strong> <em>$keyword</em></p>";
            echo '</div>';
        }
        ?>

</body>
</html>