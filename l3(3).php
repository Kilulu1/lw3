<?php

declare(strict_types=1);
function mergeUnique(array $a, array $b): array {
    $result = [];
    foreach ($a as $value) {
        $f = false;
        foreach ($result as $ex) {
            if ($ex === $value) {
                $f = true;
                break;
            }
        }
        if (!$f) {
            $result[] = $value;
        }
    }
    foreach ($b as $value) {
        $f = false;
        foreach ($result as $ex) {
            if ($ex === $value) {
                $f = true;
                break;
            }
        }
        if (!$f) {
            $result[] = $value;
        }
    }
    return $result;
}

$array1 = [1, 2, 3, 4];
$array2 = [3, 4, 5, 6];

$merged = mergeUnique($array1, $array2);

print_r($merged);