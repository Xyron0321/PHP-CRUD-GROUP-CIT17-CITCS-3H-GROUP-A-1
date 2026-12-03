<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(
    INPUT_POST,
    "student_id",
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    die("Invalid student ID.");
}

try {
    $stmt = $pdo->prepare(
        "DELETE FROM students WHERE student_id = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        die("Student record not found.");
    }

    header("Location: index.php?message=deleted");
    exit;

} catch (PDOException $e) {
    die("Unable to delete student record.");
}