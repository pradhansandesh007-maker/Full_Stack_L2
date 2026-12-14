# EduSphere — Student Learning Resource Platform

A responsive Week 1 workshop project built with HTML5 and CSS3 only.

## Files
- `index.html` — semantic page structure and learning content
- `style.css` — styling, Flexbox, CSS Grid and responsive media queries

## Run locally
1. Extract the ZIP file.
2. Open the `EduSphere` folder in Visual Studio Code.
3. Open `index.html` in a browser, or use the VS Code Live Server extension.

## Multimedia note
The video and audio elements currently use publicly hosted sample media URLs so the controls can be tested without extra files. For your final submission, you can download suitable media that you have permission to use, place it in the `media` folder, and update the `<source src="...">` paths in `index.html`.

The images are loaded from Unsplash URLs and therefore require an internet connection. You may replace them with locally stored images and update the `src` paths.

## Responsive design
The CSS includes tablet, mobile and small-phone media queries. Test at desktop, tablet and mobile widths using your browser's developer tools.

## Deploy to the BIC student server
Open a terminal inside the project folder and run the command provided by your workshop:
`scp -P 50222 -r . YOUR_USERNAME@fullstack.bicnepal.edu.np:~/workshops/week1/`

Replace `YOUR_USERNAME` with your BIC server username. If your tutor has provided a specific destination or username format, follow that instruction.
