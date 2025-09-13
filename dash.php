<?php 
session_start(); 
if (!isset($_SESSION['hospital'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Hospital Dashboard</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="dashboard">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['hospital']); ?></h2>
    
    <div class="dashboard-buttons">
      <button onclick="location.href='donor_register.html'" style="background-color: #27ae60;">Register Donor</button>
      <button onclick="location.href='search.php'" style="background-color: #3498db;">Search Donors</button>
    </div>
  </div>
</body>
</html>