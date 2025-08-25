<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Kata Slanga</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <header>
        <div class="container">
            <h1>i-Slanga</h1>
            <nav>
                <ul>
                    <li><a href="index.html">Laman Utama</a></li>
                    <li><a href="popular.html">Slanga Popular</a></li>
                    <li><a href="list.php">Senarai Kata Slanga</a></li>
                    <li><a href="contribute.html">Daftar Slanga</a></li>
                    <li><a href="about.html">Tentang Kami</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="list" class="slanga-list">
        <div class="container">
            <h3>Senarai Kata Slanga</h3>
            <table class="slanga-table">
                <thead>
                    <tr>
                        <th>Slanga</th>
                        <th>Makna</th>
                        <th>Contoh Ayat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Connect to database
                    $conn = new mysqli("localhost", "root", "", "i_slanga");

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Fetch slang words
                    $sql = "SELECT word, meaning, example FROM slang_words ORDER BY word ASC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['word']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['meaning']) . "</td>";
                            echo "<td>\"" . htmlspecialchars($row['example']) . "\"</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>Tiada data dijumpai.</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 i-Slanga.</p>
        </div>
    </footer>
</body>
</html>

