# Demo Theme for Stone Countertop Fabricator

This is a custom WordPress theme built for a U.S.-based stone countertop fabricator and installer. The theme is designed to be functional, responsive, and professional, meeting the requirements of the project assessment.

## Features

The theme includes a 3-page website structure with the following key features:

### 1. Custom Post Type: Services

To manage the company's services, a custom post type (CPT) named "Services" has been created.

- **Backend Management:** Services can be easily added, edited, and removed from the WordPress admin dashboard under the "Services" menu.
- **Fields:** Each service includes a **Title**, a **Description** (using the main content editor), and a **Featured Image**.
- **Featured Services:** A custom field is available to mark a service as "featured," which will display it on the homepage.

### 2. Page Templates

The theme includes three custom page templates:

#### Homepage (`template/home-tpl.php`)

The homepage is fully dynamic and includes the following sections:

- **Hero Banner:** A full-width banner with a background image and a prominent tagline.
- **Company Intro:** A section for a brief introduction to the company.
- **Featured Services:** An overview of featured services, which are loaded asynchronously via **AJAX** for improved performance. This section displays a loading animation while the services are being fetched.
- **Call-to-Action (CTA):** A CTA button that encourages users to "Request a Free Estimate" and links directly to the Contact Us page.

#### Services Page (`template/services-tpl.php`)

The services page displays all the services available.

- **Dynamic Content:** All services are fetched from the "Services" custom post type and displayed in a modern card-based grid layout.
- **AJAX Loading:** The services are loaded asynchronously via **AJAX** to enhance the user experience.

#### Contact Page (`template/contact-tpl.php`)

The contact page features a professional and easy-to-use contact form.

- **Contact Form:** The form includes fields for **Name**, **Email**, **Phone**, and a **Message**.
- **Form Handling:** The form is powered by the **WPForms** plugin, which handles:
  - **Database Storage:** All form submissions are automatically saved to the database.
  - **Email Notifications:** An email notification is triggered upon each successful form submission.

### 3. Responsive Design

The theme is fully responsive and has been optimized for a seamless experience across all devices, including desktops, tablets, and mobile phones. All sections and layouts have been built with a mobile-first approach.

## Dependencies

To ensure full functionality, the following plugins are required:

- **WPForms:** Used for the contact form on the Contact Us page. It handles form submissions, database storage, and email notifications.
- **Advanced Custom Fields (ACF) (Recommended):** The homepage template is designed to be used with ACF for easy management of the hero, intro, and CTA sections. While the theme can be adapted, ACF is recommended for the intended experience.

## Configuration

### Email Delivery

The theme relies on the WPForms plugin for form submissions. To ensure email notifications are delivered reliably, it's recommended to configure an SMTP plugin (e.g., WP Mail SMTP).

- **Current Setup:** I have implemented email notifications using an SMTP plugin configured with a Gmail account, which is currently functioning correctly. I was unable to use dedicated services like Mailtrap or SendGrid due to domain verification constraints. My current hosting environment (a free subdomain) does not permit the addition of the custom DNS records required by those providers.

- **Recommended Setup (with a verified domain):** By utilizing a Mailtrap or SendGrid API key associated with a verified domain, you can configure the WP Mail SMTP plugin. This configuration ensures that email services function correctly on your current hosting environment.
