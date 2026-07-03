-- ============================================================
-- AI-Solutions — Database Updates (Phase 2 Expansion)
-- Run: psql -U postgres -d ai_solutions -f sql/updates.sql
-- ============================================================

-- TABLE: articles
CREATE TABLE IF NOT EXISTS articles (
    id             SERIAL PRIMARY KEY,
    title          VARCHAR(255) NOT NULL,
    category       VARCHAR(100) NOT NULL,
    excerpt        TEXT NOT NULL,
    content        TEXT NOT NULL,
    author         VARCHAR(100) NOT NULL,
    published_date DATE NOT NULL,
    is_published   BOOLEAN DEFAULT true,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE: events
CREATE TABLE IF NOT EXISTS events (
    id          SERIAL PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    event_date  DATE NOT NULL,
    location    VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    is_upcoming BOOLEAN DEFAULT true,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE: gallery_images
CREATE TABLE IF NOT EXISTS gallery_images (
    id          SERIAL PRIMARY KEY,
    title       VARCHAR(200) NOT NULL,
    category    VARCHAR(100) NOT NULL,
    image_path  VARCHAR(500) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE: demo_requests
CREATE TABLE IF NOT EXISTS demo_requests (
    id             SERIAL PRIMARY KEY,
    full_name      VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    phone          VARCHAR(20),
    company_name   VARCHAR(150),
    country        VARCHAR(100),
    interest       VARCHAR(200) NOT NULL,
    preferred_date DATE,
    message        TEXT,
    submitted_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status         VARCHAR(20) DEFAULT 'new'
);

-- TABLE: projects
CREATE TABLE IF NOT EXISTS projects (
    id            SERIAL PRIMARY KEY,
    title         VARCHAR(255) NOT NULL,
    industry      VARCHAR(150) NOT NULL,
    solution_used VARCHAR(200) NOT NULL,
    outcome       TEXT NOT NULL,
    year          INT NOT NULL,
    is_featured   BOOLEAN DEFAULT false,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABLE: newsletter_subscribers
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id            SERIAL PRIMARY KEY,
    email         VARCHAR(150) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active     BOOLEAN DEFAULT true
);

-- ============================================================
-- SEED: articles (6 rows)
-- ============================================================
INSERT INTO articles (title, category, excerpt, content, author, published_date, is_published) VALUES
(
    'The Future of AI in Enterprise Software',
    'AI',
    'Artificial intelligence is no longer a future concept — it is reshaping enterprise software architecture today, enabling organisations to automate complex decisions at unprecedented scale. We explore the key trends driving AI adoption in large-scale enterprise environments and what business leaders need to know.',
    E'Artificial intelligence has transitioned from experimental technology to operational backbone across the enterprise software landscape. Organisations that once viewed AI as a competitive differentiator are now discovering it is rapidly becoming a baseline expectation — a foundational layer upon which modern enterprise systems are built.\n\nThe shift is most visible in three core areas: process automation, decision intelligence, and predictive operations. AI-powered robotic process automation (RPA) platforms are handling millions of routine transactions daily — from invoice processing and payroll management to compliance monitoring and contract review. What previously required armies of knowledge workers is now accomplished in seconds, with greater accuracy and full audit trails.\n\nPerhaps more significantly, AI is changing how enterprise software makes decisions. Traditional rule-based systems — rigid, brittle, and expensive to maintain — are being replaced by adaptive machine learning models that improve with every data point. Credit risk engines, supply chain optimisation platforms, and customer churn prediction tools now operate with levels of accuracy that would have been impossible just five years ago.\n\nFor business leaders navigating this shift, the imperative is clear: AI integration is not a technology project. It is a business transformation programme that requires executive sponsorship, quality data infrastructure, and a genuine commitment to upskilling the workforce. Organisations that approach AI adoption strategically — starting with high-value use cases, measuring outcomes rigorously, and scaling what works — will compound their advantages year after year.\n\nAt AI-Solutions, we specialise in helping organisations at every stage of this journey. Whether you are running your first AI proof-of-concept or scaling enterprise-wide deployment, our team brings the technical depth and business acumen to make your AI investment deliver lasting results.',
    'Dr. Omar Khalil',
    '2026-05-12',
    true
),
(
    'How Virtual Assistants Are Transforming Customer Service',
    'Virtual Assistant',
    'AI-powered virtual assistants have moved far beyond scripted FAQ bots. Today''s intelligent agents handle nuanced queries, adapt to conversational tone, and resolve issues with accuracy that rivals human agents. Discover how leading organisations are using virtual assistants to cut costs and elevate customer satisfaction simultaneously.',
    E'The customer service landscape has undergone a fundamental transformation. Where once a chatbot meant a frustrating decision tree that ended in "I will transfer you to an agent," today''s AI-powered virtual assistants are genuine problem-solvers — capable of understanding context, navigating complex queries, and delivering resolutions that satisfy customers the first time.\n\nThe technology underpinning this evolution is a combination of large language models, intent classification engines, and real-time knowledge base retrieval. Modern virtual assistants do not simply match keywords to scripted responses. They understand the semantic meaning of a customer''s message, identify the most likely underlying intent, and generate contextually appropriate, accurate responses — drawing from live product catalogues, account data, and policy documentation.\n\nThe business case is compelling. Organisations deploying enterprise-grade virtual assistants are typically seeing first-contact resolution rates improve by 30–50%, average handle times for human-transferred queries fall by 40%, and CSAT scores increase as customers receive faster, more consistent responses. Simultaneously, cost-per-interaction metrics drop dramatically as the virtual assistant handles an increasing share of the volume without additional headcount.\n\nFor organisations in retail, financial services, healthcare, and utilities — sectors characterised by high transaction volumes and repetitive query patterns — virtual assistants represent one of the highest-ROI AI investments available today. The key to success lies in thoughtful conversation design, rigorous training data curation, and a seamless human handoff protocol for complex cases.\n\nAt AI-Solutions, our Virtual Assistant Services team has deployed conversational AI across multiple industries and channels. We design assistants that reflect your brand voice, integrate with your existing systems, and continuously improve through usage analytics. If you are exploring how a virtual assistant can transform your customer experience, we would love to discuss your requirements.',
    'Raj Patel',
    '2026-04-28',
    true
),
(
    'Rapid Prototyping: From Idea to Product in Days',
    'Prototyping',
    'The biggest killer of AI innovation is the gap between concept validation and full build commitment. Rapid prototyping closes that gap — allowing teams to test, learn, and iterate on working AI demos before investing in full-scale development. Here is how our approach delivers investor-ready prototypes in under four weeks.',
    E'Speed is the defining competitive advantage in modern product development, and nowhere is this more critical than in artificial intelligence. The traditional waterfall approach — months of requirements gathering, architecture design, and development before any working software is demonstrated — is antithetical to the iterative, hypothesis-driven nature of AI development.\n\nRapid prototyping fundamentally changes the equation. By building a functional, demonstrable AI system in two to four weeks rather than four to six months, organisations can validate core assumptions, gather genuine user feedback, and make informed build-or-abandon decisions with real evidence rather than speculation. The savings in both time and capital can be transformative.\n\nOur rapid prototyping methodology at AI-Solutions follows a structured four-phase process. The Discovery Sprint identifies the core value hypothesis and the minimum viable AI functionality needed to test it. The Data Foundation phase ensures representative training data is available — using synthetic data generation where real data is scarce. The Build Sprint focuses exclusively on the features necessary to validate the hypothesis, using modern AI frameworks and cloud infrastructure that can scale directly into production. Finally, the Demo and Decision phase presents working software to stakeholders with clear metrics on what was learned.\n\nThe output of a well-executed prototype is not just working software. It is a validated business case, a technical architecture blueprint, a trained team that understands the problem deeply, and a codebase that transitions directly into production development. There is no throwaway work — every line of prototype code is written to production standards.\n\nIf you have an AI concept you need to validate quickly, our prototyping team is ready to help. We have delivered AI proofs-of-concept across logistics optimisation, healthcare triage, financial fraud detection, and customer service automation — all in under six weeks from initial brief to working demo.',
    'Sophie Andersen',
    '2026-04-10',
    true
),
(
    'Machine Learning Trends to Watch in 2026',
    'Technology',
    'From multimodal foundation models and synthetic data generation to AI agents and federated learning, 2026 is proving to be a watershed year for machine learning innovation. We break down the seven most impactful trends and how they will shape business AI strategy for the decade ahead.',
    E'The machine learning landscape in 2026 is evolving at a pace that even seasoned practitioners find challenging to track. Several concurrent breakthroughs are converging to create capabilities that were genuinely science fiction just three years ago. For business leaders and technology executives, understanding which trends have practical near-term impact — and which remain aspirational — is essential for sound AI investment decisions.\n\nThe most significant shift is the mainstreaming of agentic AI. Where 2024 and 2025 were characterised by AI systems that answered questions, 2026 is defined by AI systems that take actions. Autonomous agents that can browse the web, write and execute code, manage files, call APIs, and coordinate with other agents to accomplish complex multi-step tasks are moving from research papers to production deployments. The implications for workflow automation, software development, and knowledge work are profound.\n\nMultimodal models — systems that understand and generate combinations of text, images, audio, and video — are enabling a new class of applications. Quality control systems that analyse visual inspection data alongside production logs. Customer service agents that process photographs of damaged goods alongside written descriptions. Marketing tools that generate coordinated copy and visual assets from a single brief.\n\nSynthetic data generation is quietly solving one of AI''s most persistent bottlenecks: the scarcity of labelled training data. Generative AI systems can now produce realistic synthetic datasets that preserve statistical properties of real data without privacy risk, dramatically accelerating the development of specialised models in regulated industries like healthcare and finance.\n\nFederated learning is enabling AI model training across distributed data sources without centralising sensitive information — a critical capability for healthcare consortia, financial networks, and multi-jurisdictional enterprises navigating data sovereignty requirements. As regulatory frameworks around AI and data privacy tighten globally, federated approaches will become increasingly important in enterprise AI architecture.',
    'Dr. Omar Khalil',
    '2026-03-22',
    true
),
(
    'Why Small Businesses Need AI Solutions Now',
    'Innovation',
    'The democratisation of AI is accelerating — and small businesses that act now will build durable competitive advantages while those that wait risk falling irreversibly behind. We outline five practical, affordable AI adoption paths for SMEs across retail, professional services, and manufacturing.',
    E'There is a pervasive misconception that artificial intelligence is the exclusive domain of large enterprises with substantial technology budgets and dedicated data science teams. This myth is increasingly dangerous, because the tools, platforms, and service providers that make enterprise-grade AI accessible to businesses of every size have proliferated dramatically over the past two years.\n\nSmall and medium-sized enterprises that act now have a genuine window of opportunity. Early AI adopters in any sector gain compounding advantages: cleaner data, more trained staff, better-optimised models, and deeper institutional knowledge of where AI creates value in their specific context. Those who wait until AI adoption becomes the industry norm will be playing catch-up against organisations that have had years of practice.\n\nThe first and most impactful starting point for most SMEs is customer service automation. An AI-powered virtual assistant handling first-line customer queries, appointment booking, and FAQ responses can free staff to focus on complex, high-value interactions. For a business receiving hundreds of enquiries per week, a modest investment in conversational AI can deliver a measurable payback within months.\n\nThe second high-impact area is intelligent document processing. Many SMEs remain burdened by manual handling of invoices, purchase orders, contracts, and compliance documents. AI-powered document processing systems can extract, validate, and route information automatically — reducing processing time by 80% and near-eliminating data entry errors.\n\nPredictive analytics represents a third opportunity. Understanding which customers are at risk of churning, which products are likely to go out of stock, and which marketing messages will resonate with which segments is no longer the exclusive domain of organisations with large analytics departments. Modern AI tools put predictive intelligence within reach of any business willing to invest in connecting and cleaning their data.\n\nAt AI-Solutions, we work specifically with organisations that are at the beginning of their AI journey. Our rapid prototyping service is designed to deliver tangible, working AI in weeks rather than months — at costs that make sense for growing businesses. If you are curious about where AI can make a difference in your organisation, start the conversation with our team today.',
    'Alexandra Reid',
    '2026-03-05',
    true
),
(
    'The Role of AI in Digital Employee Experience',
    'Digital',
    'As hybrid working becomes the permanent norm, AI is emerging as the cornerstone of a superior digital employee experience — automating onboarding, powering intelligent HR assistants, and providing real-time guidance that keeps distributed teams productive and engaged.',
    E'The rise of hybrid and remote working has accelerated a long-overdue reckoning with digital employee experience. When the office was the default environment, friction in digital tools and processes was tolerable because human interaction provided a safety net. In a distributed workforce, the quality of digital experience is the quality of work experience — and organisations that fail to invest in it are paying the price in productivity loss, disengagement, and attrition.\n\nArtificial intelligence is emerging as the most powerful lever available to HR, IT, and operations leaders seeking to transform digital employee experience. The most impactful applications fall into three broad categories: intelligent automation of administrative burden, conversational support for employee queries, and personalised learning and development pathways.\n\nEmployee onboarding is a particularly fertile ground for AI intervention. The traditional onboarding process — a combination of document signing, system provisioning, mandatory training modules, and introductory meetings — is a significant drain on HR, IT, and manager time. AI can automate the vast majority of this workflow: generating personalised onboarding plans, provisioning system access automatically, delivering interactive training through conversational interfaces, and answering the endless stream of "Where do I find?" questions that overwhelm HR teams in the first weeks of a new hire''s tenure.\n\nConversational AI for HR support — intelligent virtual assistants that answer questions about policies, benefits, payroll, and procedures — is rapidly becoming a standard feature of the modern HR technology stack. These systems operate 24/7, respond instantly, and handle queries in multiple languages, making them particularly valuable for globally distributed workforces.\n\nPersonalised learning recommendation engines are perhaps the most strategically significant AI application in the employee experience domain. By analysing role requirements, performance data, career aspirations, and learning history, these systems can surface precisely the right learning opportunities at the right moments — driving genuine skill development rather than checkbox compliance.\n\nAs AI capabilities continue to advance, the organisations that invest in digital employee experience today will build workforce advantages that are genuinely difficult to replicate. The best talent increasingly chooses employers based on the quality of the tools and support they provide — and AI is becoming a central part of that equation.',
    'Alexandra Reid',
    '2026-02-18',
    true
);

-- ============================================================
-- SEED: events (4 upcoming + 3 past)
-- ============================================================
INSERT INTO events (title, event_date, location, description, is_upcoming) VALUES
(
    'AI Solutions Demo Day',
    '2026-07-15',
    'Sunderland, UK — Innovation Park, SR5 3XB',
    'Join us for an exclusive showcase of our latest AI software solutions. See live demonstrations of our predictive analytics platform, virtual assistant suite, and rapid prototyping pipeline — with Q&A sessions and networking opportunities throughout the day. Places are limited to 80 attendees.',
    true
),
(
    'Virtual Assistant Workshop',
    '2026-08-03',
    'Online — Microsoft Teams',
    'A hands-on half-day workshop exploring how to design, deploy, and optimise AI virtual assistants for customer service and internal operations. Attendees will leave with a working chatbot blueprint and a deployment roadmap tailored to their organisation.',
    true
),
(
    'Tech Innovation Summit',
    '2026-09-12',
    'Sunderland, UK — Stadium of Light Conference Centre',
    'The North East''s premier technology conference — bringing together 300+ business leaders, AI researchers, and innovators for a full day of keynote talks, panel discussions, and live product showcases. AI-Solutions is the headline technology sponsor for 2026.',
    true
),
(
    'Digital Transformation Webinar',
    '2026-10-07',
    'Online — Zoom Webinar',
    'A practical, insight-driven webinar for senior decision-makers exploring the five critical AI adoption decisions every business must make in 2026. Our CTO Dr. Omar Khalil will host a live panel with three industry guests sharing real-world transformation case studies.',
    true
),
(
    'AI in Healthcare Roundtable',
    '2026-03-20',
    'Newcastle upon Tyne, UK',
    'An invitation-only roundtable discussion with NHS trust leaders and healthtech innovators exploring AI-driven patient triage, appointment automation, and clinical decision support systems. 25 senior attendees from across the North East health sector.',
    false
),
(
    'NLP & Conversational AI Masterclass',
    '2026-02-14',
    'Online — Microsoft Teams',
    'A three-hour deep-dive masterclass on natural language processing fundamentals and their practical applications in enterprise chatbots, document intelligence, and customer analytics. Attended by 120 participants from 18 countries.',
    false
),
(
    'AI-Solutions Annual Client Showcase',
    '2026-01-09',
    'Sunderland, UK — Innovation Park',
    'Our flagship annual event — celebrating project successes with clients, unveiling the 2026 product roadmap, and previewing the next generation of AI-Solutions platforms to an audience of 150+ stakeholders and invited guests.',
    false
);

-- ============================================================
-- SEED: gallery_images (6 rows)
-- ============================================================
INSERT INTO gallery_images (title, category, image_path) VALUES
('AI Demo Day 2025 — Main Stage',      'Events',   'images/gallery/event1.jpg'),
('Predictive Analytics Dashboard',     'Projects', 'images/gallery/project1.jpg'),
('Team Collaboration Session',         'Team',     'images/gallery/team1.jpg'),
('Virtual Assistant Workshop',         'Events',   'images/gallery/event2.jpg'),
('NLP Pipeline Deployment',            'Projects', 'images/gallery/project2.jpg'),
('Annual Strategy Day 2025',           'Team',     'images/gallery/team2.jpg');

-- ============================================================
-- SEED: projects (6 rows, 2 featured)
-- ============================================================
INSERT INTO projects (title, industry, solution_used, outcome, year, is_featured) VALUES
(
    'Intelligent Patient Triage System',
    'Healthcare',
    'AI Software Solutions',
    'Deployed an AI-powered triage assistant for a network of 12 private clinics across the UK and Ireland. The system processes patient-submitted symptom data and appointment requests, routing each case to the appropriate clinical pathway with 94% accuracy. This reduced administrative triage workload by 60% and decreased average appointment wait times from 4.2 days to 1.8 days. Patient satisfaction scores improved by 28 points in the six months following deployment.',
    2024,
    true
),
(
    'Real-Time Fraud Detection Engine',
    'Finance',
    'AI Software Solutions',
    'Built a machine learning fraud detection system for a UK-based digital lending platform processing 15,000 loan applications monthly. The model analyses 47 behavioural and contextual signals in real time, flagging suspicious applications for human review with a false-positive rate of just 2.1%. Within three months of deployment, fraudulent approvals dropped by 87%, saving the client an estimated £2.3 million in annual fraud losses.',
    2023,
    true
),
(
    'AI-Powered Inventory Optimisation',
    'Retail',
    'AI Software Solutions',
    'Developed a demand forecasting and inventory optimisation platform for a mid-size UK retail chain with 45 stores. Using historical sales data, seasonal patterns, and external signals including weather and local events, the AI system generates weekly replenishment recommendations that have reduced overstock by 34% and out-of-stock incidents by 41% in the 12 months since go-live.',
    2024,
    false
),
(
    'Predictive Maintenance Virtual Assistant',
    'Manufacturing',
    'Virtual Assistant Services',
    'Created a conversational AI assistant for a precision engineering manufacturer, enabling shop floor engineers to query machine performance data, log maintenance observations, and receive AI-generated predictive maintenance recommendations — all through a natural language interface integrated with Microsoft Teams. Unplanned machine downtime fell by 52% in the first year, with an estimated saving of £890,000 in lost production time.',
    2023,
    false
),
(
    'Personalised Learning Recommendation Engine',
    'Education',
    'Prototyping Solutions',
    'Prototyped and subsequently delivered a full production learning recommendation engine for an online education platform serving 85,000 learners. The system analyses learning behaviour, assessment performance, and stated career goals to surface personalised course recommendations. Course completion rates increased from 23% to 61% following deployment, with learner satisfaction scores rising from 3.4 to 4.7 out of 5.',
    2022,
    false
),
(
    'Fleet Route Optimisation Platform',
    'Logistics',
    'AI Software Solutions',
    'Designed and built an AI-driven route optimisation platform for a regional logistics operator managing a fleet of 280 vehicles across Northern England. The system uses reinforcement learning to optimise multi-stop delivery routes in real time, incorporating live traffic data, vehicle capacity, and customer time windows. Fuel costs fell by 18% in the first six months and on-time delivery performance improved from 78% to 94%.',
    2025,
    false
);

-- ============================================================
-- END OF updates.sql
-- ============================================================
