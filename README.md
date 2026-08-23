# To-Do App — Core PHP

A minimal task manager built with **plain PHP**, HTML, and CSS. The application does not use a framework or database; tasks are persisted in a local JSON file.

This is **Project 1 of a six-project PHP portfolio**, created to demonstrate core PHP fundamentals before introducing MySQL, PDO, authentication, and advanced MVC patterns.

## Features

- Add new tasks
- Mark tasks as complete or incomplete
- Delete tasks
- Persist tasks in `tasks.json`
- Preserve data across page requests and server restarts
- Escape user-generated output using `htmlspecialchars()`
- Use the Post/Redirect/Get pattern to prevent duplicate form submissions
- Separate storage logic, views, and request handlers
- Use PHP 8+ with no Composer dependencies or JavaScript requirement

## Technologies Used

- PHP 8+
- HTML5
- CSS3
- JSON file storage
- PHP built-in development server

## Project Structure

```text
todo-core-php/
├── index.php       # Displays the task list and add-task form
├── add.php         # Handles task creation
├── toggle.php      # Handles complete/incomplete status changes
├── delete.php      # Handles task deletion
├── functions.php   # Contains task storage and business logic
├── style.css       # Application styles
└── tasks.json      # JSON data store
```

## How to Run Locally

### Prerequisites

Make sure PHP 8 or later is installed on your system.

Check your PHP version:

```bash
php -v
```

### Installation

Clone the repository:

```bash
git clone https://github.com/your-username/todo-core-php.git
```

Open the project directory:

```bash
cd todo-core-php
```

Make sure `tasks.json` contains an empty JSON array:

```json
[]
```

Start PHP's built-in development server:

```bash
php -S localhost:8000
```

Open the application in your browser:

```text
http://localhost:8000
```

To stop the server, press:

```text
Ctrl + C
```

## How It Works

The application uses a simple separation-of-concerns structure:

- `functions.php` contains the logic for loading, saving, adding, toggling, and deleting tasks.
- `index.php` loads the tasks and renders the user interface.
- `add.php`, `toggle.php`, and `delete.php` receive form submissions and call the relevant functions.
- `tasks.json` provides persistent file-based storage.

The general flow for a task update is:

```text
Receive request → Validate input → Load tasks → Modify data → Save tasks → Redirect to index.php
```

## Design Decisions

### Why No Database?

The project deliberately avoids a database to focus on core PHP concepts, including:

- Superglobals such as `$_POST` and `$_SERVER`
- Form handling
- File reading and writing
- JSON encoding and decoding
- Array manipulation
- Request validation
- Output escaping
- HTTP redirects

A later project will replace JSON storage with MySQL and introduce database-based CRUD operations.

### Why Use JSON Instead of Sessions?

Session storage is associated with a browser session and is not suitable for persistent application data. A JSON file remains available across requests and server restarts, making it a simple introduction to persistent storage.

### Why Separate Logic from HTML?

Storage and business logic are kept inside `functions.php`, while `index.php` focuses on rendering HTML. This separation makes the application easier to understand, maintain, and extend.

It also introduces the same separation-of-concerns principle used in larger applications and frameworks.

### Why Use Post/Redirect/Get?

After processing a form submission, the action handlers redirect the user to `index.php`. This prevents the browser from resubmitting the same POST request when the page is refreshed.

## Security Considerations

The project includes basic security practices:

- User-supplied task titles are escaped with `htmlspecialchars()` before being displayed.
- Task IDs are cast to integers before comparison.
- Mutating operations only accept POST requests.
- Server-side validation is used instead of relying only on HTML form validation.
- `exit` is called after redirects to stop further script execution.

Escaping task titles helps prevent stored Cross-Site Scripting attacks, where malicious HTML or JavaScript could otherwise be executed in a user's browser.

## Known Limitations

This project is intentionally small and has several limitations:

- It does not protect against concurrent writes to `tasks.json`.
- Two simultaneous requests could read the same data and overwrite each other's changes.
- There is no user authentication or authorization.
- Anyone who can access the application can modify the task list.
- Input validation is limited to checking that the title is not empty.
- JSON storage is not suitable for large datasets or multiple users.
- ID generation is handled manually instead of by a database.

These limitations will be addressed in later projects using databases, transactions, authentication, and improved application architecture.


## Learning Outcomes

By completing this project, I practiced:

- Building a PHP application without a framework
- Handling HTML form submissions
- Working with PHP superglobals
- Reading and writing JSON files
- Creating reusable PHP functions
- Separating application logic from presentation
- Implementing basic CRUD operations
- Preventing stored XSS through output escaping
- Using the Post/Redirect/Get pattern
- Identifying the limitations of file-based storage

## Future Improvements

Potential improvements for a future version include:

- Add task editing
- Add due dates and priority levels
- Add categories or tags
- Add search and filtering
- Add CSRF protection
- Add authentication and user-specific tasks
- Replace JSON storage with MySQL
- Add automated tests
- Introduce a router and MVC structure

## Author

**Your Name**

- GitHub: [velans-tech](https://github.com/velans-tech)
- LinkedIn: [Velan S](https://www.linkedin.com/in/thevelans)