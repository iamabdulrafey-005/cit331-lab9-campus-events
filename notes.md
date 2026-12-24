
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



## Task 4: add

1. What is Post-Redirect-Get and which problem does it solve?

Post-Redirect-Get redirects a successful POST request to a GET page. It prevents duplicate form submissions when the user refreshes the page.

2. Which function validated the seats? What does it return for "ten"?

filter_var() with FILTER_VALIDATE_INT validates seats. It returns false for "ten".

3. How is the date validated (two checks)?

First, DateTimeImmutable checks whether it is a real date in YYYY-MM-DD format. Second, it checks that the date is not in the past.

4. What was the message when I changed the category value in DevTools?

Choose a category from the list.

5. Where should text be escaped: when it is saved or when it is printed? Why?

Text should be escaped when printed. This prevents HTML and JavaScript from running in the browser while keeping the original data unchanged.
