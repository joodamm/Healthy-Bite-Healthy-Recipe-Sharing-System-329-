# Healthy Bites — Healthy Recipe Sharing System (329 تم)

🌐 **Live Demo:** [https://healthybite.xo.je/](https://healthybite.xo.je/)

## 📝 Project Overview
This is a dynamic, data-driven web application designed to allow users to share and interact with healthy recipes, while providing administrators with advanced content moderation capabilities. The project seamlessly integrates a responsive frontend with a secure PHP backend and asynchronous jQuery AJAX features.

---

## 🎯 My Personal Contributions & Responsibilities
While this is a collaborative group project, my development focus and core responsibilities were centered on building and securing the following critical components:

### 1. Unified Authentication Gateway (`login.php` & `user_gateway.php`)
* **Features Built:** Developed the complete user and admin login interface, processing secure data traffic through POST methods.
* **Security & Session Logic:** Integrated session persistence (`$_SESSION`) to handle dynamic user routing and implemented password verification mechanisms using cryptographic hashing (`passwordhashing.php`).

### 2. Comprehensive Admin Dashboard (`admin_page.php` & `handle_action.php`)
* **Features Built:** Programmed the entire backend administrative layout to manage system reports and user blacklists.
* **AJAX Integration:** Implemented non-reloading jQuery AJAX requests to allow administrators to dismiss reports or block users instantly, optimizing user experience through seamless HTML DOM table row removal.

---

## 🛠️ Complete Project File Structure & Hierarchy
Below is the full file mapping of the deployed application:

* 🔐 **Authentication:** `login.php`, `signup.php`, `signup_process.php`, `logout.php`, `user_gateway.php`, `passwordhashing.php`
* 🖥️ **Dashboards:** `admin_page.php`, `user_page.php`, `myRecipe.php`
* 🍳 **Recipe Operations:** `view_recipe.php`, `addRecipe.php`, `addRecipe_action.php`, `editRecipe.php`, `updateRecipe_action.php`, `deleteRecipe.php`
* 💬 **Interactions:** `add_comment.php`, `like_action.php`, `report_action.php`, `favourite_action.php`, `filter_recipes.php`, `remove_favourite_ajax.php`
* ⚙️ **Core & Styles:** `db.php` (Database Connector), `handle_action.php` (Admin AJAX Handler), `style.css`

---

## 🚀 Key Technical Highlights
* **Asynchronous UX:** Fully integrated jQuery AJAX across forms to ensure pages do not reload during interactions.
* **Cascade Deletion:** Implemented back-end logic where blocking a user automatically clears their relational assets (recipes, files, comments) to maintain database integrity.
