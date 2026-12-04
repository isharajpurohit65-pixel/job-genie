<?php
// System/check-resume-access.php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] != true) {
    header("location: login.php?r=3792"); // Add an error code to show a message
    exit();
}

// Optional: Check if user is a job seeker
if (isset($_SESSION['role']) && $_SESSION['role'] != 'job-seeker') {
    header("location: login.php?r=3793"); // Different error code for non-job-seekers
    exit();
}

if (isset($_SESSION['logged']) && $_SESSION['logged'] == true) {
$user_online = true;	
$myrole = $_SESSION['role'];
}else{
$user_online = false;
}
?>



<!doctype html>
<html lang="en">
<?php 
include 'constants/settings.php'; 
?>
<head>

	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Job-Genie- Resume Analyzer</title>
	<meta name="description" content="Online Job Management / Job Portal" />
	<meta name="keywords" content="job, work, resume, applicants, application, employee, employer, hire, hiring, human resource management, hr, online job management, company, worker, career, recruiting, recruitment" />
	<meta name="author" content="BwireSoft">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<meta property="og:image" content="http://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:secure_url" content="https://<?php echo "$actual_link"; ?>/images/banner.jpg" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="500" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="Job Genie" />
    <meta property="og:description" content="Online Job Management / Job Portal" />

	<link rel="shortcut icon" href="images/ico/favicon.png">

	<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css" media="screen">	
	<link href="css/animate.css" rel="stylesheet">
	<link href="css/main.css" rel="stylesheet">
	<link href="css/component.css" rel="stylesheet">
	
	<link rel="stylesheet" href="icons/linearicons/style.css">
	<link rel="stylesheet" href="icons/font-awesome/css/font-awesome.min.css">
	<link rel="stylesheet" href="icons/simple-line-icons/css/simple-line-icons.css">
	<link rel="stylesheet" href="icons/ionicons/css/ionicons.css">
	<link rel="stylesheet" href="icons/pe-icon-7-stroke/css/pe-icon-7-stroke.css">
	<link rel="stylesheet" href="icons/rivolicons/style.css">
	<link rel="stylesheet" href="icons/flaticon-line-icon-set/flaticon-line-icon-set.css">
	<link rel="stylesheet" href="icons/flaticon-streamline-outline/flaticon-streamline-outline.css">
	<link rel="stylesheet" href="icons/flaticon-thick-icons/flaticon-thick.css">
	<link rel="stylesheet" href="icons/flaticon-ventures/flaticon-ventures.css">

	<link href="css/style.css" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
<script>
tailwind.config={
theme:{
extend:{
colors:{
primary:'#5D5FEF',
secondary:'#F5F7FA'
},
borderRadius:{
'none':'0px',
'sm':'4px',
DEFAULT:'8px',
'md':'12px',
'lg':'16px',
'xl':'20px',
'2xl':'24px',
'3xl':'32px',
'full':'9999px',
'button':'8px'
}
}
}
}
</script>
<style>
:where([class^="ri-"])::before { content: "\f3c2"; }
.drop-area {
border: 2px dashed #e2e8f0;
transition: all 0.3s ease;
}
.drop-area.active {
border-color: #5D5FEF;
background-color: rgba(93, 95, 239, 0.05);
}
.progress-bar {
height: 8px;
border-radius: 4px;
background-color: #e2e8f0;
overflow: hidden;
}
.progress-bar-fill {
height: 100%;
border-radius: 4px;
}
.progress-bar-fill.skills {
background-color: #22c55e;
}
.progress-bar-fill.experience {
background-color: #eab308;
}
.progress-bar-fill.education {
background-color: #22c55e;
}
.progress-bar-fill.keywords {
background-color: #eab308;
}
.circular-progress {
position: relative;
width: 120px;
height: 120px;
}
.circular-progress svg {
transform: rotate(-90deg);
}
.circular-progress circle {
fill: none;
stroke-width: 8;
stroke-linecap: round;
}
.circular-progress .bg {
stroke: #e2e8f0;
}
.circular-progress .progress {
stroke: #5D5FEF;
transition: stroke-dashoffset 0.5s ease;
}
.status-badge {
padding: 2px 8px;
border-radius: 4px;
font-size: 12px;
font-weight: 500;
}
.status-badge.found {
background-color: rgba(34, 197, 94, 0.1);
color: #16a34a;
}
.status-badge.partial {
background-color: rgba(234, 179, 8, 0.1);
color: #ca8a04;
}
.status-badge.missing {
background-color: rgba(239, 68, 68, 0.1);
color: #dc2626;
}
    
	
    /* Fixed header styles */
    .navbar-default {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1050 !important;
        background: #20262F !important; /* Dark background color */
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
        transition: all 0.3s ease-in-out !important;
    }

    /* Sticky header styles */
    .navbar-sticky {
        background: #20262F !important; /* Keep the same dark background when sticky */
    }

    .navbar-sticky.navbar-default {
        background: #20262F !important;
        padding: 0 !important;
    }

    /* Content wrapper spacing */
    .container-wrapper {
        padding-top: 120px !important;
    }

    /* Keep the dark background even on scroll */
    .not-transparent-header .navbar-default {
        background: #20262F !important;
    }

    /* Responsive adjustments */
    @media only screen and (max-width: 991px) {
        .container-wrapper {
            padding-top: 100px !important;
        }
        .navbar-default,
        .navbar-sticky.navbar-default,
        .not-transparent-header .navbar-default {
            background: #20262F !important;
        }
    }

    @media only screen and (max-width: 767px) {
        .container-wrapper {
            padding-top: 80px !important;
        }
    }

    @media only screen and (max-width: 479px) {
        .container-wrapper {
            padding-top: 70px !important;
        }
    }
	/* Add this to your style.css or in a style tag */
