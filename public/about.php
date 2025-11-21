<?php
// about.php — content only; head/body are provided by header.php
?>

<main class="container">
    <section class="about-hero">
        <h1>About Me</h1>
        <p class="about-tagline">Artist | Illustrator | Digital Creator</p>
    </section>

    <section class="about-content">
        <div class="about-grid">
            <!-- Left: Bio -->
            <article class="about-panel">
                <h2>My Journey</h2>
                <p>
                    I'm a passionate artist blending vaporwave aesthetics with modern illustration. My work explores 
                    themes of nostalgia, technology, and digital culture through a blend of traditional and contemporary techniques.
                </p>
                <p>
                    With over 5 years of experience in digital art and illustration, I've developed a distinctive style 
                    that combines neon colors, retro vibes, and clean linework. My art ranges from personal projects to 
                    commissioned pieces for clients worldwide.
                </p>
                <p>
                    When I'm not creating, you'll find me exploring color theory, experimenting with new tools, or 
                    scrolling through inspirational art. I believe art is a conversation between the creator and the viewer.
                </p>
                <div style="display: flex; justify-content: center; margin-top: 24px;">
                    <img src="../img/ficha.png" alt="Artist Profile Card" style="max-width: 300px; width: 100%; border-radius: 12px; box-shadow: 0 8px 30px rgba(15,25,48,0.6); border: 1px solid rgba(255,255,255,0.1);">
                </div>
            </article>

            <!-- Right: Skills & Info -->
            <article class="about-panel">
                <h2>Skills & Expertise</h2>
                <div class="skills-list">
                    <div class="skill-category">
                        <h3>Digital Art</h3>
                        <ul>
                            <li>Digital Illustration</li>
                            <li>Character Design</li>
                            <li>Concept Art</li>
                            <li>UI/UX Illustration</li>
                        </ul>
                    </div>
                    <div class="skill-category">
                        <h3>Traditional Media</h3>
                        <ul>
                            <li>Oil Painting</li>
                            <li>Acrylic & Watercolor</li>
                            <li>Ink Drawing</li>
                            <li>Pencil & Charcoal</li>
                        </ul>
                    </div>
                    <div class="skill-category">
                        <h3>Tools & Software</h3>
                        <ul>
                            <li>Procreate & Clip Studio Paint</li>
                            <li>Adobe Creative Suite</li>
                            <li>Blender (3D)</li>
                            <li>Krita & Aseprite</li>
                        </ul>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <h2>My Creative Process</h2>
        <div class="process-grid">
            <div class="process-step">
                <div class="step-number">01</div>
                <h3>Concept & Ideation</h3>
                <p>I start with brainstorming and sketching. This phase is all about exploring ideas, mood boards, and visual references to establish the foundation.</p>
            </div>
            <div class="process-step">
                <div class="step-number">02</div>
                <h3>Sketching & Layout</h3>
                <p>Quick rough sketches help me find the composition, perspective, and pose. I iterate until the layout feels right.</p>
            </div>
            <div class="process-step">
                <div class="step-number">03</div>
                <h3>Line Art & Refinement</h3>
                <p>I clean up the sketches, define the lines, and add detail. This is where the piece starts to come to life.</p>
            </div>
            <div class="process-step">
                <div class="step-number">04</div>
                <h3>Coloring & Shading</h3>
                <p>I apply color, create depth with lighting, and build the atmosphere. This is my favorite part where it all comes together.</p>
            </div>
        </div>
    </section>

    <!-- Gallery Highlight -->
    <section class="highlight-section">
        <h2>Featured Works</h2>
        <p class="muted">Check out my gallery for more pieces and commissions</p>
        <div class="cta-buttons">
            <a href="index.php?page=gallery" class="btn primary">View Full Gallery</a>
            <a href="index.php?page=upload" class="btn ghost">Recent Uploads</a>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="contact-cta">
        <h2>Let's Create Together</h2>
        <p>Interested in commissioning artwork or collaborating? I'd love to hear from you!</p>
        <div class="cta-buttons">
            <a href="index.php?page=commissions" class="btn primary">Commission Info</a>
            <a href="mailto:art@example.com" class="btn ghost">Send an Email</a>
        </div>
    </section>
</main>
