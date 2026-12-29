<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampusProposalRequest;
use App\Models\CampusProposal;
use App\Services\CaptchaService;
use App\Services\PhpMailerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CampusTrainingController extends Controller
{
    public function sixMonths(): View
    {
        return view('pages.campus-six-months');
    }

    public function javaFullStack(): View
    {
        return view('pages.campus-java-full-stack');
    }

    public function generativeAi(): View
    {
        return view('pages.campus-skill-detail', [
            'program' => [
                'slug' => 'generative-ai-development',
                'pageTitle' => 'Generative AI & AI Application Development | KtsTechAi',
                'heroClass' => 'kts-skill-hero-genai',
                'titleMain' => 'Generative AI &',
                'titleHighlight' => 'AI Application Development',
                'subtitle' => 'A focused, hands-on program to learn Generative AI and build real-world AI applications.',
                'ctaCourse' => 'Generative AI & AI Application Development',
                'glanceTitle' => 'Program at a Glance',
                'glanceCards' => [
                    ['icon' => 'calendar', 'tone' => 'mint', 'label' => 'Duration', 'value' => '2 Weeks'],
                    ['icon' => 'bars', 'tone' => 'sky', 'label' => 'Mode', 'value' => 'Live Online'],
                    ['icon' => 'code', 'tone' => 'cream', 'label' => 'Learning Style', 'value' => 'Hands-on & Project Based'],
                    ['icon' => 'badge', 'tone' => 'lavender', 'label' => 'Outcome', 'value' => 'Build a GenAI Application'],
                ],
                'durationBar' => [
                    'Total duration' => '40 Hours',
                    'Course period' => '2 Weeks',
                    'Training days' => '10 Days',
                    'Daily sessions' => '4 Hours',
                ],
                'planHeading' => '2-Week Learning Plan',
                'planIcon' => 'calendar',
                'planMode' => 'weeks',
                'weeks' => [
                    [
                        'pill' => 'Week 1',
                        'title' => 'Generative AI Foundations',
                        'tone' => 'mint',
                        'bullets' => [
                            'Introduction to Generative AI and use cases',
                            'Overview of LLMs (ChatGPT, Claude, Llama, etc.)',
                            'Prompt Engineering - techniques and best practices',
                            'Working with LLM APIs (OpenAI / Groq / etc.)',
                            'Hands-on: Build a simple LLM-powered application',
                        ],
                    ],
                    [
                        'pill' => 'Week 2',
                        'title' => 'Build AI Applications',
                        'tone' => 'sky',
                        'bullets' => [
                            'AI application design and workflow',
                            'Introduction to RAG (Retrieval-Augmented Generation)',
                            'Build a domain-specific AI assistant (with your data)',
                            'Testing, deployment and best practices',
                            'Final project, demo and review',
                        ],
                    ],
                ],
                'bottomMode' => 'split',
                'bottomLeft' => [
                    'title' => 'Learning Outcomes',
                    'icon' => 'target',
                    'tone' => 'sky',
                    'bullets' => [
                        'Understand GenAI concepts and tools',
                        'Write effective prompts for real-world tasks',
                        'Build and customize an AI application',
                        'Apply RAG for accurate and relevant responses',
                        'Deploy a working GenAI solution',
                    ],
                ],
                'bottomRight' => [
                    'title' => 'Who Should Apply',
                    'icon' => 'users',
                    'tone' => 'cream',
                    'bullets' => [
                        'Students and professionals interested in Generative AI',
                        'Developers and IT professionals',
                        'Anyone looking to build practical AI applications in a short time',
                    ],
                ],
            ],
        ]);
    }

    public function testingAutomation(): View
    {
        return view('pages.campus-skill-detail', [
            'program' => [
                'slug' => 'ai-software-testing-automation',
                'pageTitle' => 'AI-Powered Software Testing & Test Automation Program | KtsTechAi',
                'heroClass' => 'kts-skill-hero-testing',
                'titleMain' => 'AI-Powered Software Testing &',
                'titleHighlight' => 'Test Automation Program',
                'titleLines' => [
                    ['text' => 'AI-Powered', 'highlight' => false],
                    ['text' => 'Software Testing &', 'highlight' => false],
                    ['text' => 'Test Automation Program', 'highlight' => true],
                ],
                'subtitle' => 'Build end-to-end automation testing skills with AI tools, modern frameworks, and industry best practices.',
                'ctaCourse' => 'AI-Powered Software Testing & Automation',
                'glanceTitle' => 'Course at a Glance',
                'glanceCards' => [
                    ['icon' => 'calendar', 'tone' => 'mint', 'label' => 'Total Duration', 'value' => '40 Hours'],
                    ['icon' => 'calendar', 'tone' => 'sky', 'label' => 'Training Days', 'value' => '10 Days'],
                    ['icon' => 'clock', 'tone' => 'cream', 'label' => 'Daily Sessions', 'value' => '4 Hours'],
                    ['icon' => 'laptop', 'tone' => 'sky', 'label' => 'Mode', 'value' => 'Live Online / Instructor Led'],
                    ['icon' => 'bars', 'tone' => 'mint', 'label' => 'Level', 'value' => 'Intermediate (Automation & AI)'],
                ],
                'summaryCards' => [
                    [
                        'title' => 'Program Objective',
                        'icon' => 'target',
                        'type' => 'text',
                        'text' => 'Build industry-ready automation testing skills using modern frameworks and AI tools to design, automate, execute and analyze tests efficiently.',
                    ],
                    [
                        'title' => 'Who Should Attend',
                        'icon' => 'users',
                        'type' => 'bullets',
                        'bullets' => [
                            'QA professionals and software testers',
                            'Developers interested in test automation',
                            'Working professionals looking to upskill with AI in testing',
                        ],
                    ],
                ],
                'planHeading' => 'Course Plan (40 Hours / 10 Days)',
                'planIcon' => 'calendar',
                'planMode' => 'modules',
                'moduleColumns' => 5,
                'modules' => [
                    [
                        'num' => 'Module 1',
                        'title' => 'AI in Software Testing',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'sky',
                        'icon' => 'ai',
                        'bullets' => [
                            'AI for QA - use cases & benefits',
                            'Prompt engineering for testing',
                            'AI-powered test case & test data generation',
                            'AI tools: ChatGPT, Claude, GitHub Copilot',
                        ],
                    ],
                    [
                        'num' => 'Module 2',
                        'title' => 'Test Automation with Playwright',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'mint',
                        'icon' => 'code',
                        'bullets' => [
                            'Playwright with TypeScript - setup & fundamentals',
                            'Web automation & assertions',
                            'Building a scalable test framework',
                            'AI-assisted script generation and optimization',
                        ],
                    ],
                    [
                        'num' => 'Module 3',
                        'title' => 'API Test Automation & Integration',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'cream',
                        'icon' => 'api',
                        'bullets' => [
                            'API testing with Postman (automation with scripts)',
                            'API automation with Playwright / REST Assured (basics)',
                            'Contract & data validation',
                            'Integrating API tests in CI/CD',
                        ],
                    ],
                    [
                        'num' => 'Module 4',
                        'title' => 'CI/CD & Advanced Automation',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'lavender',
                        'icon' => 'gear',
                        'bullets' => [
                            'CI/CD integration with Jenkins / GitHub Actions',
                            'Parallel & cross-browser execution',
                            'Self-healing and AI-based test maintenance',
                            'Test reporting and dashboards',
                        ],
                    ],
                    [
                        'num' => 'Module 5',
                        'title' => 'Capstone Project & Career Readiness',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'cyan',
                        'icon' => 'rocket',
                        'bullets' => [
                            'End-to-end automation project (Web + API)',
                            'Using AI for defect analysis and test report summary',
                            'Resume & GitHub portfolio preparation',
                            'Mock interview & job readiness',
                        ],
                    ],
                ],
                'bottomMode' => 'banner',
                'outcomesBanner' => [
                    'title' => 'Learning Outcomes',
                    'bullets' => [
                        'Design and implement AI-powered automated tests using Playwright with TypeScript',
                        'Automate API and UI tests, integrate with CI/CD and generate actionable reports',
                        'Build a real-world automation project and be job-ready for automation testing roles',
                    ],
                ],
            ],
        ]);
    }

    public function pythonMl(): View
    {
        return view('pages.campus-skill-detail', [
            'program' => [
                'slug' => 'python-ai-machine-learning',
                'pageTitle' => 'Python for AI & Machine Learning | KtsTechAi',
                'heroClass' => 'kts-skill-hero-python-ml',
                'titleMain' => 'Python for AI &',
                'titleHighlight' => 'Machine Learning',
                'subtitle' => 'Build a strong foundation in Python and apply it to real-world AI and Machine Learning problems.',
                'ctaCourse' => 'Python for AI & Machine Learning',
                'glanceTitle' => 'Course at a Glance',
                'glanceCards' => [
                    ['icon' => 'calendar', 'tone' => 'mint', 'label' => 'Duration', 'value' => '2 Weeks (40 Hours)'],
                    ['icon' => 'laptop', 'tone' => 'sky', 'label' => 'Mode', 'value' => 'Live Online / Instructor Led'],
                    ['icon' => 'bars', 'tone' => 'cream', 'label' => 'Level', 'value' => 'Beginner to Intermediate'],
                    ['icon' => 'target', 'tone' => 'lavender', 'label' => 'Outcome', 'value' => 'Build AI/ML models using Python'],
                ],
                'planHeading' => 'Course Plan (2 Weeks / 40 Hours)',
                'planIcon' => 'calendar',
                'planMode' => 'weeks',
                'weeks' => [
                    [
                        'pill' => 'Week 1:',
                        'title' => 'Python & Data Preparation (20 Hours)',
                        'tone' => 'mint',
                        'bullets' => [
                            'Python fundamentals and programming basics',
                            'Working with libraries (NumPy, Pandas)',
                            'Data handling and data analysis (real datasets)',
                            'Data visualization with Matplotlib and Seaborn',
                            'Data preprocessing and feature engineering',
                        ],
                    ],
                    [
                        'pill' => 'Week 2:',
                        'title' => 'Machine Learning Fundamentals (20 Hours)',
                        'tone' => 'sky',
                        'bullets' => [
                            'Introduction to AI, ML and use cases',
                            'Supervised learning - Regression and Classification',
                            'Model building with Scikit-learn',
                            'Model evaluation and performance improvement',
                            'Mini project - End-to-end ML model on a real dataset',
                        ],
                    ],
                ],
                'bottomMode' => 'banner',
                'outcomesBanner' => [
                    'title' => 'Learning Outcomes',
                    'bullets' => [
                        'Write Python programs for data analysis and AI/ML tasks',
                        'Prepare, analyze and visualize real-world data',
                        'Build and evaluate machine learning models using Scikit-learn',
                    ],
                ],
            ],
        ]);
    }

    public function codingPlacement(): View
    {
        return view('pages.campus-skill-detail', [
            'program' => [
                'slug' => 'coding-placement-readiness',
                'pageTitle' => 'Coding & Placement Readiness | KtsTechAi',
                'heroClass' => 'kts-skill-hero-coding',
                'titleMain' => 'Coding &',
                'titleHighlight' => 'Placement Readiness',
                'subtitle' => 'Build strong programming, problem-solving and interview skills to become job ready.',
                'ctaCourse' => 'Coding & Placement Readiness',
                'glanceTitle' => 'Program at a Glance',
                'glanceCards' => [
                    ['icon' => 'calendar', 'tone' => 'mint', 'label' => 'Total Duration', 'value' => '40 Hours'],
                    ['icon' => 'calendar', 'tone' => 'sky', 'label' => 'Training Days', 'value' => '10 Days'],
                    ['icon' => 'clock', 'tone' => 'cream', 'label' => 'Daily Sessions', 'value' => '4 Hours'],
                    ['icon' => 'bars', 'tone' => 'sky', 'label' => 'Level', 'value' => 'Beginner to Job Ready'],
                ],
                'summaryCards' => [
                    [
                        'title' => 'Program Objective',
                        'icon' => 'target',
                        'type' => 'text',
                        'text' => 'To build core programming skills, strengthen problem-solving ability and prepare students for technical interviews and campus placements.',
                    ],
                    [
                        'title' => 'Who Should Attend',
                        'icon' => 'users',
                        'type' => 'bullets',
                        'bullets' => [
                            'Engineering / Non-IT graduates and final-year students',
                            'Students preparing for campus or off-campus placements',
                            'Anyone looking to improve coding and interview readiness',
                        ],
                    ],
                ],
                'planHeading' => 'Course Plan (40 Hours / 10 Days)',
                'planIcon' => 'calendar',
                'planMode' => 'modules',
                'moduleColumns' => 4,
                'modules' => [
                    [
                        'num' => 'Module 1',
                        'title' => 'Programming Foundations',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'sky',
                        'icon' => 'laptop',
                        'bullets' => [
                            'Programming basics & logic',
                            'Python (syntax, control flow, functions)',
                            'OOP concepts',
                            'Hands-on exercises',
                        ],
                    ],
                    [
                        'num' => 'Module 2',
                        'title' => 'Data Structures & Algorithms',
                        'hours' => '12 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'mint',
                        'icon' => 'tree',
                        'bullets' => [
                            'Arrays, Strings, Linked List',
                            'Stack, Queue, HashMap',
                            'Sorting and Searching',
                            'Problem-solving with complexity',
                        ],
                    ],
                    [
                        'num' => 'Module 3',
                        'title' => 'Coding Practice & Interview Preparation',
                        'hours' => '12 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'cream',
                        'icon' => 'code',
                        'bullets' => [
                            'Practice on coding problems (easy to medium)',
                            'Common interview questions',
                            'Problem-solving strategies',
                            'Mock coding sessions',
                        ],
                    ],
                    [
                        'num' => 'Module 4',
                        'title' => 'Placement Readiness',
                        'hours' => '8 Hours',
                        'hoursPos' => 'top',
                        'tone' => 'lavender',
                        'icon' => 'briefcase',
                        'bullets' => [
                            'Resume building (IT-friendly)',
                            'LinkedIn profile optimization',
                            'Aptitude & logical reasoning',
                            'Interview tips & mock interview',
                        ],
                    ],
                ],
                'bottomMode' => 'banner',
                'outcomesBanner' => [
                    'title' => 'Learning Outcomes',
                    'bullets' => [
                        'Write clean and efficient code in Python',
                        'Solve coding problems using data structures and algorithms',
                        'Be confident for technical interviews and placement processes',
                    ],
                ],
            ],
        ]);
    }

    public function facultyTransformation(): View
    {
        return view('pages.campus-skill-detail', [
            'program' => [
                'slug' => 'faculty-tech-transformation',
                'pageTitle' => 'Engineering Faculty Tech Transformation Program | KtsTechAi',
                'heroClass' => 'kts-skill-hero-faculty',
                'titleMain' => 'Engineering Faculty',
                'titleHighlight' => 'Tech Transformation Program',
                'subtitle' => 'Empowering faculty with industry-aligned technologies, modern tools, and practical teaching practices.',
                'ctaCourse' => 'Faculty Tech Transformation Program',
                'topThreeCards' => [
                    'objective' => 'Up-skill engineering faculty with emerging technologies, industry tools and hands-on practices to enhance teaching, mentoring and student project guidance.',
                    'highlights' => [
                        'Industry-relevant and practical curriculum',
                        'Hands-on with popular tools and platforms',
                        'Teaching resources and real-world use cases',
                        'Capstone/mini project for classroom adoption',
                    ],
                    'durationGrid' => [
                        ['icon' => 'clock', 'label' => 'Total duration', 'value' => '40 Hours'],
                        ['icon' => 'calendar', 'label' => 'Course period', 'value' => '2 Weeks'],
                        ['icon' => 'calendar', 'label' => 'Training days', 'value' => '10 Days'],
                        ['icon' => 'users', 'label' => 'Daily sessions', 'value' => '4 Hours'],
                    ],
                ],
                'planHeading' => 'Program Curriculum (40 Hours | 2 Weeks)',
                'planIcon' => 'layers',
                'planMode' => 'modules',
                'moduleColumns' => '3-2',
                'modules' => [
                    [
                        'num' => 'Module 1',
                        'title' => 'AI & Generative AI for Education',
                        'hours' => '8 Hours',
                        'hoursPos' => 'bottom',
                        'tone' => 'sky',
                        'icon' => 'laptop',
                        'bullets' => [
                            'GenAI fundamentals and use cases',
                            'Prompt engineering for teaching',
                            'Creating learning content with AI',
                            'Responsible AI and best practices',
                        ],
                    ],
                    [
                        'num' => 'Module 2',
                        'title' => 'Modern Development & DevOps Essentials',
                        'hours' => '8 Hours',
                        'hoursPos' => 'bottom',
                        'tone' => 'mint',
                        'icon' => 'code',
                        'bullets' => [
                            'Git & GitHub for code collaboration',
                            'CI/CD basics (Jenkins/GitHub Actions)',
                            'Containerization with Docker',
                            'Cloud basics (AWS/Azure overview)',
                        ],
                    ],
                    [
                        'num' => 'Module 3',
                        'title' => 'Data Science & AI/ML Fundamentals',
                        'hours' => '8 Hours',
                        'hoursPos' => 'bottom',
                        'tone' => 'cream',
                        'icon' => 'database',
                        'bullets' => [
                            'Data handling with Python',
                            'Introduction to ML and use cases',
                            'Hands-on with practical examples',
                            'Academic project ideas',
                        ],
                    ],
                    [
                        'num' => 'Module 4',
                        'title' => 'Software Testing & Quality Practices',
                        'hours' => '8 Hours',
                        'hoursPos' => 'bottom',
                        'tone' => 'lavender',
                        'icon' => 'gear',
                        'bullets' => [
                            'Modern testing practices (Manual & Automation)',
                            'Intro to Selenium / Playwright',
                            'API testing with Postman',
                            'AI tools for test case generation',
                        ],
                    ],
                    [
                        'num' => 'Module 5',
                        'title' => 'Teaching, Projects & Industry Alignment',
                        'hours' => '8 Hours',
                        'hoursPos' => 'bottom',
                        'tone' => 'cyan',
                        'icon' => 'users',
                        'bullets' => [
                            'Designing industry-aligned curriculum',
                            'Real-world project ideas & guidance',
                            'Tools for effective teaching & assessment',
                            'Trends, certifications & collaboration',
                        ],
                    ],
                ],
                'bottomMode' => 'split',
                'bottomLeft' => [
                    'title' => 'Program Outcomes',
                    'icon' => 'trophy',
                    'tone' => 'plain',
                    'bullets' => [
                        'Apply emerging technologies in teaching and research',
                        'Guide students on industry-relevant projects',
                        'Use AI and modern tools for content and assessment',
                        'Design practical, outcome-based learning experiences',
                        'Strengthen industry-academia alignment',
                    ],
                ],
                'bottomRight' => [
                    'title' => 'Who Should Attend',
                    'icon' => 'users',
                    'tone' => 'plain',
                    'bullets' => [
                        'Engineering faculty from CSE / IT / ECE / EEE / ME / CE, etc.',
                        'Department coordinators and lab instructors',
                        'Faculty involved in curriculum development and student project guidance',
                    ],
                ],
            ],
        ]);
    }

    public function storeProposal(
        StoreCampusProposalRequest $request,
        CaptchaService $captchaService,
        PhpMailerService $mailer,
    ): RedirectResponse {
        $validated = $request->validated();

        if (! $captchaService->verify($request->session(), (string) $validated['captcha'])) {
            return back()
                ->withErrors(['captcha' => 'Invalid or expired captcha code. Please enter the newly generated code.'])
                ->withInput($request->except('captcha'));
        }

        $proposal = new CampusProposal([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'college' => $validated['college'],
            'current_status' => $validated['current_status'],
            'program' => $validated['course'],
            'student_count' => $validated['student_count'] ?? null,
        ]);

        $proposal->status = 'new';
        $proposal->ip_address = $request->ip();
        $proposal->user_agent = mb_substr((string) $request->userAgent(), 0, 255);
        $proposal->save();

        $mailer->sendCampusProposalNotification($proposal);

        Log::info('KtsTechAi campus proposal submitted', [
            'proposal_id' => $proposal->id,
            'program' => $proposal->program,
        ]);

        return back()->with(
            'proposal_success',
            'Thank you, '.$proposal->full_name.'! Your Six Month Live Projects proposal request (#'.$proposal->id.') has been registered.'
        );
    }
}
