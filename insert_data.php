<?php 
include 'dbcon.php';

if (isset($_POST['add_students'])) {
	$fname = $_POST['f_name'];
	$lname = $_POST['l_name'];
	$age = $_POST['Age'];

	if ($fname == "" || empty($fname)) {
		header('location:index.php?message=You need to fill in the first name!');

	}
	else{
		$query = "insert into 'students' ('first_name','last_name','Age') values ('$fname','$lname','$age')";
		$result = mysqli_query($connection, $query);
		if(!$result){
			die('Query Failed:'.mysqli_error());
		}
		else{
			header('location:index.php?insert_msg=your data has been added successfully');

		}
	}
}






?>