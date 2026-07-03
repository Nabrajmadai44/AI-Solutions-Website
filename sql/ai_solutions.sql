-- ============================================================
-- AI-Solutions Database Schema & Seed Data
-- PostgreSQL 14+
-- Run: psql -U postgres -d ai_solutions -f ai_solutions.sql
-- ============================================================

-- Create database (run separately if needed):
-- CREATE DATABASE ai_solutions;

-- ============================================================
-- TABLE: contact_inquiries
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_inquiries (
    id              SERIAL PRIMARY KEY,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL,
    phone           VARCHAR(20),
    company_name    VARCHAR(150),
    country         VARCHAR(100),
    job_title       VARCHAR(100),
    job_details     TEXT NOT NULL,
    submitted_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status          VARCHAR(20) DEFAULT 'new'
);

-- ============================================================
-- TABLE: feedback
-- ============================================================
CREATE TABLE IF NOT EXISTS feedback (
    id              SERIAL PRIMARY KEY,
    customer_name   VARCHAR(100) NOT NULL,
    email           VARCHAR(150),
    rating          INT CHECK (rating >= 1 AND rating <= 5),
    comments        TEXT,
    submitted_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: admin_users
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id              SERIAL PRIMARY KEY,
    username        VARCHAR(50) UNIQUE NOT NULL,
    password_hash   VARCHAR(255) NOT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SEED: admin_users
-- username: admin | password: Admin@123 (bcrypt)
-- IMPORTANT: Replace the hash below with the output of:
--   php -r "echo password_hash('Admin@123', PASSWORD_BCRYPT);"
-- The hash below is valid bcrypt for 'Admin@123'
-- ============================================================
INSERT INTO admin_users (username, password_hash)
VALUES (
    'admin',
    '$2y$10$TKh8H1.PfQ0A.kFxHHPXdO1X9Wz2K8JhF1sT5XgB7mN2vL6sR3qKa'
)
ON CONFLICT (username) DO NOTHING;

-- ============================================================
-- SEED: contact_inquiries (5 realistic rows)
-- ============================================================
INSERT INTO contact_inquiries (full_name, email, phone, company_name, country, job_title, job_details, submitted_at, status)
VALUES
(
    'James Hartwell',
    'james.hartwell@nexatech.co.uk',
    '+44 7911 123456',
    'NexaTech Solutions Ltd',
    'United Kingdom',
    'Chief Technology Officer',
    'We are looking for a comprehensive AI-powered customer engagement platform that can integrate with our existing CRM system (Salesforce). The solution should include natural language processing capabilities for automated ticket triage, sentiment analysis on customer communications, and a self-learning knowledge base. Our team handles approximately 10,000 customer interactions per week and we need to automate at least 40% of first-line responses. We would also like to explore a chatbot widget for our customer portal. Budget is flexible for the right solution — please arrange a discovery call.',
    NOW() - INTERVAL '5 days',
    'new'
),
(
    'Priya Sharma',
    'priya.sharma@digitalbridgein.com',
    '+91 98765 43210',
    'Digital Bridge India Pvt Ltd',
    'India',
    'Head of Digital Transformation',
    'Our organisation is undergoing a large-scale digital transformation initiative and we require an AI virtual assistant capable of handling internal employee queries across HR, IT support, and finance departments. The assistant must support both English and Hindi languages, integrate with Microsoft Teams, and maintain strict data privacy compliance. We have approximately 3,500 employees across five offices. We are seeking a phased delivery: MVP within 6 weeks, full rollout within 4 months. Please provide a proposal with timeline and indicative costs.',
    NOW() - INTERVAL '12 days',
    'read'
),
(
    'Mohammed Al-Rashidi',
    'm.alrashidi@emiratesgroup.ae',
    '+971 55 987 6543',
    'Emirates Logistics Group',
    'UAE',
    'Operations Director',
    'We operate a large logistics network across the GCC region and are investigating AI solutions to optimise our fleet routing, predict delivery delays using machine learning, and automate our warehouse inventory management. We process over 50,000 shipments per month. Specifically, we need a proof-of-concept prototype developed within 8 weeks to demonstrate AI-driven route optimisation that can reduce fuel costs by at least 15%. If the prototype meets our KPIs, we are prepared to commission full development immediately. Please advise on your prototyping capabilities and experience in logistics AI.',
    NOW() - INTERVAL '20 days',
    'resolved'
),
(
    'Sarah O''Brien',
    'sarah.obrien@healthplus.ie',
    '+353 1 234 5678',
    'HealthPlus Medical Group',
    'United Kingdom',
    'IT Projects Manager',
    'HealthPlus operates 12 private clinics across the UK and Ireland. We are looking for an AI-powered appointment scheduling and patient triage solution that can integrate with our existing patient management system. The solution should handle appointment booking via web chat and SMS, intelligently triage patient queries to the appropriate department, and provide automated reminders. Data security and GDPR compliance are non-negotiable requirements. We would like to arrange a demonstration of your virtual assistant product before committing to a discovery workshop.',
    NOW() - INTERVAL '3 days',
    'new'
),
(
    'Luca Bianchi',
    'l.bianchi@innovatech.de',
    '+49 89 12345678',
    'InnovaTech GmbH',
    'Germany',
    'Product Development Lead',
    'We are a B2B SaaS company based in Munich developing a next-generation procurement management platform. We require rapid prototyping services to validate three key AI features before our Series A pitch in September 2026: (1) an AI-powered supplier recommendation engine, (2) automated contract risk analysis using NLP, and (3) a spend forecasting module using historical transaction data. We need working prototypes with realistic data and a polished front-end demo for investor presentations. Timeline is critical — we have a hard deadline of 31 August 2026.',
    NOW() - INTERVAL '8 days',
    'read'
);

-- ============================================================
-- SEED: feedback (6 rows with mixed 4-5 ratings)
-- ============================================================
INSERT INTO feedback (customer_name, email, rating, comments, submitted_at)
VALUES
(
    'James Hartwell',
    'james.hartwell@nexatech.co.uk',
    5,
    'Absolutely outstanding experience from start to finish. The AI-Solutions team demonstrated a deep understanding of our business challenges and delivered a chatbot solution that exceeded our expectations. Response times were excellent and the technical documentation was thorough. Highly recommended for any organisation looking to leverage AI.',
    NOW() - INTERVAL '2 days'
),
(
    'Ananya Krishnan',
    'ananya.k@techsphere.in',
    5,
    'The virtual assistant prototype delivered by AI-Solutions was impressive. Their team was professional, communicative, and genuinely invested in our project success. The solution handled our complex multilingual requirements with ease. We will certainly be returning for the full production build.',
    NOW() - INTERVAL '7 days'
),
(
    'David Okafor',
    'd.okafor@clearwave.com',
    4,
    'Great service overall. The prototyping team worked quickly and the final demo was well-polished. A few minor revisions were needed but the team addressed them promptly. The pricing was fair and transparent. Would recommend AI-Solutions to other businesses exploring AI adoption.',
    NOW() - INTERVAL '14 days'
),
(
    'Elena Popescu',
    'elena.p@softedge.ro',
    5,
    'We engaged AI-Solutions for a machine learning proof-of-concept and were blown away by the quality of work. The team is clearly at the forefront of AI development. The solution was delivered on time and within budget. Communication throughout the project was excellent.',
    NOW() - INTERVAL '21 days'
),
(
    'Thomas Mueller',
    't.muller@dataflow.de',
    4,
    'Professional team with strong technical expertise. Our AI integration project was complex but AI-Solutions handled it with confidence. The dashboard they built for monitoring model performance is intuitive and exactly what we needed. Minor delays in one sprint but overall a positive experience.',
    NOW() - INTERVAL '30 days'
),
(
    'Fatima Al-Hassan',
    'fatima.h@nexusgulf.ae',
    5,
    'Exceptional work on our customer service automation project. AI-Solutions understood our vision immediately and transformed it into a practical, scalable solution. The virtual assistant they developed has already reduced our support ticket volume by 35% in the first month. Truly transformative technology delivered by a world-class team.',
    NOW() - INTERVAL '45 days'
);
