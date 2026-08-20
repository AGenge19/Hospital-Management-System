# Hospital Appointment and Patient Management System

A full-stack web application developed to manage hospital appointments, patient records, doctor schedules, and administrative accounts.

This project was created as part of my **Diploma in Systems Development (HPXS302)** and gave me the opportunity to apply the Software Development Life Cycle (SDLC) from planning and system design through to development and testing.

## About the Project

The system was designed to provide a simple way for hospital staff to manage patient and appointment information.

As part of the development process, I worked through:

* Requirements analysis
* UML and Data Flow Diagrams (DFD)
* Entity Relationship Diagrams (ERD)
* Database normalization to **3NF**
* UI wireframing
* Frontend and backend development
* Client-side and server-side validation

## Features

* Patient record management
* Appointment booking, viewing, updating, and cancellation
* Doctor schedule management
* Admin login and account creation
* CRUD functionality
* Client-side and server-side form validation
* Relational MySQL database

## Tech Stack

* **PHP** — backend development and database operations
* **MySQL** — relational database
* **HTML5 & CSS** — interface and styling
* **JavaScript** — client-side validation and application logic
* **UML, DFD & ERD** — system and database design

## Project Structure

```text
Hospital-Appointment-and-Patient-Management-System/
│
├── HTML5Forms/       # Login and scheduling forms
├── JavaScript/       # Client-side validation and logic
├── PHPDatabase/      # CRUD and database operations
└── dbCon.php         # Database connection
```

## What This Project Taught Me

This project helped me understand how the different stages of software development connect — from identifying requirements and designing a system to building the database and implementing the final application.

It also strengthened my understanding of **PHP, MySQL, CRUD operations, database design, validation, and software development practices**.

## Running the Project Locally

### Prerequisites

* PHP
* MySQL
* AMPPS, XAMPP, or a similar local PHP server
* A modern web browser

### Installation

1. Clone the repository:

```bash
git clone https://github.com/AGenge19/Hospital-Management-System
```

2. Place the project inside your local server's web root, such as:

```text
AMPPS/www/
```

3. Start **Apache** and **MySQL**.

4. Create/import the required MySQL database.

5. Update the database settings in `dbCon.php`.

6. Open the project through your local server.

## Note
This project was created for **academic and portfolio purposes**. The repository uses placeholder database credentials and is not intended for production deployment without additional security and testing.
