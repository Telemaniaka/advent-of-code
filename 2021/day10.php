<?php

$input = file("day10-input.txt");
//$input = file("day10-example.txt");

$validator = new Validator();

$score = [
    ')' => 3, 
    ']' => 57, 
    '}' => 1197,
    '>' => 25137
];

$count1 = 0;
$count2 = [];

foreach ($input as $line) {
    $wrongChar = $validator->validateLine($line);

    if (!empty($wrongChar)) {
//        echo $wrongChar;
        $count1 += $score[$wrongChar];
    } else {
        $count2[] = $validator->scoreAutocomplete();
    }

//    echo PHP_EOL;
}

sort($count2);
print_r($count2);

echo PHP_EOL;

echo "Part1: " . $count1;
echo PHP_EOL;

echo "Part2: " . $count2[floor(count($count2)/2)];
echo PHP_EOL;



class Validator
{
    private array $openingSigns = ['(', '[', '{', '<'];
    private array $closingSigns = [')', ']', '}', '>'];
    private array $autocompleteScore = [
        ')' => 1, 
        ']' => 2, 
        '}' => 3,
        '>' => 4,
    ];
    
    private Stack $stack;
    
    public function __construct()
    {
        $this->stack = new Stack();
    }

    public function validateLine($line)
    {
        $this->stack->reset();
        $line = str_split($line);
//            print_r($line);
        foreach ($line as $char) {
            if (in_array($char, $this->openingSigns)) {
                $this->stack->in($char);
                continue;
            }
            if (in_array($char, $this->closingSigns)) {
                $lastOpen = $this->stack->out();

//                    print_r($lastOpen);
                if ($char != $this->closingSigns[array_search($lastOpen, $this->openingSigns)]) {
                    return $char;
                }
            }
        }

        return "";
    }

    public function scoreAutocomplete(): int
    {
        $score = 0;

        while ($lastOpen = $this->stack->out()) {
            $closeWith = $this->closingSigns[array_search($lastOpen, $this->openingSigns)];
            $score = $score*5;
            $score += $this->autocompleteScore[$closeWith];
        }

        return $score;
    }
}

class Stack 
{
    private array $stack = [];

    public function in($item): void
    {
        $this->stack[] = $item;
    }

    public function out()
    {
        return array_pop($this->stack);
    }

    public function reset(): void
    {
        $this->stack = [];
    }
}
