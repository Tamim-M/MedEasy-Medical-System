# MedEasy | Medical Distribution System

A PHP-driven distribution management system designed to handle inventory tracking, donor contributions, and recipient requests. Built specifically for XAMPP environments with a focus on modular backend logic and relational data management.

## Tech Stack
* **Language:** PHP 8.x
* **Frontend:** HTML5, CSS3, JavaScript
* **Database:** MySQL (Relational)
* **Server:** Apache (XAMPP)
* **Workflow:** Git / Version Control

## Core Functionality
* **Admin Dashboard:** Centralized management of medical stock and system requests.
* **Donor Portal:** Interface for contributors to add medicine and track status.
* **Recipient Tracking:** System for recipients to browse inventory and track request fulfillment.
* **Inventory Logic:** Automated tracking of medical stock levels and request processing.
* **Authentication:** Server-side session management for secure login and logout.

## Installation & Local Setup

### 1. Environment Requirements
* XAMPP installed on C:/ drive.
* PHP 7.4 or higher.

### 2. Database Configuration
* Create a database named `medeasy` in **phpMyAdmin**.
* Import `medeasy_db.sql` to generate the required table structures.

### 3. Directory Setup
```bash
# Clone the project into your htdocs folder
cd C:/xampp/htdocs
git clone https://github.com/Tamim-M/MedEasy-Medical-System.git
```

### **4. Access**
Navigate to http://localhost/medeasy in your browser.

## Repository Structure
* **Backend:** `admin_dashboard.php`, `login_process.php`, `db_connect.php`, `process_request.php`
* **Frontend:** `home.html`, `login.html`, `style.css`, `main.js`
* **Modules:** Recipient tracking, Donor dashboards, and Inventory browsing scripts
* **Database:** `medeasy_db.sql` (Core schema)
