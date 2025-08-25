<?php
// Database connection
$host = "localhost";     
$user = "root";          
$password = "";         
$dbname = "i_slanga";     

$conn = new mysqli($host, $user, $password, $dbname);

// Check for errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data from form
$slang = $_POST['word'];
$meaning = $_POST['meaning'];
$example = $_POST['example'];

// Prepare and execute SQL
$sql = "INSERT INTO slang_words (word, meaning, example) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $word, $meaning, $example);

if ($stmt->execute()) {
    header("Location: list.php"); // redirect to list page
    exit(); 
} else {
    echo "Ralat semasa menghantar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
