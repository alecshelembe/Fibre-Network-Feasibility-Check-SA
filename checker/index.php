<?php
ini_set('max_execution_time', 900); // Set maximum execution time to 300 seconds

// Replace with your API key
$api_key = 'AIzaSyBqS16Ak-yZg-C5bBGgOz8_Z1BUhV-35j0';


// Create an array of addresses to process
$addresses = [
     "Shop SF3 Chris Hani Drive",
    // "270 Stamford Hill Road, Durban",
    // "270 Stamford Hill Road, Shop 4, Morningside Durban",
    // "Shop 1, Jangnoor Centre 62 Hullet Street, Stanger KwaZulu Natal",
    // "Shop 30 Phumulani Mall, 1 Olifantsfontein Road Ext 22, Clayville Midrand, Gauteng",
    // "Shop No. 23 Mvusuludso Mall, Post Office Street, Thohoyandou",
    // "Unit 2, Rex Trueform Office Park, 263 Victoria Road, Saltriver",
    // "The Tramshed, Corner of Francis Baard and Lilian Ngoyi Street, Pretoria, Gauteng",
    // "Shop No:8 , Ondini Plaza , Ithala Centre , Ulundi",
    // "Shop No: M25, Umlazi Mega City, 50 Griffiths Mxenge Hwy, Umlazi V, Umlazi, 4060",
    // "100 Wick Street, Verulam Durban, KwaZulu-Natal",
    // "Shop No ,UG03 , Vincent Park Shopping Centre , Cnr Devereux Ave & Frere Road , East London",
    // "Shop: 1, 194 Kerk Street, Corner of Kerk and Hoog Street, Vryheid",
    // "Shop 0023, Woodmead Mart Waterval Crescent, Woodmead (exit 5), Sandton, Gauteng",
    // "Shop No. 80, The Workshop Centre, 99 Samora Machel Street, Durban CBD -12 MONTHS",
    // "Shop 2 & 3 Riverstone Mall , 36 Main Road , Wynberg 7800 , Western Cape",
    // "Lowveld mall Shop no.201, Opposite texi rent, Entrence no.1, Hazyview, 1242",
    // "Hemingways Casino, Cnr. Western Bypass and Two Rivers Drive, Cambridge Village, East London, 5201",
    // "UG62, Bitterbessie St, West Acres, Mbombela, 1200",
    // "Shop 79, Jabulani Mall, Bolani Rd, Jabulani, Soweto, 1868",
    // "Shop 38, Jane Furse Plaza Portion 3 of farm Vergelegen, Jane Furse, 1085",
    // "Shop 80, Jubilee Mall Cnr Jubilee &, Harry Gwala Ave, Hammanskraal, 0400",
    // "Ga-Segonyana Local Municipality",
    // "Struandale, Gqeberha, 6200",
    // "Shop 14, Kg Mall, Mathews Phosa St, Schoongezicht 308-Js, Emalahleni, 1073",
    // "Mall, Livingstone St, Kuruman, 8460",
    // "KWAGGA PLAZA, THE MAIN MOLOTO ROAD, EMPHUMALANGA, 0458",
    // "Tom Jones St, Benoni, 1500",
    // "68 Landdros Mare St, Polokwane Central, Polokwane, 0700"
    // "68 Landdros Mare St, Polokwane Central, Polokwane, 0700",
    // "Lephalale",
    // "Njombela",
    // "43 Lange St, Lydenburg, Mashishing, 1120",
    // "3138 Lucas Mangope Hwy, Mmabatho Unit 1, Mmabatho, 2790",
    // "24-16 Air St, Malelane, 1320",
    // "Celtisdal, Centurion, 0157",
    // "10 M 46, Dalpark, Brakpan, 1543",
    // "Mahube Valley, Pretoria, 0147",
    // "Shop 9 Kwa Ngwanase Manguzi Ithala Centre, Main Road, Manguzi, 3973",
    // "Klipspruit, Soweto, 1809",
    // "Squamans",
    // "Shop 10, Maynard Mall, Main Rd, Wynberg, Cape Town, 7800",
    // "Shop 21, Mdantsane City Shopping Centre Corner Billie Road &, Qumza Hwy, Mdantsane, 5225",
    // "Shop 10, Metlife Mall, Kabega Rd, Kabega Park, Gqeberha, 6025",
    // "Shop 56, Middelburg Mall, Fontein St, Middelburg, 1050",
    // "Sekgakgapeng, Mokopane, 0651",
    // "Vryburg, 8601",
    // "Musina, 0900",
    // "Shop 51, Nonesi Mall, Komani St, Komani, 5320",
    // "Shop 58, Mall At Mafula, Brand Street, Church St, Mkhondo, 2380",
    // "17 Glenugie Rd, Pinetown, Durban, 3610",
    // "11 Robinson St, Port Shepstone, 4240",
    // "Liberty Promenade Shop, 106 A Z Berman Dr, Beacon Valley, Cape Town, 7785",
    // "Randburg Sqaure Mall, Office 279, office Suites, 6th floor, Sentrum Rd &, Oak Ave, Randburg, 2194",
    // "Lemoenkloof, Paarl, 7646",
    // "24-16 Air St, Malelane, 1320",
    // "Shop no G402, Riverside, Riverside Mall, Mbombela, 1226",
    // "Cnr Thabo Mbeki &, Nelson Mandela St, Rustenburg, 0300",
    // "Sammy Marks Square, 138 Church St, Pretoria Central, Pretoria, 0002",
    // "Mpumalanga, Nico Diederich St, Secunda, 2302",
    // "Shop 56, Kenako Mall, Spondo St, Struandale, Gqeberha, 6200",
    // "Seshego-F (S), Polokwane, 0742",
    // "Rifle Range Rd, Mondeor, Johannesburg South, 2091",
    // "Shop L174, Southgate Mall, Rifle Range Road, Mondeor, Johannesburg, 2091",
    // "19 Jan Smuts Road Selection Park Shop no. L18 Corner M17 & R51, Exit 4, Casseldale, Springs, 1559",
    // "16 Beyers Naude St, Standerton, 2430",
    // "3 Chief Albert Luthuli St, Stanger Central, KwaDukuza, 4449",
    // "Cnr Steve Biko &, Robert Sobukwe St, Sunnyside, 0002",
    // "Shop 49A, The Glen Shopping Centre, Cnr Orpen Rd &, Letaba Rd, Oakdene, Johannesburg, 2001",
    // "50 Griffiths Mxenge Hwy Shop 5136, Umlazi Mega City Umlazi, Durban, 4089",
    // "45 Scott St, Upington, 8801",
    // "Shop 203, Westgate Shopping Centre, Ontdekkers Rd, Horizon View, Roodepoort, 1724",
    // "Shop 354, Wonderpark Shopping Centre Cnr Brits Road &, Heinrich Ave, Karenpark, Pretoria, 0001",
    // "Shop 64, Upper Level, The Workshop Shopping Centre, 99 Samora Machel St, Durban Central, Durban, 4001",
    // "Zevenwacht Link Rd, Kuils River, Cape Town, 7579",
    // // Add more addresses as needed
];

