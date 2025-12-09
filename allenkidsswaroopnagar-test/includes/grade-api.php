<?php
$payload = [
    "WebsiteURL" => "allenkidsswaroopnagar.in"
];
$apiUrl = "https://allenp.superhouseerp.com/api/form-enquiry/get-grades";

// Initialize cURL
$ch = curl_init($apiUrl);

// cURL options for GET with JSON body
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload)); // Attach JSON body

// Execute request
$response = curl_exec($ch);
curl_close($ch);

if ($response === FALSE) {
    echo "<option value=''>Error fetching grades</option>";
    exit;
}

// Decode JSON
$grades = json_decode($response, true);

if (!is_array($grades)) {
    echo "<option value=''>Invalid API response</option>";
    exit;
}

// Output dropdown options
foreach ($grades as $grade) {
    echo "<option value='" . htmlspecialchars($grade['GradeName']) . "'>" 
        . htmlspecialchars($grade['GradeName']) . "</option>";
}
?>
