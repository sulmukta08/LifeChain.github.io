<?php
require 'db.php';

$query = array_filter($_GET); // Only filter non-empty fields
$results = $collection->find($query);

echo "<h2>Search Results</h2>";
foreach ($results as $row) {
    echo "Blood Group: " . $row['blood_group'] . "<br>";
    echo "Location: " . $row['city'] . ", " . $row['district'] . ", " . $row['state'] . ", " . $row['country'] . "<br><hr>";
}
echo "<a href='dash.php'>Back to Dashboard</a>";
