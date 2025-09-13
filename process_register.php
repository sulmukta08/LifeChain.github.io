<?php
require 'db.php';

$data = [
  'blood_group' => $_POST['blood_group'],
  'country'     => $_POST['country'],
  'state'       => $_POST['state'],
  'district'    => $_POST['district'],
  'city'        => $_POST['city']
];

$collection->insertOne($data);
echo "Donor registered successfully. <a href='dash.php'>Go back</a>";
