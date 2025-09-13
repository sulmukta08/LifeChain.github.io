<!DOCTYPE html>
<html>
<head>
  <title>Register Donor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Register Blood Donor</h2>
  <form action="process_register.php" method="POST">
    <select name="blood_group" required>
      <option value="">Select Blood Group</option>
      <option value="A+">A+</option>
      <option value="B+">B+</option>
      <option value="O+">O+</option>
      <option value="AB+">AB+</option>
    </select><br>
    <input type="text" name="country" placeholder="Country" required><br>
    <input type="text" name="state" placeholder="State" required><br>
    <input type="text" name="district" placeholder="District" required><br>
    <input type="text" name="city" placeholder="City" required><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>
