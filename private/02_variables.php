<?php

/* ----- Variables & Data Types ----- */

/* --------- PHP Data Types --------- */
/*
- String - A string is a series of characters surrounded by quotes
- Integer - Whole numbers
- Float - Decimal numbers
- Boolean - true or false
- Array - An array is a special variable, which can hold more than one value
- Object - A class
- NULL - Empty variable
- Resource - A special variable that holds a resource
*/

/* --------- Variable Rules --------- */
/*
- Variables must be prefixed with $
- Variables must start with a letter or the underscore character
- variables can't start with a number
- Variables can only contain alphabetic characters and underscores (A-z, and _ )
- Variables are case-sensitive ($name and $NAME are two different variables)
*/

$name = 'Brad';
$age = 40;
$has_kids = false;
$cash_on_hand = 20.75;


/* --- Adding variables to strings -- */

// Double quotes can be used to add variables to strings


// Better to do this


// Concatenate Strings

echo $name . ' is ' . $age . ' years old';
//or we can use double quotes with s{}... in JS the only difference would be ``
echo " ${name} is ${age} years old";


// Arithmetic Operators
$x = "5" + "5"; //JS would treat them as strings and would concatenate -> 55
var_dump($x);
echo 10 - 5;
echo 5 * 6;
echo 10 / 2;
echo 10 % 3;


// Constants - Cannot be changed
define('HOST', 'LOCALHOST');
define('DB_NAME', "DB_NAME");
