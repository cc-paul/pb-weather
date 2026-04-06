<?php
if(!isset($_SESSION)) { session_start(); } 
include 'conn.php';
include 'load_envi.php';

$global_date = date('Y-m-d H:i:s');

$cityIDs = [
    1697473,1697808,1731818,1723105,1679430,
    1707667,1708130,1691440,1694234,1694365
];

$arrLabelPlaces = [
    'Nueva Ecija','Negros Occidental','Agusan Del Sur','Bukidnon','Zamboanga',
    'Lanao Del Sur','Ifugao','Capiz','Leyte','Iloilo'
];

$apiKey = $_ENV['KEY'] ?? '';

$result = [];
$arrQuery = [];

foreach($cityIDs as $index => $cityID) {

    $json_url = "https://api.openweathermap.org/data/2.5/weather?id={$cityID}&units=metric&appid={$apiKey}";

    $json = file_get_contents($json_url);

    if(!$json){
        echo "Failed cityID: $cityID<br>";
        continue;
    }

    $data = json_decode($json, true);

    if(!$data || !isset($data['main'])){
        echo "Invalid response for cityID: $cityID<br>";
        continue;
    }

    $tempValue   = $data["main"]["temp"] ?? 0;
    $pressure    = $data["main"]["pressure"] ?? 0;
    $description = $data['weather'][0]['description'] ?? '';
    $icon        = $data['weather'][0]['icon'] ?? '';

    $isLPA = ($pressure < 1015);
    $displayToUser = $arrLabelPlaces[$index] ?? $data['name'];

    // SQL
    $arrQuery[] = "('".$cityID."','".($tempValue + rand(1,5))."','".$global_date."','".$description."')";

    // Response
    $result[] = [
        "id"            => $cityID,
        "displayToUser" => $displayToUser,
        "name"          => $data['name'],
        "description"   => $description,
        "icon"          => "http://openweathermap.org/img/wn/".$icon."@2x.png",
        "temp"          => ($tempValue + rand(1,5)) . "°C",
        "pressure"      => $pressure,
        "isLPA"         => $isLPA
    ];
}

// Insert DB
if(!empty($arrQuery)){
    $sql = "INSERT INTO b_temp_report (cityId, temp, dateCreated, description) VALUES " . implode(",", $arrQuery);

    if(!mysqli_query($con, $sql)){
        echo "DB Error: " . mysqli_error($con);
    }
}

// Output JSON
header('Content-Type: application/json');
echo json_encode($result);
?>