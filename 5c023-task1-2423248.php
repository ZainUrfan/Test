<?php
// --- Step 1: Database connection details ---
$servername = "localhost";   // Usually 'localhost'
$username = "root";          // Your phpMyAdmin username
$password = "";              // Your phpMyAdmin password (leave blank if none)
$dbname = "movies_db";       // The database you created

// --- Step 2: Create a database connection ---
$conn = new mysqli("localhost","2423248","HadesKerbecs1","db2423248");

// --- Step 3: Check connection ---
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Step 4: Retrieve data from the movies table ---
$sql = "SELECT * FROM movies";
$result = $conn->query($sql);

// --- Step 5: Display data as an HTML table ---
echo "<!DOCTYPE html>
<html>
<head>
<title>Movies Table</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 40px;
    }
    table {
        border-collapse: collapse;
        width: 80%;
        margin: auto;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }
    th {
        background-color: #007BFF;
        color: white;
    }
    h2 {
        text-align: center;
        color: #333;
    }
</style>
</head>
<body>
<h2>🎬 Movies Database</h2>
<table>
<tr>
<th>Movie ID</th>
<th>Movie Name</th>
<th>Genre</th>
<th>Price ($)</th>
<th>Date of Release</th>
</tr>";

// --- Step 6: Loop through and display each record ---
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>{$row['Movie_id']}</td>
        <td>{$row['Movie_name']}</td>
        <td>{$row['Genre']}</td>
        <td>{$row['Price']}</td>
        <td>{$row['Date_of_release']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No movies found.</td></tr>";
}

echo "</table>
</body>
</html>";

// --- Step 7: Close connection ---
$conn->close();
?>
