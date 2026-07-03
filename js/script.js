/**
 * js/script.js
 * AI-Solutions Website — Custom JavaScript
 * Chatbot widget + general UI enhancements
 */

/* ================================================================
   CHATBOT WIDGET
   ================================================================ */

let chatbotOpen = false;
let welcomeShown = false;

/**
 * toggleChatbot()
 * Opens or closes the chatbot box and switches the toggle icon.
 */
function toggleChatbot() {
    const box  = document.getElementById('chatbot-box');
    const icon = document.getElementById('chatbot-icon');

    chatbotOpen = !chatbotOpen;

    if (chatbotOpen) {
        box.classList.remove('d-none');

        // Show welcome message only the first time
        if (!welcomeShown) {
            welcomeShown = true;
            setTimeout(() => {
                appendBotMessage("👋 Hello! I'm the AI-Solutions virtual assistant. How can I help you today?");
                appendBotMessage("You can ask me about our <strong>services</strong>, <strong>pricing</strong>, <strong>events</strong>, or how to <strong>contact us</strong>.");
            }, 400);
        }

        icon.className = 'bi bi-x-lg fs-4';
        // Focus the input for accessibility
        setTimeout(() => {
            const input = document.getElementById('chatbot-input');
            if (input) input.focus();
        }, 350);
    } else {
        box.classList.add('d-none');
        icon.className = 'bi bi-chat-dots-fill fs-4';
    }
}

/**
 * sendMessage()
 * Reads the user input, appends it as a user bubble,
 * then generates and appends the bot response.
 */
function sendMessage() {
    const input   = document.getElementById('chatbot-input');
    const message = input.value.trim();

    if (!message) return;

    // Append user bubble
    appendUserMessage(message);

    // Clear input
    input.value = '';

    // Simulate typing delay then respond
    setTimeout(() => {
        const response = getBotResponse(message.toLowerCase());
        appendBotMessage(response);
    }, 550);
}

/**
 * getBotResponse(msg)
 * Returns an appropriate bot reply based on keyword matching.
 *
 * @param {string} msg - Lowercased user message
 * @returns {string} HTML-safe bot response string
 */
function getBotResponse(msg) {

    if (msg.includes('hello') || msg.includes('hi') || msg.includes('hey') || msg.includes('howdy')) {
        return "Hello! Welcome to AI-Solutions. How can I help you today? 😊";
    }

    if (msg.includes('service') || msg.includes('offer') || msg.includes('provide') || msg.includes('what do you do')) {
        return "We offer three core services:<br>• <strong>AI Software Solutions</strong><br>• <strong>Virtual Assistant Services</strong><br>• <strong>Prototyping Solutions</strong><br><br>Visit our <a href='/AI-Solutions-Website/services.php' class='text-primary'>Services page</a> to learn more!";
    }

    if (msg.includes('contact') || msg.includes('reach') || msg.includes('get in touch') || msg.includes('enquiry') || msg.includes('inquiry')) {
        return "You can reach us via our <a href='/AI-Solutions-Website/contact.php' class='text-primary'>Contact Us page</a> or email us at <strong>info@ai-solutions.com</strong>. We respond within 24 hours. 📧";
    }

    if (msg.includes('price') || msg.includes('pricing') || msg.includes('cost') || msg.includes('fee') || msg.includes('charge') || msg.includes('quote')) {
        return "Our pricing is fully tailored to your project requirements and scale. Please <a href='/AI-Solutions-Website/contact.php' class='text-primary'>submit an inquiry</a> and one of our team will prepare a personalised proposal for you.";
    }

    if (msg.includes('location') || msg.includes('where') || msg.includes('address') || msg.includes('office') || msg.includes('based')) {
        return "We are based in <strong>Sunderland, United Kingdom</strong> (SR5 3XB), but we serve clients globally across all industries. 🌍";
    }

    if (msg.includes('virtual assistant') || msg.includes('chatbot') || msg.includes('bot') || msg.includes('assistant')) {
        return "Our AI-powered Virtual Assistant service provides <strong>24/7 intelligent support</strong> for your customers — handling queries, bookings, triage, and more. <a href='/AI-Solutions-Website/contact.php' class='text-primary'>Contact us</a> to schedule a live demo!";
    }

    if (msg.includes('event') || msg.includes('workshop') || msg.includes('webinar') || msg.includes('demo day') || msg.includes('summit')) {
        return "We host regular technology demos and workshops! Check our <a href='/AI-Solutions-Website/events.php' class='text-primary'>Events page</a> for upcoming dates and registration. 🗓️";
    }

    if (msg.includes('feedback') || msg.includes('review') || msg.includes('rating') || msg.includes('testimonial')) {
        return "We truly value your opinion! Visit our <a href='/AI-Solutions-Website/feedback.php' class='text-primary'>Feedback page</a> to rate our services and leave a comment. ⭐";
    }

    if (msg.includes('prototype') || msg.includes('prototyping') || msg.includes('mvp') || msg.includes('proof of concept') || msg.includes('poc')) {
        return "We deliver <strong>rapid, affordable prototyping</strong> so you can validate your idea before full-scale development. Typical turnaround is <strong>2–6 weeks</strong>. <a href='/AI-Solutions-Website/contact.php' class='text-primary'>Ask us how!</a> 🚀";
    }

    if (msg.includes('help') || msg.includes('support') || msg.includes('assist')) {
        return "I can help with information about our <strong>services</strong>, <strong>events</strong>, <strong>pricing</strong>, <strong>location</strong>, and <strong>contact details</strong>. What would you like to know?";
    }

    if (msg.includes('about') || msg.includes('company') || msg.includes('who are you') || msg.includes('team')) {
        return "AI-Solutions is a tech start-up founded in <strong>Sunderland, UK</strong>, specialising in AI-powered software, virtual assistants, and rapid prototyping for businesses worldwide. <a href='/AI-Solutions-Website/about.php' class='text-primary'>Learn more about us →</a>";
    }

    if (msg.includes('article') || msg.includes('blog') || msg.includes('news') || msg.includes('read')) {
        return "Check out our <a href='/AI-Solutions-Website/articles.php' class='text-primary'>Articles page</a> for the latest insights on AI, machine learning, digital transformation, and more! 📰";
    }

    if (msg.includes('bye') || msg.includes('goodbye') || msg.includes('see you') || msg.includes('farewell') || msg.includes('ciao')) {
        return "Thank you for visiting AI-Solutions. Have a wonderful day! Feel free to return anytime. 👋";
    }

    if (msg.includes('thank') || msg.includes('thanks') || msg.includes('cheers') || msg.includes('appreciate')) {
        return "You're very welcome! Is there anything else I can help you with today? 😊";
    }

    // Default fallback
    return "I'm not quite sure about that. For detailed help, please visit our <a href='/AI-Solutions-Website/contact.php' class='text-primary'>Contact Us page</a> or email us at <strong>info@ai-solutions.com</strong> — our team will be happy to assist! 💬";
}

