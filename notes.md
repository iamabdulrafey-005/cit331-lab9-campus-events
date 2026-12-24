# Lab 9 notes

## Task 1: Arrays

1. **What does unset() leave behind in the keys of an indexed array?**
   unset() removes an element but does not automatically renumber the remaining keys.

2. **Why did array_filter print keys 2, 3, 4? How do I get a fresh list?**
   array_filter keeps the original array keys. We can use array_values() to reset the keys.

3. **What is the PHP equivalent of JavaScript's map, filter and reduce?**
   PHP uses array_map(), array_filter() and array_reduce().

4. **What does usort need as its second argument, and what does <=> return?**
   usort() needs a comparison function. The spaceship operator (<=>) returns -1, 0 or 1.

5. **Why is an array of records the same shape as JSON?**
   Both store multiple records containing key-value pairs. JSON objects can be decoded into associative arrays in PHP.

## Task 2: storage

1. **What does LOCK_EX do and why does a web application need it?**
   `LOCK_EX` acquires an exclusive lock on the file while writing so only one request can write at a time.

2. **What does loadEvents return when the file is damaged? Why not let the error show?**
   `loadEvents()` catches `JsonException` and returns an empty array `[]` instead of crashing the page or exposing internal errors to visitors.

3. **Why is the data folder blocked with .htaccess?**
   `Require all denied` stops visitors from downloading `data/events.json` directly through Apache, while PHP can still read and write it from disk.

4. **What did the test page print for each row?**
   - Events before: 6
   - Next id: 7
   - Saved with a temporary event: yes
   - Events while the temporary one exists: 7
   - findEvent(7) found it: yes
   - Restored the original list: yes
   - Events after restoring: 6

5. **What would happen to the data if two visitors saved at the same instant without a lock?**
   Both requests could write overlapping bytes at the same time, corrupting `events.json` or losing one visitor's changes.

## Task 3: list

| Address | Events shown |
|---|---:|
| category=Workshop | 2 |
| when=upcoming | 4 |
| when=past | 2 |
| q=lab | 3 |
| category=Talk&when=past | 0 |

1. **What does `use ($category, $when, $q, $today)` do in the filter function?**
   It imports those outer variables into the anonymous closure's scope so the filter can read them.

2. **Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work?**
   ISO dates (`YYYY-MM-DD`) put the largest unit first with zero-padding, so alphabetical (lexicographical) order matches chronological order.

3. **Why are the flash messages looked up in an array instead of printed?**
   Printing `$_GET["msg"]` directly would allow XSS or spoofed messages. Looking it up in `$messages` whitelists only allowed text.

4. **Which array functions calculate the statistics?**
   `array_filter()`, `array_column()`, `array_sum()` and `array_count_values()`.

## Task 4: add

1. **What is Post-Redirect-Get and which problem does it solve?**
   Post-Redirect-Get redirects a successful POST request to a GET page. It prevents duplicate form submissions when the user refreshes the page.

2. **Which function validated the seats? What does it return for "ten"?**
   filter_var() with FILTER_VALIDATE_INT validates seats. It returns false for "ten".

3. **How is the date validated (two checks)?**
   First `DateTimeImmutable::createFromFormat("!Y-m-d", $old["date"])` plus comparing `$date->format("Y-m-d") === $old["date"]` confirms it is a real `YYYY-MM-DD` date; second `$date < new DateTimeImmutable("today")` rejects dates in the past.

4. **What was the message when I changed the category value in DevTools?**
   `Choose a category from the list.` — `in_array($old["category"], CATEGORIES, true)` uses strict comparison against the allowed list, rejecting `Hacking`.

5. **Where should text be escaped: when it is saved or when it is printed? Why?**
   When it is printed (using `e()`). Storing raw text keeps the data clean and accurate for other outputs like CSV or JSON, while escaping at output time prevents XSS in HTML.

## Task 5: delete and export

