# Divith M — Programming Assignments

This project contains both programming assignments using the details from the supplied resume PDF.

## Included pages
- `index.html` — portfolio home page
- `resume.html` — resume page (includes Print / Save as PDF)
- `biodata.html` — bio-data page
- `registration.html` — online registration form
- `submit.php` — validates POST data and displays a styled confirmation page
- `assets/style.css`, `assets/script.js` — shared styling and JavaScript

## Assignment 1: Host the multi-page Resume + Bio-data website
GitHub Pages supports static HTML/CSS/JavaScript:
1. Create a GitHub repository, for example `programming-assignments`.
2. Upload `index.html`, `resume.html`, `biodata.html`, and the `assets` folder.
3. In the repository, open **Settings → Pages**.
4. Under **Build and deployment**, choose **Deploy from a branch**, select `main` and `/ (root)`, then Save.
5. Wait for the published URL shown in the Pages section. Test Home, Resume and Bio-data links.

You may also upload `registration.html` as a static page, but PHP will not execute on GitHub Pages.

## Assignment 2: Run the PHP registration form
**Important:** GitHub Pages does not run PHP. Host this same project on a PHP-enabled web host (or run it locally with XAMPP).
1. For local demonstration, install XAMPP and copy the whole project folder into `xampp/htdocs/`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open `http://localhost/divith_programming_assignments/registration.html`.
4. Fill the form and submit. `submit.php` validates the data and displays a styled confirmation page.
5. For cloud hosting, upload the project to a PHP-enabled hosting provider that supports PHP. Use that host's public URL for the registration form.

The form does not save data to a database; it validates the submission and displays the submitted values, which meets the stated display requirement. Output is escaped in PHP to reduce HTML/script injection risk.

## Before submission
- Check the phone number, email and LinkedIn link.
- Replace any personal detail if it changes.
- Test all links and form fields.
- Keep the GitHub Pages URL and PHP-hosted URL ready for the internal demonstration.
