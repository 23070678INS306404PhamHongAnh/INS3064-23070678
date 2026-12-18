<?php
function isPrime(int $n): bool
{
    if ($n < 2) return false;
    for ($i = 2; $i*$i <= $n; $i++) {
        if ($n % $i === 0) return false;
    }
    return true;
}
echo implode(', ', array_filter(range(1,100), 'isPrime'));
