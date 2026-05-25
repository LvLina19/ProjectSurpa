<?php
// update.php

// Process data update here
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve data from form
    $id_paket = $_POST['id_paket'];
    $status = $_POST['status'];

    // Perform update operation, e.g., update database
    // Example using PDO
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=your_database', 'username', 'password');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "UPDATE paket SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo "Data berhasil diupdate.";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
