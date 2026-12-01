<?php

$file = file("input.txt");
$lines = [];
foreach ($file as $fileLine) {
    $lines[] = trim($fileLine);
}

// Part 1
$idCounts = array_count_values($lines);
arsort($idCounts, SORT_NUMERIC);
$topIds = array_slice(array_keys($idCounts), 0, 3);
$part1_result = array_product($topIds);


echo "\n\nPart 1 Result: [1m{$part1_result}[0m";

// Part 2
asort($idCounts, SORT_NUMERIC);
$bottomIds = array_slice(array_keys($idCounts), 0, 3);
$part2_result = array_product($bottomIds);


echo "\nPart 2 Result: [1m{$part2_result}[0m";
