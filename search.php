<!DOCTYPE html>
<html>
<head>
  <title>Search Donors</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h2>Search Blood Donors</h2>
  <form action="process_search.php" method="GET">
    <input type="text" name="blood_group" placeholder="Blood Group"><br>
    <input type="text" name="country" placeholder="Country"><br>
    <input type="text" name="state" placeholder="State"><br>
    <input type="text" name="district" placeholder="District"><br>
    <input type="text" name="city" placeholder="City"><br>
    <button type="submit">Search</button>
  </form>
</body>
</html>
