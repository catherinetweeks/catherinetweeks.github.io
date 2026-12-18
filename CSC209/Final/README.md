# Draw Online! 
## Overview
Draw Online! Is a web app that allows you to create and save drawings on your own account. It utilizes Javascript, PHP, HTML, and CSS. A user manual for this website is found on the about section of the entry page.

## How it Meets Each Technical Requirement
  -  It is a full web app with html, css, JavaScript, and PHP. It works with both json formatted files, and saving pngs in a directory. 
  - It allows users to login and register, and it has an admin site when logged into with admin credentials ("admin" and "admin" for username and password).
  - It stores data for each user: on top of saving users' usernames and passwords into a JSON, it also saves the user's drawings. Users can create new drawings and save them to the server, and also delete them from the server.
  - The web pages change via interactivity, particularly the drawing canvas page itself. The main page also greets the user based off their username.
  - One feature or optional topic that I researched and integerated is session variables to create the login system. 
  - All code that I referenced is cited on the About page.
  - It includes JavaScript graphics via the drawing canvas page: users can draw their own images thanks to JavaScript.
  - It has many interactive features specifically on the login and register page as well as the gallery and drawing canvas pages.
  - The code is organized into folders and documented via this ReadMe as well as comments within the code explaining what each line does.
  - I fulfill the creative requirements by making a web app with a purpose/theme, creatively integrating technical requirements such as JavaScript graphics, and by using CSS styling to make it look appealing.

## How to Set Up Draw Online! Locally
1. To set up this web application locally, firstly MAMP must be installed and the project folder must be put into the htdocs folder within your local MAMP folder. 
2. Open your browser and enter this link: http://localhost:8888/catherinetweeks.github.io/CSC209/Final/entry.html

## File Organization
Made with the help of this [website!](https://utilitycove.com/tools/folder-structure-generator)
```
📂 Final
├── 📁 admin
|   ├── 📄 admin.html.php
├── 📁 css
|   ├── 📄 style.css
├── 📁 images
|   ├── 📄 paper.jpeg      ← background texture for entire website
├── 📁 js
|   ├── 📄 draw.js         ← javascript code that allows user to draw on canvas
│   ├── 📂 php
│   │   ├── 📂 functions   ← files containing single php functions
│   │   │   ├── 📄 checkUsername.php
│   │   │   └── 📄 validateUser.php
│   │   ├── 📄 authenticateUser.php
│   │   ├── 📄 createUser.php
│   │   ├── 📄 delete.php
│   │   └── 📄 saveDrawing.php
├── 📄 about.html
├── 📄 draw.html.php       ← drawing page
├── 📄 entry.html          ← starting page
├── 📄 login.html.php
├── 📄 logout.html.php
├── 📄 main.html.php       ← user's main page that displays their gallery
├── 📄 README.md           ← this file!
└── 📄 register.html.php
```