.nav.navbar-nav li a {
    text-transform: capitalize; /* This will capitalize first letter of each word */
}

/* For specific items that need different capitalization */
.nav.navbar-nav li a.custom-case {
    text-transform: none; /* This will preserve custom capitalization */
}
</style>
</head>


<body class="not-transparent-header">

	<div class="container-wrapper">

		<header id="header">
			<nav class="navbar navbar-default navbar-fixed-top navbar-sticky-function">

				<div class="container">
					
					<div class="logo-wrapper">
						<div class="logo">
							<a href="./"><img src="images/logo.png" alt="Logo" /></a>
						</div>
					</div>
					
					<div id="navbar" class="navbar-nav-wrapper navbar-arrow">
					
						<ul class="nav navbar-nav" id="responsive-menu">
						
							<li>
							
								<a href="./">Home</a>
								
							</li>
							
							<li>
								<a href="job-list.php">Job List</a>

							</li>
							
							<li>
								<a href="employers.php">Employers</a>
							</li>
							
							<li>
								<a href="job-seeker.php">Job-Seeker</a>
							</li>
							
							<li>
								<a href="contact.php">Contact Us</a>
							</li>
                           
							<li>
									<a href="resume.php">Resume Analyzer</a>
                                </li>
						</ul>
				
					</div>

					<div class="nav-mini-wrapper">
						<ul class="nav-mini sign-in">
						<?php
						if ($user_online == true) {
						print '
						    <li><a href="logout.php">logout</a></li>
							<li><a href="'.$myrole.'">Profile</a></li>';
						}else{
						print '
							<li><a href="login.php">login</a></li>
							<li><a data-toggle="modal" href="#registerModal">register</a></li>';						
						}
						
						?>

						</ul>
					</div>
				
				</div>
				
				<div id="slicknav-mobile"></div>
				
			</nav>
</header>