// Initialize an array to store all responses
$allResponses = [];

// Function to geocode an address and return latitude and longitude
function geocodeAddress($address, $api_key) {
    $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key=" . $api_key;
    $response = file_get_contents($url);

    if ($response === false) {
        return "Failed to fetch geocoding data";
    }

    $data = json_decode($response, true);

    if ($data['status'] === "OK" && !empty($data['results'])) {
        $location = $data['results'][0]['geometry']['location'];
        return [
            'latitude' => $location['lat'],
            'longitude' => $location['lng'],
        ];
    } else {
        return "Geocoding failed for the provided address";
    }
}

// Iterate through the addresses and process each one
foreach ($addresses as $address) {
    $geocodedData = geocodeAddress($address, $api_key);

    if (is_array($geocodedData)) {
        $latitude = $geocodedData['latitude'];
        $longitude = $geocodedData['longitude'];

        // Loop through operator URLs and process them here
        $operatorUrls = [
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/openserve-search-api.php?latitude=" . $latitude . '&longitude=' . $longitude,
            // "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/dnatel-search-kml?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/frogfoot1b-search-kml.php?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/frogfoot1-search-kml.php?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/frogfoot2b-search-kml.php?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/frogfoot2-search-kml.php?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/metrofibre-search-kml.php?latitude=" . $latitude . '&longitude=' . $longitude,
            // "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/octotel-search-kml?latitude=" . $latitude . '&longitude=' . $longitude,
            "http://localhost/dashboard/fesability-check/check_firbre_network_operator_service/vumatel-search-kml?latitude=" . $latitude . '&longitude=' . $longitude,
        ];

        // Initialize an array to store responses for this address
        $addressResponses = [];

        // Process operator URLs and save responses as needed
        foreach ($operatorUrls as $url) {
            $response = file_get_contents($url);
            // Save or process the response here as needed
            if ($response !== false) {
                $addressResponses[] = json_decode($response, true);
            } else {
                echo "Failed to fetch data from $url<br>";
            }
        }

        // Add the responses for this address to the allResponses array
        $allResponses[$address] = $addressResponses;
    } else {
        // Handle geocoding error
        echo "Geocoding error for address $address: " . $geocodedData . "<br>";
    }
}

// Save all responses to a single JSON file
$jsonFile = 'all_responses.json';
file_put_contents($jsonFile, json_encode($allResponses, JSON_PRETTY_PRINT));

echo "All responses saved to $jsonFile";

?>
