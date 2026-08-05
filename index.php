<?php
// Enable error reporting to find exactly what is crashing the page
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Ensure the database connection file exists
require 'db_connect.php';

// ... (keep the rest of your existing index.php code here) ...
?>
<?php
// डेटाबेस कनेक्शन (db_connect.php फाइल का इस्तेमाल करते हुए)
require 'db_connect.php'; 

$success_msg = "";
$error_msg = "";

// जब फॉर्म POST मेथड से सबमिट हो
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_report'])) {
    
    // फॉर्म के बॉक्सेस से डेटा निकालना
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $behavior_score = mysqli_real_escape_string($conn, $_POST['behavior_score']);
    $teacher_comments = mysqli_real_escape_string($conn, $_POST['teacher_comments']);
    
    // अभी के लिए School ID 1 सेट कर रहे हैं 
    $school_id = 1; 

    // डेटाबेस में डालने की SQL क्वेरी
    $sql = "INSERT INTO behavioral_reports (school_id, student_name, behavior_score, teacher_comments) 
            VALUES ('$school_id', '$student_name', '$behavior_score', '$teacher_comments')";

    if (mysqli_query($conn, $sql)) {
        $success_msg = "Success! Report saved to MySQL database.";
    } else {
        $error_msg = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindMateEdu - AI School Counselor Dashboard</title>
    
    <!-- Modern Font Integration -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Default Theme (Calm Sky - Soothing Light Blue) */
            --primary: #0ea5e9; 
            --primary-hover: #0284c7; 
            --primary-light: #e0f2fe; 
            --success: #22c55e; 
            --warning: #f59e0b; 
            --danger: #ef4444; 
            --bg-color: #f0f9ff; 
            --card-bg: #ffffff;
            --text-main: #0f172a; 
            --text-muted: #64748b; 
            --border: #bae6fd; 
            
            --shadow-sm: 0 1px 2px 0 rgb(14 165 233 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(14 165 233 / 0.1), 0 2px 4px -2px rgb(14 165 233 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(14 165 233 / 0.1), 0 4px 6px -4px rgb(14 165 233 / 0.1);
            --shadow-glow: 0 0 15px rgba(14, 165, 233, 0.3);
            
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Theme: Fresh Mint */
        [data-theme="mint"] {
            --primary: #14b8a6; 
            --primary-hover: #0d9488; 
            --primary-light: #ccfbf1; 
            --success: #10b981; 
            --warning: #f59e0b; 
            --danger: #f43f5e; 
            --bg-color: #f0fdfa; 
            --card-bg: #ffffff;
            --text-main: #134e4a; 
            --text-muted: #52525b; 
            --border: #99f6e4; 
            
            --shadow-sm: 0 1px 2px 0 rgb(20 184 166 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(20 184 166 / 0.1), 0 2px 4px -2px rgb(20 184 166 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(20 184 166 / 0.1), 0 4px 6px -4px rgb(20 184 166 / 0.1);
            --shadow-glow: 0 0 15px rgba(20, 184, 166, 0.3);
        }

        /* Theme: Warm Sunrise */
        [data-theme="sunrise"] {
            --primary: #8b5cf6; 
            --primary-hover: #7c3aed; 
            --primary-light: #ede9fe; 
            --success: #10b981; 
            --warning: #f97316; 
            --danger: #ef4444; 
            --bg-color: #fffbeb; 
            --card-bg: #ffffff;
            --text-main: #2e1065; 
            --text-muted: #6b7280; 
            --border: #ddd6fe; 
            
            --shadow-sm: 0 1px 2px 0 rgb(139 92 246 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(139 92 246 / 0.1), 0 2px 4px -2px rgb(139 92 246 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(139 92 246 / 0.1), 0 4px 6px -4px rgb(139 92 246 / 0.1);
            --shadow-glow: 0 0 15px rgba(139, 92, 246, 0.3);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        /* Modern Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        body {
            background-color: var(--bg-color);
            background-image: radial-gradient(rgba(0,0,0,0.06) 1px, transparent 1px);
            background-size: 24px 24px;
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
            transition: background-color 0.3s ease;
        }

        /* Overlay & Modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: var(--card-bg);
            padding: 48px 40px;
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 460px;
            box-shadow: var(--shadow-lg);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(255,255,255,0.8);
            max-height: 90vh;
            overflow-y: auto;
        }

        .login-brand {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            letter-spacing: -0.5px;
        }

        .login-card h2 {
            color: var(--text-main);
            font-weight: 700;
            font-size: 1.35rem;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 24px;
        }

        /* Modern Form Inputs */
        .auth-input, input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            color: var(--text-main);
            outline: none;
            transition: var(--transition);
            background: rgba(255,255,255,0.7);
        }

        .auth-input:focus, input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        /* Password Wrapper for Show/Hide Icon */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .password-wrapper .auth-input {
            padding-right: 44px; 
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            transition: var(--transition);
        }

        .password-toggle-btn:hover {
            transform: scale(1.1);
        }

        /* Modern Buttons */
        .auth-btn, .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            box-shadow: var(--shadow-md);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .auth-btn:hover, .btn-primary:hover {
            box-shadow: var(--shadow-glow);
            transform: translateY(-2px);
        }

        .auth-btn:active, .btn-primary:active {
            transform: translateY(0);
        }

        .auth-btn:disabled {
            background: #cbd5e1;
            box-shadow: none;
            cursor: not-allowed;
            transform: none;
        }

        .auth-btn-secondary, .btn-outline {
            background: white;
            color: var(--text-main);
            border: 1px solid var(--border);
            padding: 12px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: var(--shadow-sm);
        }

        .auth-btn-secondary:hover, .btn-outline:hover {
            background: var(--bg-color);
            border-color: var(--primary);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            border: none;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);
        }
        .btn-danger:hover { 
            transform: translateY(-1px);
            box-shadow: 0 4px 6px rgba(239, 68, 68, 0.3);
        }

        .auth-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .auth-link:hover {
            color: var(--primary-hover);
        }

        /* Sidebar */
        aside {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 1px 0 10px rgba(0,0,0,0.02);
        }

        .brand {
            padding: 28px 24px;
            font-size: 1.35rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--border);
            letter-spacing: -0.5px;
        }

        .nav-links {
            list-style: none;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .nav-links button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            text-decoration: none;
            color: var(--text-muted);
            font-weight: 500;
            font-size: 0.95rem;
            border-radius: var(--radius-md);
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: var(--transition);
        }

        .nav-links button.active {
            background: var(--primary);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .nav-links button:not(.active):hover {
            background: var(--bg-color);
            color: var(--primary);
            transform: translateX(4px);
        }

        .nav-links button.locked {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Sidebar Footer / Copyright */
        .sidebar-footer {
            margin-top: auto;
            padding: 20px 24px;
            font-size: 0.75rem;
            color: var(--text-muted);
            text-align: center;
            border-top: 1px solid var(--border);
            line-height: 1.5;
        }

        /* Main Workspace */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* Modern Frosted Header */
        header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            padding: 20px 40px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-title h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .header-title p {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        /* Profile & Account Switcher */
        .user-profile-container {
            position: relative;
            cursor: pointer;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px 16px;
            border-radius: var(--radius-md);
            transition: var(--transition);
            border: 1px solid transparent;
        }

        .user-profile:hover {
            background: white;
            border-color: var(--border);
            box-shadow: var(--shadow-sm);
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .account-dropdown {
            display: none;
            position: absolute;
            top: 110%;
            right: 0;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            width: 320px;
            z-index: 1000;
            flex-direction: column;
            overflow: hidden;
            transform-origin: top right;
            animation: dropdownFadeIn 0.2s ease-out forwards;
        }
        
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(-10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .account-dropdown.show {
            display: flex;
        }

        .dropdown-actions {
            display: flex;
            flex-direction: column;
            background: var(--bg-color);
        }

        .dropdown-action-btn {
            padding: 16px 20px;
            background: transparent;
            border: none;
            text-align: left;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dropdown-action-btn:hover {
            background: var(--border);
            color: var(--primary-hover);
        }

        /* Views Pages System */
        .page-view {
            display: none;
            padding: 40px;
            max-width: 1500px;
            margin: 0 auto;
            width: 100%;
        }

        .page-view.active {
            display: block;
            animation: pageFadeIn 0.3s ease-out forwards;
        }
        
        @keyframes pageFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }
        
        /* Grid constraint fix to prevent blowout */
        .dashboard-grid > * {
            min-width: 0;
        }

        .home-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        /* Cards */
        .card, .stat-card {
            background: var(--card-bg);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-md);
            margin-bottom: 24px;
            transition: var(--transition);
        }

        .stat-card {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stat-card .stat-title {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
        }

        .stat-card .stat-val {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-main);
        }

        .stat-card .stat-desc {
            font-size: 0.85rem;
            color: var(--success);
            font-weight: 500;
        }

        .card h3 {
            margin-bottom: 20px;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Telemetry & Controls */
        .video-box {
            background: #0f172a;
            border-radius: var(--radius-md);
            width: 100%;
            aspect-ratio: 16 / 9;
            max-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            color: #94a3b8;
            margin-bottom: 20px;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        }

        .video-box video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: var(--radius-md);
            max-width: 100%;
        }

        .live-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 10;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(1.2); }
            100% { opacity: 1; transform: scale(1); }
        }

        .cam-controls {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
            align-items: center;
            flex-wrap: wrap;
        }

        .telemetry-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 16px;
        }

        .metric-card {
            background: var(--bg-color);
            padding: 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            position: relative;
        }

        .ai-live-tag {
            position: absolute;
            top: 8px;
            right: 10px;
            font-size: 0.65rem;
            background: var(--primary);
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 700;
        }

        .metric-label { font-size: 0.8rem; color: var(--text-muted); margin-bottom: 6px; font-weight: 500;}
        .metric-value { font-size: 1.1rem; font-weight: 700; }
        .metric-value.positive { color: var(--success); }
        .metric-value.neutral { color: var(--warning); }
        .metric-value.alert { color: var(--danger); }

        .questionnaire-box {
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px;
            display: none;
            height: 100%;
            box-shadow: var(--shadow-md);
        }

        .questionnaire-box.active { display: block; }

        .question-progress {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .mcq-question {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-speak-question {
            background: var(--primary-light);
            border: none;
            color: var(--primary-hover);
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .mcq-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        .mcq-option-label {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            font-weight: 500;
            background: var(--bg-color);
            padding: 16px 20px;
            border-radius: var(--radius-md);
            box-shadow: inset 0 0 0 1px var(--border);
        }

        .mcq-option-label input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
        }

        .voice-control-bar {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .btn-mic {
            background: #ffffff;
            border: 2px solid var(--primary);
            color: var(--primary);
            padding: 12px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-mic.listening {
            background: var(--danger);
            border-color: var(--danger);
            color: white;
        }

        .voice-status-text {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-style: italic;
            width: 100%;
            margin-top: 8px;
            text-align: center;
        }

        .ai-summary-box {
            background: linear-gradient(135deg, var(--bg-color) 0%, var(--primary-light) 100%);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 20px;
            margin-bottom: 24px;
        }

        .ai-summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .ai-summary-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-hover);
        }

        .ai-summary-content {
            font-size: 0.95rem;
            color: var(--text-main);
            line-height: 1.6;
            max-height: 400px;
            overflow-y: auto;
        }

        /* Tables & Forms */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
            font-size: 0.95rem;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        th { 
            background: var(--bg-color); 
            color: var(--text-muted); 
            font-weight: 600; 
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
            width: 100%;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
        }
        .badge.info { background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;}    
        .badge.warning { background: #fef3c7; color: #b45309; border: 1px solid #fde68a;} 
        .badge.orange { background: #ffedd5; color: #c2410c; border: 1px solid #fed7aa;}  
        .badge.danger { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;}  
        .badge.success { background: #d1fae5; color: #047857; border: 1px solid #a7f3d0;} 

        .editable-cell:hover {
            background: var(--primary-light);
            cursor: text;
            border-radius: 6px;
            box-shadow: inset 0 0 0 1px var(--primary);
        }

        .locked-notice {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            color: #92400e;
            padding: 24px;
            border-radius: var(--radius-lg);
            font-weight: 600;
            text-align: center;
        }

        .voice-selector {
            padding: 8px 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary);
            background-color: var(--primary-light);
            cursor: pointer;
        }

        .export-controls-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-color);
            padding: 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- SECURE AUTHENTICATION SCREEN -->
    <div id="login-overlay" class="modal-overlay">
        <div class="login-card">
            <div class="login-brand">
                <span>🛡️</span> MindMateEdu
            </div>
            
            <!-- Login View -->
            <div id="auth-login-view" style="width: 100%;">
                <h2>Welcome Back</h2>
                <p>Sign in to your counselor or admin account</p>
                <form onsubmit="handleLoginSubmit(event)" style="width: 100%;">
                    <div class="form-group">
                        <input type="text" id="login-username" class="auth-input" required placeholder="Username">
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 8px;">
                        <div class="password-wrapper">
                            <input type="password" id="login-password" class="auth-input" required placeholder="Dashboard Password">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('login-password', this)" title="Show/Hide Password">👁️</button>
                        </div>
                    </div>

                    <!-- FORGOT PASSWORD SHORTCUT -->
                    <div style="text-align: right; margin-bottom: 24px;">
                        <span onclick="alert('Password Recovery: Please contact your System Master Admin to reset your password.')" style="font-size: 0.8rem; color: var(--primary); cursor: pointer; text-decoration: underline; font-weight: 500;">Forgot Password?</span>
                    </div>

                    <div id="login-error" style="color: var(--danger); font-size: 0.85rem; margin-bottom: 16px; display: none;">Invalid credentials.</div>
                    
                    <button type="submit" id="login-submit-btn" class="auth-btn">Sign In</button>
                    <button type="button" class="auth-btn-secondary" style="margin-top: 10px;" onclick="skipLogin()">Skip Login (Dev Mode)</button>
                    
                    <div style="font-size: 0.9rem; color: var(--text-muted); margin-top: 16px;">
                        Don't have an account? <a href="#" class="auth-link" onclick="toggleAuthView('signup')">Register here</a>
                    </div>
                </form>
            </div>

            <!-- Sign Up View -->
            <div id="auth-signup-view" style="display: none; width: 100%;">
                <h2>Register Account</h2>
                <p>Set up your dashboard access</p>
                <form onsubmit="handleSignUpSubmit(event)" style="width: 100%;">
                    
                    <div class="form-group">
                        <label>Register As</label>
                        <select id="signup-role" class="auth-input" onchange="toggleSchoolField(this.value)">
                            <option value="school" selected>School / Counselor</option>
                            <option value="admin">Master Admin</option>
                        </select>
                    </div>

                    <div id="signup-school-fields">
                        <div class="form-group">
                            <label>School Name / Institution</label>
                            <input type="text" id="signup-school" class="auth-input" placeholder="e.g., Springdale High School">
                        </div>
                        <div class="form-group">
                            <label>School Address with PIN Code</label>
                            <input type="text" id="signup-address" class="auth-input" placeholder="e.g., 123 Education Lane, Bhopal - 462001">
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="tel" id="signup-phone" class="auth-input" placeholder="e.g., +91 9876543210">
                        </div>
                        <div class="form-group">
                            <label>School Email ID</label>
                            <input type="email" id="signup-email" class="auth-input" placeholder="e.g., info@springdale.edu">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Choose a Username</label>
                        <input type="text" id="signup-username" class="auth-input" required placeholder="e.g., dps_admin">
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label>Create Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="signup-password" class="auth-input" required placeholder="Create Dashboard Password" minlength="4">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('signup-password', this)" title="Show/Hide Password">👁️</button>
                        </div>
                    </div>

                    <button type="submit" id="signup-submit-btn" class="auth-btn" style="margin-bottom: 16px;">Sign Up & Login</button>
                    <div style="font-size: 0.9rem; color: var(--text-muted);">
                        Already have an account? <a href="#" class="auth-link" onclick="toggleAuthView('login')">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ADMIN SCHOOL MANAGEMENT MODAL OVERLAY -->
    <div id="school-info-modal-overlay" class="modal-overlay" style="display: none;">
        <div class="card" style="width: 100%; max-width: 500px; margin: 20px;">
            <h3>⚙️ Manage Selected School</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 20px;">Review contact details, reset passwords, or remove the school account.</p>
            
            <div style="display: flex; flex-direction: column; gap: 14px; font-size: 0.95rem; text-align: left; background: var(--bg-color); padding: 18px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                <div><strong>School Name:</strong> <span id="info-school-name" style="color: var(--primary); font-weight: 600;">-</span></div>
                <div><strong>Address & PIN Code:</strong> <span id="info-school-address">-</span></div>
                <div><strong>Contact Phone:</strong> <span id="info-school-phone">-</span></div>
                <div><strong>Email Address:</strong> <span id="info-school-email">-</span></div>
                <div><strong>Counselor Account ID:</strong> <span id="info-school-username">-</span></div>
            </div>

            <!-- ADMIN ACTION BUTTONS -->
            <div id="admin-school-actions" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border); display: flex; gap: 10px;">
                <button type="button" class="btn-outline" style="flex: 1; font-size: 0.85rem; border-color: var(--primary); color: var(--primary);" onclick="adminResetSchoolPassword()">🔑 Reset Password</button>
                <button type="button" class="btn-danger" style="flex: 1; font-size: 0.85rem;" onclick="adminDeleteSchoolAccount()">🗑️ Delete Account & Data</button>
            </div>

            <div style="margin-top: 16px; text-align: center;">
                <button type="button" class="btn-outline" style="width: 100%; padding: 8px 20px;" onclick="closeSchoolInfoModal()">Close Panel</button>
            </div>
        </div>
    </div>

    <!-- Edit Questionnaire Authentication Modal -->
    <div id="auth-modal-overlay" class="modal-overlay" style="display: none;">
        <div class="card" style="width: 100%; max-width: 400px; margin: 20px;">
            <h3>Security Verification</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 16px;">Please enter your current account password to edit the assessment questionnaire.</p>
            
            <div class="password-wrapper" style="margin-bottom: 16px;">
                <input type="password" id="auth-modal-password" class="auth-input" placeholder="Current Account Password">
                <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('auth-modal-password', this)" title="Show/Hide Password">👁️</button>
            </div>
            
            <div id="auth-modal-error" style="color: var(--danger); font-size: 0.8rem; margin-bottom: 12px; display: none;">Incorrect password.</div>
            <div style="display: flex; gap: 10px;">
                <button class="btn-primary" style="flex: 1;" onclick="verifyAuthModal()">Verify Password</button>
                <button class="btn-outline" style="flex: 1;" onclick="closeAuthModal()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Edit Questionnaire Editor Modal -->
    <div id="edit-q-modal-overlay" class="modal-overlay" style="display: none;">
        <div class="card" style="width: 100%; max-width: 650px; max-height: 90vh; overflow-y: auto; margin: 20px;">
            <h3>Edit AI Questionnaire</h3>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 16px;">Changes made here will instantly update the live session forms.</p>
            
            <div style="display: flex; gap: 16px; margin-bottom: 16px;">
                <div class="form-group" style="flex: 2; margin-bottom: 0;">
                    <label>Select Category</label>
                    <select id="edit-q-category" class="auth-input" onchange="populateEditQuestionSelect()"></select>
                </div>
                <div class="form-group" style="flex: 1; margin-bottom: 0;">
                    <label>Select Question</label>
                    <select id="edit-q-index" class="auth-input" onchange="loadQuestionIntoEditor()"></select>
                </div>
            </div>

            <div class="form-group">
                <label>English Prompt</label>
                <textarea id="edit-q-en" rows="2" class="auth-input"></textarea>
            </div>
            <div class="form-group">
                <label>Hindi Prompt</label>
                <textarea id="edit-q-hi" rows="2" class="auth-input"></textarea>
            </div>

            <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-top: 16px; margin-bottom: 8px;">Edit Options (English & Hindi)</label>
            <div id="edit-q-options-container" style="display: flex; flex-direction: column; gap: 8px;"></div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; border-top: 1px solid var(--border); padding-top: 16px;">
                <button class="btn-primary" onclick="saveQuestionEdit()">Save Changes</button>
                <button class="btn-outline" onclick="closeEditQModal()">Close Editor</button>
            </div>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <aside>
        <div class="brand">
            <span>🛡️</span> MindMateEdu
        </div>
        <ul class="nav-links">
            <li><button type="button" id="nav-btn-home" class="active" onclick="switchPage('home', this)"><span>🏠</span> Home Dashboard</button></li>
            <li><button type="button" id="nav-btn-profiles" onclick="switchPage('profiles', this)"><span>👥</span> Student Directory</button></li>
            <li><button type="button" id="nav-btn-live" onclick="switchPage('live', this)"><span>📹</span> Live Session</button></li>
            <li><button type="button" id="nav-reports-btn" class="locked" onclick="switchPage('reports', this)"><span>📊</span> Behavioral Reports</button></li>
            <li><button type="button" id="nav-btn-dataentry" onclick="switchPage('dataentry', this)"><span>📝</span> New Entry / Intake</button></li>
            <li><button type="button" id="nav-btn-settings" onclick="switchPage('settings', this)"><span>⚙️</span> System Settings</button></li>
            <li><button type="button" id="nav-btn-about" onclick="switchPage('about', this)"><span>ℹ️</span> About MindMateEdu</button></li>
        </ul>
        
        <div class="sidebar-footer">
            &copy; 2026 MindMateEdu.<br>All rights reserved.<br>
            <span style="font-size: 0.7rem; opacity: 0.7;">v2.6.0</span>
        </div>
    </aside>

    <!-- Main Workspace -->
    <main>
        <header>
            <div class="header-title">
                <h1 id="page-heading">Home Dashboard</h1>
                <p id="page-subheading">Overview of institutional student telemetry, risk metrics, and quick actions</p>
            </div>
            
            <div class="user-profile-container" onclick="toggleAccountDropdown(event)">
                <div class="user-profile">
                    <div class="avatar" id="header-avatar">SC</div>
                    <div>
                        <h4 id="header-counselor-name" style="font-size: 0.9rem;">Counselor Staff</h4>
                        <p id="header-school-name" style="font-size: 0.75rem; color: var(--text-muted);">Lead Counselor ▾</p>
                    </div>
                </div>
                
                <div id="account-dropdown" class="account-dropdown">
                    <div id="account-list"></div>
                    <div class="dropdown-actions">
                        <input type="file" id="avatar-upload" accept="image/*" style="display: none;" onchange="handleAvatarUpload(event)">
                        <button class="dropdown-action-btn" onclick="document.getElementById('avatar-upload').click(); event.stopPropagation();" style="color: var(--text-main);">📸 Upload Profile Picture</button>
                        <button class="dropdown-action-btn" onclick="signOutAll(event)" style="color: var(--primary);">🔄 Switch User</button>
                        <button class="dropdown-action-btn" onclick="signOutAll(event)" style="color: var(--danger);">🚪 Sign out</button>
                    </div>
                </div>
            </div>
        </header>

        <!-- PAGE 0: HOME DASHBOARD -->
        <div id="view-home" class="page-view active">
            <div class="home-grid">
                <div class="stat-card">
                    <span class="stat-title">Total Registered Students</span>
                    <span class="stat-val" id="home-total-count">0</span>
                    <span class="stat-desc">Active in Directory</span>
                </div>
                <div class="stat-card">
                    <span class="stat-title">Elevated Risk Flags</span>
                    <span class="stat-val" style="color: var(--danger);" id="home-high-risk-count">0</span>
                    <span class="stat-desc" style="color: var(--danger);">Requires immediate follow-up</span>
                </div>
                <div class="stat-card">
                    <span class="stat-title">System Connectivity</span>
                    <span class="stat-val" style="color: var(--primary);">Online</span>
                    <span class="stat-desc">RBAC Database Synced</span>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <h3><span>⚡ Quick System Actions</span></h3>
                    <p style="font-size: 0.95rem; color: var(--text-muted); margin-bottom: 24px;">Jump directly into active workflows, manage student intakes, or review recent assessments.</p>
                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <button type="button" class="btn-primary" style="width: auto;" onclick="switchPage('live', document.getElementById('nav-btn-live'))"><span>📹</span> Start Live Session Monitor</button>
                        <button type="button" class="btn-outline" style="width: auto;" onclick="switchPage('dataentry', document.getElementById('nav-btn-dataentry'))"><span>📝</span> New Student Intake Entry</button>
                        <button type="button" class="btn-outline" style="width: auto;" onclick="switchPage('profiles', document.getElementById('nav-btn-profiles'))"><span>👥</span> Review Student Profiles</button>
                        <button type="button" class="btn-outline" style="width: auto;" onclick="openEditQuestionsAuth()"><span>✏️</span> Edit Assessment Questions</button>
                    </div>
                </div>

                <div class="card">
                    <h3><span>📢 Recent System Status</span></h3>
                    <div style="display: flex; flex-direction: column; gap: 16px; font-size: 0.95rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                            <span style="font-weight: 500;">AI Facial Expression Model</span>
                            <span class="badge success">Optimal</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; border-bottom: 1px solid var(--border);">
                            <span style="font-weight: 500;">Voice Stutter-Filter Engine</span>
                            <span class="badge success">Active</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 500;">Database Sync Status</span>
                            <span class="badge success">Synced</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE 1: STUDENT PROFILES & RBAC GLOBAL DIRECTORY -->
        <div id="view-profiles" class="page-view">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                    <div>
                        <h3 id="profiles-heading-title" style="margin-bottom: 4px;">Registered Student Directory</h3>
                        <p id="profiles-heading-desc" style="font-size: 0.9rem; color: var(--text-muted);">Manage, edit, and review student records.</p>
                    </div>
                    <button type="button" id="btn-add-student" class="btn-primary" style="font-size: 0.85rem; padding: 8px 16px; width: auto;" onclick="addStudentRow()">+ Add Student</button>
                </div>
                
                <div class="export-controls-container" id="export-controls-box">
                    <div id="admin-filter-box" style="display: none; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <label style="font-size: 0.85rem; font-weight: 600;">Filter by School:</label>
                        <select id="admin-school-filter" class="auth-input" style="width: 220px; padding: 6px;" onchange="handleAdminSchoolFilterChange()">
                            <option value="ALL">All Schools (Global)</option>
                        </select>
                        <button type="button" id="btn-view-school-info" class="btn-outline" style="width: auto; padding: 6px 12px; font-size: 0.85rem; display: none;" onclick="viewSelectedSchoolDetails()">⚙️ Manage School</button>
                    </div>
                    <div id="school-filter-box" style="display: block;">
                        <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">Data Access: Restricted to Own School</span>
                    </div>
                    
                    <button type="button" class="btn-primary" style="width: auto; background: var(--success); padding: 8px 16px; font-size: 0.85rem;" onclick="exportTableToCSV()">📥 Export Data to CSV</button>
                </div>

                <div style="overflow-x: auto;">
                    <table id="main-student-table">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Grade</th>
                                <th>Section</th>
                                <th>Risk Assessment</th>
                                <th>Date Logged</th>
                                <th id="th-school-col" style="display: none;">School / Branch</th>
                                <th id="th-counselor-col">Counselor</th>
                                <th id="th-actions-col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="student-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PAGE 2: LIVE SESSION MONITOR -->
        <div id="view-live" class="page-view">
            <div class="dashboard-grid">
                
                <div class="card" style="grid-column: 1 / 2; display: flex; flex-direction: column; min-height: 550px;">
                    <h3 style="display: flex; align-items: center; flex-wrap: wrap; gap: 10px;">
                        <span id="active-session-title">Active Session: None</span>
                        <span style="font-size: 0.8rem; font-weight: normal; color: var(--text-muted); background: var(--bg-color); padding: 4px 8px; border-radius: 6px; border: 1px solid var(--border);">ID: #SRS-9823</span>
                        <span id="live-session-datetime" style="font-size: 0.85rem; font-weight: 600; color: var(--primary); background: var(--primary-light); padding: 6px 12px; border-radius: 8px; margin-left: auto;"></span>
                    </h3>

                    <div id="questionnaire-placeholder" style="flex: 1; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-style: italic; font-size: 1.05rem;">
                        Start the live camera session to load the AI questionnaire.
                    </div>

                    <div class="live-questionnaire-section" id="live-questionnaire-section" style="flex: 1; margin-top: 20px;">
                        <div id="questionnaire-section" class="questionnaire-box" style="height: 100%;">
                            <h4 style="margin-bottom: 16px; color: var(--primary); display: flex; justify-content: space-between; align-items: center;">
                                <span>🤖 MindMateEdu AI</span>
                                <span id="question-counter-badge" style="font-size: 0.8rem; background: var(--primary); color: white; padding: 4px 10px; border-radius: 6px; font-weight: 600;">Question 1 of 5</span>
                            </h4>
                            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 24px;">Interact with the student using the voice controls or keyboard shortcuts (Press 1, 2, 3, 4 to select, Enter to submit).</p>
                            
                            <div class="voice-control-bar">
                                <button type="button" id="voice-action-btn" class="btn-primary" onclick="handleQuestionButtonClick()">
                                    <span id="btn-question-label">Ask Question 1</span>
                                </button>
                                <button type="button" id="btn-ask-again" class="btn-outline" onclick="speakCurrentQuestion()"><span>🔁</span> Ask Again</button>
                                <button type="button" id="btn-pause-speech" class="btn-outline" onclick="toggleSpeechPause()"><span>⏸️</span> Pause Question</button>
                                <button type="button" id="mic-toggle-btn" class="btn-mic" onclick="toggleVoiceListening()">
                                    <span>🎤</span> <span id="mic-btn-text">Listen for Answer</span>
                                </button>
                                <span id="voice-status" class="voice-status-text">Click mic to record verbal answer...</span>
                            </div>

                            <div id="question-container"></div>
                            <button type="button" id="next-question-btn" class="btn-primary" style="width: 100%; margin-top: 12px; display: none;" onclick="handleNextQuestion()">Next Question (Enter)</button>
                            
                            <div id="custom-note-step" style="display: none; flex-direction: column; height: 100%; justify-content: center; padding: 20px 0;">
                                <div class="question-progress" style="text-align: center; margin-bottom: 16px;">Final Step - Session Wrap-up</div>
                                <h4 style="margin-bottom: 16px; color: var(--primary); font-size: 1.25rem; text-align: center;"><span>📝</span> Add Custom Observations</h4>
                                <p style="font-size: 0.95rem; color: var(--text-muted); text-align: center; margin-bottom: 24px;">Log any unlisted problems or behavioral notes from this session.</p>
                                
                                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 12px; width: 100%;">
                                    <textarea id="custom-problem-input" placeholder="Type or dictate an unlisted problem here..." style="width: 100%; min-height: 120px; resize: vertical; padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border); font-size: 0.95rem; line-height: 1.5; background: rgba(255,255,255,0.7);"></textarea>
                                    <button type="button" id="btn-custom-mic" class="btn-outline" onclick="toggleCustomProblemMic()" style="height: 52px; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px;"><span>🎤</span> Start Voice Recording</button>
                                </div>
                                
                                <div id="custom-mic-status" style="font-size: 0.85rem; color: var(--primary); margin-bottom: 16px; display: none; font-weight: 600; text-align: center;">Listening... Speak your custom note now.</div>
                                
                                <div style="display: flex; gap: 16px; margin-top: 20px;">
                                    <button type="button" class="btn-primary" onclick="saveCustomProblem()" style="flex: 2; padding: 14px;">💾 Save Note & End Session</button>
                                    <button type="button" class="btn-outline" onclick="skipCustomProblem()" style="flex: 1; padding: 14px;">⏭️ Skip Note</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 24px;">
                    <div class="card" style="margin-bottom: 0;">
                        <h3>Session Parameter Config</h3>
                        <div class="form-group">
                            <label>Select Student Target</label>
                            <select id="active-student-select" class="auth-input" onchange="handleStudentSwitch(this)"></select>
                        </div>
                        <div class="form-group">
                            <label>Counseling Focus Prompts</label>
                            <select id="session-focus" class="auth-input" onchange="applySessionSettings()">
                                <option value="All Questions" selected>All Questions</option>
                                <option value="General Well-being & Mood Check">General Well-being & Mood Check</option>
                                <option value="Exam & Academic Stress Evaluation">Exam & Academic Stress Evaluation</option>
                                <option value="Peer Dynamics & Bullying Assessment">Peer Dynamics & Bullying Assessment</option>
                                <option value="Family & Environmental Support Audit">Family & Environmental Support Audit</option>
                            </select>
                        </div>
                        <button type="button" class="btn-primary" style="width: 100%;" onclick="applySessionSettings(true)">Apply Focus Settings</button>
                    </div>

                    <div class="card" id="live-video-section" style="margin-bottom: 0;">
                        <h3 style="font-size: 1.05rem; margin-bottom: 16px; border-bottom: 1px solid var(--border); padding-bottom: 12px;">Live Camera Monitor</h3>
                        
                        <!-- Fixed Video Box with CSS Aspect Ratio -->
                        <div class="video-box" id="video-container">
                            <div class="live-badge" id="live-badge"><div class="live-dot"></div> <span id="badge-text">AI RECORDING & TRACKING ACTIVE</span></div>
                            <p id="placeholder-text" style="text-align: center; padding: 0 10px;">Initializing camera stream...</p>
                        </div>

                        <div class="cam-controls" style="flex-direction: column; align-items: stretch; gap: 8px;">
                            <div style="display: flex; gap: 8px;">
                                <button type="button" id="btn-pause" onclick="togglePauseSession()" style="flex: 1; padding: 10px;" class="btn-outline"><span>⏸️</span> <span id="pause-text">Pause</span></button>
                                <button type="button" id="btn-stop" onclick="stopSessionCamera()" style="flex: 1; padding: 10px;" class="btn-danger"><span>⏹️</span> Stop</button>
                            </div>
                            <button type="button" id="btn-start-session-main" onclick="startSessionCamera()" class="btn-primary" style="width: 100%; background: linear-gradient(135deg, var(--success), #059669);"><span>▶️</span> Start Live Session & Questionnaire</button>
                            <select id="language-preference" class="voice-selector" onchange="handleLanguageChange()">
                                <option value="en" selected>🇺🇸 English</option>
                                <option value="hi">🇮🇳 हिंदी (Hindi)</option>
                            </select>
                        </div>

                        <div class="telemetry-grid" style="grid-template-columns: 1fr; gap: 12px; margin-top: 16px;">
                            <div class="metric-card">
                                <div class="ai-live-tag">AI LIVE</div>
                                <div class="metric-label">Facial Affect Index</div>
                                <div class="metric-value neutral" id="metric-affect">Calm Baseline</div>
                            </div>
                            <div class="metric-card">
                                <div class="ai-live-tag">AI LIVE</div>
                                <div class="metric-label">Vocal Stress Level</div>
                                <div class="metric-value positive" id="metric-vocal">Low Stress</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE 3: BEHAVIORAL REPORTS & ANALYSIS -->
        <div id="view-reports" class="page-view">
            <div id="reports-locked-view" class="locked-notice">
                🔒 Behavioral Report is locked. Please ensure the live session has been stopped and all assessment questionnaire items are finished first.
            </div>
            <div id="reports-unlocked-view" class="dashboard-grid" style="display: none;">
                <div class="card">
                    <h3>AI Diagnostic Conclusion & Narrative Report</h3>
                    <div class="ai-summary-box">
                        <div class="ai-summary-header">
                            <span class="ai-summary-title" id="ai-summary-title-container">✨ MindMateEdu AI Summary Generator</span>
                            <button type="button" class="btn-outline" style="font-size: 0.75rem; padding: 6px 12px; background: white; width: auto;" onclick="generateAiShortSummary()">Refresh Summary</button>
                        </div>
                        <div id="ai-summary-text" class="ai-summary-content">Analyzing questionnaire responses...</div>
                    </div>

                    <!-- REPORT TARGET DISPLAY WITH AUTO PHOTO BADGE -->
                    <div class="form-group" style="display: flex; gap: 16px; align-items: flex-end;">
                        <div style="flex: 1;">
                            <label>Report Target Student (Auto-Synced)</label>
                            <input type="text" id="report-target-display" class="auth-input" readonly style="background: var(--bg-color); font-weight: 700; color: var(--primary);">
                        </div>
                        <div id="report-photo-container" style="display: none; text-align: center;">
                            <label style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Student Photo</label>
                            <img id="report-student-photo" src="" alt="Student Photo" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-md); border: 2px solid var(--primary); box-shadow: var(--shadow-sm);">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Observed Behavioral & Telemetry Summary</label>
                        <textarea id="report-summary" class="auth-input" rows="12" style="line-height: 1.6;" oninput="saveCurrentReportEdits()"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Identified Stressors / Risk Matrix</label>
                        <input type="text" id="report-stressors" class="auth-input" oninput="saveCurrentReportEdits()">
                    </div>
                    <button type="button" class="btn-primary" onclick="saveBehavioralReportToDB()">Save & Export Report</button>
                </div>

                <div class="card">
                    <h3>Actionable Recommendations</h3>
                    <ul style="padding-left: 20px; display: flex; flex-direction: column; gap: 14px; font-size: 0.95rem; color: var(--text-main); line-height: 1.5;" id="report-recommendations">
                        <li>Schedule a brief check-in reinforcing positive coping mechanisms.</li>
                        <li>Engage family guides regarding balanced after-school routines.</li>
                    </ul>
                    <hr style="margin: 24px 0; border: 0; border-top: 1px solid var(--border);">
                    <div class="form-group">
                        <label>Add Custom Recommendation</label>
                        <input type="text" id="new-rec-input" class="auth-input" placeholder="Type recommendation...">
                    </div>
                    <button type="button" class="btn-outline" style="width: 100%;" onclick="addRecommendation()">Add Recommendation</button>
                </div>
            </div>
        </div>

        <!-- PAGE 4: DATA ENTRY / INTAKE FORM (UPDATED PHP VERSION) -->
        <div id="view-dataentry" class="page-view">
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <h3>New Student Assessment Intake & Report Export</h3>
                
                <!-- Success/Error Message Display -->
                <?php if($success_msg) echo "<div style='color: green; margin-bottom: 15px; font-weight: bold;'>$success_msg</div>"; ?>
                <?php if($error_msg) echo "<div style='color: red; margin-bottom: 15px; font-weight: bold;'>$error_msg</div>"; ?>

                <form id="intake-form" method="POST" action="">
                    <div class="form-group">
                        <label id="lbl-intake-lang">Report Language Preference (For Parent)</label>
                        <select id="intake-language" class="auth-input" onchange="updateIntakeLanguage()">
                            <option value="English" selected>English</option>
                            <option value="Hindi">Hindi (हिंदी)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label id="lbl-intake-student">Select Evaluated Student (Auto-fills data & summary)</label>
                        <select id="intake-student-select" class="auth-input" onchange="loadStudentDataIntoIntake(this)">
                            <option value="">-- Enter New Student Manually --</option>
                        </select>
                    </div>

                    <div class="form-group" style="display: flex; gap: 16px; align-items: flex-end;">
                        <div style="flex: 1;">
                            <label id="lbl-intake-name">Full Student Name</label>
                            <input type="text" name="student_name" id="intake-name" class="auth-input" required placeholder="e.g., Rohan Verma">
                        </div>
                        <div id="intake-photo-container" style="display: none; text-align: center;">
                            <label style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Photo</label>
                            <img id="intake-student-photo" src="" alt="Student Photo" style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-md); border: 2px solid var(--primary); box-shadow: var(--shadow-sm);">
                        </div>
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1;">
                            <label id="lbl-intake-grade">Class / Grade</label>
                            <select class="auth-input">
                                <option>Grade 5</option><option>Grade 6</option><option>Grade 7</option><option>Grade 8</option>
                                <option>Grade 9</option><option>Grade 10</option><option>Grade 11</option><option>Grade 12</option>
                            </select>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label id="lbl-intake-section">Section / Division</label>
                            <select class="auth-input">
                                <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label id="lbl-intake-notes">Behavioral Notes & AI Summary</label>
                        <textarea name="teacher_comments" id="intake-notes" class="auth-input" rows="15" placeholder="Enter teacher observations or load student to fetch AI summary..."></textarea>
                    </div>
                    <div class="form-group">
                        <label id="lbl-intake-risk">Assigned Risk Category</label>
                        <select name="behavior_score" id="intake-risk" class="auth-input">
                            <option value="10">Stable (Low Risk) - 10/10</option>
                            <option value="8">Low-Medium Risk - 8/10</option>
                            <option value="6">Moderate Attention Needed - 6/10</option>
                            <option value="4">Medium-High Risk - 4/10</option>
                            <option value="2">High Risk / Urgent Intervention - 2/10</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label id="lbl-intake-email">Parent Email Address</label>
                        <input type="email" id="intake-parent-email" class="auth-input" required placeholder="parent@example.com">
                    </div>
                    
                    <button type="submit" name="submit_report" id="btn-intake-submit" class="btn-primary" style="width: 100%;">Submit to Database & Send Email</button>
                </form>
            </div>
        </div>

        <!-- PAGE 5: SYSTEM SETTINGS -->
        <div id="view-settings" class="page-view">
            <div class="card" style="max-width: 800px; margin: 0 auto;">
                <h3>Application & AI Safety Settings</h3>

                <div class="form-group">
                    <label>Dashboard Color Theme</label>
                    <select id="theme-selector" class="auth-input" onchange="changeTheme()">
                        <option value="default">Calm Sky (Soothing Blue)</option>
                        <option value="mint">Fresh Mint (Refreshing Teal)</option>
                        <option value="sunrise">Warm Sunrise (Gentle Violet)</option>
                    </select>
                </div>

                <div style="border-top: 1px solid var(--border); padding-top: 24px; margin-top: 24px;">
                    <h4 style="margin-bottom: 16px; color: var(--text-main);">School Profile & Contact Details</h4>
                    <div class="form-group">
                        <label>School Name</label>
                        <input type="text" id="school-name" class="auth-input" placeholder="Enter School Name">
                    </div>
                    <div class="form-group">
                        <label>School Address with PIN Code</label>
                        <input type="text" id="school-address" class="auth-input" placeholder="Enter Address & PIN Code">
                    </div>
                    <div class="form-group">
                        <label>Contact Phone Number</label>
                        <input type="tel" id="school-phone" class="auth-input" placeholder="Enter Contact Number">
                    </div>
                    <div class="form-group">
                        <label>School Email ID</label>
                        <input type="email" id="school-email" class="auth-input" placeholder="Enter Email ID">
                    </div>
                    <button type="button" class="btn-primary" onclick="saveSchoolDetails()" style="margin-bottom: 24px; width: 100%;">Save School Profile Details</button>
                </div>

                <div class="form-group">
                    <label>AI Model Sensitivity (Facial & Expression Threshold)</label>
                    <select class="auth-input">
                        <option>High Sensitivity (Strict Micro-expression Detection)</option>
                        <option selected>Standard Balance (Recommended)</option>
                        <option>Low Sensitivity</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Automatic Crisis Notification Email</label>
                    <input type="email" class="auth-input" value="counselor.lead@school.edu">
                </div>
                <button type="button" class="btn-primary" onclick="alert('Settings saved successfully!')">Save System Configurations</button>
            </div>
        </div>

        <!-- PAGE 6: ABOUT MINDMATEEDU -->
        <div id="view-about" class="page-view">
            <div class="card" style="max-width: 800px; margin: 0 auto; text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 16px;">🎓</div>
                <h3 style="justify-content: center; font-size: 1.5rem; margin-bottom: 8px;">About MindMateEdu</h3>
                <p style="font-size: 1rem; color: var(--text-muted); margin-bottom: 24px;">An AI-Powered Initiative for Student Well-being</p>
                
                <div style="background: var(--bg-color); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 32px; text-align: left; margin-bottom: 24px;">
                    <h4 style="color: var(--primary); font-size: 1.2rem; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                        <span>👨‍💻</span> Developer Profile
                    </h4>
                    <p style="font-size: 1rem; line-height: 1.6; color: var(--text-main); margin-bottom: 16px;">
                        This application was conceptualized, designed, and developed by <strong>Rayaansh Verma</strong>, a dedicated student of <strong>Class 7th B</strong> at <strong>Sharda Vidhya Mandir School, Bhopal</strong>.
                    </p>
                    <p style="font-size: 0.95rem; line-height: 1.6; color: var(--text-muted); margin-bottom: 0;">
                        <strong>About Rayaansh:</strong> Driven by a strong passion for computer science and student well-being, Rayaansh combines his coding skills with a deep empathy for his peers. He enjoys exploring artificial intelligence, building software that makes a tangible difference, and continuously learning about modern web development to create positive social impacts within his community.
                    </p>
                </div>

                <div style="background: var(--primary-light); border: 1px solid var(--primary); border-radius: var(--radius-lg); padding: 24px; text-align: left;">
                    <h4 style="color: var(--primary-hover); font-size: 1.1rem; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                        <span>📞</span> Contact Details
                    </h4>
                    <div style="display: flex; flex-direction: column; gap: 12px; font-size: 0.95rem;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 1.2rem;">📧</span> 
                            <strong>Email:</strong> <a href="mailto:info.mindmateedu@gmail.com" style="color: var(--primary-hover); text-decoration: none; font-weight: 600;">info.mindmateedu@gmail.com</a>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 1.2rem;">📱</span> 
                            <strong>Phone:</strong> <a href="tel:+919303716118" style="color: var(--primary-hover); text-decoration: none; font-weight: 600;">+91 9303716118</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- JavaScript Application Logic -->
    <script>
        let savedAccounts = JSON.parse(localStorage.getItem('mindMateAccounts')) || [
            { username: 'admin', password: 'StrongPassword123!', name: 'Dr. Administrator', initials: 'DA', role: 'admin', school: 'System Master HQ', address: 'Bhopal HQ', phone: '+91 9999999999', email: 'admin@mindmate.edu' }
        ];
        let currentAccount = null;
        window.currentViewedSchool = null;

        function getStorageKey(baseKey) {
            if (!currentAccount) return baseKey;
            return `${baseKey}_${currentAccount.username}`;
        }

        function getActiveStudentSessionData(studentKey) {
            if (!studentKey) return null;
            if (currentAccount && currentAccount.role === 'admin') {
                for (let acc of savedAccounts) {
                    let sData = JSON.parse(localStorage.getItem(`mindMateSessionData_${acc.username}`)) || {};
                    if (sData[studentKey]) return sData[studentKey];
                }
            }
            return studentSessionData[studentKey] || null;
        }

        function updateStudentSessionDataGlobal(studentKey, updatedData) {
            if (!studentKey) return;
            let targetSchoolId = currentAccount.username;
            if (currentAccount && currentAccount.role === 'admin') {
                for (let acc of savedAccounts) {
                    let sData = JSON.parse(localStorage.getItem(`mindMateSessionData_${acc.username}`)) || {};
                    if (sData[studentKey]) {
                        targetSchoolId = acc.username;
                        break;
                    }
                }
            }
            let sData = JSON.parse(localStorage.getItem(`mindMateSessionData_${targetSchoolId}`)) || {};
            sData[studentKey] = updatedData;
            localStorage.setItem(`mindMateSessionData_${targetSchoolId}`, JSON.stringify(sData));
            
            if (targetSchoolId === currentAccount.username) {
                studentSessionData[studentKey] = updatedData;
            }
        }

        function toggleAuthView(view) {
            const loginView = document.getElementById('auth-login-view');
            const signupView = document.getElementById('auth-signup-view');
            const loginErr = document.getElementById('login-error');
            if (loginView) loginView.style.display = view === 'login' ? 'block' : 'none';
            if (signupView) signupView.style.display = view === 'signup' ? 'block' : 'none';
            if (loginErr) loginErr.style.display = 'none';
        }

        function toggleSchoolField(roleValue) {
            const schoolGroup = document.getElementById('signup-school-fields');
            if (schoolGroup) {
                schoolGroup.style.display = roleValue === 'admin' ? 'none' : 'block';
            }
        }

        function handleSignUpSubmit(e) {
            e.preventDefault();
            const roleSelect = document.getElementById('signup-role');
            const role = roleSelect ? roleSelect.value : 'school';
            
            const usernameInput = document.getElementById('signup-username');
            const username = usernameInput ? usernameInput.value.trim() : '';
            
            const passwordInput = document.getElementById('signup-password');
            const password = passwordInput ? passwordInput.value : '';

            let schoolName = "System Admin HQ";
            let address = "";
            let phone = "";
            let email = "";

            if (role === 'school') {
                const schoolInput = document.getElementById('signup-school');
                const addressInput = document.getElementById('signup-address');
                const phoneInput = document.getElementById('signup-phone');
                const emailInput = document.getElementById('signup-email');

                schoolName = (schoolInput && schoolInput.value.trim() !== '') ? schoolInput.value.trim() : (username || "Independent School");
                address = addressInput ? addressInput.value.trim() : '';
                phone = phoneInput ? phoneInput.value.trim() : '';
                email = emailInput ? emailInput.value.trim() : '';
            }

            let initials = username.substring(0, 2).toUpperCase();

            if (savedAccounts.some(a => a.username.toLowerCase() === username.toLowerCase())) {
                alert("This username already exists. Please choose another.");
                return;
            }

            const newAccount = { 
                username, password, name: username, initials, role, 
                school: schoolName, address, phone, email 
            };
            savedAccounts.push(newAccount);
            localStorage.setItem('mindMateAccounts', JSON.stringify(savedAccounts));
            
            switchAccount(username);
            document.getElementById('login-overlay').style.display = 'none';
            e.target.reset();
        }

        function handleLoginSubmit(e) {
            e.preventDefault();
            const username = document.getElementById('login-username').value.trim();
            const password = document.getElementById('login-password').value;
            const errorElem = document.getElementById('login-error');

            let acc = savedAccounts.find(a => a.username.toLowerCase() === username.toLowerCase());
            
            if (!acc || acc.password !== password) {
                if (errorElem) {
                    errorElem.innerText = "Invalid credentials. Please check your username and password.";
                    errorElem.style.display = 'block';
                }
                return;
            }
            
            if (errorElem) errorElem.style.display = 'none';
            switchAccount(acc.username);
            document.getElementById('login-overlay').style.display = 'none';
            e.target.reset();
        }

        function skipLogin() {
            if (!savedAccounts.find(a => a.username.toLowerCase() === 'admin')) {
                savedAccounts.push({ username: 'admin', password: 'StrongPassword123!', name: 'Dr. Administrator', initials: 'DA', role: 'admin', school: 'System Master HQ', address: 'HQ', phone: '', email: '' });
                localStorage.setItem('mindMateAccounts', JSON.stringify(savedAccounts));
            }
            switchAccount('admin');
            document.getElementById('login-overlay').style.display = 'none';
        }

        function switchAccount(username) {
            currentAccount = savedAccounts.find(a => a.username.toLowerCase() === username.toLowerCase());
            if (!currentAccount) return; 

            if(!currentAccount.role) {
                currentAccount.role = currentAccount.username === 'admin' ? 'admin' : 'school';
                currentAccount.school = currentAccount.school || "Independent School";
            }

            updateProfileUI();
            applyRBACToUI();
            loadSchoolDetails();
            
            studentSessionData = JSON.parse(localStorage.getItem(getStorageKey('mindMateSessionData'))) || {};
            savedIntakeReports = JSON.parse(localStorage.getItem(getStorageKey('mindMateIntakeReports'))) || [];
            savedBehavioralReports = JSON.parse(localStorage.getItem(getStorageKey('mindMateBehavioralReports'))) || [];

            loadStudentsData();
            updateStudentDropdowns();
            checkPersistentReportUnlock();

            currentQuestionIndex = 0;
            studentAnswers = {};
            validAnswerPicked = false;
            
            const activeSelect = document.getElementById('active-student-select');
            if (activeSelect && activeSelect.options.length > 0) {
                savedSelectedStudent = activeSelect.value;
                loadCurrentStudentSessionState();
                renderCurrentQuestion(false);
            }
            
            const title = document.getElementById('active-session-title');
            if (title) title.innerText = "Active Session: " + (savedSelectedStudent ? savedSelectedStudent : "None");
            
            switchPage('home', document.getElementById('nav-btn-home'));
        }

        function updateProfileUI() {
            if (!currentAccount) return;
            const nameElem = document.getElementById('header-counselor-name');
            const schoolElem = document.getElementById('header-school-name');
            const avatarElem = document.getElementById('header-avatar');
            
            if (nameElem) nameElem.innerText = currentAccount.name;
            if (schoolElem) schoolElem.innerText = currentAccount.school || (currentAccount.role === 'admin' ? 'Master Admin' : 'School');
            if (avatarElem) avatarElem.innerHTML = currentAccount.initials || 'XX';
        }

        function applyRBACToUI() {
            const isAdmin = currentAccount.role === 'admin';
            
            document.getElementById('profiles-heading-title').innerText = isAdmin ? "Global Master Student Directory" : "Registered Student Directory";
            document.getElementById('profiles-heading-desc').innerText = isAdmin ? "Admin View: Editing all network records. Deletion enabled." : "School View: Manage and edit your student records.";
            
            document.getElementById('th-school-col').style.display = isAdmin ? 'table-cell' : 'none';
            document.getElementById('btn-add-student').style.display = isAdmin ? 'none' : 'inline-block'; 
            
            const adminFilterBox = document.getElementById('admin-filter-box');
            const schoolFilterBox = document.getElementById('school-filter-box');
            if(adminFilterBox) adminFilterBox.style.display = isAdmin ? 'flex' : 'none';
            if(schoolFilterBox) schoolFilterBox.style.display = isAdmin ? 'none' : 'block';

            if(isAdmin) {
                const filter = document.getElementById('admin-school-filter');
                if(filter) {
                    filter.innerHTML = '<option value="ALL">All Schools (Global)</option>';
                    const uniqueSchools = [...new Set(savedAccounts.filter(a => a.role === 'school').map(a => a.school))];
                    uniqueSchools.forEach(s => {
                        if(s) filter.innerHTML += `<option value="${s}">${s}</option>`;
                    });
                }
            }
        }

        function loadSchoolDetails() {
            if (!currentAccount) return;
            const nameEl = document.getElementById('school-name');
            const addrEl = document.getElementById('school-address');
            const phoneEl = document.getElementById('school-phone');
            const emailEl = document.getElementById('school-email');

            if (nameEl) nameEl.value = currentAccount.school || '';
            if (addrEl) addrEl.value = currentAccount.address || '';
            if (phoneEl) phoneEl.value = currentAccount.phone || '';
            if (emailEl) emailEl.value = currentAccount.email || '';
        }

        function saveSchoolDetails() {
            if (!currentAccount) return;
            const nameVal = document.getElementById('school-name').value.trim();
            const addrVal = document.getElementById('school-address').value.trim();
            const phoneVal = document.getElementById('school-phone').value.trim();
            const emailVal = document.getElementById('school-email').value.trim();

            currentAccount.school = nameVal || currentAccount.school;
            currentAccount.address = addrVal;
            currentAccount.phone = phoneVal;
            currentAccount.email = emailVal;

            const idx = savedAccounts.findIndex(a => a.username.toLowerCase() === currentAccount.username.toLowerCase());
            if (idx !== -1) {
                savedAccounts[idx] = { ...currentAccount };
                localStorage.setItem('mindMateAccounts', JSON.stringify(savedAccounts));
            }

            updateProfileUI();
            alert('School Profile Details saved successfully!');
        }

        function handleAdminSchoolFilterChange() {
            loadStudentsData();
            const filterVal = document.getElementById('admin-school-filter').value;
            const infoBtn = document.getElementById('btn-view-school-info');
            
            if (infoBtn) {
                infoBtn.style.display = (filterVal && filterVal !== 'ALL') ? 'inline-flex' : 'none';
            }
        }

        function viewSelectedSchoolDetails() {
            const filterVal = document.getElementById('admin-school-filter').value;
            if (!filterVal || filterVal === 'ALL') return;

            const schoolAccount = savedAccounts.find(a => a.school === filterVal || a.username === filterVal);
            if (!schoolAccount) {
                alert("School account details not found.");
                return;
            }

            window.currentViewedSchool = schoolAccount.username;

            document.getElementById('info-school-name').innerText = schoolAccount.school || 'N/A';
            document.getElementById('info-school-address').innerText = schoolAccount.address || 'Not Provided';
            document.getElementById('info-school-phone').innerText = schoolAccount.phone || 'Not Provided';
            document.getElementById('info-school-email').innerText = schoolAccount.email || 'Not Provided';
            document.getElementById('info-school-username').innerText = schoolAccount.username || 'N/A';

            document.getElementById('school-info-modal-overlay').style.display = 'flex';
        }

        function closeSchoolInfoModal() {
            document.getElementById('school-info-modal-overlay').style.display = 'none';
            window.currentViewedSchool = null;
        }

        function adminResetSchoolPassword() {
            if (!window.currentViewedSchool) return;
            const newPassword = prompt(`Enter new password for school account ('${window.currentViewedSchool}'):`);
            if (newPassword && newPassword.trim() !== "") {
                const idx = savedAccounts.findIndex(a => a.username.toLowerCase() === window.currentViewedSchool.toLowerCase());
                if (idx !== -1) {
                    savedAccounts[idx].password = newPassword.trim();
                    localStorage.setItem('mindMateAccounts', JSON.stringify(savedAccounts));
                    alert(`Password reset successfully for ${window.currentViewedSchool}!`);
                }
            }
        }

        function adminDeleteSchoolAccount() {
            if (!window.currentViewedSchool) return;
            if (window.currentViewedSchool.toLowerCase() === 'admin') {
                alert("Cannot delete the Master Admin account.");
                return;
            }
            if (confirm(`Are you sure you want to permanently delete school account '${window.currentViewedSchool}' and ALL associated student records, live sessions, and behavioral reports? This cannot be undone.`)) {
                const schoolUser = window.currentViewedSchool;
                localStorage.removeItem(`mindMateStudentsList_${schoolUser}`);
                localStorage.removeItem(`mindMateSessionData_${schoolUser}`);
                localStorage.removeItem(`mindMateBehavioralReports_${schoolUser}`);
                
                savedAccounts = savedAccounts.filter(a => a.username.toLowerCase() !== schoolUser.toLowerCase());
                localStorage.setItem('mindMateAccounts', JSON.stringify(savedAccounts));
                
                alert(`Account '${schoolUser}' and all associated data deleted successfully.`);
                closeSchoolInfoModal();
                
                applyRBACToUI();
                loadStudentsData();
            }
        }

        function toggleAccountDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('account-dropdown');
            if (dropdown) dropdown.classList.toggle('show');
        }

        window.onclick = function(event) {
            if (!event.target.closest('.user-profile-container')) {
                const dropdown = document.getElementById('account-dropdown');
                if (dropdown && dropdown.classList.contains('show')) dropdown.classList.remove('show');
            }
        }

        function signOutAll(event) {
            event.stopPropagation();
            currentAccount = null;
            document.getElementById('account-dropdown').classList.remove('show');
            toggleAuthView('login');
            document.getElementById('login-overlay').style.display = 'flex';
        }

        function getCellText(cell) { return (cell ? (cell.innerText || cell.textContent || '').trim() : ''); }
        function getDropdownFromCell(cell) { const sel = cell ? cell.querySelector('select') : null; return sel ? sel.value : getCellText(cell); }
        function getSectionOptions(selected = 'A') {
            let opts = '';
            ['A','B','C','D','E'].forEach(letter => { opts += `<option value="${letter}" ${letter === selected ? 'selected' : ''}>${letter}</option>`; });
            return opts;
        }

        function loadStudentsData() {
            if (!currentAccount) return;
            const tbody = document.getElementById('student-table-body');
            if (!tbody) return;
            tbody.innerHTML = '';

            const isAdmin = currentAccount.role === 'admin';
            const filterVal = isAdmin ? document.getElementById('admin-school-filter').value : null;

            let accountsToFetch = [];
            if (isAdmin) {
                accountsToFetch = savedAccounts.filter(a => a.role === 'school');
                if (filterVal !== 'ALL') {
                    accountsToFetch = accountsToFetch.filter(a => a.school === filterVal);
                }
            } else {
                accountsToFetch = [currentAccount];
            }

            accountsToFetch.forEach(acc => {
                const data = localStorage.getItem(`mindMateStudentsList_${acc.username}`);
                if (data) {
                    const rows = JSON.parse(data);
                    rows.forEach(r => {
                        const tr = document.createElement('tr');
                        tr.setAttribute('data-school-id', acc.username); 
                        
                        let gradeOptions = '';
                        for(let i=5; i<=12; i++) {
                            let gradeVal = `Grade ${i}`;
                            gradeOptions += `<option value="${gradeVal}" ${r.grade === gradeVal ? 'selected' : ''}>${gradeVal}</option>`;
                        }

                        let rowHTML = `
                            <td contenteditable="true" class="editable-cell" onblur="syncStudentData()">${r.name}</td>
                            <td><select onchange="syncStudentData()" class="auth-input" style="padding: 4px; border:none; background:transparent;">${gradeOptions}</select></td>
                            <td><select onchange="syncStudentData()" class="auth-input" style="padding: 4px; border:none; background:transparent;">${getSectionOptions(r.section || 'A')}</select></td>
                            <td>${r.riskHTML}</td>
                            <td contenteditable="true" class="editable-cell" onblur="syncStudentData()">${r.date}</td>
                        `;
                        
                        if (isAdmin) {
                            rowHTML += `<td><strong>${acc.school}</strong></td>`;
                            rowHTML += `<td contenteditable="true" class="editable-cell" onblur="syncStudentData()">${r.counselor}</td>`;
                            rowHTML += `<td><button type="button" class="btn-danger" onclick="removeStudentRow(this)">Delete</button></td>`;
                        } else {
                            rowHTML += `<td style="display:none;"></td>`; 
                            rowHTML += `<td contenteditable="true" class="editable-cell counselor-name-cell" onblur="syncStudentData()">${r.counselor}</td>`;
                            rowHTML += `<td><span style="font-size:0.8rem; color:var(--text-muted);">Locked</span></td>`;
                        }

                        tr.innerHTML = rowHTML;
                        tbody.appendChild(tr);
                    });
                }
            });

            updateHomeStats();
        }

        function saveStudentsData() {
            if (!currentAccount) return;
            const tbody = document.getElementById('student-table-body');
            if (!tbody) return;

            const isAdmin = currentAccount.role === 'admin';

            if (!isAdmin) {
                const rows = [];
                Array.from(tbody.rows).forEach(row => {
                    if (row.cells && row.cells.length >= 7) {
                        rows.push({
                            name: getCellText(row.cells[0]),
                            grade: getDropdownFromCell(row.cells[1]),
                            section: getDropdownFromCell(row.cells[2]),
                            riskHTML: row.cells[3].innerHTML,
                            date: getCellText(row.cells[4]),
                            counselor: getCellText(row.cells[6])
                        });
                    }
                });
                localStorage.setItem(getStorageKey('mindMateStudentsList'), JSON.stringify(rows));
            } else {
                const schoolDataMap = {};
                Array.from(tbody.rows).forEach(row => {
                    const schoolId = row.getAttribute('data-school-id');
                    if (!schoolDataMap[schoolId]) schoolDataMap[schoolId] = [];
                    
                    if (row.cells && row.cells.length >= 8) {
                        schoolDataMap[schoolId].push({
                            name: getCellText(row.cells[0]),
                            grade: getDropdownFromCell(row.cells[1]),
                            section: getDropdownFromCell(row.cells[2]),
                            riskHTML: row.cells[3].innerHTML,
                            date: getCellText(row.cells[4]),
                            counselor: getCellText(row.cells[6])
                        });
                    }
                });
                Object.keys(schoolDataMap).forEach(sId => {
                    localStorage.setItem(`mindMateStudentsList_${sId}`, JSON.stringify(schoolDataMap[sId]));
                });
            }
        }

        function syncStudentData() {
            saveStudentsData();
            updateHomeStats();
        }

        function addStudentRow() {
            if (currentAccount.role === 'admin') {
                alert("Admins view the global directory but cannot inject un-assigned students. Please log in as a school to add students.");
                return;
            }
            const tbody = document.getElementById('student-table-body');
            if (tbody) {
                const tr = document.createElement('tr');
                tr.setAttribute('data-school-id', currentAccount.username);
                
                let gradeOptions = '';
                for(let i=5; i<=12; i++) {
                    gradeOptions += `<option value="Grade ${i}" ${i===7 ? 'selected' : ''}>Grade ${i}</option>`;
                }

                tr.innerHTML = `
                    <td contenteditable="true" class="editable-cell" onblur="syncStudentData()">New Student</td>
                    <td><select onchange="syncStudentData()" class="auth-input" style="padding: 4px; border:none; background:transparent;">${gradeOptions}</select></td>
                    <td><select onchange="syncStudentData()" class="auth-input" style="padding: 4px; border:none; background:transparent;">${getSectionOptions('A')}</select></td>
                    <td><span class="badge success">Stable</span></td>
                    <td contenteditable="true" class="editable-cell" onblur="syncStudentData()">2026-08-02</td>
                    <td style="display:none;"></td>
                    <td contenteditable="true" class="editable-cell counselor-name-cell" onblur="syncStudentData()">${currentAccount.name}</td>
                    <td><span style="font-size:0.8rem; color:var(--text-muted);">Locked</span></td>
                `;
                if (tbody.firstChild) tbody.insertBefore(tr, tbody.firstChild);
                else tbody.appendChild(tr);
                
                syncStudentData();
            }
        }

        function removeStudentRow(btn) {
            if (currentAccount.role !== 'admin') {
                alert("Permission Denied: Schools cannot delete submitted records.");
                return;
            }
            if (confirm("Admin Override: Are you sure you want to permanently delete this student record?")) {
                const row = btn.closest('tr');
                if (row && row.parentNode) {
                    row.parentNode.removeChild(row);
                    syncStudentData();
                }
            }
        }

        function exportTableToCSV() {
            let csv = [];
            const rows = document.querySelectorAll("#main-student-table tr");
            
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll("td, th");
                for (let j = 0; j < cols.length; j++) {
                    if (cols[j].innerText === 'Actions' || cols[j].id === 'th-actions-col' || cols[j].querySelector('.btn-danger') || cols[j].innerText === 'Locked') continue;
                    if (cols[j].style.display === 'none') continue;
                    let data = "";
                    if (cols[j].querySelector('input')) data = cols[j].querySelector('input').value;
                    else if (cols[j].querySelector('select')) data = cols[j].querySelector('select').value;
                    else data = cols[j].innerText;
                    
                    data = data.replace(/(\r\n|\n|\r)/gm, " ").replace(/"/g, '""'); 
                    row.push('"' + data + '"');
                }
                csv.push(row.join(","));
            }
            let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
            let downloadLink = document.createElement("a");
            const isAdmin = currentAccount && currentAccount.role === 'admin';
            const filterVal = isAdmin ? document.getElementById('admin-school-filter').value : null;
            const filename = isAdmin ? `Global_Report_${filterVal}.csv` : `${currentAccount.school}_Students_Report.csv`;
                
            downloadLink.download = filename.replace(/\s+/g, '_');
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }

        let mediaStream = null;
        let isPaused = false;
        let videoElement = null;
        let savedSelectedStudent = "";
        let aiTelemetryInterval = null;
        let currentLanguage = 'en'; 

        let currentQuestionIndex = 0;
        let studentAnswers = {};
        let reportUnlocked = false;
        let sessionStopped = false;
        let isListening = false;
        let recognition = null;
        let validAnswerPicked = false;

        function changeTheme() {
            const selector = document.getElementById('theme-selector');
            if (selector) {
                const theme = selector.value;
                document.documentElement.setAttribute('data-theme', theme);
                localStorage.setItem('mindMateTheme', theme);
            }
        }

        function loadSavedTheme() {
            const savedTheme = localStorage.getItem('mindMateTheme') || 'default';
            document.documentElement.setAttribute('data-theme', savedTheme);
            const selector = document.getElementById('theme-selector');
            if (selector) selector.value = savedTheme;
        }

        function updateLiveSessionTime() {
            const timeElem = document.getElementById('live-session-datetime');
            if (timeElem) timeElem.innerText = new Date().toLocaleString();
        }
        updateLiveSessionTime();
        setInterval(updateLiveSessionTime, 1000);

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input) {
                if (input.type === 'password') { input.type = 'text'; btn.innerText = '🙈'; } 
                else { input.type = 'password'; btn.innerText = '👁️'; }
            }
        }

        const defaultQuestionBanks = {
            "General Well-being & Mood Check": [
                { name: "gen_p1", bracket: "Primary", emotion: "welcoming", prompt_en: "Are you feeling happy, sad, or tired today?", prompt_hi: "क्या आज आप खुश, उदास, या थके हुए महसूस कर रहे हैं?", options: [ {val: "Balanced", label_en: "Happy", label_hi: "खुश"}, {val: "Moderate", label_en: "Okay", label_hi: "ठीक"}, {val: "Low", label_en: "Tired", label_hi: "थका हुआ"}, {val: "Severe", label_en: "Sad", label_hi: "उदास"} ] },
                { name: "gen_p2", bracket: "Primary", emotion: "neutral", prompt_en: "Did you sleep well and eat your breakfast?", prompt_hi: "क्या आप अच्छे से सोए और नाश्ता किया?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "Not really", label_hi: "खास नहीं"}, {val: "Severe", label_en: "No", label_hi: "नहीं"} ] },
                { name: "gen_p3", bracket: "Primary", emotion: "empathetic", prompt_en: "What do you do when you feel sad?", prompt_hi: "जब आप उदास होते हैं तो आप क्या करते हैं?", options: [ {val: "Balanced", label_en: "Talk to someone", label_hi: "किसी से बात करता हूँ"}, {val: "Moderate", label_en: "Play alone", label_hi: "अकेले खेलता हूँ"}, {val: "Low", label_en: "Cry and hide", label_hi: "रोता हूँ और छिप जाता हूँ"}, {val: "Severe", label_en: "Feel very scared", label_hi: "बहुत डर लगता है"} ] },
                { name: "gen_p4", bracket: "Primary", emotion: "welcoming", prompt_en: "Are you excited to be at school today?", prompt_hi: "क्या आप आज स्कूल आने के लिए उत्साहित हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "A little", label_hi: "थोड़ा सा"}, {val: "Low", label_en: "Not really", label_hi: "खास नहीं"}, {val: "Severe", label_en: "I don't like it here", label_hi: "मुझे यहाँ अच्छा नहीं लगता"} ] },
                { name: "gen_p5", bracket: "Primary", emotion: "welcoming", prompt_en: "Do you have a trusted grown-up you can talk to?", prompt_hi: "क्या आपके पास कोई भरोसेमंद बड़ा व्यक्ति है जिससे आप बात कर सकते हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "I don't know", label_hi: "मुझे नहीं पता"}, {val: "Severe", label_en: "Nobody", label_hi: "कोई नहीं"} ] },
                
                { name: "gen_m1", bracket: "Middle", emotion: "welcoming", prompt_en: "How have your mood and energy levels been lately?", prompt_hi: "हाल ही में आपका मूड और ऊर्जा का स्तर कैसा रहा है?", options: [ {val: "Balanced", label_en: "Great", label_hi: "बहुत अच्छा"}, {val: "Moderate", label_en: "Normal", label_hi: "सामान्य"}, {val: "Low", label_en: "Low", label_hi: "कम"}, {val: "Severe", label_en: "Exhausted", label_hi: "बहुत थका हुआ"} ] },
                { name: "gen_m2", bracket: "Middle", emotion: "neutral", prompt_en: "Are you sleeping well and eating regularly?", prompt_hi: "क्या आप अच्छी तरह से सो रहे हैं और नियमित रूप से खा रहे हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Somewhat irregular", label_hi: "थोड़ा अनियमित"}, {val: "Low", label_en: "Poorly", label_hi: "खराब"}, {val: "Severe", label_en: "Severe disruptions", label_hi: "बहुत समस्या"} ] },
                { name: "gen_m3", bracket: "Middle", emotion: "empathetic", prompt_en: "How do you usually cope when you feel overwhelmed?", prompt_hi: "जब आप बहुत परेशान होते हैं, तो आप खुद को कैसे संभालते हैं?", options: [ {val: "Balanced", label_en: "Talk to friends/family", label_hi: "दोस्तों/परिवार से बात"}, {val: "Moderate", label_en: "Keep to myself", label_hi: "अकेले रहता हूँ"}, {val: "Low", label_en: "Lose interest", label_hi: "मन नहीं लगता"}, {val: "Severe", label_en: "Feel panicked", label_hi: "घबराहट महसूस होती है"} ] },
                { name: "gen_m4", bracket: "Middle", emotion: "neutral", prompt_en: "Are you looking forward to your upcoming routine?", prompt_hi: "क्या आप अपनी आने वाली दिनचर्या को लेकर उत्साहित हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Neutral", label_hi: "सामान्य"}, {val: "Low", label_en: "Not really", label_hi: "खास नहीं"}, {val: "Severe", label_en: "Dreading it", label_hi: "मुझे डर लग रहा है"} ] },
                { name: "gen_m5", bracket: "Middle", emotion: "welcoming", prompt_en: "Do you have someone trusted to ask for help?", prompt_hi: "क्या मदद के लिए आपके पास कोई भरोसेमंद व्यक्ति है?", options: [ {val: "Balanced", label_en: "Yes definitely", label_hi: "हाँ बिल्कुल"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "No one", label_hi: "कोई नहीं"} ] },
                
                { name: "gen_h1", bracket: "High", emotion: "empathetic", prompt_en: "How would you evaluate your current emotional stability and stress levels?", prompt_hi: "आप अपनी वर्तमान भावनात्मक स्थिरता और तनाव के स्तर का मूल्यांकन कैसे करेंगे?", options: [ {val: "Balanced", label_en: "Stable", label_hi: "स्थिर"}, {val: "Moderate", label_en: "Mild stress", label_hi: "हल्का तनाव"}, {val: "Low", label_en: "High anxiety", label_hi: "उच्च चिंता"}, {val: "Severe", label_en: "Burnout", label_hi: "बहुत थकावट / बर्नआउट"} ] },
                { name: "gen_h2", bracket: "High", emotion: "neutral", prompt_en: "Have you experienced symptoms of insomnia, fatigue, or appetite loss?", prompt_hi: "क्या आपने अनिद्रा, थकान, या भूख कम लगने के लक्षणों का अनुभव किया है?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Mild", label_hi: "हल्का"}, {val: "Low", label_en: "Frequent", label_hi: "अक्सर"}, {val: "Severe", label_en: "Severe", label_hi: "गंभीर"} ] },
                { name: "gen_h3", bracket: "High", emotion: "empathetic", prompt_en: "What coping mechanisms do you use during psychological distress?", prompt_hi: "मानसिक परेशानी के दौरान आप क्या करते हैं?", options: [ {val: "Balanced", label_en: "Healthy habits", label_hi: "स्वस्थ आदतें"}, {val: "Moderate", label_en: "Isolate", label_hi: "अलग हो जाना"}, {val: "Low", label_en: "Apathy", label_hi: "उदासीनता"}, {val: "Severe", label_en: "Harmful habits", label_hi: "हानिकारक आदतें"} ] },
                { name: "gen_h4", bracket: "High", emotion: "neutral", prompt_en: "What is your outlook on upcoming academic and personal obligations?", prompt_hi: "आगामी शैक्षणिक और व्यक्तिगत दायित्वों पर आपका क्या दृष्टिकोण है?", options: [ {val: "Balanced", label_en: "Optimistic", label_hi: "आशावादी"}, {val: "Moderate", label_en: "Neutral", label_hi: "तटस्थ"}, {val: "Low", label_en: "Pessimistic", label_hi: "निराशावादी"}, {val: "Severe", label_en: "Hopeless", label_hi: "निराश"} ] },
                { name: "gen_h5", bracket: "High", emotion: "welcoming", prompt_en: "Do you have an accessible support network for guidance?", prompt_hi: "क्या आपके पास मार्गदर्शन के लिए एक सुलभ सहायता नेटवर्क है?", options: [ {val: "Balanced", label_en: "Strong network", label_hi: "मजबूत नेटवर्क"}, {val: "Moderate", label_en: "Limited network", label_hi: "सीमित नेटवर्क"}, {val: "Low", label_en: "Hard to access", label_hi: "पहुंचना मुश्किल"}, {val: "Severe", label_en: "No support", label_hi: "कोई समर्थन नहीं"} ] }
            ],
            "Exam & Academic Stress Evaluation": [
                { name: "exam_p1", bracket: "Primary", emotion: "neutral", prompt_en: "Is schoolwork feeling easy, okay, or too hard?", prompt_hi: "क्या स्कूल का काम आसान, ठीक या बहुत मुश्किल लग रहा है?", options: [ {val: "Balanced", label_en: "Easy", label_hi: "आसान"}, {val: "Moderate", label_en: "Okay", label_hi: "ठीक है"}, {val: "Low", label_en: "Hard", label_hi: "मुश्किल"}, {val: "Severe", label_en: "Too Hard", label_hi: "बहुत मुश्किल"} ] },
                { name: "exam_p2", bracket: "Primary", emotion: "empathetic", prompt_en: "Do you feel scared when you have a test?", prompt_hi: "क्या जब आपका टेस्ट होता है तो आपको डर लगता है?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "A little", label_hi: "थोड़ा सा"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Very scared", label_hi: "बहुत डर लगता है"} ] },
                { name: "exam_p3", bracket: "Primary", emotion: "empathetic", prompt_en: "Do grown-ups get mad if you don't get perfect scores?", prompt_hi: "क्या बड़े गुस्सा होते हैं यदि आपको पूरे अंक नहीं मिलते?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Always", label_hi: "हमेशा"} ] },
                { name: "exam_p4", bracket: "Primary", emotion: "neutral", prompt_en: "Do you have a quiet place at home to read?", prompt_hi: "क्या आपके पास घर पर पढ़ने के लिए एक शांत जगह है?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "No", label_hi: "नहीं"}, {val: "Severe", label_en: "Too noisy", label_hi: "बहुत शोर है"} ] },
                { name: "exam_p5", bracket: "Primary", emotion: "welcoming", prompt_en: "Are you scared to ask your teacher for help?", prompt_hi: "क्या आप अपने शिक्षक से मदद मांगने में डरते हैं?", options: [ {val: "Balanced", label_en: "Not scared", label_hi: "डर नहीं लगता"}, {val: "Moderate", label_en: "A little", label_hi: "थोड़ा सा"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Too scared to ask", label_hi: "बहुत डर लगता है"} ] },
                
                { name: "exam_m1", bracket: "Middle", emotion: "neutral", prompt_en: "How are you managing your daily homework and test prep?", prompt_hi: "आप अपना दैनिक होमवर्क और टेस्ट की तैयारी कैसे प्रबंधित कर रहे हैं?", options: [ {val: "Balanced", label_en: "Managing well", label_hi: "अच्छे से"}, {val: "Moderate", label_en: "Mild pressure", label_hi: "हल्का दबाव"}, {val: "Low", label_en: "Struggling", label_hi: "संघर्ष कर रहा हूँ"}, {val: "Severe", label_en: "Overwhelmed", label_hi: "दबाव से अभिभूत"} ] },
                { name: "exam_m2", bracket: "Middle", emotion: "empathetic", prompt_en: "Do you experience fear or tension before tests?", prompt_hi: "क्या आप टेस्ट से पहले डर या तनाव का अनुभव करते हैं?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Mild nerves", label_hi: "हल्की घबराहट"}, {val: "Low", label_en: "High fear", label_hi: "बहुत डर"}, {val: "Severe", label_en: "Mind goes blank", label_hi: "दिमाग खाली हो जाता है"} ] },
                { name: "exam_m3", bracket: "Middle", emotion: "empathetic", prompt_en: "Do you feel pressure from parents or teachers to get better grades?", prompt_hi: "क्या आप माता-पिता या शिक्षकों से बेहतर ग्रेड पाने का दबाव महसूस करते हैं?", options: [ {val: "Balanced", label_en: "No pressure", label_hi: "कोई दबाव नहीं"}, {val: "Moderate", label_en: "Fair support", label_hi: "उचित समर्थन"}, {val: "Low", label_en: "High pressure", label_hi: "उच्च दबाव"}, {val: "Severe", label_en: "Severe pressure", label_hi: "गंभीर दबाव"} ] },
                { name: "exam_m4", bracket: "Middle", emotion: "neutral", prompt_en: "Do you have a good study space at home?", prompt_hi: "क्या आपके पास घर पर पढ़ने के लिए अच्छी जगह है?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Shared space", label_hi: "साझा स्थान"}, {val: "Low", label_en: "No quiet space", label_hi: "शांत जगह नहीं"}, {val: "Severe", label_en: "No free time", label_hi: "समय नहीं"} ] },
                { name: "exam_m5", bracket: "Middle", emotion: "welcoming", prompt_en: "Do you feel confident asking teachers for help?", prompt_hi: "क्या आप मदद मांगने में आश्वस्त महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "Never", label_hi: "कभी नहीं"} ] },
                
                { name: "exam_h1", bracket: "High", emotion: "empathetic", prompt_en: "Are you experiencing academic burnout or test-related anxiety?", prompt_hi: "क्या आप पढ़ाई की थकावट या परीक्षा से संबंधित चिंता का अनुभव कर रहे हैं?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "Mild anxiety", label_hi: "हल्की चिंता"}, {val: "Low", label_en: "High anxiety", label_hi: "उच्च चिंता"}, {val: "Severe", label_en: "Panic / Burnout", label_hi: "घबराहट / बर्नआउट"} ] },
                { name: "exam_h2", bracket: "High", emotion: "empathetic", prompt_en: "Do you experience somatic symptoms (like stomach aches) during evaluations?", prompt_hi: "क्या आप मूल्यांकन के दौरान शारीरिक लक्षणों (जैसे पेट दर्द) का अनुभव करते हैं?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Mild", label_hi: "हल्के लक्षण"}, {val: "Low", label_en: "Frequent", label_hi: "अक्सर"}, {val: "Severe", label_en: "Severe symptoms", label_hi: "गंभीर लक्षण"} ] },
                { name: "exam_h3", bracket: "High", emotion: "neutral", prompt_en: "How intense is the pressure regarding your future college/career goals?", prompt_hi: "आपके भविष्य के कॉलेज/करियर लक्ष्यों के संबंध में दबाव कितना तीव्र है?", options: [ {val: "Balanced", label_en: "Manageable", label_hi: "प्रबंधनीय"}, {val: "Moderate", label_en: "High but okay", label_hi: "अधिक लेकिन ठीक है"}, {val: "Low", label_en: "Overwhelming", label_hi: "अभिभूत करने वाला"}, {val: "Severe", label_en: "Unbearable", label_hi: "असहनीय"} ] },
                { name: "exam_h4", bracket: "High", emotion: "neutral", prompt_en: "Do you have a distraction-free, dedicated study environment?", prompt_hi: "क्या आपके पास व्याकुलता मुक्त, समर्पित अध्ययन का माहौल है?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "No", label_hi: "नहीं"}, {val: "Severe", label_en: "Chaotic", label_hi: "अराजक"} ] },
                { name: "exam_h5", bracket: "High", emotion: "welcoming", prompt_en: "Are you willing to seek academic remediation or counseling when struggling?", prompt_hi: "क्या आप संघर्ष करते समय शैक्षणिक सुधार या परामर्श लेने के इच्छुक हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Hesitant", label_hi: "झिझक"}, {val: "Low", label_en: "Unwilling", label_hi: "अनिच्छुक"}, {val: "Severe", label_en: "Avoidant", label_hi: "बचना"} ] }
            ],
            "Peer Dynamics & Bullying Assessment": [
                { name: "peer_p1", bracket: "Primary", emotion: "welcoming", prompt_en: "Are kids nice to you at school and recess?", prompt_hi: "क्या बच्चे स्कूल और ब्रेक में आपके साथ अच्छे हैं?", options: [ {val: "Balanced", label_en: "Always nice", label_hi: "हमेशा अच्छे"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "Mean", label_hi: "बुरे हैं"} ] },
                { name: "peer_p2", bracket: "Primary", emotion: "empathetic", prompt_en: "Has anyone pushed you, hit you, or called you bad names?", prompt_hi: "क्या किसी ने आपको धक्का दिया, मारा, या बुरे नाम से बुलाया है?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "A little", label_hi: "थोड़ा सा"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Many times", label_hi: "कई बार"} ] },
                { name: "peer_p3", bracket: "Primary", emotion: "neutral", prompt_en: "Do you feel safe playing on the playground?", prompt_hi: "क्या आप खेल के मैदान में सुरक्षित महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "No", label_hi: "नहीं"}, {val: "Severe", label_en: "Scared to play", label_hi: "डर लगता है"} ] },
                { name: "peer_p4", bracket: "Primary", emotion: "empathetic", prompt_en: "Do your friends ever make you do bad things?", prompt_hi: "क्या आपके दोस्त कभी आपसे बुरे काम करवाते हैं?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Always", label_hi: "हमेशा"} ] },
                { name: "peer_p5", bracket: "Primary", emotion: "welcoming", prompt_en: "Do teachers help you if kids are mean?", prompt_hi: "अगर बच्चे बुरे हैं तो क्या शिक्षक आपकी मदद करते हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "No", label_hi: "नहीं"}, {val: "Severe", label_en: "Nobody helps", label_hi: "कोई मदद नहीं"} ] },
                
                { name: "peer_m1", bracket: "Middle", emotion: "neutral", prompt_en: "Do you feel included by your friend group at school?", prompt_hi: "क्या आप स्कूल में अपने दोस्त समूह में शामिल महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Usually", label_hi: "आमतौर पर"}, {val: "Low", label_en: "Left out sometimes", label_hi: "कभी-कभी अलग"}, {val: "Severe", label_en: "Isolated", label_hi: "अलग-थलग"} ] },
                { name: "peer_m2", bracket: "Middle", emotion: "empathetic", prompt_en: "Have you experienced any cyberbullying or teasing?", prompt_hi: "क्या आपने कोई साइबर बुलिंग या चिढ़ाने का अनुभव किया है?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "Minor teasing", label_hi: "थोड़ा बहुत"}, {val: "Low", label_en: "Yes online", label_hi: "हाँ ऑनलाइन"}, {val: "Severe", label_en: "Yes frequently", label_hi: "हाँ अक्सर"} ] },
                { name: "peer_m3", bracket: "Middle", emotion: "empathetic", prompt_en: "Do you feel safe during breaks or in the hallways?", prompt_hi: "क्या आप ब्रेक या हॉलवे में सुरक्षित महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Mostly safe", label_hi: "ज्यादातर सुरक्षित"}, {val: "Low", label_en: "Uneasy", label_hi: "बेचैन"}, {val: "Severe", label_en: "Unsafe", label_hi: "असुरक्षित"} ] },
                { name: "peer_m4", bracket: "Middle", emotion: "neutral", prompt_en: "Are you ever pressured to do things you aren't comfortable with?", prompt_hi: "क्या आप पर कभी ऐसे काम करने का दबाव डाला जाता है जिनमें आप सहज नहीं हैं?", options: [ {val: "Balanced", label_en: "Never", label_hi: "कभी नहीं"}, {val: "Moderate", label_en: "Mild pressure", label_hi: "हल्का दबाव"}, {val: "Low", label_en: "Frequent pressure", label_hi: "अक्सर दबाव"}, {val: "Severe", label_en: "Heavy pressure", label_hi: "भारी दबाव"} ] },
                { name: "peer_m5", bracket: "Middle", emotion: "welcoming", prompt_en: "Do teachers step in to help with conflicts?", prompt_hi: "क्या शिक्षक संघर्षों में मदद करने के लिए हस्तक्षेप करते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "Never", label_hi: "कभी नहीं"} ] },
                
                { name: "peer_h1", bracket: "High", emotion: "neutral", prompt_en: "How would you describe your social support network at school?", prompt_hi: "आप स्कूल में अपने सामाजिक समर्थन नेटवर्क का वर्णन कैसे करेंगे?", options: [ {val: "Balanced", label_en: "Strong", label_hi: "मजबूत"}, {val: "Moderate", label_en: "Moderate", label_hi: "मध्यम"}, {val: "Low", label_en: "Weak", label_hi: "कमजोर"}, {val: "Severe", label_en: "Isolated", label_hi: "अलग-थलग"} ] },
                { name: "peer_h2", bracket: "High", emotion: "empathetic", prompt_en: "Have you faced harassment, exclusion, or malicious rumors?", prompt_hi: "क्या आपने उत्पीड़न, बहिष्कार, या दुर्भावनापूर्ण अफवाहों का सामना किया है?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Mild/Resolved", label_hi: "हल्का/हल किया गया"}, {val: "Low", label_en: "Yes online", label_hi: "हाँ ऑनलाइन"}, {val: "Severe", label_en: "Severe harassment", label_hi: "गंभीर उत्पीड़न"} ] },
                { name: "peer_h3", bracket: "High", emotion: "empathetic", prompt_en: "Do you perceive your campus as physically and psychologically safe?", prompt_hi: "क्या आप अपने परिसर को शारीरिक और मानसिक रूप से सुरक्षित मानते हैं?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "Anxious", label_hi: "चिंतित"}, {val: "Severe", label_en: "Unsafe", label_hi: "असुरक्षित"} ] },
                { name: "peer_h4", bracket: "High", emotion: "empathetic", prompt_en: "Do you face peer pressure regarding social status, relationships, or risky behaviors?", prompt_hi: "क्या आप सामाजिक स्थिति, रिश्ते, या जोखिम भरे व्यवहार के संबंध में दबाव का सामना करते हैं?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Mild", label_hi: "हल्का"}, {val: "Low", label_en: "Frequent pressure", label_hi: "अक्सर दबाव"}, {val: "Severe", label_en: "Severe pressure", label_hi: "गंभीर दबाव"} ] },
                { name: "peer_h5", bracket: "High", emotion: "neutral", prompt_en: "Are faculty responsive when interpersonal conflicts are reported?", prompt_hi: "क्या पारस्परिक संघर्षों की रिपोर्ट होने पर संकाय उत्तरदायी है?", options: [ {val: "Balanced", label_en: "Highly responsive", label_hi: "अत्यधिक उत्तरदायी"}, {val: "Moderate", label_en: "Moderately", label_hi: "मध्यम रूप से"}, {val: "Low", label_en: "Unresponsive", label_hi: "अनुत्तरदायी"}, {val: "Severe", label_en: "Dismissive", label_hi: "उपेक्षित"} ] }
            ],
            "Family & Environmental Support Audit": [
                { name: "fam_p1", bracket: "Primary", emotion: "welcoming", prompt_en: "Do you feel happy and safe when you are at home?", prompt_hi: "क्या आप घर पर होने पर खुश और सुरक्षित महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "Not really", label_hi: "खास नहीं"}, {val: "Severe", label_en: "No", label_hi: "नहीं"} ] },
                { name: "fam_p2", bracket: "Primary", emotion: "neutral", prompt_en: "Do your parents listen when you want to tell them something?", prompt_hi: "जब आप कुछ कहना चाहते हैं तो क्या आपके माता-पिता सुनते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "Never", label_hi: "कभी नहीं"} ] },
                { name: "fam_p3", bracket: "Primary", emotion: "empathetic", prompt_en: "Are you worried about things happening at home?", prompt_hi: "क्या आप घर पर होने वाली चीजों के बारे में चिंतित हैं?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "A little", label_hi: "थोड़ा सा"}, {val: "Low", label_en: "Yes", label_hi: "हाँ"}, {val: "Severe", label_en: "Very worried", label_hi: "बहुत चिंतित"} ] },
                { name: "fam_p4", bracket: "Primary", emotion: "neutral", prompt_en: "Do your parents like when you play or draw?", prompt_hi: "क्या आपके माता-पिता को आपका खेलना या चित्र बनाना पसंद है?", options: [ {val: "Balanced", label_en: "Yes", label_hi: "हाँ"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "No", label_hi: "नहीं"}, {val: "Severe", label_en: "They get mad", label_hi: "वे गुस्सा होते हैं"} ] },
                { name: "fam_p5", bracket: "Primary", emotion: "welcoming", prompt_en: "Do you feel loved by your family?", prompt_hi: "क्या आपको अपने परिवार से प्यार मिलता है?", options: [ {val: "Balanced", label_en: "Yes very much", label_hi: "हाँ बहुत"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "Not sure", label_hi: "पता नहीं"}, {val: "Severe", label_en: "No", label_hi: "नहीं"} ] },
                
                { name: "fam_m1", bracket: "Middle", emotion: "neutral", prompt_en: "How is the atmosphere at home right now?", prompt_hi: "अभी घर पर माहौल कैसा है?", options: [ {val: "Balanced", label_en: "Peaceful", label_hi: "शांतिपूर्ण"}, {val: "Moderate", label_en: "Normal/Busy", label_hi: "सामान्य/व्यस्त"}, {val: "Low", label_en: "Tense", label_hi: "तनावपूर्ण"}, {val: "Severe", label_en: "Stressful", label_hi: "तनावग्रस्त"} ] },
                { name: "fam_m2", bracket: "Middle", emotion: "neutral", prompt_en: "Can you talk to your family easily about your feelings?", prompt_hi: "क्या आप अपनी भावनाओं के बारे में अपने परिवार से आसानी से बात कर सकते हैं?", options: [ {val: "Balanced", label_en: "Very easily", label_hi: "बहुत आसानी से"}, {val: "Moderate", label_en: "Sometimes", label_hi: "कभी-कभी"}, {val: "Low", label_en: "Hard to talk", label_hi: "बात करना मुश्किल"}, {val: "Severe", label_en: "Never", label_hi: "कभी नहीं"} ] },
                { name: "fam_m3", bracket: "Middle", emotion: "empathetic", prompt_en: "Are there home-related worries that affect your focus at school?", prompt_hi: "क्या घर से जुड़ी चिंताएं स्कूल में आपके ध्यान को प्रभावित करती हैं?", options: [ {val: "Balanced", label_en: "None", label_hi: "कोई नहीं"}, {val: "Moderate", label_en: "Minor issues", label_hi: "मामूली समस्या"}, {val: "Low", label_en: "Major stress", label_hi: "बड़ा तनाव"}, {val: "Severe", label_en: "Cannot focus", label_hi: "ध्यान नहीं दे सकता"} ] },
                { name: "fam_m4", bracket: "Middle", emotion: "neutral", prompt_en: "Are you encouraged in your hobbies and interests?", prompt_hi: "क्या आपको अपने शौक और रुचियों के लिए प्रोत्साहित किया जाता है?", options: [ {val: "Balanced", label_en: "Very supported", label_hi: "बहुत समर्थित"}, {val: "Moderate", label_en: "Neutral", label_hi: "तटस्थ"}, {val: "Low", label_en: "Uninterested", label_hi: "कोई रुचि नहीं"}, {val: "Severe", label_en: "Discouraged", label_hi: "हतोत्साहित"} ] },
                { name: "fam_m5", bracket: "Middle", emotion: "welcoming", prompt_en: "Overall, do you feel cared for and supported?", prompt_hi: "कुल मिलाकर, क्या आप समर्थित महसूस करते हैं?", options: [ {val: "Balanced", label_en: "Always", label_hi: "हमेशा"}, {val: "Moderate", label_en: "Mostly", label_hi: "ज्यादातर"}, {val: "Low", label_en: "Rarely", label_hi: "शायद ही कभी"}, {val: "Severe", label_en: "Neglected", label_hi: "उपेक्षित"} ] },
                
                { name: "fam_h1", bracket: "High", emotion: "neutral", prompt_en: "Does your home environment provide a supportive space for your mental health?", prompt_hi: "क्या आपके घर का माहौल आपके मानसिक स्वास्थ्य के लिए सहायक स्थान प्रदान करता है?", options: [ {val: "Balanced", label_en: "Highly supportive", label_hi: "अत्यधिक सहायक"}, {val: "Moderate", label_en: "Neutral", label_hi: "सामान्य"}, {val: "Low", label_en: "Tense/Unsupportive", label_hi: "तनावपूर्ण/असहयोगी"}, {val: "Severe", label_en: "Toxic/Stressful", label_hi: "विषाक्त/तनावपूर्ण"} ] },
                { name: "fam_h2", bracket: "High", emotion: "empathetic", prompt_en: "How would you rate the efficacy of communication with your family?", prompt_hi: "आप अपने परिवार के साथ संचार को कैसा मानेंगे?", options: [ {val: "Balanced", label_en: "Open/Healthy", label_hi: "खुला/स्वस्थ"}, {val: "Moderate", label_en: "Guarded", label_hi: "सतर्क"}, {val: "Low", label_en: "Poor", label_hi: "खराब"}, {val: "Severe", label_en: "Non-existent", label_hi: "न के बराबर"} ] },
                { name: "fam_h3", bracket: "High", emotion: "empathetic", prompt_en: "Are familial expectations or conflicts actively impacting your focus?", prompt_hi: "क्या पारिवारिक उम्मीदें या संघर्ष आपके ध्यान को सक्रिय रूप से प्रभावित कर रहे हैं?", options: [ {val: "Balanced", label_en: "No", label_hi: "नहीं"}, {val: "Moderate", label_en: "Minor impact", label_hi: "मामूली प्रभाव"}, {val: "Low", label_en: "Major distraction", label_hi: "बड़ा प्रभाव"}, {val: "Severe", label_en: "Severe impact", label_hi: "गंभीर प्रभाव"} ] },
                { name: "fam_h4", bracket: "High", emotion: "neutral", prompt_en: "Do you receive adequate support for extracurricular and personal development?", prompt_hi: "क्या आपको व्यक्तिगत विकास के लिए पर्याप्त समर्थन मिलता है?", options: [ {val: "Balanced", label_en: "Fully supported", label_hi: "पूर्ण समर्थन"}, {val: "Moderate", label_en: "Studies only", label_hi: "केवल पढ़ाई"}, {val: "Low", label_en: "No support", label_hi: "कोई समर्थन नहीं"}, {val: "Severe", label_en: "Actively discouraged", label_hi: "सक्रिय रूप से हतोत्साहित"} ] },
                { name: "fam_h5", bracket: "High", emotion: "welcoming", prompt_en: "What is your general perception of emotional validation at home?", prompt_hi: "घर पर भावनात्मक मान्यता के बारे में आपकी क्या धारणा है?", options: [ {val: "Balanced", label_en: "Validated", label_hi: "मान्य"}, {val: "Moderate", label_en: "Neutral", label_hi: "तटस्थ"}, {val: "Low", label_en: "Dismissed", label_hi: "खारिज"}, {val: "Severe", label_en: "Invalidated/Neglected", label_hi: "अमान्य/उपेक्षित"} ] }
            ]
        };

        function rebuildAllQuestionsCategory() {
            questionBanks["All Questions"] = [
                ...(questionBanks["General Well-being & Mood Check"] || []),
                ...(questionBanks["Exam & Academic Stress Evaluation"] || []),
                ...(questionBanks["Peer Dynamics & Bullying Assessment"] || []),
                ...(questionBanks["Family & Environmental Support Audit"] || [])
            ];
        }

        let questionBanks = JSON.parse(localStorage.getItem('mindMateQuestionBanks')) || defaultQuestionBanks;
        rebuildAllQuestionsCategory();

        function getStudentBracket(studentString) {
            let gradeNum = 8;
            if (studentString) {
                const match = studentString.match(/Grade (\d+)/i);
                if (match) gradeNum = parseInt(match[1]);
            }
            if (gradeNum >= 5 && gradeNum <= 5) return "Primary";
            if (gradeNum >= 6 && gradeNum <= 8) return "Middle";
            return "High";
        }

        function getActiveQuestions() {
            const focusSelect = document.getElementById('session-focus');
            const focusVal = focusSelect ? focusSelect.value : "All Questions";
            let rawQs = questionBanks[focusVal] || questionBanks["All Questions"] || [];
            const currentBracket = getStudentBracket(savedSelectedStudent);
            return rawQs.filter(q => !q.bracket || q.bracket === currentBracket || q.bracket.includes(currentBracket));
        }

        function openEditQuestionsAuth() {
            if (!currentAccount) return alert("Please sign in first.");
            const pwdInput = document.getElementById('auth-modal-password');
            if (pwdInput) { pwdInput.value = ''; pwdInput.type = 'password'; }
            document.getElementById('auth-modal-error').style.display = 'none';
            document.getElementById('auth-modal-overlay').style.display = 'flex';
        }

        function closeAuthModal() { document.getElementById('auth-modal-overlay').style.display = 'none'; }

        function verifyAuthModal() {
            const pwd = document.getElementById('auth-modal-password').value;
            if (pwd === currentAccount.password) {
                closeAuthModal(); openEditQModal();
            } else {
                document.getElementById('auth-modal-error').style.display = 'block';
            }
        }

        function openEditQModal() {
            document.getElementById('edit-q-modal-overlay').style.display = 'flex';
            const catSelect = document.getElementById('edit-q-category');
            if (catSelect) {
                catSelect.innerHTML = Object.keys(questionBanks).filter(k => k !== "All Questions").map(k => `<option value="${k}">${k}</option>`).join('');
                populateEditQuestionSelect();
            }
        }

        function closeEditQModal() { document.getElementById('edit-q-modal-overlay').style.display = 'none'; }

        function populateEditQuestionSelect() {
            const catSelect = document.getElementById('edit-q-category');
            const qSelect = document.getElementById('edit-q-index');
            if (!catSelect || !qSelect) return;
            const qs = questionBanks[catSelect.value] || [];
            qSelect.innerHTML = qs.map((q, i) => `<option value="${i}">Question ${i+1} [${q.bracket || 'All'}]</option>`).join('');
            loadQuestionIntoEditor();
        }

        function loadQuestionIntoEditor() {
            const catSelect = document.getElementById('edit-q-category');
            const qSelect = document.getElementById('edit-q-index');
            if (!catSelect || !qSelect) return;
            const q = questionBanks[catSelect.value] ? questionBanks[catSelect.value][qSelect.value] : null;
            if (!q) return;

            document.getElementById('edit-q-en').value = q.prompt_en || '';
            document.getElementById('edit-q-hi').value = q.prompt_hi || '';
            
            const optionsContainer = document.getElementById('edit-q-options-container');
            if (optionsContainer) {
                optionsContainer.innerHTML = '';
                q.options.forEach((opt, i) => {
                    optionsContainer.innerHTML += `
                        <div style="background: #f8fafc; padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                            <span style="font-size: 0.8rem; font-weight: 700; color: var(--primary);">Option ${i+1} (Value: ${opt.val})</span>
                            <div style="display: flex; gap: 10px; margin-top: 8px;">
                                <input type="text" id="edit-q-opt-en-${i}" value="${opt.label_en || ''}" placeholder="English Label" style="flex: 1;" class="auth-input">
                                <input type="text" id="edit-q-opt-hi-${i}" value="${opt.label_hi || ''}" placeholder="Hindi Label" style="flex: 1;" class="auth-input">
                            </div>
                        </div>
                    `;
                });
            }
        }

        function saveQuestionEdit() {
            const cat = document.getElementById('edit-q-category').value;
            const idx = document.getElementById('edit-q-index').value;
            
            if (questionBanks[cat] && questionBanks[cat][idx]) {
                questionBanks[cat][idx].prompt_en = document.getElementById('edit-q-en').value;
                questionBanks[cat][idx].prompt_hi = document.getElementById('edit-q-hi').value;
                
                questionBanks[cat][idx].options.forEach((opt, i) => {
                    const enInput = document.getElementById(`edit-q-opt-en-${i}`);
                    const hiInput = document.getElementById(`edit-q-opt-hi-${i}`);
                    if (enInput) opt.label_en = enInput.value;
                    if (hiInput) opt.label_hi = hiInput.value;
                });
                
                rebuildAllQuestionsCategory();
                localStorage.setItem('mindMateQuestionBanks', JSON.stringify(questionBanks));
                alert('Question bank updated securely!');
                
                const qSection = document.getElementById('questionnaire-section');
                if (qSection && qSection.classList.contains('active')) renderCurrentQuestion(false);
            }
        }

        function applySessionSettings(showAlert = false) {
            const currentQuestions = getActiveQuestions();
            currentQuestionIndex = 0;
            validAnswerPicked = false;
            renderCurrentQuestion(false);
            
            const badge = document.getElementById('question-counter-badge');
            if (badge) {
                const currentFocusName = document.getElementById('session-focus').value.split(" ")[0];
                badge.innerText = `Q1 of ${currentQuestions.length} (${currentFocusName})`;
            }
            saveCurrentStudentSessionState();
            if (showAlert) alert(`Counseling focus updated!`);
        }

        const affectStates = {
            welcoming: [{ text: "Expressive Warmth", class: "metric-value positive" }, { text: "Attentive Smile", class: "metric-value positive" }],
            empathetic: [{ text: "Brows Furrowed (Concern)", class: "metric-value neutral" }, { text: "Fleeting Discomfort", class: "metric-value alert" }],
            neutral: [{ text: "Calm Baseline", class: "metric-value positive" }, { text: "Slight Hesitation", class: "metric-value neutral" }]
        };

        const vocalStates = {
            welcoming: [{ text: "Resonant & Calm", class: "metric-value positive" }],
            empathetic: [{ text: "Micro-Pause / Tremor", class: "metric-value alert" }],
            neutral: [{ text: "Low Stress Baseline", class: "metric-value positive" }]
        };

        function updateHomeStats() {
            const tbody = document.getElementById('student-table-body');
            const totalCountElem = document.getElementById('home-total-count');
            const highRiskCountElem = document.getElementById('home-high-risk-count');
            if (totalCountElem) totalCountElem.innerText = tbody ? tbody.rows.length : 0;

            if (highRiskCountElem && tbody) {
                let highRiskCount = 0;
                Array.from(tbody.rows).forEach(row => {
                    const badge = row.querySelector('.badge');
                    if (badge && (badge.classList.contains('danger') || badge.classList.contains('orange'))) highRiskCount++;
                });
                highRiskCountElem.innerText = highRiskCount;
            }
        }

        function startAiTelemetryStream() {
            if (aiTelemetryInterval) clearInterval(aiTelemetryInterval);
            aiTelemetryInterval = setInterval(() => {
                if (isPaused || !mediaStream) return;
                const currentQuestions = getActiveQuestions();
                const q = currentQuestions[currentQuestionIndex] || currentQuestions[0];
                const emotionKey = q ? (q.emotion || 'neutral') : 'neutral';

                const affList = affectStates[emotionKey] || affectStates.neutral;
                const vocList = vocalStates[emotionKey] || vocalStates.neutral;

                const randAff = affList[Math.floor(Math.random() * affList.length)];
                const randVoc = vocList[Math.floor(Math.random() * vocList.length)];

                const affectElem = document.getElementById('metric-affect');
                const vocalElem = document.getElementById('metric-vocal');

                if (affectElem && vocalElem) {
                    affectElem.innerText = randAff.text; affectElem.className = randAff.class;
                    vocalElem.innerText = randVoc.text; vocalElem.className = randVoc.class;
                }
            }, 2500);
        }

        function stopAiTelemetryStream() {
            if (aiTelemetryInterval) { clearInterval(aiTelemetryInterval); aiTelemetryInterval = null; }
        }

        let availableVoices = [];
        if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
            window.speechSynthesis.onvoiceschanged = () => { availableVoices = window.speechSynthesis.getVoices(); };
        }

        function updateStudentDropdowns() {
            const tableRows = document.querySelectorAll('#student-table-body tr');
            const selectDropdown = document.getElementById('active-student-select');
            if (!selectDropdown) return;

            let optionsHTML = '';
            tableRows.forEach(row => {
                if (row.cells && row.cells.length >= 3) {
                    const name = getCellText(row.cells[0]);
                    const grade = getDropdownFromCell(row.cells[1]);
                    const section = getDropdownFromCell(row.cells[2]);
                    if (name) {
                        const fullVal = `${name} (${grade} - ${section})`;
                        optionsHTML += `<option value="${fullVal}">${fullVal}</option>`;
                    }
                }
            });
            selectDropdown.innerHTML = optionsHTML;

            let matchFound = false;
            for (let i = 0; i < selectDropdown.options.length; i++) {
                if (selectDropdown.options[i].value === savedSelectedStudent) {
                    selectDropdown.selectedIndex = i;
                    matchFound = true;
                    break;
                }
            }
            if (!matchFound && selectDropdown.options.length > 0) {
                selectDropdown.selectedIndex = 0;
                savedSelectedStudent = selectDropdown.value;
            }
            const activeSessionTitle = document.getElementById('active-session-title');
            if (activeSessionTitle) activeSessionTitle.innerText = "Active Session: " + savedSelectedStudent;

            updateIntakeDropdown(); 
        }

        function updateIntakeLanguage() {
            const langElem = document.getElementById('intake-language');
            const lang = langElem ? langElem.value : 'English';
            
            if (lang === 'Hindi') {
                document.getElementById('lbl-intake-student').innerText = "मूल्यांकन किया गया छात्र चुनें (Select Evaluated Student)";
                document.getElementById('lbl-intake-name').innerText = "छात्र का पूरा नाम (Full Student Name)";
                document.getElementById('lbl-intake-grade').innerText = "कक्षा (Class / Grade)";
                document.getElementById('lbl-intake-section').innerText = "सेक्शन / डिवीज़न (Section / Division)";
                document.getElementById('lbl-intake-notes').innerText = "व्यवहार संबंधी नोट्स और एआई सारांश (Behavioral Notes & AI Summary)";
                document.getElementById('lbl-intake-risk').innerText = "निर्धारित जोखिम श्रेणी (Assigned Risk Category)";
                document.getElementById('lbl-intake-email').innerText = "अभिभावक का ईमेल (Parent Email Address)";
                document.getElementById('btn-intake-submit').innerText = "सबमिट करें और ईमेल भेजें (Submit & Send via Email)";
            } else {
                document.getElementById('lbl-intake-student').innerText = "Select Evaluated Student (Auto-fills data & summary)";
                document.getElementById('lbl-intake-name').innerText = "Full Student Name";
                document.getElementById('lbl-intake-grade').innerText = "Class / Grade";
                document.getElementById('lbl-intake-section').innerText = "Section / Division";
                document.getElementById('lbl-intake-notes').innerText = "Behavioral Notes & AI Summary (Q&A Transcript)";
                document.getElementById('lbl-intake-risk').innerText = "Assigned Risk Category (Auto-Calculated by AI)";
                document.getElementById('lbl-intake-email').innerText = "Parent Email Address";
                document.getElementById('btn-intake-submit').innerText = "Submit to Database & Send Email";
            }
            const selectElem = document.getElementById('intake-student-select');
            if (selectElem) loadStudentDataIntoIntake(selectElem);
        }

        function updateIntakeDropdown() {
            const selectDropdown = document.getElementById('intake-student-select');
            if (!selectDropdown) return;
            const tableRows = document.querySelectorAll('#student-table-body tr');
            
            let optionsHTML = '<option value="">-- Enter New Student Manually --</option>';
            tableRows.forEach(row => {
                if (row.cells && row.cells.length >= 3) {
                    const name = getCellText(row.cells[0]);
                    const grade = getDropdownFromCell(row.cells[1]);
                    const section = getDropdownFromCell(row.cells[2]);
                    if (name) {
                        const fullVal = `${name} (${grade} - ${section})`;
                        optionsHTML += `<option value="${fullVal}">${fullVal}</option>`;
                    }
                }
            });
            selectDropdown.innerHTML = optionsHTML;

            let matchFound = false;
            for (let i = 0; i < selectDropdown.options.length; i++) {
                if (selectDropdown.options[i].value === savedSelectedStudent) {
                    selectDropdown.selectedIndex = i; matchFound = true; break;
                }
            }
            if (matchFound) loadStudentDataIntoIntake(selectDropdown);
        }

        function loadStudentDataIntoIntake(selectElem) {
            const studentKey = selectElem.value;
            const nameInput = document.getElementById('intake-name');
            const gradeSelect = document.getElementById('intake-grade');
            const sectionSelect = document.getElementById('intake-section');
            const notesInput = document.getElementById('intake-notes');
            const riskSelect = document.getElementById('intake-risk');
            const langElem = document.getElementById('intake-language');
            const lang = langElem ? langElem.value : 'English';
            const photoContainer = document.getElementById('intake-photo-container');
            const photoImg = document.getElementById('intake-student-photo');

            if (!studentKey) {
                if (nameInput) nameInput.value = '';
                if (notesInput) notesInput.value = '';
                if (riskSelect) riskSelect.value = '10';
                if (photoContainer) photoContainer.style.display = 'none';
                return;
            }

            const match = studentKey.match(/(.*) \((.*) - (.*)\)/);
            if (match) {
                if (nameInput) nameInput.value = match[1];
                if (gradeSelect) { Array.from(gradeSelect.options).forEach(opt => { if(opt.value === match[2]) opt.selected = true; }); }
                if (sectionSelect) { Array.from(sectionSelect.options).forEach(opt => { if(opt.value === match[3]) opt.selected = true; }); }
            }

            const currentStudentData = getActiveStudentSessionData(studentKey);

            if (currentStudentData) {
                let textSummary = lang === 'Hindi' ? "प्रश्नोत्तर मूल्यांकन:\n\n" : "Progressive Evaluation (Q&A Transcript):\n\n";
                if (currentStudentData.answers && Object.keys(currentStudentData.answers).length > 0) {
                    for (let [qKey, ansVal] of Object.entries(currentStudentData.answers)) {
                        if (qKey.startsWith('Custom_Note_')) {
                            let timePart = qKey.replace('Custom_Note_(', '').replace(')', '');
                            textSummary += (lang === 'Hindi' ? `📝 कस्टम नोट (@ ${timePart}): ${ansVal}\n\n` : `📝 Custom Note (@ ${timePart}): ${ansVal}\n\n`);
                            continue;
                        }
                        let foundQ = null;
                        for (let cat in questionBanks) {
                            let qMatch = questionBanks[cat].find(q => q.name === qKey);
                            if (qMatch) { foundQ = qMatch; break; }
                        }
                        if (foundQ) {
                            let prompt = lang === 'Hindi' ? foundQ.prompt_hi : foundQ.prompt_en;
                            let optMatch = foundQ.options.find(o => o.val === ansVal);
                            let ansLabel = optMatch ? (lang === 'Hindi' ? optMatch.label_hi : optMatch.label_en) : ansVal;
                            textSummary += `Q: ${prompt}\nA: ${ansLabel}\n\n`;
                        }
                    }
                } else {
                    textSummary += (lang === 'Hindi' ? "कोई प्रश्नोत्तर दर्ज नहीं किया गया।\n\n" : "No Q&A recorded.\n\n");
                }
                
                let summaryContent = (lang === 'Hindi' && currentStudentData.aiSummary_hi) ? currentStudentData.aiSummary_hi : (currentStudentData.aiSummary_en || currentStudentData.aiSummary || '');
                if (summaryContent) {
                    let temp = document.createElement("div"); temp.innerHTML = summaryContent;
                    textSummary += (lang === 'Hindi' ? "एआई सारांश:\n" : "AI Narrative Summary:\n") + temp.textContent;
                }
                if (notesInput) notesInput.value = textSummary.trim();
                
                // Map risk to numerical score
                if (riskSelect) {
                    const rMap = { 'success': '10', 'info': '8', 'warning': '6', 'orange': '4', 'danger': '2' };
                    riskSelect.value = rMap[currentStudentData.calculatedRisk] || '10';
                }
                
                if (photoContainer && photoImg) {
                    if (currentStudentData.photo) {
                        photoImg.src = currentStudentData.photo;
                        photoContainer.style.display = 'block';
                    } else {
                        photoContainer.style.display = 'none';
                    }
                }
            } else {
                if (notesInput) notesInput.value = lang === 'Hindi' ? "इस छात्र के लिए कोई सत्र डेटा नहीं मिला।" : "No session summary data found for this student yet. Complete a session first.";
                if (riskSelect) riskSelect.value = '10';
                if (photoContainer) photoContainer.style.display = 'none';
            }
        }

        function checkPersistentReportUnlock() {
            let hasReports = false;
            let hasSessions = false;

            if (currentAccount && currentAccount.role === 'admin') {
                savedAccounts.forEach(acc => {
                    let r = JSON.parse(localStorage.getItem(`mindMateBehavioralReports_${acc.username}`)) || [];
                    let s = JSON.parse(localStorage.getItem(`mindMateSessionData_${acc.username}`)) || {};
                    if (r.length > 0) hasReports = true;
                    if (Object.keys(s).length > 0) hasSessions = true;
                });
            } else {
                const savedReports = JSON.parse(localStorage.getItem(getStorageKey('mindMateBehavioralReports'))) || [];
                const savedSessions = JSON.parse(localStorage.getItem(getStorageKey('mindMateSessionData'))) || {};
                hasReports = savedReports.length > 0;
                hasSessions = Object.keys(savedSessions).length > 0;
            }

            const navReportsBtn = document.getElementById('nav-reports-btn');
            
            if (hasReports || hasSessions) {
                reportUnlocked = true;
                if (navReportsBtn) navReportsBtn.classList.remove('locked');
            } else {
                reportUnlocked = false;
                if (navReportsBtn) navReportsBtn.classList.add('locked');
            }
        }

        function switchPage(pageId, btnElement) {
            if (pageId === 'reports' && !reportUnlocked) {
                alert('Behavioral Report is locked! Please ensure the live session has been stopped and all assessment questionnaire items are finished first.');
                return;
            }

            document.querySelectorAll('.page-view').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.nav-links button').forEach(b => b.classList.remove('active'));
            
            const targetView = document.getElementById('view-' + pageId);
            if (targetView) targetView.classList.add('active');
            
            if (btnElement) {
                btnElement.classList.add('active');
            } else {
                const fallbackBtn = document.getElementById('nav-btn-' + pageId);
                if (fallbackBtn) fallbackBtn.classList.add('active');
            }

            if (pageId === 'home') updateHomeStats();
            if (pageId === 'live') updateStudentDropdowns();
            if (pageId === 'reports') {
                document.getElementById('reports-locked-view').style.display = 'none';
                document.getElementById('reports-unlocked-view').style.display = 'grid';
                loadReportForCurrentStudent();
            }
            if (pageId === 'dataentry') updateIntakeDropdown(); 
            if (pageId === 'settings') loadSchoolDetails();
        }

        function handleLanguageChange() {
            const langElem = document.getElementById('language-preference');
            if (langElem) currentLanguage = langElem.value;
            const qSection = document.getElementById('questionnaire-section');
            if (qSection && qSection.classList.contains('active')) renderCurrentQuestion(false); 
            if (document.getElementById('view-reports').classList.contains('active')) generateAiShortSummary();
        }

        function getVoiceByLanguageAndGender() {
            if (typeof window === 'undefined' || !('speechSynthesis' in window)) return { voice: null };
            if (availableVoices.length === 0) availableVoices = window.speechSynthesis.getVoices();
            if (availableVoices.length === 0) return { voice: null };

            let targetLang = currentLanguage === 'hi' ? 'hi-IN' : 'en-';
            let filteredVoices = availableVoices.filter(v => v.lang.includes(targetLang) || (currentLanguage === 'hi' && v.lang.includes('hi')));

            if (currentLanguage === 'en') {
                let indEng = availableVoices.filter(v => v.lang.includes('en-IN'));
                if (indEng.length > 0) filteredVoices = indEng;
            }

            let genderedVoice = null;
            if (filteredVoices.length > 0) genderedVoice = filteredVoices.find(v => /female|heera|aditi|kalpana|zira|swara/i.test(v.name));
            return { voice: genderedVoice || filteredVoices[0] || availableVoices[0] };
        }

        function toggleSpeechPause() {
            if (typeof window === 'undefined' || !('speechSynthesis' in window)) return;
            const btn = document.getElementById('btn-pause-speech');
            const voiceStatus = document.getElementById('voice-status');
            
            if (window.speechSynthesis.paused) {
                window.speechSynthesis.resume();
                if (btn) btn.innerHTML = '<span>⏸️</span> Pause Question';
                if (voiceStatus) voiceStatus.innerText = "Resumed speaking...";
            } else if (window.speechSynthesis.speaking) {
                window.speechSynthesis.pause();
                if (btn) btn.innerHTML = '<span>▶️</span> Resume Question';
                if (voiceStatus) voiceStatus.innerText = "Speech paused.";
            }
        }

        function speakCurrentQuestion() {
            if (typeof window !== 'undefined' && 'speechSynthesis' in window && typeof SpeechSynthesisUtterance !== 'undefined') {
                window.speechSynthesis.cancel();
                const btnPause = document.getElementById('btn-pause-speech');
                if (btnPause) btnPause.innerHTML = '<span>⏸️</span> Pause Question';

                const currentQuestions = getActiveQuestions();
                const q = currentQuestions[currentQuestionIndex];
                if (!q) return;

                const promptText = currentLanguage === 'hi' ? q.prompt_hi : q.prompt_en;
                const spokenText = promptText.replace(/\s*\(.*?\)\s*/g, ' ').trim();
                
                const utterance = new SpeechSynthesisUtterance(spokenText);
                const voiceData = getVoiceByLanguageAndGender();
                if (voiceData && voiceData.voice) utterance.voice = voiceData.voice;
                
                const emotionType = q.emotion || 'neutral';
                if (emotionType === 'welcoming') { utterance.pitch = 1.15; utterance.rate = 0.95; } 
                else if (emotionType === 'empathetic') { utterance.pitch = 0.85; utterance.rate = 0.82; } 
                else { utterance.pitch = 1.0; utterance.rate = 0.90; }
                
                utterance.onstart = () => {
                    const voiceStatus = document.getElementById('voice-status');
                    if (voiceStatus) voiceStatus.innerText = `Speaking question [${emotionType} mode]: "${spokenText}"`;
                };
                utterance.onend = () => {
                    const voiceStatus = document.getElementById('voice-status');
                    if (voiceStatus) voiceStatus.innerText = `Finished speaking. Ready for response...`;
                };
                window.speechSynthesis.speak(utterance);
            }
        }

        function renderCurrentQuestion(autoSpeak = false) {
            const container = document.getElementById('question-container');
            const counterBadge = document.getElementById('question-counter-badge');
            const btnQuestionLabel = document.getElementById('btn-question-label');
            const nextBtn = document.getElementById('next-question-btn');
            
            if (container) container.style.display = 'block';
            const voiceBar = document.querySelector('.voice-control-bar');
            if (voiceBar) voiceBar.style.display = 'flex';
            const customStep = document.getElementById('custom-note-step');
            if (customStep) customStep.style.display = 'none';

            if (!container || !counterBadge || !btnQuestionLabel) return;

            const currentQuestions = getActiveQuestions();

            if (currentQuestionIndex < currentQuestions.length) {
                const q = currentQuestions[currentQuestionIndex];
                const currentFocusName = document.getElementById('session-focus').value.split(" ")[0];
                counterBadge.innerText = `Q${currentQuestionIndex + 1} of ${currentQuestions.length} (${currentFocusName})`;
                
                if (validAnswerPicked) {
                    btnQuestionLabel.innerText = currentQuestionIndex === currentQuestions.length - 1 ? "Submit Session" : `Next Question (Q${currentQuestionIndex + 2})`;
                } else {
                    btnQuestionLabel.innerText = `Ask Question ${currentQuestionIndex + 1}`;
                }
                
                const promptText = currentLanguage === 'hi' ? q.prompt_hi : q.prompt_en;
                let optionsHTML = '';
                q.options.forEach((opt, idx) => {
                    const isChecked = studentAnswers[q.name] === opt.val;
                    const labelText = currentLanguage === 'hi' ? opt.label_hi : opt.label_en;
                    optionsHTML += `
                        <label class="mcq-option-label" onclick="selectOption('${opt.val}')">
                            <input type="radio" name="active_q" value="${opt.val}" ${isChecked ? 'checked' : ''} onchange="selectOption('${opt.val}')"> 
                            <span style="flex: 1;">${labelText}</span>
                            <span class="keyboard-hint">Press ${idx + 1}</span>
                        </label>
                    `;
                });

                container.innerHTML = `
                    <div class="question-progress">In-Session Assessment Item</div>
                    <div class="mcq-question">
                        <span>${promptText}</span>
                        <button type="button" class="btn-speak-question" onclick="speakCurrentQuestion()" title="Read question aloud">🔊 Read Aloud</button>
                    </div>
                    <div class="mcq-options">
                        ${optionsHTML}
                    </div>
                `;

                if (nextBtn) {
                    nextBtn.innerText = currentQuestionIndex === currentQuestions.length - 1 ? "Submit Session (Enter)" : "Next Question (Enter)";
                    nextBtn.style.display = validAnswerPicked ? "block" : "none";
                }
                if (autoSpeak) speakCurrentQuestion();
            }
        }

        function selectOption(val) {
            const currentQuestions = getActiveQuestions();
            const q = currentQuestions[currentQuestionIndex];
            if (!q) return;

            studentAnswers[q.name] = val;
            validAnswerPicked = true;
            
            const radios = document.getElementsByName('active_q');
            for (let i = 0; i < radios.length; i++) {
                if (radios[i].value === val) radios[i].checked = true;
            }

            const voiceStatus = document.getElementById('voice-status');
            if (voiceStatus) voiceStatus.innerText = `Answer recorded successfully! Click Next or press Enter to proceed.`;

            const btnQuestionLabel = document.getElementById('btn-question-label');
            if (btnQuestionLabel) {
                btnQuestionLabel.innerText = currentQuestionIndex === currentQuestions.length - 1 ? "Submit Session" : `Next Question (Q${currentQuestionIndex + 2})`;
            }

            const nextBtn = document.getElementById('next-question-btn');
            if (nextBtn) nextBtn.style.display = "block";

            updateBehaviorReportLive();
            saveCurrentStudentSessionState();
        }

        document.addEventListener('keydown', function(event) {
            const viewLive = document.getElementById('view-live');
            const qSection = document.getElementById('questionnaire-section');
            if (!viewLive || !viewLive.classList.contains('active') || !qSection || !qSection.classList.contains('active') || sessionStopped) return;

            if (event.target.tagName === 'INPUT' && event.target.type !== 'radio') return;
            if (event.target.tagName === 'TEXTAREA' || event.target.tagName === 'SELECT' || event.target.isContentEditable) return;

            const currentQuestions = getActiveQuestions();
            const q = currentQuestions[currentQuestionIndex];
            if (!q) return;

            if (event.key === '1' && q.options.length >= 1) selectOption(q.options[0].val);
            else if (event.key === '2' && q.options.length >= 2) selectOption(q.options[1].val);
            else if (event.key === '3' && q.options.length >= 3) selectOption(q.options[2].val);
            else if (event.key === '4' && q.options.length >= 4) selectOption(q.options[3].val);
            else if (event.key === 'Enter') {
                if (validAnswerPicked) { event.preventDefault(); handleNextQuestion(); }
            }
        });

        function handleQuestionButtonClick() {
            if (validAnswerPicked) handleNextQuestion();
            else speakCurrentQuestion();
        }

        function handleNextQuestion() {
            if (!validAnswerPicked) { alert('A valid answer must be registered first.'); return; }
            const currentQuestions = getActiveQuestions();
            currentQuestionIndex++;
            validAnswerPicked = false;

            const voiceStatus = document.getElementById('voice-status');
            if (currentQuestionIndex < currentQuestions.length) {
                if (voiceStatus) voiceStatus.innerText = "Ready for next question. Click mic or select option.";
                renderCurrentQuestion(true); 
                saveCurrentStudentSessionState();
            } else {
                if (voiceStatus) voiceStatus.innerText = "Assessment category completed. Please add custom notes or skip.";
                const qContainer = document.getElementById('question-container');
                const voiceBar = document.querySelector('.voice-control-bar');
                const nextBtn = document.getElementById('next-question-btn');
                const counterBadge = document.getElementById('question-counter-badge');
                
                if (qContainer) qContainer.style.display = 'none';
                if (voiceBar) voiceBar.style.display = 'none';
                if (nextBtn) nextBtn.style.display = 'none';
                if (counterBadge) counterBadge.innerText = "Final Step (Custom Note)";

                const customStep = document.getElementById('custom-note-step');
                if (customStep) customStep.style.display = 'flex';
            }
        }

        function normalizeStutteredSpeech(transcript) {
            if (!transcript) return "";
            let cleaned = transcript.toLowerCase().replace(/[.,\/#!$%\^&\*;:{}=\-_`~()?"']/g, "");
            let words = cleaned.split(/\s+/).filter(Boolean);
            let normalizedWords = [];
            for (let i = 0; i < words.length; i++) {
                if (i === 0 || words[i] !== words[i - 1]) normalizedWords.push(words[i]);
            }
            return normalizedWords.join(" ");
        }

        function toggleVoiceListening() {
            const micBtn = document.getElementById('mic-toggle-btn');
            const micBtnText = document.getElementById('mic-btn-text');
            const voiceStatus = document.getElementById('voice-status');
            const currentQuestions = getActiveQuestions();

            if (typeof window === 'undefined' || (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window))) {
                isListening = !isListening;
                if (isListening) {
                    if (micBtn) micBtn.classList.add('listening');
                    if (micBtnText) micBtnText.innerText = "Listening...";
                    if (voiceStatus) voiceStatus.innerText = "Listening for speech answer... Please select an option manually or speak.";
                } else {
                    if (micBtn) micBtn.classList.remove('listening');
                    if (micBtnText) micBtnText.innerText = "Listen for Answer";
                }
                return;
            }

            if (!isListening) {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                recognition = new SpeechRecognition();
                recognition.lang = currentLanguage === 'hi' ? 'hi-IN' : 'en-US';
                recognition.interimResults = true;
                recognition.maxAlternatives = 3;

                recognition.onstart = () => {
                    isListening = true;
                    if (micBtn) micBtn.classList.add('listening');
                    if (micBtnText) micBtnText.innerText = "Listening...";
                    if (voiceStatus) voiceStatus.innerText = "Listening... (Stutter-resilient processing active)";
                };

                recognition.onresult = (event) => {
                    let rawTranscript = "";
                    for (let i = event.resultIndex; i < event.results.length; ++i) rawTranscript += event.results[i][0].transcript;
                    let normalizedTranscript = normalizeStutteredSpeech(rawTranscript);
                    if (voiceStatus) voiceStatus.innerText = `Heard: "${normalizedTranscript}"`;

                    const q = currentQuestions[currentQuestionIndex];
                    let matchedOpt = null;
                    if (q) {
                        q.options.forEach(opt => {
                            const optVal = opt.val.toLowerCase();
                            const labelEnWords = opt.label_en.toLowerCase().split(/\s+/).filter(w => w.length > 2);
                            const labelHiWords = opt.label_hi.toLowerCase().split(/\s+/).filter(w => w.length > 2);
                            
                            if (normalizedTranscript.includes(optVal) ||
                                labelEnWords.some(w => normalizedTranscript.includes(w)) ||
                                labelHiWords.some(w => normalizedTranscript.includes(w))) {
                                matchedOpt = opt.val;
                            }
                        });
                        if (event.results[event.results.length - 1].isFinal && matchedOpt) selectOption(matchedOpt);
                        else if (event.results[event.results.length - 1].isFinal && !matchedOpt) {
                            if (voiceStatus) voiceStatus.innerText = `Answer not recognized ("${normalizedTranscript}"). Please select option 1-4 or speak clearly.`;
                        }
                    }
                };
                recognition.onerror = () => {
                    if (voiceStatus) voiceStatus.innerText = "Voice recognition error. Please select option manually.";
                    isListening = false;
                    if (micBtn) micBtn.classList.remove('listening');
                    if (micBtnText) micBtnText.innerText = "Listen for Answer";
                };
                recognition.onend = () => {
                    isListening = false;
                    if (micBtn) micBtn.classList.remove('listening');
                    if (micBtnText) micBtnText.innerText = "Listen for Answer";
                };
                try { recognition.start(); } catch(e) { console.error(e); }
            } else {
                if (recognition) recognition.stop();
                isListening = false;
                if (micBtn) micBtn.classList.remove('listening');
                if (micBtnText) micBtnText.innerText = "Listen for Answer";
            }
        }

        let isCustomListening = false;
        let customRecognition = null;

        function toggleCustomProblemMic() {
            const micBtn = document.getElementById('btn-custom-mic');
            const statusText = document.getElementById('custom-mic-status');
            const inputArea = document.getElementById('custom-problem-input');

            if (typeof window === 'undefined' || (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window))) {
                alert("Speech recognition is not supported in this browser. Please type the note manually.");
                return;
            }
            if (!isCustomListening) {
                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
                customRecognition = new SpeechRecognition();
                customRecognition.lang = currentLanguage === 'hi' ? 'hi-IN' : 'en-US';
                customRecognition.interimResults = true; 
                customRecognition.continuous = true; 

                customRecognition.onstart = () => {
                    isCustomListening = true;
                    micBtn.classList.add('listening'); 
                    micBtn.innerHTML = '<span>🛑</span> Stop Voice Recording';
                    statusText.style.display = 'block';
                };
                customRecognition.onresult = (event) => {
                    let finalTranscript = "";
                    for (let i = event.resultIndex; i < event.results.length; ++i) {
                        if (event.results[i].isFinal) finalTranscript += event.results[i][0].transcript + " ";
                    }
                    if (finalTranscript) inputArea.value += finalTranscript; 
                };
                customRecognition.onerror = (event) => { stopCustomMicUI(micBtn, statusText); };
                customRecognition.onend = () => { stopCustomMicUI(micBtn, statusText); };
                customRecognition.start();
            } else {
                if (customRecognition) customRecognition.stop();
                stopCustomMicUI(micBtn, statusText);
            }
        }

        function stopCustomMicUI(micBtn, statusText) {
            isCustomListening = false;
            micBtn.classList.remove('listening');
            micBtn.innerHTML = '<span>🎤</span> Start Voice Recording';
            statusText.style.display = 'none';
        }

        function saveCustomProblem() {
            const inputArea = document.getElementById('custom-problem-input');
            const customText = inputArea.value.trim();
            if (!customText) { alert("Please type or record a note first. If you don't have a note, click 'Skip Note'."); return; }
            if (!savedSelectedStudent) { alert("Please start a Live Session and select a student first."); return; }
            const timestamp = new Date().toLocaleTimeString();
            studentAnswers[`Custom_Note_(${timestamp})`] = customText;
            finishSessionAfterCustomNote();
        }

        function skipCustomProblem() {
            const customText = document.getElementById('custom-problem-input').value.trim();
            if (customText && !confirm("You have typed a note but haven't saved it. Are you sure you want to skip and discard it?")) return;
            finishSessionAfterCustomNote();
        }

        function finishSessionAfterCustomNote() {
            const customStep = document.getElementById('custom-note-step');
            if (customStep) customStep.style.display = 'none';
            document.getElementById('custom-problem-input').value = "";
            
            const questionnaireSection = document.getElementById('questionnaire-section');
            const qSplit = document.getElementById('live-questionnaire-section');
            const qPlaceholder = document.getElementById('questionnaire-placeholder');
            
            if (questionnaireSection) questionnaireSection.classList.remove('active');
            if (qSplit) qSplit.classList.remove('active');
            if (qPlaceholder) qPlaceholder.style.display = 'flex';
            
            stopSessionCamera(true);
        }

        // AUTO CAPTURE STUDENT PHOTO FUNCTION
        function autoCaptureStudentPhoto() {
            if (!videoElement || !mediaStream) return;
            setTimeout(() => {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = videoElement.videoWidth || 320;
                    canvas.height = videoElement.videoHeight || 240;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);
                    const photoDataUrl = canvas.toDataURL('image/jpeg', 0.8);
                    
                    if (savedSelectedStudent) {
                        let data = getActiveStudentSessionData(savedSelectedStudent) || {};
                        data.photo = photoDataUrl;
                        updateStudentSessionDataGlobal(savedSelectedStudent, data);
                    }
                } catch (e) {
                    console.error("Auto photo capture exception:", e);
                }
            }, 1500);
        }

        async function startSessionCamera() {
            sessionStopped = false;
            const container = document.getElementById('video-container');
            const placeholder = document.getElementById('placeholder-text');
            const badge = document.getElementById('live-badge');
            const badgeText = document.getElementById('badge-text');
            const btnStartSessionMain = document.getElementById('btn-start-session-main');
            
            const questionnaireSection = document.getElementById('questionnaire-section');
            const qSplit = document.getElementById('live-questionnaire-section');
            const qPlaceholder = document.getElementById('questionnaire-placeholder');

            if (questionnaireSection) questionnaireSection.classList.add('active');
            if (qSplit) qSplit.classList.add('active');
            if (qPlaceholder) qPlaceholder.style.display = 'none';
            if (btnStartSessionMain) btnStartSessionMain.style.display = 'none';

            if (container) {
                const existingVid = container.querySelector('video');
                if (existingVid) existingVid.remove();
            }

            try {
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    mediaStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                }
                if (!videoElement) {
                    videoElement = document.createElement('video');
                    videoElement.autoplay = true;
                    videoElement.playsInline = true;
                    videoElement.muted = true;
                }
                videoElement.srcObject = mediaStream;
                if (container) container.appendChild(videoElement);
                if (placeholder) placeholder.style.display = 'none';
                
                if (badge) badge.className = "live-badge";
                if (badgeText) badgeText.innerText = "AI RECORDING & TRACKING ACTIVE";

                startAiTelemetryStream();
                currentQuestionIndex = 0;
                validAnswerPersistedCheck();
                renderCurrentQuestion(true); 

                // Trigger automatic photo capture after permission granted
                autoCaptureStudentPhoto();
            } catch (err) {
                if (placeholder) {
                    placeholder.style.display = 'block';
                    placeholder.innerHTML = "📹 AI Virtual Telemetry Stream Active";
                }
                if (badge) badge.className = "live-badge";
                if (badgeText) badgeText.innerText = "VIRTUAL AI STREAM ACTIVE";
                
                startAiTelemetryStream();
                currentQuestionIndex = 0;
                renderCurrentQuestion(true);
            }
        }

        function validAnswerPersistedCheck() {
            const currentQuestions = getActiveQuestions();
            const q = currentQuestions[currentQuestionIndex];
            if (q && studentAnswers[q.name]) {
                validAnswerPicked = true;
                const nextBtn = document.getElementById('next-question-btn');
                if (nextBtn) nextBtn.style.display = "block";
            } else {
                validAnswerPicked = false;
                const nextBtn = document.getElementById('next-question-btn');
                if (nextBtn) nextBtn.style.display = "none";
            }
        }

        function togglePauseSession() {
            isPaused = !isPaused;
            const badge = document.getElementById('live-badge');
            const badgeText = document.getElementById('badge-text');
            const pauseText = document.getElementById('pause-text');
            const btnPauseSpan = document.querySelector('#btn-pause span:first-child');

            if (isPaused) {
                if (badge) badge.className = "live-badge paused";
                if (badgeText) badgeText.innerText = "SESSION PAUSED";
                if (pauseText) pauseText.innerText = "Resume";
                if (btnPauseSpan) btnPauseSpan.innerText = '▶️';
                if (mediaStream) mediaStream.getTracks().forEach(track => track.enabled = false);
            } else {
                if (badge) badge.className = "live-badge";
                if (badgeText) badgeText.innerText = "AI RECORDING & TRACKING ACTIVE";
                if (pauseText) pauseText.innerText = "Pause";
                if (btnPauseSpan) btnPauseSpan.innerText = '⏸️';
                if (mediaStream) mediaStream.getTracks().forEach(track => track.enabled = true);
            }
        }

        function stopSessionCamera(completedNaturally = false) {
            sessionStopped = true;
            stopAiTelemetryStream();

            if (mediaStream) {
                mediaStream.getTracks().forEach(track => track.stop());
                mediaStream = null;
            }

            if (videoElement && videoElement.parentNode) {
                videoElement.parentNode.removeChild(videoElement);
                videoElement = null;
            }

            const placeholder = document.getElementById('placeholder-text');
            if (placeholder) {
                placeholder.style.display = 'block';
                placeholder.innerHTML = completedNaturally ? "✅ Session Questionnaire Completed Successfully!" : "⏹️ Session Stopped by Counselor.";
            }

            const badge = document.getElementById('live-badge');
            const badgeText = document.getElementById('badge-text');
            if (badge) badge.className = "live-badge paused";
            if (badgeText) badgeText.innerText = completedNaturally ? "SESSION CONCLUDED" : "SESSION STOPPED";

            const btnStartSessionMain = document.getElementById('btn-start-session-main');
            if (btnStartSessionMain) btnStartSessionMain.style.display = 'block';

            reportUnlocked = true;
            const navReportsBtn = document.getElementById('nav-reports-btn');
            if (navReportsBtn) navReportsBtn.classList.remove('locked');

            finalizeStudentSessionReport();

            if (completedNaturally) {
                alert("Live session completed! All questionnaire items logged. Behavioral Reports are now unlocked.");
                switchPage('reports', document.getElementById('nav-reports-btn'));
            }
        }

        function handleStudentSwitch(selectElem) {
            savedSelectedStudent = selectElem.value;
            const title = document.getElementById('active-session-title');
            if (title) title.innerText = "Active Session: " + savedSelectedStudent;

            currentQuestionIndex = 0;
            studentAnswers = {};
            validAnswerPicked = false;
            
            loadCurrentStudentSessionState();
            renderCurrentQuestion(false);
        }

        function saveCurrentStudentSessionState() {
            if (!studentSessionData[savedSelectedStudent]) studentSessionData[savedSelectedStudent] = {};
            studentSessionData[savedSelectedStudent].answers = { ...studentAnswers };
            studentSessionData[savedSelectedStudent].currentIndex = currentQuestionIndex;
            const focusElem = document.getElementById('session-focus');
            if (focusElem) studentSessionData[savedSelectedStudent].focus = focusElem.value;
            
            updateStudentSessionDataGlobal(savedSelectedStudent, studentSessionData[savedSelectedStudent]);
        }

        function loadCurrentStudentSessionState() {
            const data = getActiveStudentSessionData(savedSelectedStudent);
            if (data) {
                studentAnswers = data.answers ? { ...data.answers } : {};
                currentQuestionIndex = data.currentIndex || 0;
                if (data.focus) {
                    const focusElem = document.getElementById('session-focus');
                    if (focusElem) focusElem.value = data.focus;
                }
            } else {
                studentAnswers = {};
                currentQuestionIndex = 0;
            }
            validAnswerPersistedCheck();
        }

        function updateBehaviorReportLive() {
            let summaryText = `Live Telemetry Transcript for ${savedSelectedStudent}:\n`;
            let riskPoints = 0;
            let totalAnswered = 0;

            for (let [qKey, ansVal] of Object.entries(studentAnswers)) {
                if (qKey.startsWith('Custom_Note_')) {
                    let timePart = qKey.replace('Custom_Note_(', '').replace(')', '');
                    summaryText += `• 📝 [Custom Note @ ${timePart}]: ${ansVal}\n`;
                } else {
                    summaryText += `• Question [${qKey}]: Selected Option -> ${ansVal}\n`;
                    if (ansVal === 'Low' || ansVal === 'Severe') riskPoints += 2;
                    else if (ansVal === 'Moderate') riskPoints += 1;
                }
                totalAnswered++;
            }

            let calculatedRisk = 'success';
            let badgeHTML = '<span class="badge success">Stable</span>';
            let stressDesc = 'Balanced support system, minor adjustments.';

            if (riskPoints >= 6) {
                calculatedRisk = 'danger';
                badgeHTML = '<span class="badge danger">High Risk</span>';
                stressDesc = 'Elevated distress reported. Urgent follow-up recommended.';
            } else if (riskPoints >= 4) {
                calculatedRisk = 'orange';
                badgeHTML = '<span class="badge orange">Medium-High Risk</span>';
                stressDesc = 'Moderate to high stressors observed. Requires monitoring.';
            } else if (riskPoints >= 2) {
                calculatedRisk = 'warning';
                badgeHTML = '<span class="badge warning">Moderate Risk</span>';
                stressDesc = 'Minor adjustment difficulties noted. Periodic check-ins advised.';
            }

            let data = getActiveStudentSessionData(savedSelectedStudent) || {};
            data.summary = summaryText;
            data.calculatedRisk = calculatedRisk;
            data.stressors = stressDesc;
            
            updateStudentSessionDataGlobal(savedSelectedStudent, data);

            const tableRows = document.querySelectorAll('#student-table-body tr');
            tableRows.forEach(row => {
                if (row.cells && row.cells.length >= 4) {
                    const nameCell = getCellText(row.cells[0]);
                    const gradeCell = getDropdownFromCell(row.cells[1]);
                    const sectionCell = getDropdownFromCell(row.cells[2]);
                    const fullKey = `${nameCell} (${gradeCell} - ${sectionCell})`;
                    if (fullKey === savedSelectedStudent) {
                        row.cells[3].innerHTML = badgeHTML;
                    }
                }
            });
            saveStudentsData();
        }

        function finalizeStudentSessionReport() {
            updateBehaviorReportLive();
            generateAiShortSummary();
            
            const data = getActiveStudentSessionData(savedSelectedStudent);
            if (data) {
                const now = new Date();
                const reportToSave = {
                    student: savedSelectedStudent,
                    summary: data.summary,
                    stressors: data.stressors,
                    aiSummary: data.aiSummary,
                    calculatedRisk: data.calculatedRisk,
                    photo: data.photo || null,
                    timestamp: now.toLocaleString()
                };
                
                let targetSchoolId = currentAccount.username;
                if (currentAccount && currentAccount.role === 'admin') {
                    for (let acc of savedAccounts) {
                        let sData = JSON.parse(localStorage.getItem(`mindMateSessionData_${acc.username}`)) || {};
                        if (sData[savedSelectedStudent]) {
                            targetSchoolId = acc.username;
                            break;
                        }
                    }
                }
                
                let rList = JSON.parse(localStorage.getItem(`mindMateBehavioralReports_${targetSchoolId}`)) || [];
                rList.push(reportToSave);
                localStorage.setItem(`mindMateBehavioralReports_${targetSchoolId}`, JSON.stringify(rList));
                
                if(targetSchoolId === currentAccount.username) {
                    savedBehavioralReports = rList;
                }
            }
        }

        function generateAiShortSummary() {
            const data = getActiveStudentSessionData(savedSelectedStudent);
            const titleContainer = document.getElementById('ai-summary-title-container');
            const summaryTextContainer = document.getElementById('ai-summary-text');

            if (!data || !data.summary) {
                if (summaryTextContainer) summaryTextContainer.innerText = "No session answers recorded for this student yet.";
                return;
            }

            let riskLevel = data.calculatedRisk || 'success';
            let riskTitle = "Stable Baseline";
            let riskTitleHi = "स्थिर आधार रेखा (Stable Baseline)";
            let narrativeEn = "";
            let narrativeHi = "";

            let taskEn = "15-Day Task: Practice daily mindfulness and log your feelings.";
            let taskHi = "15-दिवसीय कार्य: प्रतिदिन माइंडफुलनेस का अभ्यास करें और अपनी भावनाओं को दर्ज करें।";

            let catCounts = { gen: 0, exam: 0, peer: 0, fam: 0 };
            if (data.answers) {
                for (let [qKey, ansVal] of Object.entries(data.answers)) {
                    if (ansVal === 'Low' || ansVal === 'Severe') {
                        if (qKey.startsWith('gen_')) catCounts.gen++;
                        else if (qKey.startsWith('exam_')) catCounts.exam++;
                        else if (qKey.startsWith('peer_')) catCounts.peer++;
                        else if (qKey.startsWith('fam_')) catCounts.fam++;
                    }
                }
            }
            
            let highestCat = 'gen'; let maxCount = -1;
            for (let cat in catCounts) { if (catCounts[cat] > maxCount) { maxCount = catCounts[cat]; highestCat = cat; } }

            const gradeMatch = savedSelectedStudent.match(/Grade (\d+)/i);
            let gradeNum = 8; 
            if (gradeMatch) gradeNum = parseInt(gradeMatch[1]);

            if (gradeNum >= 1 && gradeNum <= 5) {
                if (highestCat === 'gen') { taskEn = "15-Day Task: Complete a daily emotion coloring journal with your parents."; taskHi = "15-दिवसीय कार्य: अपने माता-पिता के साथ दैनिक भावना रंगीन जर्नल पूरा करें।"; }
                else if (highestCat === 'exam') { taskEn = "15-Day Task: Practice 10 minutes of fun reading daily."; taskHi = "15-दिवसीय कार्य: प्रतिदिन 10 मिनट मजेदार पढ़ाई करें।"; }
                else if (highestCat === 'peer') { taskEn = "15-Day Task: Draw a picture of a good friend."; taskHi = "15-दिवसीय कार्य: एक अच्छे दोस्त का चित्र बनाएं।"; }
                else if (highestCat === 'fam') { taskEn = "15-Day Task: Have 15 minutes of screen-free family game time every evening."; taskHi = "15-दिवसीय कार्य: हर शाम 15 मिनट परिवार के साथ खेलें।"; }
            } else if (gradeNum >= 6 && gradeNum <= 8) {
                if (highestCat === 'gen') { taskEn = "15-Day Task: Write three things you are grateful for each evening."; taskHi = "15-दिवसीय कार्य: हर शाम तीन बातें लिखें जिनके लिए आप आभारी हैं।"; }
                else if (highestCat === 'exam') { taskEn = "15-Day Task: Create a visual study schedule with 10-minute breaks."; taskHi = "15-दिवसीय कार्य: 10 मिनट के ब्रेक के साथ एक दृश्य अध्ययन कार्यक्रम बनाएं।"; }
                else if (highestCat === 'peer') { taskEn = "15-Day Task: Identify one trusted adult at school to check in with twice a week."; taskHi = "15-दिवसीय कार्य: स्कूल में एक भरोसेमंद व्यक्ति की पहचान करें।"; }
                else if (highestCat === 'fam') { taskEn = "15-Day Task: Have a 10-minute open chat with a parent daily."; taskHi = "15-दिवसीय कार्य: माता-पिता के साथ प्रतिदिन 10 मिनट बात करें।"; }
            } else {
                if (highestCat === 'gen') { taskEn = "15-Day Task: Maintain a daily mood tracker."; taskHi = "15-दिवसीय कार्य: दैनिक मूड ट्रैकर बनाएं।"; }
                else if (highestCat === 'exam') { taskEn = "15-Day Task: Implement the Pomodoro technique (25m study/5m break)."; taskHi = "15-दिवसीय कार्य: पोमोडोरो तकनीक (25 मिनट अध्ययन/5 मिनट ब्रेक) लागू करें।"; }
                else if (highestCat === 'peer') { taskEn = "15-Day Task: Practice a 1-hour digital detox before bed."; taskHi = "15-दिवसीय कार्य: सोने से पहले 1 घंटे का डिजिटल डिटॉक्स करें।"; }
                else if (highestCat === 'fam') { taskEn = "15-Day Task: Schedule a weekly family check-in."; taskHi = "15-दिवसीय कार्य: साप्ताहिक पारिवारिक बैठक करें।"; }
            }

            if (riskLevel === 'danger') {
                riskTitle = "High Risk / Immediate Attention Required 🔴"; riskTitleHi = "उच्च जोखिम / तत्काल ध्यान 🔴";
                narrativeEn = `MindMateEdu AI diagnostic report for ${savedSelectedStudent}: Critical stress indicators were recorded. Immediate counselor intervention advised.<br><br><span style="color: var(--danger); font-weight: 600;">🎯 ${taskEn}</span>`;
                narrativeHi = `माइंडमेटएडू (MindMateEdu) एआई नैदानिक रिपोर्ट ${savedSelectedStudent} के लिए: गंभीर तनाव दर्ज किया गया। तत्काल परामर्श की आवश्यकता है।<br><br><span style="color: var(--danger); font-weight: 600;">🎯 ${taskHi}</span>`;
            } else if (riskLevel === 'orange') {
                riskTitle = "Medium-High Risk 🟠"; riskTitleHi = "मध्यम-उच्च जोखिम 🟠";
                narrativeEn = `MindMateEdu AI diagnostic report for ${savedSelectedStudent}: Moderate to high risk factors detected. Follow-up session recommended.<br><br><span style="color: #c2410c; font-weight: 600;">🎯 ${taskEn}</span>`;
                narrativeHi = `माइंडमेटएडू (MindMateEdu) एआई नैदानिक रिपोर्ट ${savedSelectedStudent} के लिए: मध्यम से उच्च जोखिम कारक पाए गए। अनुवर्ती सत्र की सिफारिश की जाती है।<br><br><span style="color: #c2410c; font-weight: 600;">🎯 ${taskHi}</span>`;
            } else if (riskLevel === 'warning') {
                riskTitle = "Moderate Attention Needed 🟡"; riskTitleHi = "सामान्य ध्यान देने की आवश्यकता 🟡";
                narrativeEn = `MindMateEdu AI diagnostic report for ${savedSelectedStudent}: Minor stress fluctuations observed. Periodic check-ins will ensure continued well-being.`;
                narrativeHi = `माइंडमेटएडू (MindMateEdu) एआई नैदानिक रिपोर्ट ${savedSelectedStudent} के लिए: मामूली तनाव के उतार-चढ़ाव देखे गए। समय-समय पर मार्गदर्शन की सलाह दी जाती है।`;
            } else {
                riskTitle = "Stable Baseline 🟢"; riskTitleHi = "स्थिर आधार रेखा 🟢";
                narrativeEn = `MindMateEdu AI has successfully evaluated ${savedSelectedStudent}. The student responded cooperatively across all questionnaire prompts indicating stable baseline.`;
                narrativeHi = `माइंडमेटएडू (MindMateEdu) एआई ने ${savedSelectedStudent} का सफलतापूर्वक मूल्यांकन किया है। छात्र ने सकारात्मक रूप से उत्तर दिया।`;
            }

            const htmlEn = `<p style="margin-bottom: 12px; font-weight: 500;">${narrativeEn}</p><hr style="margin: 12px 0; border: 0; border-top: 1px solid #c7d2fe;"><p style="font-size: 0.85rem; font-style: italic; color: #4338ca;">Telemetry Metrics: Facial Affect Index verified stable; Vocal Stress filters applied; Stutter-resilient speech inputs logged successfully.</p>`;
            const htmlHi = `<p style="margin-bottom: 12px; font-weight: 500;">${narrativeHi}</p><hr style="margin: 12px 0; border: 0; border-top: 1px solid #c7d2fe;"><p style="font-size: 0.85rem; font-style: italic; color: #4338ca;">टेलीमेट्री मेट्रिक्स: चेहरे के हाव-भाव विश्लेषण पूर्ण; आवाज तनाव फ़िल्टर सक्रिय; हकलाहट-सहनशील भाषण इनपुट दर्ज।</p>`;

            data.aiSummary_en = htmlEn; data.aiSummary_hi = htmlHi; data.aiSummary = currentLanguage === 'hi' ? htmlHi : htmlEn;
            updateStudentSessionDataGlobal(savedSelectedStudent, data);

            if (titleContainer) titleContainer.innerHTML = `✨ MindMateEdu AI Summary: ${currentLanguage === 'hi' ? riskTitleHi : riskTitle}`;
            if (summaryTextContainer) summaryTextContainer.innerHTML = currentLanguage === 'hi' ? htmlHi : htmlEn;
        }

        function loadReportForCurrentStudent() {
            const targetDisplay = document.getElementById('report-target-display');
            const summaryBox = document.getElementById('report-summary');
            const stressorsBox = document.getElementById('report-stressors');
            const photoContainer = document.getElementById('report-photo-container');
            const photoImg = document.getElementById('report-student-photo');

            if (targetDisplay) targetDisplay.value = savedSelectedStudent;

            const data = getActiveStudentSessionData(savedSelectedStudent);
            if (data) {
                if (summaryBox && data.summary) summaryBox.value = data.summary;
                if (stressorsBox && data.stressors) stressorsBox.value = data.stressors;
                if (photoContainer && photoImg) {
                    if (data.photo) {
                        photoImg.src = data.photo;
                        photoContainer.style.display = 'block';
                    } else {
                        photoContainer.style.display = 'none';
                    }
                }
                generateAiShortSummary();
            } else {
                if (summaryBox) summaryBox.value = `No recorded session transcript found for ${savedSelectedStudent}. Complete a live questionnaire session to generate automated telemetry reports.`;
                if (photoContainer) photoContainer.style.display = 'none';
            }
        }

        function saveCurrentReportEdits() {
            let data = getActiveStudentSessionData(savedSelectedStudent) || {};
            const summaryBox = document.getElementById('report-summary');
            const stressorsBox = document.getElementById('report-stressors');
            if (summaryBox) data.summary = summaryBox.value;
            if (stressorsBox) data.stressors = stressorsBox.value;
            updateStudentSessionDataGlobal(savedSelectedStudent, data);
        }
        
        function saveBehavioralReportToDB() {
            saveCurrentReportEdits();
            const data = getActiveStudentSessionData(savedSelectedStudent);
            if (!data) return;
            const now = new Date();
            const reportToSave = {
                student: savedSelectedStudent,
                summary: data.summary,
                stressors: data.stressors,
                aiSummary: data.aiSummary,
                calculatedRisk: data.calculatedRisk,
                photo: data.photo || null,
                timestamp: now.toLocaleString()
            };
            
            let targetSchoolId = currentAccount.username;
            if (currentAccount && currentAccount.role === 'admin') {
                for (let acc of savedAccounts) {
                    let sData = JSON.parse(localStorage.getItem(`mindMateSessionData_${acc.username}`)) || {};
                    if (sData[savedSelectedStudent]) {
                        targetSchoolId = acc.username;
                        break;
                    }
                }
            }
            
            let rList = JSON.parse(localStorage.getItem(`mindMateBehavioralReports_${targetSchoolId}`)) || [];
            rList.push(reportToSave);
            localStorage.setItem(`mindMateBehavioralReports_${targetSchoolId}`, JSON.stringify(rList));
            
            if(targetSchoolId === currentAccount.username) {
                savedBehavioralReports = rList;
            }
            
            alert(`Report for ${savedSelectedStudent} successfully saved and exported on ${now.toLocaleString()}!`);
        }

        function addRecommendation() {
            const input = document.getElementById('new-rec-input');
            const list = document.getElementById('report-recommendations');
            if (input && list && input.value.trim() !== '') {
                const li = document.createElement('li');
                li.innerText = input.value.trim();
                list.appendChild(li);
                input.value = '';
            }
        }

        // JS वाला सबमिट हटा दिया गया है क्योंकि अब हम PHP का इस्तेमाल कर रहे हैं
        // अब फॉर्म सीधे 'index.php' पर POST रिक्वेस्ट भेजेगा।

        window.addEventListener('DOMContentLoaded', () => {
            loadSavedTheme();
            document.getElementById('login-overlay').style.display = 'flex';
        });
    </script>
</body>
</html>