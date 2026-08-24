<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>John Developer - Full Stack Software Developer Portfolio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-dark: #0f0f1e;
            --secondary-dark: #1a1a2e;
            --accent-blue: #00d4ff;
            --accent-purple: #7c3aed;
            --accent-pink: #ec4899;
            --text-light: #e0e0e0;
            --text-muted: #a0a0a0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #1a0f2e 100%);
            color: var(--text-light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Navigation */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(15, 15, 30, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 212, 255, 0.1);
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        nav a:hover {
            color: var(--accent-blue);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-blue), var(--accent-purple));
            transition: width 0.3s ease;
        }

        nav a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4rem;
            margin-top: 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            max-width: 600px;
            z-index: 2;
        }

        .hero h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
            line-height: 1.2;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .hero-description {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 3rem;
            line-height: 1.8;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 12px 30px;
            border: 2px solid var(--accent-blue);
            background: transparent;
            color: var(--accent-blue);
            text-decoration: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            font-size: 1rem;
        }

        .btn:hover {
            background: var(--accent-blue);
            color: var(--primary-dark);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.4);
        }

        .btn-secondary {
            border-color: var(--accent-purple);
            color: var(--accent-purple);
        }

        .btn-secondary:hover {
            background: var(--accent-purple);
            color: white;
            box-shadow: 0 0 20px rgba(124, 58, 237, 0.4);
        }

        /* Hero Decoration */
        .hero-decoration {
            position: absolute;
            right: -100px;
            top: 50%;
            transform: translateY(-50%);
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 212, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 1;
        }

        /* Section Styles */
        section {
            padding: 6rem 4rem;
            position: relative;
            z-index: 2;
        }

        .section-title {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 4rem;
            max-width: 600px;
        }

        /* Skills Section */
        .skills-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .skill-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(124, 58, 237, 0.05));
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid rgba(0, 212, 255, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .skill-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-blue);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.15);
        }

        .skill-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .skill-card h3 {
            color: var(--accent-blue);
            margin-bottom: 0.5rem;
        }

        .skill-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* Projects Section */
        .projects-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .project-card {
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(236, 72, 153, 0.05));
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(236, 72, 153, 0.2);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .project-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent-pink);
            box-shadow: 0 20px 40px rgba(236, 72, 153, 0.2);
        }

        .project-header {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            opacity: 0.8;
        }

        .project-content {
            padding: 2rem;
        }

        .project-content h3 {
            color: var(--accent-blue);
            margin-bottom: 0.5rem;
        }

        .project-content p {
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .project-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .tag {
            background: rgba(0, 212, 255, 0.1);
            color: var(--accent-blue);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            border: 1px solid rgba(0, 212, 255, 0.3);
        }

        /* About Section */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text h3 {
            color: var(--accent-blue);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .about-text p {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .experience-list {
            list-style: none;
        }

        .experience-item {
            margin-bottom: 2rem;
            padding-left: 2rem;
            position: relative;
        }

        .experience-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            width: 12px;
            height: 12px;
            background: var(--accent-blue);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.5);
        }

        .experience-item strong {
            color: var(--accent-blue);
        }

        /* Contact Section */
        .contact-content {
            text-align: center;
        }

        .contact-links {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .contact-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--text-light);
            text-decoration: none;
            padding: 1rem 2rem;
            background: rgba(26, 26, 46, 0.8);
            border-radius: 10px;
            border: 1px solid rgba(0, 212, 255, 0.1);
            transition: all 0.3s ease;
        }

        .contact-link:hover {
            border-color: var(--accent-blue);
            background: rgba(0, 212, 255, 0.05);
        }

        .contact-icon {
            font-size: 1.5rem;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 2rem;
            color: var(--text-muted);
            border-top: 1px solid rgba(0, 212, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav ul {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .hero {
                padding: 0 2rem;
                text-align: center;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero-decoration {
                display: none;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            section {
                padding: 4rem 2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .contact-links {
                flex-direction: column;
                align-items: stretch;
            }

            .contact-link {
                justify-content: center;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content {
            animation: fadeInUp 0.8s ease-out;
        }

        .skill-card {
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
        }

        .skill-card:nth-child(1) { animation-delay: 0.1s; }
        .skill-card:nth-child(2) { animation-delay: 0.2s; }
        .skill-card:nth-child(3) { animation-delay: 0.3s; }
        .skill-card:nth-child(4) { animation-delay: 0.4s; }

        .project-card {
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: both;
        }

        .project-card:nth-child(1) { animation-delay: 0.1s; }
        .project-card:nth-child(2) { animation-delay: 0.2s; }
        .project-card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="logo">DEV</div>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Software Developer</h1>
            <p class="hero-subtitle">Full Stack | Cloud | AI/ML</p>
            <p class="hero-description">
                I build scalable, elegant solutions that solve real-world problems. Passionate about clean code, innovative design, and creating digital experiences that matter.
            </p>
            <div class="cta-buttons">
                <a href="#projects" class="btn">View My Work</a>
                <a href="#contact" class="btn btn-secondary">Get In Touch</a>
            </div>
        </div>
        <div class="hero-decoration"></div>
    </section>

    <!-- Skills Section -->
    <section id="skills">
        <h2 class="section-title">Skills & Expertise</h2>
        <p class="section-subtitle">Technologies and tools I work with to bring ideas to life</p>
        
        <div class="skills-container">
            <div class="skill-card">
                <div class="skill-icon">💻</div>
                <h3>Frontend</h3>
                <p>React, Vue.js, HTML5, CSS3, JavaScript, Responsive Design</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">⚙️</div>
                <h3>Backend</h3>
                <p>Node.js, Python, PHP, Express, Django, RESTful APIs</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">🗄️</div>
                <h3>Databases</h3>
                <p>PostgreSQL, MongoDB, MySQL, Firebase, Redis</p>
            </div>
            <div class="skill-card">
                <div class="skill-icon">☁️</div>
                <h3>Cloud & DevOps</h3>
                <p>AWS, Docker, Git, CI/CD, Linux, Deployment</p>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects">
        <h2 class="section-title">Featured Projects</h2>
        <p class="section-subtitle">Showcasing my recent work and technical expertise</p>
        
        <div class="projects-container">
            <div class="project-card">
                <div class="project-header">🚀</div>
                <div class="project-content">
                    <h3>E-Commerce Platform</h3>
                    <p>Full-stack MERN application with payment integration, real-time inventory management, and admin dashboard.</p>
                    <div class="project-tags">
                        <span class="tag">React</span>
                        <span class="tag">Node.js</span>
                        <span class="tag">MongoDB</span>
                    </div>
                </div>
            </div>

            <div class="project-card">
                <div class="project-header">🤖</div>
                <div class="project-content">
                    <h3>AI Chat Application</h3>
                    <p>Real-time chat platform with AI-powered responses, WebSocket integration, and machine learning capabilities.</p>
                    <div class="project-tags">
                        <span class="tag">Python</span>
                        <span class="tag">FastAPI</span>
                        <span class="tag">React</span>
                    </div>
                </div>
            </div>

            <div class="project-card">
                <div class="project-header">📊</div>
                <div class="project-content">
                    <h3>Analytics Dashboard</h3>
                    <p>Data visualization platform with real-time metrics, customizable widgets, and advanced filtering options.</p>
                    <div class="project-tags">
                        <span class="tag">Vue.js</span>
                        <span class="tag">D3.js</span>
                        <span class="tag">PostgreSQL</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <h2 class="section-title">About Me</h2>
        
        <div class="about-content">
            <div class="about-text">
                <h3>Who I Am</h3>
                <p>
                    I'm a passionate full-stack developer with 5+ years of experience building web applications that users love. I believe in writing clean, maintainable code and staying on top of the latest industry trends.
                </p>
                <p>
                    When I'm not coding, you'll find me contributing to open-source projects, writing technical blog posts, or exploring new technologies. I'm always excited about solving complex problems and collaborating with talented teams.
                </p>

                <h3 style="margin-top: 2rem;">Experience</h3>
                <ul class="experience-list">
                    <li class="experience-item">
                        <strong>Senior Developer</strong> at Tech Startup (2023 - Present)<br>
                        <span style="color: var(--text-muted); font-size: 0.9rem;">Led development of microservices architecture serving 500K+ users</span>
                    </li>
                    <li class="experience-item">
                        <strong>Full Stack Developer</strong> at Digital Agency (2021 - 2023)<br>
                        <span style="color: var(--text-muted); font-size: 0.9rem;">Built responsive web applications for Fortune 500 clients</span>
                    </li>
                    <li class="experience-item">
                        <strong>Junior Developer</strong> at Web Solutions (2019 - 2021)<br>
                        <span style="color: var(--text-muted); font-size: 0.9rem;">Developed and maintained client websites and applications</span>
                    </li>
                </ul>
            </div>

            <div>
                <div style="background: linear-gradient(135deg, rgba(0, 212, 255, 0.2), rgba(124, 58, 237, 0.2)); border-radius: 15px; padding: 2rem; border: 1px solid rgba(0, 212, 255, 0.1); min-height: 300px; display: flex; align-items: center; justify-content: center;">
                    <div style="text-align: center;">
                        <div style="font-size: 4rem; margin-bottom: 1rem;">👨‍💻</div>
                        <p style="color: var(--text-muted);">Your profile image or additional content goes here</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <h2 class="section-title">Let's Work Together</h2>
        <p class="section-subtitle">Have a project in mind? I'd love to hear about it</p>
        
        <div class="contact-content">
            <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Whether you're looking for a developer for your startup, need consulting services, or just want to grab a coffee and chat about tech, feel free to reach out!
            </p>

            <div class="contact-links">
                <a href="mailto:your.email@example.com" class="contact-link">
                    <span class="contact-icon">✉️</span>
                    <span>Email</span>
                </a>
                <a href="https://linkedin.com/in/yourprofile" target="_blank" class="contact-link">
                    <span class="contact-icon">🔗</span>
                    <span>LinkedIn</span>
                </a>
                <a href="https://github.com/yourprofile" target="_blank" class="contact-link">
                    <span class="contact-icon">🐙</span>
                    <span>GitHub</span>
                </a>
                <a href="https://twitter.com/yourprofile" target="_blank" class="contact-link">
                    <span class="contact-icon">𝕏</span>
                    <span>Twitter</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Your Name. All rights reserved. | Crafted with passion and code.</p>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add active class to nav links on scroll
        window.addEventListener('scroll', () => {
            let current = '';
            const sections = document.querySelectorAll('section');
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= sectionTop - 200) {
                    current = section.getAttribute('id');
                }
            });

            document.querySelectorAll('nav a').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').slice(1) === current) {
                    link.style.color = 'var(--accent-blue)';
                } else {
                    link.style.color = 'var(--text-light)';
                }
            });
        });
    </script>
</body>
</html>
