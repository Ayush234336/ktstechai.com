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
