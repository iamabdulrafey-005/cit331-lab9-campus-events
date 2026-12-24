
# Lab 9 Notes

## Task 1: Arrays

### 1. What does unset() leave behind in the keys of an indexed array?
unset() removes an element but does not automatically renumber the remaining keys.

### 2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
array_filter keeps the original array keys. We can use array_values() to reset the keys.

### 3. What is the PHP equivalent of JavaScript's map, filter and reduce?
PHP uses array_map(), array_filter() and array_reduce().

### 4. What does usort need as its second argument, and what does <=> return?
usort() needs a comparison function. The spaceship operator (<=>) returns -1, 0 or 1.

### 5. Why is an array of records the same shape as JSON?
Both store multiple records containing key-value pairs. JSON objects can be decoded into associative arrays in PHP.
