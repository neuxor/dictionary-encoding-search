<?php
// 1. Setup: Create unique city names
$uniqueCities = [];
for ($i = 0; $i < 100; $i++) {
    $uniqueCities[] = "City_Name_Long_String_" . $i;
}

// 2. Generate a dataset
$rowCount = 1_000_000;
$rawData = [];
for ($i = 0; $i < $rowCount; $i++) {
    $rawData[] = $uniqueCities[array_rand($uniqueCities)];
}

// 3. Create the dictionary and encoded data
$dictionary = $uniqueCities; 
$lookup = array_flip($dictionary);
$encodedData = array_map(fn($city) => $lookup[$city], $rawData);

$searchTarget = "City_Name_Long_String_50";
$targetId = 50;

echo "--- Starting Benchmark ---\n";

// --- TEST 1: RAW STRING SEARCH ---
$startRaw = microtime(true);
$countRaw = 0;
foreach ($rawData as $row) {
    if ($row === $searchTarget) {
        $countRaw++;
    }
}
$endRaw = microtime(true);
$timeRaw = $endRaw - $startRaw;

// --- TEST 2: DICTIONARY ENCODED SEARCH ---
$startEnc = microtime(true);
$countEnc = 0;
foreach ($encodedData as $id) {
    if ($id === $targetId) {
        $countEnc++;
    }
}
$endEnc = microtime(true);
$timeEnc = $endEnc - $startEnc;

// --- RESULTS ---
echo "Raw string search time:   " . number_format($timeRaw, 5) . " seconds\n";
echo "Encoded integer search:   " . number_format($timeEnc, 5) . " seconds\n";

$improvement = ($timeRaw / $timeEnc);
echo "------------------------------------------\n";
echo "Performance boost: " . number_format($improvement, 1) . "x Faster\n";

// Memory Check (Approximate)
echo "Raw data memory: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB\n";
