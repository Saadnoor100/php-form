<?php
$conn = new mysqli("localhost", "root", "", "alischool");

if ($conn->connect_error) {
    die("Database Connection Failed");
}
