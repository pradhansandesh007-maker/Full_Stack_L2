<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="EduSphere is a student learning resource platform with courses, tutorials and study materials.">
  <title>EduSphere | Student Learning Hub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header" id="home">
    <div class="container header-inner">
      <a class="brand" href="#home" aria-label="EduSphere home">
        <span class="brand-mark">E</span>
        <span>Edu<span class="brand-accent">Sphere</span></span>
      </a>

      <nav class="main-nav" aria-label="Main navigation">
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#courses">Courses</a>
        <a href="#media">Media Library</a>
        <a href="#about">About</a>
      </nav>
      <a class="header-button" href="#resources">Explore resources <span aria-hidden="true">↗</span></a>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-dot"></span> YOUR LEARNING SPACE</p>
          <h1>Learn something<br><span>new every day.</span></h1>
          <p class="hero-description">A simple place to discover study materials, explore useful courses and build skills for your future.</p>
          <div class="hero-actions">
            <a class="button button-primary" href="#resources">Explore resources <span aria-hidden="true">→</span></a>
            <a class="text-link" href="#courses">Browse courses</a>
          </div>
          <div class="hero-note">
            <div class="avatar-stack" aria-hidden="true"><span> S </span><span> A </span><span> R </span></div>
            <p><strong>Keep learning, keep growing.</strong><br><small>Resources for curious students.</small></p>
          </div>
        </div>
        <figure class="hero-figure">
          <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1100&q=85" alt="University students studying together around a table with laptops and notebooks">
          <figcaption>Good ideas grow when we learn together.</figcaption>
          <div class="floating-card">
            <span class="floating-icon">✦</span>
            <span><strong>Study smarter</strong><small>One resource at a time</small></span>
          </div>
        </figure>
      </div>
    </section>

    <section class="quick-stats" aria-label="Platform highlights">
      <div class="container stats-grid">
        <div><strong>05</strong><span>Learning categories</span></div>
        <div><strong>24/7</strong><span>Learn at your pace</span></div>
        <div><strong>100%</strong><span>Curiosity encouraged</span></div>
      </div>
    </section>

    <div class="container page-layout">
      <div class="main-column">
        <section class="section-block" id="resources">
          <div class="section-heading">
            <div>
              <p class="eyebrow">START EXPLORING</p>
              <h2>Popular learning resources</h2>
              <p class="section-intro">Choose a topic and start strengthening your knowledge.</p>
            </div>
            <a class="view-link" href="#courses">View courses <span aria-hidden="true">→</span></a>
          </div>

          <div class="resource-grid">
            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=700&q=80" alt="Laptop displaying lines of code on a desk">
              <div class="card-content">
                <span class="tag tag-blue">WEB DEVELOPMENT</span>
                <h3>HTML Fundamentals</h3>
                <p>Learn page structure, semantic elements, links, forms and accessible content.</p>
                <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Structuring_content" target="_blank" rel="noopener">Start learning ↗</a>
              </div>
            </article>

            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1504639725590-34d0984388bd?auto=format&fit=crop&w=700&q=80" alt="Computer screen showing colourful programming code">
              <div class="card-content">
                <span class="tag tag-purple">WEB DESIGN</span>
                <h3>CSS Essentials</h3>
                <p>Explore selectors, typography, colours, Flexbox, Grid and responsive design.</p>
                <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Styling_basics" target="_blank" rel="noopener">Start learning ↗</a>
              </div>
            </article>

            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=700&q=80" alt="Programming code on a laptop screen">
              <div class="card-content">
                <span class="tag tag-green">PROGRAMMING</span>
                <h3>Python for Beginners</h3>
                <p>Understand variables, data types, conditions, loops and functions.</p>
                <a href="https://docs.python.org/3/tutorial/" target="_blank" rel="noopener">Start learning ↗</a>
              </div>
            </article>

            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=700&q=80" alt="Laptop and notebook prepared for a programming study session">
              <div class="card-content">
                <span class="tag tag-orange">PROGRAMMING</span>
                <h3>Java Basics</h3>
                <p>Get familiar with Java syntax, classes, objects and object-oriented programming.</p>
                <a href="https://dev.java/learn/" target="_blank" rel="noopener">Start learning ↗</a>
              </div>
            </article>

            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=700&q=80" alt="Server equipment in a data centre">
              <div class="card-content">
                <span class="tag tag-pink">DATABASE</span>
                <h3>Database & SQL</h3>
                <p>Learn how to organise data and use SQL to retrieve and manage information.</p>
                <a href="https://www.w3schools.com/sql/" target="_blank" rel="noopener">Start learning ↗</a>
              </div>
            </article>

            <article class="resource-card">
              <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80" alt="Notebook, laptop and notes arranged on a study desk">
              <div class="card-content">
                <span class="tag tag-yellow">STUDY SKILLS</span>
                <h3>Effective Study Habits</h3>
                <p>Discover practical ways to plan study time, take notes and prepare for exams.</p>
                <a href="https://www.open.edu/openlearn/education-development" target="_blank" rel="noopener">Explore tips ↗</a>
              </div>
            </article>
          </div>
        </section>

        <section class="section-block courses-section" id="courses">
          <div class="section-heading">
            <div>
              <p class="eyebrow">BUILD YOUR SKILLS</p>
              <h2>Suggested study pathway</h2>
              <p class="section-intro">A simple sequence to help you get started with web development.</p>
            </div>
          </div>
          <div class="pathway">
            <article class="pathway-item">
              <span class="step-number">01</span>
              <div><h3>Understand HTML</h3><p>Build the structure and meaning of a webpage.</p></div>
              <span class="step-time">Beginner</span>
            </article>
            <article class="pathway-item">
              <span class="step-number">02</span>
              <div><h3>Style with CSS</h3><p>Make pages attractive with layouts, colours and spacing.</p></div>
              <span class="step-time">Beginner</span>
            </article>
            <article class="pathway-item">
              <span class="step-number">03</span>
              <div><h3>Make it responsive</h3><p>Use Flexbox, Grid and media queries for every screen.</p></div>
              <span class="step-time">Next step</span>
            </article>
          </div>
        </section>

        <section class="section-block media-section" id="media">
          <div class="section-heading">
            <div>
              <p class="eyebrow">LEARN IN DIFFERENT WAYS</p>
              <h2>Multimedia learning</h2>
              <p class="section-intro">Use video and audio as extra ways to explore a topic.</p>
            </div>
          </div>
          <div class="media-grid">
            <article class="media-card">
              <div class="media-card-heading"><span class="media-icon">▶</span><div><h3>Video learning</h3><p>A sample HTML5 video player</p></div></div>
              <video controls preload="metadata" poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80">
                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                Your browser does not support the video element.
              </video>
              <p class="media-caption">Use the controls to play, pause and adjust the video.</p>
            </article>
            <article class="media-card">
              <div class="media-card-heading"><span class="media-icon audio-icon">♫</span><div><h3>Audio learning</h3><p>A sample HTML5 audio player</p></div></div>
              <div class="audio-panel">
                <div class="audio-art">♫</div>
                <div><strong>Study focus audio</strong><small>Audio sample</small></div>
              </div>
              <audio controls preload="none">
                <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
              </audio>
              <p class="media-caption">Listen using the built-in audio controls.</p>
            </article>
          </div>
        </section>
      </div>

      <aside class="sidebar">
        <section class="side-card welcome-card">
          <p class="eyebrow">STUDENT CORNER</p>
          <h2>Make today count.</h2>
          <p>Small, consistent learning steps can lead to big achievements.</p>
          <a href="#study-tips" class="side-link">See study tips ↗</a>
        </section>

        <section class="side-card announcement-card">
          <div class="side-title"><h3>Announcements</h3><span class="live-dot"></span></div>
          <article class="announcement">
            <span class="announcement-date">WEEK 01</span>
            <h4>Welcome to the learning hub</h4>
            <p>Explore the resources and become familiar with the platform.</p>
          </article>
          <article class="announcement">
            <span class="announcement-date">STUDY NOTE</span>
            <h4>Practise a little every day</h4>
            <p>Regular practice helps you remember new concepts.</p>
          </article>
        </section>

        <section class="side-card tips-card" id="study-tips">
          <h3>Quick study tips</h3>
          <ul>
            <li><span>✓</span> Set a clear learning goal.</li>
            <li><span>✓</span> Take short, useful notes.</li>
            <li><span>✓</span> Practise what you learn.</li>
            <li><span>✓</span> Take regular breaks.</li>
          </ul>
        </section>

        <section class="quote-card">
          <span class="quote-mark">“</span>
          <blockquote>Education is the passport to the future.</blockquote>
          <p>Keep learning. Keep moving forward.</p>
        </section>
      </aside>
    </div>

    <section class="bottom-cta" id="about">
      <div class="container cta-inner">
        <div><p class="eyebrow">YOUR NEXT STEP STARTS HERE</p><h2>Stay curious. Keep building.</h2><p>Use the resources, practise your skills and make learning part of your everyday routine.</p></div>
        <a class="button button-light" href="#home">Back to top ↑</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-main">
      <div class="footer-brand">
        <a class="brand brand-footer" href="#home"><span class="brand-mark">E</span><span>Edu<span class="brand-accent">Sphere</span></span></a>
        <p>A student learning resource platform designed to make learning accessible, organised and inspiring.</p>
      </div>
      <div class="footer-links"><h3>Explore</h3><a href="#resources">Resources</a><a href="#courses">Courses</a><a href="#media">Media library</a></div>
      <div class="footer-links"><h3>Useful links</h3><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a><a href="https://www.python.org/doc/" target="_blank" rel="noopener">Python Docs</a></div>
      <div class="footer-links"><h3>About</h3><a href="#about">Our platform</a><a href="mailto:student@example.com">Contact</a></div>
    </div>
    <div class="container footer-bottom"><span>© 2026 EduSphere Student Learning Hub</span><span>Made for learning and discovery.</span></div>
  </footer>
</body>
</html>
