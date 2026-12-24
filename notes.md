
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



## Task 2: storage

1. What does LOCK_EX do and why does a web application need it?
LOCK_EX locks the file while writing. It prevents two requests from writing at the same time and damaging the data.

2. What does loadEvents return when the file is damaged? Why not let the error show?
It returns an empty array. This prevents the application from crashing because of damaged JSON.

3. Why is the data folder blocked with .htaccess?
To prevent visitors from directly downloading the JSON data file.

4. What did the test page print for each row?
Events before: 6
Next ID: 7
Saved temporary event: yes
Events during test: 7
findEvent found it: yes
Restored original list: yes
Events after restoring: 6

5. What would happen to the data if two visitors saved at the same instant without a lock?
One visitor's changes could overwrite the other visitor's changes.
