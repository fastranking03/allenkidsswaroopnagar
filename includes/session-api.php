 
 <?php
$apiUrl = "https://allenp.superhouseerp.com/api/form-enquiry/get-active-sessions";
$response = file_get_contents($apiUrl);

if ($response === FALSE) {
    die("Error: Unable to fetch API");
}

$data = json_decode($response, true);

if ($data === NULL) {
    die("Error: Unable to parse JSON");
}

// return the array
return $data;
?>