<body class="bg-white min-h-screen">
<header class="border-b border-gray-100 py-4 px-6 flex items-center justify-between">
<h1 class="text-xl font-semibold text-gray-800">Resume Analysis</h1>
<div class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100">
<i class="ri-user-line text-gray-600"></i>
</div>
</header>
<main class="container mx-auto py-8 px-4 md:px-6 flex flex-col md:flex-row gap-8">
<div class="w-full md:w-1/2">
<section class="mb-8">
<h2 class="text-lg font-semibold text-gray-800 mb-4">Upload Your Resume</h2>
<div id="dropArea" class="drop-area rounded p-8 flex flex-col items-center justify-center cursor-pointer">
<div class="w-16 h-16 flex items-center justify-center bg-primary bg-opacity-10 rounded-full mb-4">
<i class="ri-file-upload-line text-primary text-2xl"></i>
</div>
<p class="text-gray-600 mb-2 text-center">Drag and drop your resume here</p>
<p class="text-gray-400 text-sm mb-4">Supported formats: PDF, DOCX, TXT</p>
<button id="browseButton" class="bg-primary text-white py-2 px-6 !rounded-button whitespace-nowrap">Browse Files</button>
<input type="file" id="fileInput" class="hidden" accept=".pdf,.docx,.txt">
</div>
</section>
<section>
<h2 class="text-lg font-semibold text-gray-800 mb-4">Job Posting Details</h2>
<p class="text-gray-600 mb-2">Paste Job Description</p>
<textarea id="jobDescription" class="w-full h-40 p-4 border border-gray-200 rounded resize-none focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Paste the job description here..."></textarea>
<button id="analyzeButton" class="mt-4 bg-primary text-white py-2 px-6 !rounded-button whitespace-nowrap">Analyze Compatibility</button>
</section>
<div class="relative my-8">
<div class="absolute inset-0 flex items-center">
<div class="w-full border-t border-gray-200"></div>
</div>
<div class="relative flex justify-center">
<span class="bg-white px-4 text-sm text-gray-500">OR</span>
</div>
</div>
<section>
<button id="sampleButton" class="w-full py-2 px-4 border border-gray-200 text-gray-600 !rounded-button whitespace-nowrap hover:bg-gray-50">Use Sample Resume & Job Description</button>
</section>
</div>
<div class="w-full md:w-1/2">
<div id="resultsSection" class="hidden">
<section class="bg-white rounded shadow-sm p-6 mb-8">
<h2 class="text-lg font-semibold text-gray-800 mb-6">Compatibility Score</h2>
<div class="flex items-center justify-between">
<div class="circular-progress">
<svg width="120" height="120" viewBox="0 0 120 120">
<circle class="bg" cx="60" cy="60" r="54" stroke-dasharray="339.3" stroke-dashoffset="0"></circle>
<circle class="progress" cx="60" cy="60" r="54" stroke-dasharray="339.3" stroke-dashoffset="339.3"></circle>
</svg>
<div class="absolute inset-0 flex flex-col items-center justify-center">
<span id="overallScore" class="text-3xl font-bold text-gray-800">0%</span>
<span class="text-sm text-gray-500">Match</span>
</div>
</div>
<div class="flex-1 ml-8">
<div class="mb-4">
<div class="flex justify-between mb-1">
<span class="text-sm text-gray-600">Skills Match</span>
<span id="skillsScore" class="text-sm font-medium text-gray-800">0%</span>
</div>
<div class="progress-bar">
<div class="progress-bar-fill skills" style="width: 0%"></div>
</div>
</div>
<div class="mb-4">
<div class="flex justify-between mb-1">
<span class="text-sm text-gray-600">Experience Match</span>
<span id="experienceScore" class="text-sm font-medium text-gray-800">0%</span>
</div>
<div class="progress-bar">
<div class="progress-bar-fill experience" style="width: 0%"></div>
</div>
</div>
<div class="mb-4">
<div class="flex justify-between mb-1">
<span class="text-sm text-gray-600">Education Match</span>
<span id="educationScore" class="text-sm font-medium text-gray-800">0%</span>
</div>
<div class="progress-bar">
<div class="progress-bar-fill education" style="width: 0%"></div>
</div>
</div>
<div>
<div class="flex justify-between mb-1">
<span class="text-sm text-gray-600">Keywords Match</span>
<span id="keywordsScore" class="text-sm font-medium text-gray-800">0%</span>
</div>
<div class="progress-bar">
<div class="progress-bar-fill keywords" style="width: 0%"></div>
</div>
</div>
</div>
</div>
</section>
<section class="bg-white rounded shadow-sm p-6">
<h2 class="text-lg font-semibold text-gray-800 mb-6">Skills Analysis</h2>
<div class="overflow-x-auto">
<table class="w-full">
<thead>
<tr class="border-b border-gray-100">
<th class="text-left py-3 px-4 text-sm font-medium text-gray-500">SKILL</th>
<th class="text-center py-3 px-4 text-sm font-medium text-gray-500">STATUS</th>
<th class="text-right py-3 px-4 text-sm font-medium text-gray-500">MATCH</th>
</tr>
</thead>
<tbody id="skillsTable">
<tr class="border-b border-gray-50">
<td class="py-3 px-4 text-sm text-gray-800">React.js</td>
<td class="py-3 px-4 text-center">
<span class="status-badge found">Found</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">100%</td>
</tr>
<tr class="border-b border-gray-50">
<td class="py-3 px-4 text-sm text-gray-800">Node.js</td>
<td class="py-3 px-4 text-center">
<span class="status-badge found">Found</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">100%</td>
</tr>
<tr class="border-b border-gray-50">
<td class="py-3 px-4 text-sm text-gray-800">TypeScript</td>
<td class="py-3 px-4 text-center">
<span class="status-badge partial">Partial</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">60%</td>
</tr>
<tr class="border-b border-gray-50">
<td class="py-3 px-4 text-sm text-gray-800">GraphQL</td>
<td class="py-3 px-4 text-center">
<span class="status-badge missing">Missing</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">0%</td>
</tr>
<tr>
<td class="py-3 px-4 text-sm text-gray-800">AWS</td>
<td class="py-3 px-4 text-center">
<span class="status-badge found">Found</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">100%</td>
</tr>
</tbody>
</table>
</div>
</section>
</div>
<div id="emptyState" class="flex flex-col items-center justify-center h-full py-16">
<div class="w-20 h-20 flex items-center justify-center bg-primary bg-opacity-10 rounded-full mb-4">
<i class="ri-file-search-line text-primary text-3xl"></i>
</div>
<h3 class="text-lg font-medium text-gray-800 mb-2">No Analysis Yet</h3>
<p class="text-gray-500 text-center max-w-md">Upload your resume and paste a job description to see your compatibility analysis</p>
</div>
</div>
</main>
<script>
// DOM Elements
const dropArea = document.getElementById('dropArea');
const fileInput = document.getElementById('fileInput');
const browseButton = document.getElementById('browseButton');
const jobDescription = document.getElementById('jobDescription');
const analyzeButton = document.getElementById('analyzeButton');
const sampleButton = document.getElementById('sampleButton');
const resultsSection = document.getElementById('resultsSection');
const emptyState = document.getElementById('emptyState');
const overallScore = document.getElementById('overallScore');
const skillsScore = document.getElementById('skillsScore');
const experienceScore = document.getElementById('experienceScore');
const educationScore = document.getElementById('educationScore');
const keywordsScore = document.getElementById('keywordsScore');
const skillsTable = document.getElementById('skillsTable');
// Sample data
const sampleJobDescription = `Senior Frontend Developer
Requirements:
- 5+ years of experience with React.js
- Strong knowledge of JavaScript, HTML5, and CSS3
- Experience with Node.js and RESTful APIs
- Familiarity with TypeScript
- Experience with AWS services
- Knowledge of GraphQL is a plus
- Bachelor's degree in Computer Science or related field
- Excellent problem-solving skills`;
const sampleResumeData = {
name: "Alex Johnson",
email: "alex.johnson@example.com",
phone: "(555) 123-4567",
skills: ["React.js", "JavaScript", "HTML5", "CSS3", "Node.js", "AWS", "REST APIs", "Basic TypeScript"],
experience: [
{
title: "Frontend Developer",
company: "TechCorp Inc.",
duration: "2018 - Present",
description: "Developed and maintained React.js applications, worked with RESTful APIs, implemented responsive designs"
},
{
title: "Junior Web Developer",
company: "WebSolutions LLC",
duration: "2016 - 2018",
description: "Built websites using JavaScript, HTML5, and CSS3"
}
],
education: [
{
degree: "Bachelor of Science in Computer Science",
institution: "University of Technology",
year: "2016"
}
]
};
// Event Listeners
browseButton.addEventListener('click', () => {
fileInput.click();
});
fileInput.addEventListener('change', handleFileUpload);
dropArea.addEventListener('dragover', (e) => {
e.preventDefault();
dropArea.classList.add('active');
});
dropArea.addEventListener('dragleave', () => {
dropArea.classList.remove('active');
});
dropArea.addEventListener('drop', (e) => {
e.preventDefault();
dropArea.classList.remove('active');
if (e.dataTransfer.files.length) {
fileInput.files = e.dataTransfer.files;
handleFileUpload();
}
});
analyzeButton.addEventListener('click', () => {
if (fileInput.files.length === 0 && !jobDescription.value.trim()) {
showNotification('Please upload a resume and provide a job description', 'error');
return;
}
// In a real application, you would send the file and job description to the backend
// For demo purposes, we'll simulate the analysis
analyzeResume();
});
sampleButton.addEventListener('click', () => {
jobDescription.value = sampleJobDescription;
analyzeResume();
});
// Functions
function handleFileUpload() {
if (fileInput.files.length > 0) {
const fileName = fileInput.files[0].name;
dropArea.innerHTML = `
<div class="w-12 h-12 flex items-center justify-center bg-green-100 rounded-full mb-3">
<i class="ri-check-line text-green-500 text-xl"></i>
</div>
<p class="text-gray-800 font-medium">${fileName}</p>
<p class="text-gray-400 text-sm mt-1">File uploaded successfully</p>
<button id="changeFileBtn" class="mt-3 text-primary text-sm">Change file</button>
`;
document.getElementById('changeFileBtn').addEventListener('click', (e) => {
e.stopPropagation();
resetDropArea();
fileInput.value = '';
fileInput.click();
});
}
}
function resetDropArea() {
dropArea.innerHTML = `
<div class="w-16 h-16 flex items-center justify-center bg-primary bg-opacity-10 rounded-full mb-4">
<i class="ri-file-upload-line text-primary text-2xl"></i>
</div>
<p class="text-gray-600 mb-2 text-center">Drag and drop your resume here</p>
<p class="text-gray-400 text-sm mb-4">Supported formats: PDF, DOCX, TXT</p>
<button id="browseButton" class="bg-primary text-white py-2 px-6 !rounded-button whitespace-nowrap">Browse Files</button>
`;
document.getElementById('browseButton').addEventListener('click', () => {
fileInput.click();
});
}
// Backend simulation functions
function analyzeResume() {
// Show loading state
analyzeButton.disabled = true;
analyzeButton.innerHTML = '<i class="ri-loader-4-line animate-spin mr-2"></i> Analyzing...';
// In a real application, we would send the file to the backend
// Here we'll simulate the backend processing
const formData = new FormData();
if (fileInput.files.length > 0) {
formData.append('resume', fileInput.files[0]);
} else {
// Using sample resume data when no file is uploaded
formData.append('useSample', 'true');
}
formData.append('jobDescription', jobDescription.value || sampleJobDescription);
// Simulate API call to backend
mockBackendAnalysis(formData)
.then(response => {
// Update UI with results
updateUIWithResults(response);
// Reset button
analyzeButton.disabled = false;
analyzeButton.innerHTML = 'Analyze Compatibility';
showNotification('Analysis completed successfully!', 'success');
})
.catch(error => {
analyzeButton.disabled = false;
analyzeButton.innerHTML = 'Analyze Compatibility';
showNotification(error.message, 'error');
});
}
// Mock backend API call
function mockBackendAnalysis(formData) {
return new Promise((resolve, reject) => {
// Simulate network delay
setTimeout(() => {
try {
// Extract job description from form data
const jobDesc = formData.get('jobDescription');
// Parse job description to extract requirements
const parsedJobRequirements = parseJobDescription(jobDesc);
// Get resume data (either from file or sample)
const resumeData = formData.get('useSample') === 'true'
? sampleResumeData
: parseResumeFile(formData.get('resume'));
// Perform the analysis
const analysisResult = performAnalysis(resumeData, parsedJobRequirements);
resolve(analysisResult);
} catch (error) {
reject({ message: 'Error analyzing resume: ' + error.message });
}
}, 2000);
});
}
// Parse job description to extract requirements
function parseJobDescription(jobDesc) {
// In a real backend, this would use NLP to extract requirements
// Here we'll use a simple keyword-based approach
const requirements = {
skills: [],
experience: 0,
education: '',
keywords: []
};
// Extract skills (simplified)
const skillKeywords = [
'React.js', 'JavaScript', 'HTML5', 'CSS3', 'Node.js',
'TypeScript', 'GraphQL', 'AWS', 'RESTful', 'REST API'
];
skillKeywords.forEach(skill => {
if (jobDesc.toLowerCase().includes(skill.toLowerCase())) {
requirements.skills.push(skill);
}
});
// Extract experience requirement (simplified)
const expMatch = jobDesc.match(/(\d+)\+?\s*years?/i);
if (expMatch) {
requirements.experience = parseInt(expMatch[1]);
}
// Extract education requirement (simplified)
if (jobDesc.toLowerCase().includes('bachelor')) {
requirements.education = "Bachelor's degree";
} else if (jobDesc.toLowerCase().includes('master')) {
requirements.education = "Master's degree";
}
// Extract additional keywords
const additionalKeywords = [
'problem-solving', 'team player', 'communication', 'agile',
'scrum', 'testing', 'CI/CD', 'responsive design'
];
additionalKeywords.forEach(keyword => {
if (jobDesc.toLowerCase().includes(keyword.toLowerCase())) {
requirements.keywords.push(keyword);
}
});
return requirements;
}
// Parse resume file (in a real backend, this would handle different file formats)
function parseResumeFile(file) {
// In a real backend, this would extract text from PDF/DOCX/TXT
// For this simulation, we'll just return the sample data
return sampleResumeData;
}
// Perform the actual analysis
function performAnalysis(resume, jobRequirements) {
// Calculate skills match
const skillsAnalysis = analyzeSkills(resume.skills, jobRequirements.skills);
// Calculate experience match
const experienceYears = calculateExperienceYears(resume.experience);
const experienceScore = jobRequirements.experience > 0
? Math.min(100, (experienceYears / jobRequirements.experience) * 100)
: 80; // Default if no specific requirement
// Calculate education match
const educationScore = analyzeEducation(resume.education, jobRequirements.education);
// Calculate keywords match
const keywordsScore = analyzeKeywords(resume, jobRequirements.keywords);
// Calculate overall score (weighted average)
const overallScore = Math.round(
(skillsAnalysis.overallMatch * 0.4) +
(experienceScore * 0.3) +
(educationScore * 0.2) +
(keywordsScore * 0.1)
);
return {
overallScore,
skillsScore: Math.round(skillsAnalysis.overallMatch),
experienceScore: Math.round(experienceScore),
educationScore: Math.round(educationScore),
keywordsScore: Math.round(keywordsScore),
skillsDetails: skillsAnalysis.skillsDetails
};
}
// Analyze skills match
function analyzeSkills(resumeSkills, requiredSkills) {
if (requiredSkills.length === 0) {
return { overallMatch: 100, skillsDetails: [] };
}
const skillsDetails = [];
let totalMatch = 0;
requiredSkills.forEach(requiredSkill => {
// Check for exact match
const exactMatch = resumeSkills.find(
skill => skill.toLowerCase() === requiredSkill.toLowerCase()
);
if (exactMatch) {
skillsDetails.push({
name: requiredSkill,
status: "found",
match: 100
});
totalMatch += 100;
} else {
// Check for partial match
const partialMatch = resumeSkills.find(
skill => skill.toLowerCase().includes(requiredSkill.toLowerCase()) ||
requiredSkill.toLowerCase().includes(skill.toLowerCase())
);
if (partialMatch) {
skillsDetails.push({
name: requiredSkill,
status: "partial",
match: 60
});
totalMatch += 60;
} else {
skillsDetails.push({
name: requiredSkill,
status: "missing",
match: 0
});
}
}
});
return {
overallMatch: totalMatch / requiredSkills.length,
skillsDetails
};
}
// Calculate years of experience
function calculateExperienceYears(experiences) {
let totalYears = 0;
experiences.forEach(exp => {
const duration = exp.duration;
// Parse duration like "2018 - Present" or "2016 - 2018"
const years = duration.split('-').map(year => year.trim());
const startYear = parseInt(years[0]);
const endYear = years[1].toLowerCase() === 'present'
? new Date().getFullYear()
: parseInt(years[1]);
totalYears += (endYear - startYear);
});
return totalYears;
}
// Analyze education match
function analyzeEducation(education, requiredEducation) {
if (!requiredEducation) {
return 90; // Default if no specific requirement
}
// Check if any education entry matches the requirement
for (const edu of education) {
const degree = edu.degree.toLowerCase();
if (requiredEducation.toLowerCase().includes('bachelor') &&
degree.includes('bachelor')) {
return 100;
}
if (requiredEducation.toLowerCase().includes('master') &&
degree.includes('master')) {
return 100;
}
// If they require master's but candidate has bachelor's
if (requiredEducation.toLowerCase().includes('master') &&
degree.includes('bachelor')) {
return 70;
}
}
return 50; // Some education, but not matching requirement
}
// Analyze keywords match
function analyzeKeywords(resume, keywords) {
if (keywords.length === 0) {
return 100; // No specific keywords required
}
let matchCount = 0;
// Convert resume to a single string for keyword searching
const resumeText = JSON.stringify(resume).toLowerCase();
keywords.forEach(keyword => {
if (resumeText.includes(keyword.toLowerCase())) {
matchCount++;
}
});
return (matchCount / keywords.length) * 100;
}
// Update UI with analysis results
function updateUIWithResults(results) {
// Show results section, hide empty state
emptyState.classList.add('hidden');
resultsSection.classList.remove('hidden');
// Update scores
overallScore.textContent = `${results.overallScore}%`;
skillsScore.textContent = `${results.skillsScore}%`;
experienceScore.textContent = `${results.experienceScore}%`;
educationScore.textContent = `${results.educationScore}%`;
keywordsScore.textContent = `${results.keywordsScore}%`;
// Update progress bars
document.querySelector('.progress-bar-fill.skills').style.width = `${results.skillsScore}%`;
document.querySelector('.progress-bar-fill.experience').style.width = `${results.experienceScore}%`;
document.querySelector('.progress-bar-fill.education').style.width = `${results.educationScore}%`;
document.querySelector('.progress-bar-fill.keywords').style.width = `${results.keywordsScore}%`;
// Update circular progress
const progressCircle = document.querySelector('.circular-progress .progress');
const circumference = 2 * Math.PI * 54;
const offset = circumference - (results.overallScore / 100) * circumference;
progressCircle.style.strokeDashoffset = offset;
// Update skills table
updateSkillsTable(results.skillsDetails);
}
// Show notification
function showNotification(message, type = 'info') {
// Create notification element
const notification = document.createElement('div');
notification.className = `fixed top-4 right-4 px-6 py-3 rounded shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
// Set styles based on type
if (type === 'success') {
notification.classList.add('bg-green-50', 'text-green-800', 'border-l-4', 'border-green-500');
} else if (type === 'error') {
notification.classList.add('bg-red-50', 'text-red-800', 'border-l-4', 'border-red-500');
} else {
notification.classList.add('bg-blue-50', 'text-blue-800', 'border-l-4', 'border-blue-500');
}
// Add content
notification.innerHTML = `
<div class="flex items-center">
<div class="flex-shrink-0 w-5 h-5 mr-3">
<i class="ri-${type === 'success' ? 'check-line' : type === 'error' ? 'error-warning-line' : 'information-line'}"></i>
</div>
<div>${message}</div>
<button class="ml-4 text-gray-500 hover:text-gray-700 focus:outline-none">
<i class="ri-close-line"></i>
</button>
</div>
`;
// Add to DOM
document.body.appendChild(notification);
// Animate in
setTimeout(() => {
notification.classList.remove('translate-x-full');
notification.classList.add('translate-x-0');
}, 10);
// Add close button functionality
const closeButton = notification.querySelector('button');
closeButton.addEventListener('click', () => {
notification.classList.remove('translate-x-0');
notification.classList.add('translate-x-full');
setTimeout(() => {
notification.remove();
}, 300);
});
// Auto remove after 5 seconds
setTimeout(() => {
if (document.body.contains(notification)) {
notification.classList.remove('translate-x-0');
notification.classList.add('translate-x-full');
setTimeout(() => {
notification.remove();
}, 300);
}
}, 5000);
}
function updateSkillsTable(skills) {
skillsTable.innerHTML = '';
skills.forEach((skill, index) => {
const isLast = index === skills.length - 1;
const row = document.createElement('tr');
row.className = isLast ? '' : 'border-b border-gray-50';
row.innerHTML = `
<td class="py-3 px-4 text-sm text-gray-800">${skill.name}</td>
<td class="py-3 px-4 text-center">
<span class="status-badge ${skill.status}">${skill.status.charAt(0).toUpperCase() + skill.status.slice(1)}</span>
</td>
<td class="py-3 px-4 text-right text-sm font-medium text-gray-800">${skill.match}%</td>
`;
skillsTable.appendChild(row);
});
}
</script>
</body>
</html>