| Address | Status code | What the page shows |
|---|---:|---|
| events.php | 200 | Events list |
| delete.php (typed in the address bar) | 405 | Method Not Allowed |
| nonexistent.php | 404 | Not Found |
| data/events.json | 403 | Forbidden (under Apache with `.htaccess`) |
| export.php | 200 | CSV download |

1. **Why must delete use POST?**
   Delete must use POST because it changes data. A GET link could be followed automatically by browsers, crawlers or malicious pages.

2. **What do the two headers in export.php do?**
   Content-Type tells the browser that the response is CSV. Content-Disposition tells the browser to download it as a file.

3. **Why does delete.php use basename() before unlink()?**
   basename() removes directory paths and helps prevent someone from deleting files outside the uploads folder.

4. **What does fputcsv do for a value that contains a comma?**
   It correctly places the value inside quotes in the CSV field so the comma does not split it into separate columns.

## Task 6: upload

| Test | Result |
|---|---|
| Normal PNG | Saved with random hex name, shown as thumbnail in list *(test manually in browser)* |
| File over 1 MB | Rejected with size error message *(test manually in browser)* |
| fake.jpg (really text) | Rejected with real image error *(test manually in browser)* |
| shell.png (really PHP) | Rejected with real image error *(test manually in browser)* |

1. **Why is the real type checked with finfo and not with the file name or the browser's type?**
   Both the filename extension and the browser-supplied MIME type can be faked by renaming a file or tampering with the request. `finfo` inspects the actual file bytes.

2. **Why does the file get a random name?**
   `bin2hex(random_bytes(8))` prevents overwriting existing files, removes path traversal characters, and stops attackers from guessing or executing uploaded names.

3. **What does .htaccess in uploads protect against?**
   It denies running PHP/script files (`.php`, `.phtml`, `.phar`, `.php[0-9]`) inside `uploads/` and disables directory listings (`Options -Indexes`).

4. **Which PHP settings limit upload size?**
   `upload_max_filesize` and `post_max_size` in `php.ini`.

## Task 7: attack table

| # | What I did | What happened | Code that stopped it |
|---|---|---|---|
| 1 | Add an event with title `<img src=x onerror=alert(1)>` | Shown as literal text in HTML, no alert | `e()` (`htmlspecialchars` with `ENT_QUOTES`) in `events.php` |
| 2 | Open `events.php?q=<script>alert(1)</script>` | Escaped as `&lt;script&gt;alert(1)&lt;/script&gt;` in search box | `e($q)` in `events.php` |
| 3 | Open `delete.php` directly (GET) | `405 Method Not Allowed` with `Allow: POST`, no data changed | `$_SERVER["REQUEST_METHOD"] !== "POST"` check in `delete.php` |
| 4 | POST `id=abc` to `delete.php` | `302` redirect to `events.php?msg=notfound`, no data changed | `filter_var(..., FILTER_VALIDATE_INT)` + `findEvent()` in `delete.php` |
| 5 | Upload a 2 MB image | Rejected with `"The poster must be smaller than 1 MB."` | `$file["size"] > 1_000_000` check in `add.php` |
| 6 | Upload a text file renamed to `.png` | Rejected with `"The poster must be a real JPG, PNG or WEBP image."` | `finfo(FILEINFO_MIME_TYPE)` + `getimagesize()` in `add.php` |
| 7 | Open `data/events.json` and `uploads/` in browser | Under Apache: `403 Forbidden` and directory listing refused (note: PHP built-in server ignores `.htaccess`) | `data/.htaccess` (`Require all denied`) and `uploads/.htaccess` (`Options -Indexes`) |
| 8 | Open `api/events.php?id=1%20OR%201=1` | `404` JSON `{"error":"Event not found"}` | `filter_var($_GET["id"], FILTER_VALIDATE_INT)` in `api/events.php` |

Something I would still improve: add CSRF tokens to the add/delete forms, add authentication/login for admin actions, and move storage from JSON to a database (MySQL/SQLite).
