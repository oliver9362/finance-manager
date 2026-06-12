# Finance Manager

A web-based personal finance tracker built with PHP and JSON file storage. Users can register, log transactions, categorise spending, and view an expense breakdown chart.

## Features

- User registration and login with password hashing
- Add income and expense transactions with categories and currency
- Dashboard with a pie chart showing expenses by category
- Manage and edit custom categories
- Account settings (name, email, preferred currency)

## Tech Stack

- **Backend:** PHP
- **Storage:** JSON flat files
- **Frontend:** HTML, CSS (Bootstrap), JavaScript (Chart.js)

## Getting Started

### Requirements

- PHP 7.4+ (or a local server like XAMPP / UniServerZ)

### Setup

1. Clone the repository:
   ```bash
   git clone https://github.com/your-username/cw2.git
   ```

2. Place the `cw2` folder inside your web server's root directory (e.g. `www/` for UniServerZ, `htdocs/` for XAMPP).

3. Open your browser and navigate to:
   ```
   http://localhost/cw2/
   ```

4. Register a new account or use the demo credentials:
   - **Email:** `demo@example.com`
   - **Password:** *(register your own — the demo account's password is not published)*

## Project Structure

```
cw2/
├── index.php           # Landing page
├── app/
│   ├── master.php      # Page template class
│   ├── data.php        # JSON data access layer
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php   # Transactions report & chart
│   ├── account.php
│   ├── newTransaction.php
│   ├── newCategory.php
│   └── logout.php
├── css/
├── img/
└── data/json/          # Flat-file data storage
```

## Notes

- Data is stored in `data/json/` as plain JSON files — no database required.
- This project was built as a university coursework submission.
