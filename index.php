<?php

require __DIR__ . '/vendor/autoload.php';
use Cocur\Slugify\Slugify;


// Outputting int variable with line breaks
echo $ourCoolNumber = 2+2 ."\n";
echo ($ourCoolNumber + 10) ."\n";


// Declaring an int variable to pass as an argument into functions
$x = 10;

// Working with string variable, concatenation and interpolation
$catsName = 'MeowsALot';
$catsPhrase = "The name of the cat is $catsName and that is the truth. \n";
echo 'The name of the cat is ' . $catsName . ' and that is the truth.' ."\n";
echo "The name of the cat is $catsName and that is the truth. \n";


// Declaring function that doubles an integer
function doubleMe($x){
    return $x * 2;
}

//Outputting result of function call
echo doubleMe($x) . "\n";

// Composition of functions
function tripleMe($x){
    return $x * 3;
}

//Saving into int variable and outputting result of composed function call
$ourCoolNumber = tripleMe(doubleMe($x));
echo $ourCoolNumber . "\n";


//Conditionals
if($ourCoolNumber > 40){
    echo 'The number is large enough';
} else {
    echo 'The number is not large enough';
}

$slugify = new Slugify();
echo $slugify->slugify('The sky is blue, and the grass is green!!!')."\n"; // the-sky-is-blue-and-the-grass-is-green
echo $slugify->slugify($catsPhrase); // the-name-of-the-cat-is-meowsalot-and-that-is-the-truth