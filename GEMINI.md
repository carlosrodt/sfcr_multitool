# SFCR-multitool WordPress Plugin

## Project Overview

SFCR-multitool is a multifunctional WordPress plugin designed to customize, secure, and optimize a WordPress site. It provides a variety of tools and features to enhance the functionality and performance of a WordPress installation.

## Project Structure

The project is organized as follows:

- `SFCR-multitool.php`: The main plugin file that handles initialization, activation, and deactivation.
- `readme.txt`: The official WordPress plugin readme file with details about features, installation, and changelog.
- `assets/`: Contains CSS and JavaScript files for the admin area.
- `includes/`: Contains the core PHP functions of the plugin.
  - `admin/`: Functions related to the WordPress admin area.
- `templates/`: Contains any template files used by the plugin.

## Getting Started

To install and use the plugin, follow these steps:

1.  Upload the `SFCR-multitool` folder to the `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  Go to 'SFCR Multitool' in the administration menu to configure the options.

## Key Features

- **Security Headers**:
  - Enable HTTP Strict Transport Security (HSTS)
  - Enable X-Frame-Options
  - Enable X-XSS-Protection
  - Enable X-Content-Type-Options
  - Enable Referrer-Policy
  - Enable Feature-Policy
  - Enable Content-Security-Policy (CSP)

**Each section goes in its own administrative submenu**

- **Login Page Customization**:
  - Customize the login page logo with image from media gallery.
  - Add custom CSS and messages to the login page.
  
- **User and Admin Experience**:
  - Hide update notifications for non-administrators.
  - Add custom widgets to the dashboard.
  - Modify the admin footer.
  - Add links to the admin bar and remove the backend admin bar WordPress logo.

- **Security Enhancements**:
  - Disable XML-RPC.
  - Disable the REST API for non-authenticated users.
  - Disable the file editor.
  
- **Performance Optimization**:
  - Remove the WordPress version number from forntend and backend.
  - Remove query strings from static resources.
  - Control the Heartbeat API.
  - Clean up the WordPress header.
  - Disable self-pingbacks.
  - obfuscate installed plugins.

