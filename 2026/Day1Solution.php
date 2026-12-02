<?php function adventDay1()
{
$file = '.../2026/Day1Input';
$data = array_map('intval', array_map('trim', file($file, FILE_IGNORE_NEW_LINES)));

// count how many times
$counts = array_count_values($data);

// sort array ascending
$s = array_keys($counts);
usort($s, function($a, $b) use ($counts) {
    return $counts[$a] <=> $counts[$b];
});

$sol1 = $s[count($s)-3] * $s[count($s)-2] * $s[count($s)-1];
$sol2 = $s[0] * $s[1] * $s[2];

print_r($sol1);
print_r($sol2);
}