/**
 * appendBotMessage(text)
 * Creates and appends a bot message bubble to the chat area.
 *
 * @param {string} text - HTML string for the message content
 */
function appendBotMessage(text) {
    const messages = document.getElementById('chatbot-messages');
    const bubble   = document.createElement('div');

    bubble.className  = 'bot-message fade-in-up';
    bubble.innerHTML  = text;

    messages.appendChild(bubble);
    scrollToBottom();
}

/**
 * appendUserMessage(text)
 * Creates and appends a user message bubble to the chat area.
 *
 * @param {string} text - Plain text user message
 */
function appendUserMessage(text) {
    const messages = document.getElementById('chatbot-messages');
    const bubble   = document.createElement('div');

    bubble.className   = 'user-message fade-in-up';
    bubble.textContent = text;

    messages.appendChild(bubble);
    scrollToBottom();
}

/**
 * scrollToBottom()
 * Scrolls the chatbot messages area to the most recent message.
 */
function scrollToBottom() {
    const messages = document.getElementById('chatbot-messages');
    if (messages) {
        messages.scrollTop = messages.scrollHeight;
    }
}

// Enter key listener on chatbot input
document.addEventListener('DOMContentLoaded', function () {

    const chatInput = document.getElementById('chatbot-input');
    if (chatInput) {
        chatInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    }

    /* ============================================================
       NAVBAR SCROLL EFFECT
       Adds subtle shadow/border when scrolled
       ============================================================ */
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 20) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
            } else {
                navbar.style.boxShadow = '';
            }
        });
    }

    /* ============================================================
       GALLERY FILTER TABS
       Filters gallery items by category on tab click
       ============================================================ */
    const filterBtns = document.querySelectorAll('[data-gallery-filter]');
    const galleryItems = document.querySelectorAll('[data-gallery-category]');

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const filter = this.getAttribute('data-gallery-filter');

            // Update active state
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Show/hide gallery items
            galleryItems.forEach(function (item) {
                const category = item.getAttribute('data-gallery-category');
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeInUp 0.4s ease forwards';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    /* ============================================================
       ADMIN DASHBOARD — Populate View Modal
       Reads data-* attributes from the Eye button row
       ============================================================ */
    const viewModal = document.getElementById('viewInquiryModal');
    if (viewModal) {
        viewModal.addEventListener('show.bs.modal', function (event) {
            const btn  = event.relatedTarget;
            if (!btn) return;

            // Map data attributes to modal fields
            const fields = [
                'id', 'name', 'email', 'phone', 'company',
                'country', 'jobtitle', 'jobdetails', 'date', 'status'
            ];

            fields.forEach(function (field) {
                const val     = btn.getAttribute('data-' + field) || '';
                const el      = document.getElementById('modal-' + field);
                if (el) el.textContent = val;
            });

            // Set the hidden inquiry ID for the status update form
            const idInput = document.getElementById('modal-inquiry-id');
            if (idInput) idInput.value = btn.getAttribute('data-id') || '';

            // Set the current status in the select dropdown
            const statusSelect = document.getElementById('modal-status-select');
            if (statusSelect) {
                statusSelect.value = btn.getAttribute('data-status') || 'new';
            }
        });
    }

    /* ============================================================
       STAT COUNTER ANIMATION (index.php)
       Animates numbers from 0 to their target value on scroll
       ============================================================ */
    const statNumbers = document.querySelectorAll('[data-count]');

    if (statNumbers.length > 0) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const el     = entry.target;
                    const target = parseInt(el.getAttribute('data-count'), 10);
                    const suffix = el.getAttribute('data-suffix') || '';
                    let   current = 0;
                    const step  = Math.ceil(target / 50);
                    const timer = setInterval(function () {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        el.textContent = current + suffix;
                    }, 30);
                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(function (el) {
            observer.observe(el);
        });
    }

    /* ============================================================
       SMOOTH REVEAL ANIMATION on scroll
       Adds .visible class to .reveal elements as they enter viewport
       ============================================================ */
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length > 0) {
        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        revealEls.forEach(function (el) {
            revealObserver.observe(el);
        });
    }

});
