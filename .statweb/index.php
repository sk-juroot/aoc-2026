<?php
date_default_timezone_set("Europe/Bratislava");
$statdata = json_decode(file_get_contents("example.json"), true);

foreach ($statdata["members"] as $member) {
    $user = $member["name"];

        $days = $member["completion_day_level"];
        echo "\n$user:\n";
        foreach ($days as $key => $day) {
            $dayTimes = [];
            foreach ($day as $puzzle) {
                $dayTimes[] = $puzzle["get_star_ts"];
            }
            sort($dayTimes);
            if (count($dayTimes) == 1) {
                $p1 = date("d.m.Y H:i:s", $dayTimes[0]);
                $p2 = 0;
                $dt = 0;
            } else {
                $p1 = date("d.m.Y H:i:s", $dayTimes[0]);
                $p2 = date("d.m.Y H:i:s", $dayTimes[1]);
                $delta = $dayTimes[1] - $dayTimes[0];
                $dt = gmdate("H:i:s", $delta);
            }
            echo "  #$key  $p1 > $p2 Δ $dt\n";

        }

}
