<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if latitude and longitude are provided in the URL
if(isset($_GET['lat']) && isset($_GET['long'])) {
    // Get the latitude and longitude from the URL
    $latitude = $_GET['lat'];
    $longitude = $_GET['long'];

    // Prepare the data to be written into the file
    $locationData = "Latitude: " . $latitude . "\nLongitude: " . $longitude . "\nIP: " . $_SERVER['REMOTE_ADDR'] . "\n\n";

    // Open the file for writing (create it if it doesn't exist)
    $file = fopen("location.txt", "a");

    if($file) {
        // Write the location data to the file
        fwrite($file, $locationData);
        fclose($file);

        // Send a success response (optional)
        echo "Location saved successfully!";
    } else {
        echo "Error: Could not open file for writing.";
    }
} else {
    echo "Error: Missing latitude or longitude.";
}
?>
