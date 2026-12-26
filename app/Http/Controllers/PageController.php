<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function trainings(): View
    {
        return view('pages.trainings');
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function aiDataScience(): View
    {
        return view('pages.program-detail', [
            'program' => [
                'slug' => 'ai-data-science',
                'pageTitle' => 'AI-Powered Data Science | KtsTechAi',
                'badge' => 'Career Transformation Program',
                'titleMain' => 'AI-Powered',
                'titleHighlight' => 'Data Science',
                'subtitle' => 'Learn Data Science with AI & Generative AI to build in-demand, real-world solutions.',
                'chips' => ['Python', 'SQL', 'Excel', 'Power BI', 'Generative AI'],
                'heroStyle' => 'ai-ds',
                'overview' => 'A comprehensive, hands-on program to build a strong foundation in Data Science, Machine Learning and Generative AI. Learn to analyze data, build ML models, create AI solutions and gain industry-ready skills through real-world projects.',
                'objectives' => [
                    'Learn Python for data analysis and machine learning.',
                    'Work with SQL, Excel and Power BI for data-driven insights.',
                    'Understand statistics and apply it to real-world data.',
                    'Build and deploy machine learning models.',
                    'Explore Generative AI and Agentic AI for practical use cases.',
                ],
                'modules' => [
                    ['num' => 'Module 1', 'title' => 'Python Programming', 'desc' => 'Python Fundamentals, Data Handling, Libraries (NumPy, Pandas, Matplotlib)', 'tone' => 'sky', 'icon' => 'python'],
                    ['num' => 'Module 2', 'title' => 'SQL for Data Analysis', 'desc' => 'SQL Queries, Joins, Aggregations, Data Manipulation', 'tone' => 'cream', 'icon' => 'sql'],
                    ['num' => 'Module 3', 'title' => 'Excel for Data Work', 'desc' => 'Data Cleaning, Analysis, Dashboards, Business Reporting', 'tone' => 'mint', 'icon' => 'excel'],
                    ['num' => 'Module 4', 'title' => 'Power BI Visualization', 'desc' => 'Data Modeling, Interactive Dashboards, Reports & Insights', 'tone' => 'amber', 'icon' => 'powerbi'],
                    ['num' => 'Module 5', 'title' => 'Statistics for Data Science', 'desc' => 'Descriptive & Inferential Statistics, Probability, Hypothesis Testing', 'tone' => 'lavender', 'icon' => 'stats'],
                    ['num' => 'Module 6', 'title' => 'Machine Learning', 'desc' => 'Supervised & Unsupervised Learning, Model Building, Evaluation & Tuning', 'tone' => 'sky', 'icon' => 'ml'],
                    ['num' => 'Module 7', 'title' => 'Generative AI & Agentic AI', 'desc' => 'LLM Basics, Prompt Engineering, RAG, AI Agents & Real-World Use Cases', 'tone' => 'mint', 'icon' => 'genai'],
                ],
                'projects' => [
                    ['title' => 'Sales Data Analysis', 'desc' => 'Analyze sales data and build interactive dashboards in Power BI.', 'icon' => 'chart'],
                    ['title' => 'Customer Segmentation', 'desc' => 'Use machine learning to identify and group customer segments.', 'icon' => 'users'],
                    ['title' => 'AI-Powered Insights', 'desc' => 'Build a Generative AI solution for data analysis and report generation.', 'icon' => 'ai'],
                ],
                'careers' => [
                    ['title' => 'Data Analyst', 'icon' => 'layers'],
                    ['title' => 'Data Scientist', 'icon' => 'chart'],
                    ['title' => 'Machine Learning Engineer', 'icon' => 'code'],
                    ['title' => 'AI/GenAI Engineer', 'icon' => 'ai'],
                    ['title' => 'Power BI Developer', 'icon' => 'bars'],
                    ['title' => 'Business Intelligence Analyst', 'icon' => 'gear'],
                    ['title' => 'Data Consultant', 'icon' => 'users'],
                ],
            ],
        ]);
    }

    public function fullStack(): View
    {
        return view('pages.program-detail', [
            'program' => [
                'slug' => 'full-stack-development',
                'pageTitle' => 'Full Stack Development | KtsTechAi',
                'badge' => 'Career Transformation Program',
                'titleMain' => 'Full Stack',
                'titleHighlight' => 'Development',
                'subtitle' => 'Become a job-ready Full Stack Developer with industry-relevant skills, hands-on projects and real-world experience.',
                'chips' => ['Frontend', 'Backend', 'Database', 'Deployment'],
                'heroStyle' => 'team',
                'overview' => 'A comprehensive Full Stack Development program to build modern, scalable and secure web applications. You will learn frontend, backend, database, integration and deployment through practical, real-world projects.',
                'objectives' => [
                    'Build responsive and user-friendly web interfaces.',
                    'Develop robust backend services and REST APIs.',
                    'Work with databases for real-world data management.',
                    'Integrate frontend and backend to build complete applications.',
                    'Deploy and manage applications on the cloud.',
                ],
                'modules' => [
                    ['num' => 'Module 1', 'title' => 'Frontend Development', 'desc' => 'HTML, CSS, JavaScript, Bootstrap, React', 'tone' => 'sky', 'icon' => 'html5'],
                    ['num' => 'Module 2', 'title' => 'Backend Development', 'desc' => 'Core Java, Advanced Java, Spring Boot, REST APIs', 'tone' => 'cream', 'icon' => 'java'],
                    ['num' => 'Module 3', 'title' => 'Database', 'desc' => 'SQL, MySQL, Database Design and Integration', 'tone' => 'mint', 'icon' => 'sql'],
                    ['num' => 'Module 4', 'title' => 'Tools & DevOps', 'desc' => 'Git, GitHub, Maven, Jenkins, CI/CD', 'tone' => 'lavender', 'icon' => 'gear'],
                    ['num' => 'Module 5', 'title' => 'Deployment & Project', 'desc' => 'Application Deployment, Cloud Basics (AWS/Azure), End-to-End Project', 'tone' => 'sky', 'icon' => 'cloud'],
                ],
                'projects' => [
                    ['title' => 'E-Commerce Web Application', 'desc' => 'Build a complete online shopping platform with real-time features.', 'icon' => 'cart'],
                    ['title' => 'Task Management System', 'desc' => 'Create a task & project tracker with role-based access.', 'icon' => 'users'],
                    ['title' => 'Job Portal Application', 'desc' => 'Develop a job portal with user, recruiter and job management features.', 'icon' => 'building'],
                ],
                'careers' => [
                    ['title' => 'Full Stack Developer', 'icon' => 'code'],
                    ['title' => 'Software Developer', 'icon' => 'laptop'],
                    ['title' => 'Web Developer', 'icon' => 'globe'],
                    ['title' => 'Backend Developer', 'icon' => 'cloud'],
                    ['title' => 'Application Developer', 'icon' => 'users'],
                    ['title' => 'Software Engineer', 'icon' => 'gear'],
                ],
            ],
        ]);
    }

    public function aiTesting(): View
    {
        return view('pages.program-detail', [
            'program' => [
                'slug' => 'ai-powered-software-testing',
                'pageTitle' => 'AI-Powered Software Testing | KtsTechAi',
                'badge' => 'Career Transformation Program',
                'titleMain' => 'AI-Powered',
                'titleHighlight' => 'Software Testing',
                'subtitle' => 'Build in-demand testing skills with Automation, AI and modern testing tools to become a job-ready QA professional.',
                'chips' => ['Manual Testing', 'Automation', 'AI in Testing', 'API Testing'],
                'heroStyle' => 'testing',
                'overview' => 'A comprehensive training program to build strong software testing and automation skills using AI-driven tools and industry best practices. Learn manual, automation, API, performance and AI-assisted testing with real projects.',
                'objectives' => [
                    'Understand Software Testing concepts and SDLC/STLC.',
                    'Create automation tests using Selenium and Playwright.',
                    'Perform API and performance testing using industry tools.',
                    'Use AI and GenAI tools for test case generation and automation.',
                    'Work on real-world projects and build a strong QA portfolio.',
                ],
                'modules' => [
                    ['num' => 'Module 1', 'title' => 'Testing Fundamentals', 'desc' => 'Software Testing, SDLC, STLC, Test Design Techniques', 'tone' => 'sky', 'icon' => 'checklist'],
                    ['num' => 'Module 2', 'title' => 'Test Automation with Selenium', 'desc' => 'Selenium WebDriver, TestNG, Page Object Model, BDD', 'tone' => 'cream', 'icon' => 'selenium'],
                    ['num' => 'Module 3', 'title' => 'Playwright with TypeScript', 'desc' => 'Playwright Setup, Automation, Assertions, Framework Design', 'tone' => 'mint', 'icon' => 'playwright'],
                    ['num' => 'Module 4', 'title' => 'API Testing', 'desc' => 'Postman, REST APIs, API Automation, Validations', 'tone' => 'lavender', 'icon' => 'api'],
                    ['num' => 'Module 5', 'title' => 'Performance Testing', 'desc' => 'JMeter, Test Planning, Load Tests, Report Analysis', 'tone' => 'rose', 'icon' => 'gauge'],
                    ['num' => 'Module 6', 'title' => 'AI in Testing', 'desc' => 'GenAI for Test Case Generation, Test Data, AI Assistants & Rovo Automation', 'tone' => 'sky', 'icon' => 'ai'],
                ],
                'projects' => [
                    ['title' => 'E-Commerce Testing', 'desc' => 'Functional, Automation & API Testing for an e-commerce application.', 'icon' => 'cart'],
                    ['title' => 'Banking Application Testing', 'desc' => 'End-to-end functional & automation testing with real scenarios.', 'icon' => 'bank'],
                    ['title' => 'Performance Testing Project', 'desc' => 'Load and stress testing using JMeter with report analysis.', 'icon' => 'chart'],
                ],
                'careers' => [
                    ['title' => 'QA Engineer', 'icon' => 'search'],
                    ['title' => 'Automation Test Engineer', 'icon' => 'code'],
                    ['title' => 'SDET (Software Development Engineer in Test)', 'icon' => 'gear'],
                    ['title' => 'Performance Test Engineer', 'icon' => 'checklist'],
                    ['title' => 'API Test Engineer', 'icon' => 'cloud'],
                    ['title' => 'AI Test Automation Engineer', 'icon' => 'ai'],
                ],
            ],
        ]);
    }

    public function devopsCloud(): View
    {
        return view('pages.program-detail', [
            'program' => [
                'slug' => 'ai-powered-devops-cloud',
                'pageTitle' => 'AI-Powered DevOps & Cloud Engineering | KtsTechAi',
                'badge' => 'CAREER TRANSFORMATION PROGRAM',
                'titleMain' => 'AI-Powered',
                'titleHighlight' => 'DevOps & Cloud Engineering',
                'titleBreak' => true,
                'subtitle' => 'Build, Deploy and Automate Modern Cloud Applications with AI and Industry-Standard DevOps Practices.',
                'chips' => [],
                'heroActions' => true,
                'heroStyle' => 'devops',
                'stripItems' => [
                    ['label' => 'Industry-Relevant Curriculum', 'icon' => 'cap'],
                    ['label' => 'Hands-on Projects', 'icon' => 'laptop'],
                    ['label' => 'Expert Mentorship', 'icon' => 'users'],
                    ['label' => 'Cloud Labs', 'icon' => 'cloud'],
                    ['label' => 'Career Guidance', 'icon' => 'briefcase'],
                ],
                'overview' => 'A practical, industry-oriented program that helps you master DevOps, Cloud and AI-driven automation. Learn to build CI/CD pipelines, containerize applications, manage cloud infrastructure and implement real-time monitoring for scalable and reliable systems.',
                'objectives' => [
                    'Understand DevOps culture, practices and toolchain.',
                    'Automate build, test and deployment using CI/CD.',
                    'Containerize and orchestrate applications with Docker & Kubernetes.',
                    'Provision and manage cloud infrastructure (AWS / Azure).',
                    'Apply AI for DevOps (AIOps) for monitoring, insights and automation.',
                ],
                'curriculumLayout' => '4-3',
                'curriculumSubtitle' => 'A comprehensive, hands-on curriculum to build real-world DevOps and Cloud engineering skills with AI.',
                'modules' => [
                    ['num' => '', 'title' => 'DevOps Fundamentals & Linux', 'desc' => 'DevOps concepts, SDLC, Linux administration & shell scripting.', 'tone' => 'sky', 'icon' => 'devops-linux'],
                    ['num' => '', 'title' => 'Git & GitHub', 'desc' => 'Version control, branching, collaboration and code management.', 'tone' => 'cream', 'icon' => 'git'],
                    ['num' => '', 'title' => 'CI/CD with Jenkins', 'desc' => 'Build automation, CI/CD pipeline design, Maven integration and deployment.', 'tone' => 'sky', 'icon' => 'jenkins'],
                    ['num' => '', 'title' => 'Docker & Kubernetes', 'desc' => 'Containerization, image management, and orchestration for scalable applications.', 'tone' => 'lavender', 'icon' => 'docker-k8s'],
                    ['num' => '', 'title' => 'Infrastructure as Code (Terraform)', 'desc' => 'Automate and manage infrastructure with Terraform (IaC).', 'tone' => 'rose', 'icon' => 'terraform'],
                    ['num' => '', 'title' => 'AWS & Azure Cloud', 'desc' => 'Cloud fundamentals, compute, storage, networking and deployment on AWS and Azure.', 'tone' => 'sky', 'icon' => 'aws-azure'],
                    ['num' => '', 'title' => 'Monitoring and AIOps', 'desc' => 'Application & infrastructure monitoring with Prometheus, Grafana and AI for DevOps (AIOps & automation).', 'tone' => 'mint', 'icon' => 'aiops'],
                ],
                'projectsSubtitle' => 'Apply your learning to industry-style projects and build a strong, job-ready portfolio.',
                'projects' => [
                    ['title' => 'CI/CD Automation Pipeline', 'desc' => 'Build an end-to-end CI/CD pipeline using GitHub, Jenkins and automated testing & deployment.', 'icon' => 'infinity'],
                    ['title' => 'Containerized Microservices Deployment', 'desc' => 'Develop, containerize and deploy a microservices-based application using Docker and Kubernetes.', 'icon' => 'docker'],
                    ['title' => 'Cloud Infrastructure & Monitoring', 'desc' => 'Provision cloud infrastructure on AWS/Azure using Terraform and set up real-time monitoring with Prometheus and Grafana.', 'icon' => 'cloud'],
                ],
                'careersSubtitle' => 'Get ready for high-demand roles in leading product and service-based companies.',
                'careers' => [
                    ['title' => 'DevOps Engineer', 'icon' => 'infinity'],
                    ['title' => 'Cloud Engineer', 'icon' => 'cloud'],
                    ['title' => 'Site Reliability Engineer (SRE)', 'icon' => 'gear'],
                    ['title' => 'CI/CD Engineer', 'icon' => 'code'],
                    ['title' => 'Kubernetes Engineer', 'icon' => 'layers'],
                    ['title' => 'DevSecOps Engineer', 'icon' => 'shield'],
                    ['title' => 'AIOps Engineer', 'icon' => 'ai'],
                ],
                'ctaBanner' => [
                    'title' => 'Ready to Build Your DevOps Career?',
                    'desc' => 'Join the AI-Powered DevOps & Cloud Engineering program and gain the skills, experience and confidence to work on real-world cloud applications.',
                    'buttonText' => 'Register for Career Transformation',
                ],
            ],
        ]);
    }

    public function pythonAutomation(): View
    {
        return view('pages.program-detail', [
            'program' => [
                'slug' => 'ai-powered-python-automation',
                'pageTitle' => 'AI-Powered Python & Intelligent Automation | KtsTechAi',
                'badge' => 'CAREER TRANSFORMATION PROGRAM',
                'titleMain' => 'AI-Powered Python &',
                'titleHighlight' => 'Intelligent Automation',
                'subtitle' => 'Master Python, build intelligent applications and automate real-world workflows with AI.',
                'chips' => [],
                'heroActions' => true,
                'heroStyle' => 'python',
                'stripItems' => [
                    ['label' => 'Industry-Relevant Curriculum', 'icon' => 'cap'],
                    ['label' => 'Hands-on Projects', 'icon' => 'laptop'],
                    ['label' => 'Expert Mentorship', 'icon' => 'users'],
                    ['label' => 'AI & Automation Labs', 'icon' => 'ai'],
                    ['label' => 'Career Guidance', 'icon' => 'briefcase'],
                ],
                'overview' => 'A practical, industry-oriented program to build strong Python development skills, automate real-world tasks and develop AI-powered applications using Generative AI, LLMs, RAG and intelligent workflows.',
                'objectives' => [
                    'Build a strong foundation in Python programming and OOP.',
                    'Work with data structures, libraries and external APIs.',
                    'Automate real-world tasks and business workflows using Python.',
                    'Integrate Generative AI and LLMs into practical applications.',
                    'Build, test and deploy real-world AI-enabled applications.',
                ],
                'curriculumLayout' => '4-3',
                'curriculumSubtitle' => 'A structured, hands-on curriculum to build Python, automation and AI application development skills.',
                'modules' => [
                    ['num' => '', 'title' => '1. Python Programming Fundamentals', 'desc' => 'Python setup, syntax, control flow, functions, modules, file handling and error handling.', 'tone' => 'sky', 'icon' => 'python'],
                    ['num' => '', 'title' => '2. OOP & Data Structures', 'desc' => 'Object-Oriented Programming (classes, objects, OOP principles) and key data structures (lists, sets, tuples, dictionaries).', 'tone' => 'cream', 'icon' => 'cubes'],
                    ['num' => '', 'title' => '3. Advanced Python & Libraries', 'desc' => 'Working with popular libraries such as NumPy, Pandas, Matplotlib and Seaborn for data processing and analysis.', 'tone' => 'mint', 'icon' => 'libs'],
                    ['num' => '', 'title' => '4. API Development & Integration', 'desc' => 'Build REST APIs using FastAPI / Flask, integrate external APIs and work with JSON data.', 'tone' => 'sky', 'icon' => 'api-cloud'],
                    ['num' => '', 'title' => '5. Automation with Python', 'desc' => 'Automate daily and business tasks (e.g., file processing, reports, web tasks) using Python scripting and tools.', 'tone' => 'amber', 'icon' => 'automation'],
                    ['num' => '', 'title' => '6. Generative AI & LLM Applications', 'desc' => 'Understand Generative AI, work with LLMs (e.g., OpenAI / Groq), prompt engineering and build AI-powered applications.', 'tone' => 'sky', 'icon' => 'ai-chip'],
                    ['num' => '', 'title' => '7. RAG, AI Agents & Intelligent Workflows', 'desc' => 'Build Retrieval-Augmented Generation (RAG) applications, create AI agents and automate end-to-end intelligent workflows.', 'tone' => 'lavender', 'icon' => 'rag'],
                ],
                'projectsSubtitle' => 'Apply your learning to industry-style projects and build a strong, job-ready portfolio.',
                'projects' => [
                    ['title' => 'Business Process Automation', 'desc' => 'Automate real business tasks such as data processing, report generation and email notifications using Python.', 'icon' => 'robot'],
                    ['title' => 'AI-Powered Document Assistant', 'desc' => 'Build a Generative AI-based assistant to chat with documents (PDF, DOCX, etc.) using RAG and LLMs.', 'icon' => 'doc-ai'],
                    ['title' => 'Intelligent Data & API Workflow', 'desc' => 'Create an end-to-end workflow to fetch data from APIs, process it with Python and generate AI-driven insights and summaries.', 'icon' => 'workflow'],
                ],
                'careersSubtitle' => 'Get ready for high-demand roles in leading product and service-based companies.',
                'careers' => [
                    ['title' => 'Python Developer', 'icon' => 'code'],
                    ['title' => 'Automation Engineer', 'icon' => 'gear'],
                    ['title' => 'AI Application Developer', 'icon' => 'ai'],
                    ['title' => 'Backend Developer', 'icon' => 'server'],
                    ['title' => 'AI Integration Engineer', 'icon' => 'workflow'],
                    ['title' => 'Junior AI Engineer', 'icon' => 'user'],
                ],
                'ctaBanner' => [
                    'title' => 'Ready to Build with Python & AI?',
                    'desc' => 'Join the AI-Powered Python & Intelligent Automation program and gain the skills, experience and confidence to build real-world AI applications.',
                    'buttonText' => 'Register for Career Transformation',
                ],
            ],
        ]);
    }

    public function otherIt(): View
    {
        return view('pages.other-it-trainings');
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'title' => 'Privacy Policy',
            'subtitle' => 'How KtsTechAi collects, secures, and uses your information.',
            'section' => 'privacy',
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Terms & Conditions',
            'subtitle' => 'Terms governing access to KtsTechAi training programs and IT services.',
            'section' => 'terms',
        ]);
    }

    public function disclaimer(): View
    {
        return view('pages.legal', [
            'title' => 'Disclaimer',
            'subtitle' => 'Important informational and program disclaimer for KtsTechAi visitors.',
            'section' => 'disclaimer',
        ]);
    }
}
