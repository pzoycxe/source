<?php
	include("config/db_conn.php");
	$msg = "";

	if($_SERVER["REQUEST_METHOD"] == "POST"){
		$name = mysqli_real_escape_string($conn, $_POST['name']);
		$age = mysqli_real_escape_string($conn, $_POST['age']);
		$gender = mysqli_real_escape_string($conn, $_POST['gender']);
		$skin = mysqli_real_escape_string($conn, $_POST['skin']);
		if(empty($name) || empty($age) || empty($gender) || empty($skin)){
			$msg = "all fields are requierd.";
		}
		else{
			$sql = "INSERT INTO people (name, age, gender, skin) 
			VALUES ('$name', '$age', '$gender', '$skin')";
			if(mysqli_query($conn, $sql)){
				header("Location: people.php");
			}
			else{
				echo "db error" . mysqli_error($conn);
			}
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>register</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<?php include("templates/header.html")?>
	<main>
		<form action="/register.php" method="POST">
			<div id="form">
				<h1>Register</h1>
				<div id='label'><label for="name" >name:</label></div>
				<input type="text" name="name" class="input" id="name"><br>
				<div id='label'><label for="age" >age:</label></div>
				<input type="number" name="age" min=5 class="input" id="age"> <br>
				<div id='label'><label for="gender" >gender:</label></div>
				<select name="gender" id="gender" class="input" >
					<option>male</option>
					<option>female</option>
					<option>no9sh</option>
				</select>
				<div id='label'><label for="skin">skin color:</label></div>
				<select name="skin" id="skin" class="input">
					<option>white</option>
					<option>black</option>
				</select>
				<div style="color:red;"><?php echo($msg);?></div>
				<input type="submit" value="submit" name="submit" id="submit">
				
			</div>
		</form>
<?php include("templates/footer.html")?>
	</main>
</body>
</html>