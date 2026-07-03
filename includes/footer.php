<?php
/**
 * includes/footer.php
 * Global site footer — 3-column dark footer + chatbot widget
 */
?>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="bg-dark text-light pt-5 pb-3 mt-auto">
    <div class="container-fluid" style="max-width:1480px; margin:0 auto; padding-left:1rem; padding-right:1rem;">
        <div class="row g-4">

            <!-- Column 1: Company Description -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="/AI-Solutions-Website/images/logo.jpg"
                         alt="AI-Solutions"
                         style="height:32px;width:auto;object-fit:contain;border-radius:6px;"
                         loading="lazy">
                    <span class="fw-bold fs-5">AI-Solutions</span>
                </div>
                <p class="text-secondary lh-lg">
                    AI-Solutions is a forward-thinking technology company based in Tinkune,
                    Kathmandu, Nepal. We specialise in AI-powered software development, intelligent
                    virtual assistant services, and rapid prototyping — helping businesses worldwide
                    embrace the future of intelligent automation.
                </p>
                <!-- Social Links -->
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="text-secondary footer-social-link" aria-label="LinkedIn">
                        <i class="bi bi-linkedin fs-5"></i>
                    </a>
                    <a href="#" class="text-secondary footer-social-link" aria-label="Twitter">
                        <i class="bi bi-twitter-x fs-5"></i>
                    </a>
                    <a href="#" class="text-secondary footer-social-link" aria-label="GitHub">
                        <i class="bi bi-github fs-5"></i>
                    </a>
                    <a href="#" class="text-secondary footer-social-link" aria-label="YouTube">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold text-primary mb-3 letter-spacing-1">Quick Links</h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="/AI-Solutions-Website/index.php">
                        <i class="bi bi-chevron-right me-1"></i>Home</a></li>
                    <li><a href="/AI-Solutions-Website/about.php">
                        <i class="bi bi-chevron-right me-1"></i>About Us</a></li>
                    <li><a href="/AI-Solutions-Website/services.php">
                        <i class="bi bi-chevron-right me-1"></i>Services</a></li>
                    <li><a href="/AI-Solutions-Website/articles.php">
                        <i class="bi bi-chevron-right me-1"></i>Articles</a></li>
                    <li><a href="/AI-Solutions-Website/gallery.php">
                        <i class="bi bi-chevron-right me-1"></i>Gallery</a></li>
                    <li><a href="/AI-Solutions-Website/events.php">
                        <i class="bi bi-chevron-right me-1"></i>Events</a></li>
                     <li><a href="/AI-Solutions-Website/projects.php">
                        <i class="bi bi-chevron-right me-1"></i>Projects</a></li>
                    <li><a href="/AI-Solutions-Website/feedback.php">
                        <i class="bi bi-chevron-right me-1"></i>Feedback</a></li>
                    <li><a href="/AI-Solutions-Website/schedule_demo.php">
                        <i class="bi bi-chevron-right me-1"></i>Schedule a Demo</a></li>
                    <li><a href="/AI-Solutions-Website/contact.php">
                        <i class="bi bi-chevron-right me-1"></i>Contact Us</a></li>
                </ul>
            </div>

            <!-- Column 3: Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-primary mb-3 letter-spacing-1">Contact Us</h6>
                <ul class="list-unstyled footer-contact">
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-geo-alt-fill text-primary flex-shrink-0 mt-1"></i>
                        <span class="text-secondary">
                            Tinkune,<br>
                            Kathmandu, Nepal
                        </span>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-envelope-fill text-primary flex-shrink-0 mt-1"></i>
                        <a href="mailto:info@ai-solutions.com" class="text-secondary footer-contact-link">
                            info@ai-solutions.com
                        </a>
                    </li>
                    <li class="d-flex gap-3 mb-3">
                        <i class="bi bi-telephone-fill text-primary flex-shrink-0 mt-1"></i>
                        <a href="tel:+9779806438442" class="text-secondary footer-contact-link">
                            +977 9806438442
                        </a>
                    </li>
                    <li class="d-flex gap-3">
                        <i class="bi bi-clock-fill text-primary flex-shrink-0 mt-1"></i>
                        <span class="text-secondary">Mon – Fri: 9:00 AM – 5:00 PM</span>
                    </li>
                </ul>
            </div>

            <!-- Column 4: Newsletter Signup -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-primary mb-3 letter-spacing-1">Stay Updated</h6>
                <p class="text-secondary small mb-3">
                    Subscribe to our newsletter for the latest AI insights, events, and company news.
                </p>
                <form class="footer-newsletter" onsubmit="return false;">
                    <div class="input-group">
                        <input type="email"
                               class="form-control form-control-sm bg-secondary border-0 text-white"
                               placeholder="Your email address"
                               aria-label="Email for newsletter">
                        <button class="btn btn-primary btn-sm" type="submit">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
                <div class="mt-4">
                    <span class="badge bg-primary me-1">AI Software</span>
                    <span class="badge bg-secondary me-1">Virtual Assistants</span>
                    <span class="badge bg-primary me-1">Prototyping</span>
                    <span class="badge bg-secondary">UK Tech</span>
                </div>
            </div>

        </div><!-- /.row -->

        <hr class="border-secondary my-4">

        <!-- Copyright -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="text-secondary small mb-0">
                &copy; <?php echo date('Y'); ?> AI-Solutions Ltd. All rights reserved. Registered in England &amp; Wales.
            </p>
            <div class="d-flex gap-3">
                <a href="#" class="text-secondary small text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-secondary small text-decoration-none">Terms of Service</a>
                <a href="#" class="text-secondary small text-decoration-none">Cookie Policy</a>
            </div>
        </div>

    </div><!-- /.container -->
</footer>
<!-- END FOOTER -->

<!-- ============================================================
     FLOATING CHATBOT WIDGET
     ============================================================ -->
<div id="chatbot-container">

    <!-- Toggle Button -->
    <button id="chatbot-toggle"
            class="btn btn-primary shadow-lg"
            onclick="toggleChatbot()"
            aria-label="Open chat assistant"
            title="Chat with us">
        <i class="bi bi-chat-dots-fill fs-4" id="chatbot-icon"></i>
    </button>

    <!-- Chatbot Box -->
    <div id="chatbot-box" class="d-none" role="dialog" aria-label="AI Chat Assistant">

        <!-- Header -->
        <div id="chatbot-header">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-robot fs-5"></i>
                <div>
                    <div class="fw-semibold" style="font-size: 0.9rem;">AI Assistant</div>
                    <div style="font-size: 0.7rem; opacity: 0.8;">
                        <span class="online-dot"></span> Online
                    </div>
                </div>
            </div>
            <button onclick="toggleChatbot()" class="btn btn-sm text-white border-0 p-0"
                    aria-label="Close chatbot">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chatbot-messages" role="log" aria-live="polite"></div>

        <!-- Input Area -->
        <div id="chatbot-input-area">
            <input type="text"
                   id="chatbot-input"
                   placeholder="Type your message..."
                   aria-label="Chat message input"
                   autocomplete="off">
            <button onclick="sendMessage()" id="chatbot-send-btn" aria-label="Send message">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>

    </div><!-- /#chatbot-box -->

</div><!-- /#chatbot-container -->
<!-- END CHATBOT WIDGET -->

<!-- Bootstrap 5.3 JS Bundle CDN (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

<!-- Custom JS -->
<script src="/AI-Solutions-Website/js/script.js"></script>

</body>
</html>
