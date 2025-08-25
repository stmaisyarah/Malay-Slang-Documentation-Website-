<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Carian</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
 
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "i_slanga";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user searched for something
if (isset($_GET['query']) && !empty($_GET['query'])) {
    $search = $conn->real_escape_string($_GET['query']);

    // SQL: search slang or example
    $sql = "SELECT * FROM slanga_words 
            WHERE word LIKE '%$search%' 
            OR meaning LIKE '%$search%' 
            OR example LIKE '%$search%'";

    $result = $conn->query($sql);

    echo "<h2>Hasil carian untuk: <em>$search</em></h2>";

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='8'>
                <tr>
                    <th>Slanga</th>
                    <th>Makna</th>
                    <th>Contoh Ayat</th>
                </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['word']}</td>
                    <td>{$row['meaning']}</td>
                    <td>{$row['example']}</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Tiada hasil ditemui.</p>";
    }
} else {
    echo "<p>Sila masukkan kata slanga untuk dicari.</p>";
}

$conn->close();
?>
</div>
</body>
</html>


