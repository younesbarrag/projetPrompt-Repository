#  Prompt Repository System

A professional Web Application built with **PHP (PDO)** and **MySQL** to manage and share AI Prompts. The system features a secure authentication system with role-based access control (Admin & Developer).

--------------------

##  Key Features

###  User Roles & Permissions
- **Admin Dashboard:**
    - View global statistics (Total Users, Prompts, Categories).
    - Identify the **Top Contributor** (User with most prompts).
    - Full CRUD operations (Create, Read, Update, Delete) on all prompts and categories.
- **Developer Dashboard:**
    - Browse all shared prompts in a modern Card View.
    - **Personal Management:** Developers can only **Edit** or **Delete** the prompts they created themselves.
    - Search functionality to find specific prompts.

###  Modern UI/UX
- Fully responsive design using **Bootstrap 5**.
- Custom **Global CSS** system for a consistent look across all modules.
- Interactive statistics cards with color gradients.

--------------------

##  Project Structure

```text
Prompt Repository/
├── admin/            # Admin specific dashboards & category management
├── authr/            # Authentication (Login, Register, Logout)
├── css/              # Global Design System (style.css)
├── projectphpp/      # Developer Portal (dashborddev.php)
├── prompts/          # CRUD Operations (Create, Edit, Delete, List, Search)
├── db3.php           # PDO Database Connection
└── index.php         # Smart Routing Logic