<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "i_slanga";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Slang data (you can expand this array with more)
$slang_words = [
    ['Awek', 'Panggilan untuk seorang gadis', 'Aku minat awek bertudung je'],
    ['Barai', 'Penat', 'Hari ini aku barai sebab kerja non-stop'],
    ['Bajet', 'Berlagak', 'Dia bajet macam tahu semua benda'],
    ['Blah', 'Pergi', 'Aku nak kau bla sekarang dari sini'],
    ['Bro', 'Kawan lelaki', 'Bro, jom lepak malam ni!'],
    ['Cau', 'Pergi', 'Dia dah cau awal tadi'],
    ['Delulu', 'Delusional/ Berangan-angan', 'Mamat tu tak suka kau pun, jangan delulu'],
    ['Flex', 'Bermegah/ Menunjuk', 'Dia nak flex kereta baru dia la tu'],
    ['Giler', 'Sangat (kata penguat)', 'Sedar giler lauk kau masak ni!'],
    ['Kacang', 'Senang', 'Subjek matematik kacang je'],
    ['Kencing', 'Menipu', 'Jangan kencing aku, cerita betul-betul'],
    ['Koyak', 'Marah', 'Kau ni sikit-sikit nak koyak'],
    ['Lejen', 'Lama', 'Weh lejen lagu ni teringat zaman sekolah dulu'],
    ['Lepak', 'Bersantai', 'Jom lepak kat kedai mamak nanti'],
    ['Masyuk', 'Pendapatan yang lumayan', 'Masyuk bisnes aku harini'],
    ['Ngam', 'Sesuai/ sepadan', 'Baju ni memang ngam dengan aku'],
    ['Noob', 'Orang baru/ newbie', 'Aku noob la main game ni'],
    ['Onz', 'Setuju dengan rancangan', 'Kalau kau onz, kita proceed dengan plan'],
    ['Payung', 'Belanja', 'Aku payung kau kopi harini'],
    ['Pisyang', 'Bosan', 'Malam ni pisyang gila, tak ada apa nak buat'],
    ['Sengkek', 'Takde duit', 'Aku tak pergi lah konsert tu, tengah sengkek ni'],
    ['Sembang kari', 'Memperkatakan sesuatu yang nampak hebat, tetapi hakikat sebenar sebaliknya', 'Kau kata nak keluar pukul 5 ni dah pukul 6, sembang kari je kau ni.'],
    ['Sidai', 'Buat orang lama menunggu', 'Janganlah sidai aku lama macamni, penat aku tunggu'],
    ['Sus', 'Menjengkelkan', 'Lelaki ni macam sus lah asyik perhati aku je dari tadi'],
    ['Tong-tong', 'Berkongsi', 'Nanti duit minyak kita tong-tong eh'],
];

foreach ($slang_words as $entry) {
    $word = $conn->real_escape_string($entry[0]);
    $meaning = $conn->real_escape_string($entry[1]);
    $example = $conn->real_escape_string($entry[2]);

    $sql = "INSERT INTO slang_words (word, meaning, example) VALUES ('$word', '$meaning', '$example')";

    if ($conn->query($sql) === TRUE) {
        echo "Inserted: $word <br>";
    } else {
        echo "Error inserting $word: " . $conn->error . "<br>";
    }
}

$conn->close();
?>
