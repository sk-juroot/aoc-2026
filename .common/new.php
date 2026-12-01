<?php

const AOC_YEAR = 2026;
const AOC_LAST_DAY = 12;   // od roku 2025 má AoC len 12 úloh (1.–12. december)
const USER_AGENT = "github.com/JuRoot/aoc-2026 by JuRoot";   // AoC žiada identifikáciu automatizovaných requestov

if (!file_exists("session")) {
    throw new RuntimeException("Session file not found.\nPlease provide session string from AoC website to continue...\n");
}

// Úlohy sa odomykajú o polnoci v čase US/Eastern (= 6:00 SEČ), preto počítame deň podľa NY.
$now = new DateTime("now", new DateTimeZone("America/New_York"));

if ((int)$now->format("Y") !== AOC_YEAR || (int)$now->format("n") !== 12 || (int)$now->format("j") > AOC_LAST_DAY) {
    echo "\nNo AoC " . AOC_YEAR . " puzzle is available today (event runs December 1–" . AOC_LAST_DAY . ", unlocks at 6:00 CET).\n";
    die();
}

$dateDD = $now->format("d");
$dateD = $now->format("j");

echo "Good morning! or whatever\n\nPreparing workspace:\n";

if (is_dir("../day{$dateDD}")) {
    echo " ✗ Directory [1mday{$dateDD}[0m already exists.\n";
} else {
    mkdir("../day{$dateDD}");
    echo " ✓ Directory [1mday{$dateDD}[0m created.\n";
}

if (file_exists("../day{$dateDD}/input.txt")) {
    echo " ✗ File [1mday{$dateDD}\input.txt[0m already exists.\n";
} else {
    echo " > Downloading input file...\n";
    $inputUrl = "https://adventofcode.com/" . AOC_YEAR . "/day/{$dateD}/input";
    $sessionCookie = trim(file_get_contents("session"));
    $curl = curl_init($inputUrl);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ["Cookie: session={$sessionCookie}"]);
    curl_setopt($curl, CURLOPT_USERAGENT, USER_AGENT);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    $inputContent = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($inputContent === false || $httpCode !== 200) {
        echo " ✗ Download failed (HTTP {$httpCode}" . ($curlError ? ", {$curlError}" : "") . ").\n";
        echo "   Session cookie may be expired – log in to adventofcode.com and copy a fresh one into .common/session.\n";
        die();
    }

    file_put_contents("../day{$dateDD}/input.txt", $inputContent);
    echo " ✓ File [1mday{$dateDD}\input.txt[0m created.\n";
}

if (file_exists("../day{$dateDD}/script.php")) {
    echo " ✗ File [1mday{$dateDD}\script.php[0m already exists.\n";
} else {
    copy("template.php", "../day{$dateDD}/script.php");
    echo " ✓ Script file from default template created.\n";
}

// input.txt sa do gitu nepridáva – AoC žiada nezverejňovať vstupy (pozri .gitignore)
exec("git add ..\day{$dateDD}\script.php");
echo " ✓ GIT tracking enabled.\n\n";
echo "Do your magic in [1mday{$dateDD}[0m directory. When done, call [1maoc run[0m.\nOpening puzzle description in browser. Good luck & have fun!\n";
exec("start \"\" \"https://adventofcode.com/" . AOC_YEAR . "/day/{$dateD}\"");
