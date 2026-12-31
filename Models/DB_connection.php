
<?php 



function getConnection() {

	$servername = "localhost";

	$username = "root";

	$password = "";

	$dbname = "researchconnect";



	// Create connection

	$conn = mysqli_connect($servername, $username, $password, $dbname);



	// Check connection

	 if (!$conn) {
        die('Database connection failed');
    }


	return $conn;

}

?>

