<?php include 'db.php'; ?>

<?php
// Lấy thông tin từ bảng
$sql = "SELECT * FROM thongtin WHERE id=1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>CV - <?php echo $row['hoten']; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="cv-container">
    <!-- Cột trái -->
    <div class="left-column">
      <div class="profile">
        <img src="avatar.jpg" alt="Ảnh đại diện">
        <h2><?php echo $row['hoten']; ?></h2>
        <p class="job-title"><?php echo $row['nghenghiep']; ?></p>
      </div>

      <div class="section">
        <h3>Thông tin cá nhân</h3>
        <ul>
          <li>📅 <?php echo $row['ngaysinh']; ?></li>
          <li>👨 <?php echo $row['gioitinh']; ?></li>
          <li>📞 <?php echo $row['sdt']; ?></li>
          <li>📧 <?php echo $row['email']; ?></li>
          <li>📍 <?php echo $row['diachi']; ?></li>
        </ul>
      </div>

      <div class="section">
        <h3>Kỹ năng</h3>
        <ul class="skills-list">
          <li>HTML5, CSS3</li>
          <li>JavaScript (ES6+)</li>
          <li>PHP</li>
          <li>C++</li>
          <li>C#</li>
          <li>React.js</li>
        </ul>
      </div>

      <div class="section">
        <h3>Sở thích</h3>
        <ul class="hobbies">
          <li>📚 Đọc sách</li>
          <li>🚶 Đi bộ</li>
          <li>🎶 Nghe nhạc</li>
          <li>🎬 Xem phim</li>
          <li>📖 Học văn</li>
        </ul>
      </div>
    </div>

    <!-- Cột phải -->
    <div class="right-column">
      <div class="section">
        <h3>Mục tiêu nghề nghiệp</h3>
        <p><?php echo $row['muctieu']; ?></p>
      </div>

      <div class="section">
        <h3>Học vấn</h3>
        <p><strong><?php echo $row['truong']; ?></strong></p>
        <p>Ngành: <?php echo $row['nghanhhoc']; ?></p>
      </div>

      <div class="section">
        <h3>Kinh nghiệm làm việc</h3>
        <p><?php echo $row['kinhnghiem']; ?></p>
      </div>
    </div>
  </div>
</body>
</html>
