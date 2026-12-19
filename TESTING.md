# UniBooks: Test Plan and Bug Log

Prepared by **Waad Alribi**, QA Tester. Tests were run on the local XAMPP setup, through the interface, and results were checked in both the pages and the MySQL database.

## Test cases
| # | Test case | Expected result | Result | Function |
|---|---|---|---|---|
| 1 | Add a listing with all required fields | Listing appears under "My book listings" and in Browse Books | Pass | Manage listings |
| 2 | Edit an existing listing and save | Updated title, subject and condition are shown | Pass | Manage listings |
| 3 | Delete a listing and confirm | Listing and its exchange requests are removed | Pass | Manage listings |
| 4 | Submit the add form with a required field empty | Form is not submitted and the field is highlighted | Pass | Manage listings |
| 5 | Search by title or subject keyword | Only matching available materials are listed | Pass | Browse / search |
| 6 | Filter by material type | Only materials of the chosen type are listed | Pass | Browse / search |
| 7 | Send an exchange request for an available book | Request appears in "Request history" as Pending | Pass | Exchange requests |
| 8 | Same student requests the same book twice | Blocked with "You already requested this book." | Pass | Exchange requests |
| 9 | Accept one of several pending requests | It becomes Accepted, the others Rejected, the book Exchanged | Pass | Exchange requests |
| 10 | Reject a pending request | Status changes to Rejected | Pass | Exchange requests |
| 11 | Request a book that is already exchanged | Book no longer appears in Browse or the request list | Pass | Exchange requests |

**Summary:** 11 of 11 passed after the fixes below.

## Bug and risk log
| # | Problem | Type | Fix | Where |
|---|---|---|---|---|
| 1 | A student could request the same book twice | Technical | `UNIQUE (book_id, university_id)` plus a clear message | `database.sql`, `requests.php` |
| 2 | Deleting a book with requests could fail or leave orphan requests | Technical | Foreign key with `ON DELETE CASCADE` | `database.sql` |
| 3 | An accepted book could still be requested | Technical | Accepting rejects other pending requests and marks the book Exchanged | `requests.php` |
| 4 | Fields with only spaces were accepted | Technical | Inputs trimmed on the server; empty values rejected | `config.php`, `requests.php` |
| 5 | XSS and SQL injection risk from user input | Technical | Prepared statements everywhere; output escaped with `htmlspecialchars` | `config.php` |
| 6 | Tight two-week timeline with dependent tasks | Administrative | Trello board, check-ins every two days, testing as soon as each function was ready | Process |
