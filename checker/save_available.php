<?php
// Read the JSON data from your file
$jsonData = file_get_contents('all_responses.json');

// Parse the JSON data
$data = json_decode($jsonData, true);

// Define a function to filter and save the data
function saveAvailableCoverage($data) {
    $availableEntries = [];

    foreach ($data as $address => $entries) {
        foreach ($entries as $index => $entry) {
            if (isset($entry['coverage']) && $entry['coverage'] === 'Available') {
                $availableEntries[] = [
                    'address' => $address,
                    'index' => $index,
                    'provider' => $entry['provider'],
                    'coverage' => 'Available',
                ];
            }
        }
    }

    // Save the available entries to an external file
    $outputFile = fopen('available_coverage.txt', 'w');
    foreach ($availableEntries as $entry) {
        fwrite($outputFile, "Address: {$entry['address']}, Index: {$entry['index']}, Operator: {$entry['provider']}\n");
    }
    fclose($outputFile);
}

// Call the function to save the available coverage data
saveAvailableCoverage($data);
?>
