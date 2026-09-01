<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Profile</title>
</head>
<body>

	<?php 

		$info = array("Student ID"=>"25216797",
					  "Full Name"=>"Christelle Anne Papelleras",
					  "Program"=>"BSIT",
					  "Year Level"=>"3rd Year",
					  "Section"=>"3C",
					  "Email"=>"jiangwangxian@gmail.com",
					  "Status"=>"Singled");

		echo "<table border='1'>";
		foreach ($info as $label => $data) {
    		echo "<tr>";
   			echo "<th>" . htmlspecialchars($label) . "</th>";
    		echo "<td>" . htmlspecialchars($data) . "</td>";
    		echo "</tr>";
		}
		echo "</table>";

	 ?>

</body>
</html>