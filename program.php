<?php
$input = file_get_contents('php://stdin');
$lines = explode("\n", trim($input));

$clean = [];
foreach ($lines as $line) {
    if (trim($line) !== '') $clean[] = trim($line);
}
$lines = $clean;

$first = explode(' ', $lines[0]);
$n = (int)$first[0];
$m = (int)$first[1];

$cost = [];
for ($i = 1; $i <= $m; $i++) {
    $p = explode(' ', $lines[$i]);
    $f = (int)$p[0];
    $t = (int)$p[1];
    $c = (int)$p[2];
    if (!isset($cost[$f][$t]) || $c < $cost[$f][$t]) {
        $cost[$f][$t] = $c;
    }
}

$graph = [];
foreach ($cost as $f => $to) {
    foreach ($to as $t => $c) {
        $graph[$f][] = ['to' => $t, 'cost' => $c];
    }
}

$bestCycle = null;

function better($a, $b) {
    if ($b === null) return true;
    if ($a[0] != $b[0]) return $a[0] < $b[0];
    if (count($a) != count($b)) return count($a) < count($b);
    for ($i = 0; $i < count($a); $i++) {
        if ($a[$i] != $b[$i]) return $a[$i] < $b[$i];
    }
    return false;
}

for ($start = 1; $start <= $n; $start++) {
    $stack = [[$start, [$start], 0]];
    
    while (!empty($stack)) {
        list($node, $path, $sum) = array_pop($stack);
        
        if (!isset($graph[$node])) continue;
        
        foreach ($graph[$node] as $edge) {
            $next = $edge['to'];
            $weight = $edge['cost'];
            
            if ($next == $node) {
                if ($weight < 0) {
                    $cycle = [$node, $node];
                    if (better($cycle, $bestCycle)) $bestCycle = $cycle;
                }
                continue;
            }
            
            $pos = array_search($next, $path);
            if ($pos !== false) {
                $cycle = array_slice($path, $pos);
                $cycle[] = $next;
                
                $cycleSum = 0;
                for ($j = 0; $j < count($cycle) - 1; $j++) {
                    $cycleSum += $cost[$cycle[$j]][$cycle[$j + 1]];
                }
                
                if ($cycleSum < 0) {
                    $minVal = min($cycle);
                    $minPos = array_search($minVal, $cycle);
                    $norm = [];
                    for ($j = $minPos; $j < count($cycle) - 1; $j++) $norm[] = $cycle[$j];
                    for ($j = 0; $j < $minPos; $j++) $norm[] = $cycle[$j];
                    $norm[] = $norm[0];
                    
                    if (better($norm, $bestCycle)) $bestCycle = $norm;
                }
                continue;
            }
            
            if (count($path) < $n) {
                $newPath = $path;
                $newPath[] = $next;
                $stack[] = [$next, $newPath, $sum + $weight];
            }
        }
    }
}

if ($bestCycle === null) {
    echo "NO\n";
} else {
    echo "YES\n";
    echo implode(' ', $bestCycle) . "\n";
}
?>