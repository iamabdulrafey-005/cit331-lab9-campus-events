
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



## Task 3: list

| Address | Events shown |
|---|---:|
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 3 |
| category=Talk&when=past | 0 |

1. What does use ($category, $when, $q, $today) do in the filter function?
It allows the function to access variables declared outside the function.

2. Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work?
Because the date format is YYYY-MM-DD. This format sorts correctly alphabetically and chronologically.

3. Why are the flash messages looked up in an array instead of printed?
To allow only approved messages and prevent XSS attacks.

4. Which array functions calculate the statistics?
array_filter(), array_column(), array_sum() and array_count_values().



## Task 5: delete and export

| Address | Status code | What the page shows |
|---|---:|---|
| events.php | 200 | Events list |
| delete.php directly | 405 | Method Not Allowed |
| nonexistent.php | 404 | Not Found |
| data/events.json | 403 | Forbidden |
| export.php | 200 | CSV download |

1. Why must delete use POST?

Delete must use POST because it changes data. A GET link could be followed automatically by browsers, crawlers or malicious pages.

2. What do the two headers in export.php do?

Content-Type tells the browser that the response is CSV. Content-Disposition tells the browser to download it as a file.

3. Why does delete.php use basename() before unlink()?

basename() removes directory paths and helps prevent someone from deleting files outside the uploads folder.

4. What does fputcsv do for a value that contains a comma?

It correctly places the value inside a CSV field so the comma does not split it into separate columns.
