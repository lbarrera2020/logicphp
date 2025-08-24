<?php
namespace Lbarrera\Logicaphp;

class Logica{
    public function inverterlist($lis) {
        return array_reverse($lis);
    }
    public function sumEventNumber($array) {
        $sum = 0;
        foreach ($array as $number) {
            if ($number % 2 === 0) {
                $sum += $number;
            }
        }
        return $sum;
    }
    function characterFrequency($string) {
        $frequency = [];
        for ($i = 0; $i < strlen($string); $i++) {
            $character = $string[$i];
            if (isset($frequency[$character])) {
                $frequency[$character]++;
            } else {
                $frequency[$character] = 1;
            }
        }
        return $frequency;
    }
    
    public function printPyramid($height) {
        $pattern = "";
        for ($row = 1; $row <= $height; $row++) {
            for ($space = 1; $space <= ($height - $row); $space++) {
                $pattern .= " ";
            }
            for ($star = 1; $star <= (2 * $row - 1); $star++) {
                $pattern .= "*";
            }
            $pattern .= "\n";
        }
        return $pattern;
    }
}