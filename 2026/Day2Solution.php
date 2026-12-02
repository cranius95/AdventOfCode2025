<?php
$file = '.../2026/Day2Input';
$waypointOrder = "roygbv";
$count = strlen($WAYPOINT);

function distance(int $current, int $next, int $count): int {
    $diff = ($next - $current) % $count;
    if ($diff < 0) {
        $diff += $count;
    }
    return $diff === 0 ? $count : $diff;
}

function path(string $file, string $waypointOrder, int $count): int {
    $res = 0;
    $current = 0;
    $len = strlen($file);
    for ($i = 0; $i < $len; $i++) {
        $ch = $file[$i];
        $next = strpos($waypointOrder, $ch);
        $res += calculate_distance($current, $next, $count);
        $current = $next;
    }
    return $res;
}

function longest_path(string $data, string $waypointOrder, int $count): int {
    $freqs = array_count_values(str_split($data));
    $res = ($freqs["r"] ?? 0) * $count;
    $current = 0;

    $reverse = strrev(substr($waypointOrder, 1)); // "vbgyo"

    $len = strlen($reverse);
    for ($i = 0; $i < $len; $i++) {
        $ch = $reverse[$i];
        if (isset($freqs[$ch])) {
            $next = strpos($waypointOrder, $ch);
            $res += calculate_distance($current, $next, $count) + ($freqs[$ch] - 1) * $count;
            $current = $next;
        }
    }
    return $res;
}

print_r(path($file, $waypointOrder, $count) . PHP_EOL);
print_r(longest_path($file, $waypointOrder, $count) . PHP_EOL);
