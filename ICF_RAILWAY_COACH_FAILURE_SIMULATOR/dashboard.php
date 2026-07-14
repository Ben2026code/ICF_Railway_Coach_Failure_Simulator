<?php
session_start();

/*
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Railway Coach Failure Simulator | Dashboard</title>

    <link rel="stylesheet" href="dashboard.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<!-- ===================== TOP NAVBAR ===================== -->

<header class="topbar">

    <div class="topbar-left">

        <div class="logo-box">

            <img src="assets/images/logo.png" alt="Logo" class="logo">

            <div>

                <h2>AI Railway Coach Failure Simulator</h2>

                <p>Railway Digital Twin & AI Operations Center</p>

            </div>

        </div>

    </div>

    <div class="topbar-center">

        <div class="global-search">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text" placeholder="Search Coach / Failure / Engineer">

        </div>

    </div>

    <div class="topbar-right">

        <div class="status-box">

            <span class="status-dot"></span>

            ONLINE

        </div>

        <div class="clock-box">

            <i class="fa-regular fa-clock"></i>

            <span id="clock">00:00:00</span>

        </div>

        <div class="notification">

            <i class="fa-solid fa-bell"></i>

            <span class="badge">5</span>

        </div>

        <div class="notification">

            <i class="fa-solid fa-envelope"></i>

            <span class="badge">2</span>

        </div>

        <div class="profile">

            <img src="assets/images/user.png" alt="User">

            <div>

                <h4>Engineer</h4>

                <small>Administrator</small>

            </div>

        </div>

        <a href="logout.php" class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

        </a>

    </div>

</header>

<!-- ===================== PAGE ===================== -->

<div class="dashboard-wrapper">

<!-- ===================== SIDEBAR ===================== -->

<aside class="sidebar">

    <div class="sidebar-header">

        <img src="assets/images/logo.png">

        <h3>Navigation</h3>

    </div>

    <ul class="menu">

        <li class="active">

            <a href="dashboard.php">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        </li>

        <li>

            <a href="modules/coach/index.php">

                <i class="fa-solid fa-train"></i>

                Coach Explorer

            </a>

        </li>

        <li>

            <a href="failure_simulator.php">

                <i class="fa-solid fa-bug"></i>

                Failure Simulator

            </a>

        </li>

        <li>

            <a href="diagnosis.php">

                <i class="fa-solid fa-robot"></i>

                AI Diagnosis

            </a>

        </li>

        <li>

            <a href="failure_propagation.php">

                <i class="fa-solid fa-arrows-turn-right"></i>

                Failure Propagation

            </a>

        </li>

        <li>

            <a href="health_monitor.php">

                <i class="fa-solid fa-heart-pulse"></i>

                Health Monitor

            </a>

        </li>

        <li>

            <a href="predictive.php">

                <i class="fa-solid fa-brain"></i>

                Predictive Maintenance

            </a>

        </li>

        <li>

            <a href="analytics.php">

                <i class="fa-solid fa-chart-line"></i>

                Analytics

            </a>

        </li>

        <li>

            <a href="reports.php">

                <i class="fa-solid fa-file-lines"></i>

                Reports

            </a>

        </li>

        <li>

            <a href="ai_assistant.php">

                <i class="fa-solid fa-comments"></i>

                AI Assistant

            </a>

        </li>

        <li>

            <a href="settings.php">

                <i class="fa-solid fa-gear"></i>

                Settings

            </a>

        </li>

    </ul>

    <div class="sidebar-footer">

        <div class="system-card">

            <h4>System Health</h4>

            <div class="system-progress">

                <div class="system-fill"></div>

            </div>

            <span>96%</span>

        </div>

    </div>

</aside>

<!-- ===================== MAIN CONTENT ===================== -->

<main class="main-content">
    <!-- ===================== HERO SECTION ===================== -->

<section class="hero-section">

    <div class="hero-left">

        <h1>Welcome, Engineer 👋</h1>

        <p>
            Monitor coach health, simulate failures, analyze AI predictions,
            and manage railway maintenance from one intelligent control center.
        </p>

        <div class="hero-buttons">

            <a href="failure_simulator.php" class="btn-primary">

                <i class="fa-solid fa-play"></i>

                Start Simulation

            </a>

            <a href="coach_explorer.php" class="btn-secondary">

                <i class="fa-solid fa-train"></i>

                View Coaches

            </a>

        </div>

    </div>

    <div class="hero-right">

        <div class="hero-status">

            <div class="hero-item">

                <small>System Status</small>

                <h2 class="success-text">ONLINE</h2>

            </div>

            <div class="hero-item">

                <small>AI Engine</small>

                <h2>98.7%</h2>

            </div>

            <div class="hero-item">

                <small>Health Index</small>

                <h2 class="success-text">96%</h2>

            </div>

            <div class="hero-item">

                <small>Today's Simulations</small>

                <h2>28</h2>

            </div>

        </div>

    </div>

</section>

<!-- ===================== KPI CARDS ===================== -->

<section class="kpi-grid">

    <div class="kpi-card blue">

        <div class="kpi-icon">

            <i class="fa-solid fa-train"></i>

        </div>

        <div class="kpi-info">

            <small>Total Coaches</small>

            <h2 class="counter" data-target="145">145</h2>

            <p><i class="fa-solid fa-arrow-up"></i> +5 This Week</p>

        </div>

    </div>

    <div class="kpi-card orange">

        <div class="kpi-icon">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>

        <div class="kpi-info">

            <small>Active Failures</small>

            <h2 class="counter" data-target="8">8</h2>

            <p>2 Critical Alerts</p>

        </div>

    </div>

    <div class="kpi-card green">

        <div class="kpi-icon">

            <i class="fa-solid fa-brain"></i>

        </div>

        <div class="kpi-info">

            <small>Prediction Accuracy</small>

            <h2>98.7%</h2>

            <p>AI Learning Active</p>

        </div>

    </div>

    <div class="kpi-card red">

        <div class="kpi-icon">

            <i class="fa-solid fa-screwdriver-wrench"></i>

        </div>

        <div class="kpi-info">

            <small>Maintenance Queue</small>

            <h2 class="counter" data-target="18">18</h2>

            <p>Pending Tasks</p>

        </div>

    </div>

    <div class="kpi-card cyan">

        <div class="kpi-icon">

            <i class="fa-solid fa-microchip"></i>

        </div>

        <div class="kpi-info">

            <small>IoT Sensors</small>

            <h2>642</h2>

            <p>All Connected</p>

        </div>

    </div>

    <div class="kpi-card purple">

        <div class="kpi-icon">

            <i class="fa-solid fa-chart-line"></i>

        </div>

        <div class="kpi-info">

            <small>System Performance</small>

            <h2>99.2%</h2>

            <p>Excellent</p>

        </div>

    </div>

</section>

<!-- ===================== OPERATIONS SUMMARY ===================== -->

<section class="operations-summary">

    <div class="summary-card">

        <h3>

            <i class="fa-solid fa-circle-info"></i>

            Operations Overview

        </h3>

        <div class="summary-grid">

            <div class="summary-box">

                <span>Running Simulations</span>

                <strong>12</strong>

            </div>

            <div class="summary-box">

                <span>Healthy Coaches</span>

                <strong>137</strong>

            </div>

            <div class="summary-box">

                <span>Critical Coaches</span>

                <strong>3</strong>

            </div>

            <div class="summary-box">

                <span>Reports Generated</span>

                <strong>256</strong>

            </div>

        </div>

    </div>

</section>
<!-- ===================== LIVE DIGITAL TWIN ===================== -->

<section class="digital-twin-section">

    <div class="section-header">

        <div>

            <h2>

                <i class="fa-solid fa-train"></i>

                Live Railway Digital Twin

            </h2>

            <p>Real-Time Interactive Coach Monitoring</p>

        </div>

        <div class="live-badge">

            <span class="pulse"></span>

            LIVE

        </div>

    </div>

    <div class="digital-twin-card">

        <div class="train-layout">

            <div class="engine healthy">

                <h4>ENGINE</h4>

                <small>Health 99%</small>

            </div>

            <div class="connector"></div>

            <div class="coach healthy">

                <h4>VB101</h4>

                <span>98%</span>

                <small>Healthy</small>

            </div>

            <div class="connector"></div>

            <div class="coach warning">

                <h4>VB102</h4>

                <span>84%</span>

                <small>Warning</small>

            </div>

            <div class="connector"></div>

            <div class="coach danger">

                <h4>VB103</h4>

                <span>56%</span>

                <small>Critical</small>

            </div>

            <div class="connector"></div>

            <div class="coach healthy">

                <h4>VB104</h4>

                <span>95%</span>

                <small>Healthy</small>

            </div>

            <div class="connector"></div>

            <div class="coach healthy">

                <h4>VB105</h4>

                <span>97%</span>

                <small>Healthy</small>

            </div>

        </div>

    </div>

</section>

<!-- ===================== AI COMMAND CENTER ===================== -->

<section class="ai-grid">

    <div class="ai-command-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-robot"></i>

                AI Command Center

            </h2>

        </div>

        <div class="ai-list">

            <div class="ai-item">

                <div>

                    <h4>Neural Diagnosis Engine</h4>

                    <small>Root Cause Detection</small>

                </div>

                <span class="status-online">Running</span>

            </div>

            <div class="ai-item">

                <div>

                    <h4>Failure Prediction</h4>

                    <small>Machine Learning Model</small>

                </div>

                <span class="status-online">98.7%</span>

            </div>

            <div class="ai-item">

                <div>

                    <h4>Pattern Recognition</h4>

                    <small>Historical Analysis</small>

                </div>

                <span class="status-online">Active</span>

            </div>

            <div class="ai-item">

                <div>

                    <h4>Health Monitoring</h4>

                    <small>IoT Sensor Network</small>

                </div>

                <span class="status-online">Connected</span>

            </div>

            <div class="ai-item">

                <div>

                    <h4>Predictive Maintenance</h4>

                    <small>Future Failure Analysis</small>

                </div>

                <span class="status-online">Learning</span>

            </div>

        </div>

    </div>

<!-- ===================== LIVE COACH STATUS ===================== -->

    <div class="coach-status-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-satellite-dish"></i>

                Live Coach Status

            </h2>

        </div>

        <table class="status-table">

            <thead>

                <tr>

                    <th>Coach</th>
                    <th>Health</th>
                    <th>Status</th>
                    <th>AI Risk</th>

                </tr>

            </thead>

            <tbody>

                <tr>

                    <td>VB101</td>
                    <td>98%</td>
                    <td><span class="healthy-tag">Healthy</span></td>
                    <td>2%</td>

                </tr>

                <tr>

                    <td>VB102</td>
                    <td>84%</td>
                    <td><span class="warning-tag">Warning</span></td>
                    <td>18%</td>

                </tr>

                <tr>

                    <td>VB103</td>
                    <td>56%</td>
                    <td><span class="danger-tag">Critical</span></td>
                    <td>98%</td>

                </tr>

                <tr>

                    <td>VB104</td>
                    <td>95%</td>
                    <td><span class="healthy-tag">Healthy</span></td>
                    <td>4%</td>

                </tr>

                <tr>

                    <td>VB105</td>
                    <td>97%</td>
                    <td><span class="healthy-tag">Healthy</span></td>
                    <td>1%</td>

                </tr>

            </tbody>

        </table>

    </div>

</section>
<!-- ===================== COMPONENT HEALTH ===================== -->

<section class="health-sensor-grid">

    <div class="component-health-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-heart-pulse"></i>

                Component Health Monitor

            </h2>

        </div>

        <div class="health-list">

            <div class="health-item">

                <span>Brake System</span>

                <div class="progress">
                    <div class="fill green" style="width:98%"></div>
                </div>

                <strong>98%</strong>

            </div>

            <div class="health-item">

                <span>Wheel Assembly</span>

                <div class="progress">
                    <div class="fill green" style="width:95%"></div>
                </div>

                <strong>95%</strong>

            </div>

            <div class="health-item">

                <span>Suspension</span>

                <div class="progress">
                    <div class="fill green" style="width:96%"></div>
                </div>

                <strong>96%</strong>

            </div>

            <div class="health-item">

                <span>Door Mechanism</span>

                <div class="progress">
                    <div class="fill orange" style="width:89%"></div>
                </div>

                <strong>89%</strong>

            </div>

            <div class="health-item">

                <span>HVAC</span>

                <div class="progress">
                    <div class="fill orange" style="width:87%"></div>
                </div>

                <strong>87%</strong>

            </div>

            <div class="health-item">

                <span>Battery</span>

                <div class="progress">
                    <div class="fill green" style="width:94%"></div>
                </div>

                <strong>94%</strong>

            </div>

            <div class="health-item">

                <span>Electrical</span>

                <div class="progress">
                    <div class="fill green" style="width:97%"></div>
                </div>

                <strong>97%</strong>

            </div>

            <div class="health-item">

                <span>Communication</span>

                <div class="progress">
                    <div class="fill green" style="width:96%"></div>
                </div>

                <strong>96%</strong>

            </div>

        </div>

    </div>

<!-- ===================== LIVE SENSOR DASHBOARD ===================== -->

    <div class="sensor-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-microchip"></i>

                Live Sensor Dashboard

            </h2>

        </div>

        <div class="sensor-grid">

            <div class="sensor-box">

                <i class="fa-solid fa-temperature-three-quarters"></i>

                <h3>46°C</h3>

                <small>Temperature</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-gauge-high"></i>

                <h3>105 PSI</h3>

                <small>Brake Pressure</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-wave-square"></i>

                <h3>Medium</h3>

                <small>Vibration</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-bolt"></i>

                <h3>110V</h3>

                <small>Voltage</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-battery-three-quarters"></i>

                <h3>92%</h3>

                <small>Battery</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-wifi"></i>

                <h3>Connected</h3>

                <small>Communication</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-fire"></i>

                <h3>None</h3>

                <small>Smoke</small>

            </div>

            <div class="sensor-box">

                <i class="fa-solid fa-location-dot"></i>

                <h3>GPS OK</h3>

                <small>Location</small>

            </div>

        </div>

    </div>

</section>

<!-- ===================== AI RECOMMENDATION ===================== -->

<section class="recommendation-grid">

    <div class="recommendation-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-lightbulb"></i>

                AI Smart Recommendation

            </h2>

        </div>

        <div class="recommendation-content">

            <div class="recommendation-row">

                <span>Coach</span>

                <strong>VB103</strong>

            </div>

            <div class="recommendation-row">

                <span>Detected Failure</span>

                <strong>Wheel Bearing Vibration</strong>

            </div>

            <div class="recommendation-row">

                <span>AI Confidence</span>

                <strong>98.4%</strong>

            </div>

            <div class="recommendation-row">

                <span>Priority</span>

                <span class="priority-high">HIGH</span>

            </div>

            <div class="recommendation-row">

                <span>Remaining Time</span>

                <strong>4 Hours</strong>

            </div>

            <div class="recommendation-row">

                <span>Recommendation</span>

                <strong>Replace Bearing Immediately</strong>

            </div>

            <button class="diagnosis-btn">

                <i class="fa-solid fa-arrow-right"></i>

                Open AI Diagnosis

            </button>

        </div>

    </div>
    <!-- ===================== FAILURE PROPAGATION ===================== -->

    <div class="propagation-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-share-nodes"></i>

                Failure Propagation

            </h2>

        </div>

        <div class="propagation-flow">

            <div class="flow-node danger">

                <i class="fa-solid fa-circle-exclamation"></i>

                <h4>Bearing Failure</h4>

            </div>

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

            <div class="flow-node warning">

                <i class="fa-solid fa-temperature-three-quarters"></i>

                <h4>Wheel Temperature ↑</h4>

            </div>

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

            <div class="flow-node warning">

                <i class="fa-solid fa-gauge-high"></i>

                <h4>Brake Efficiency ↓</h4>

            </div>

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

            <div class="flow-node orange">

                <i class="fa-solid fa-train"></i>

                <h4>Coach Performance ↓</h4>

            </div>

            <div class="flow-arrow">

                <i class="fa-solid fa-arrow-down"></i>

            </div>

            <div class="flow-node red">

                <i class="fa-solid fa-triangle-exclamation"></i>

                <h4>Train Delay Risk</h4>

            </div>

        </div>

    </div>

</section>

<!-- ===================== FAILURE HEAT MAP ===================== -->

<section class="heatmap-section">

    <div class="section-header">

        <h2>

            <i class="fa-solid fa-fire"></i>

            Failure Heat Map

        </h2>

    </div>

    <div class="heatmap-card">

        <div class="heatmap-train">

            <div class="heat-engine healthy">

                ENGINE

            </div>

            <div class="heat-coach healthy">

                VB101

            </div>

            <div class="heat-coach warning">

                VB102

            </div>

            <div class="heat-coach danger">

                VB103

            </div>

            <div class="heat-coach healthy">

                VB104

            </div>

            <div class="heat-coach healthy">

                VB105

            </div>

        </div>

        <div class="heatmap-legend">

            <div>

                <span class="legend green"></span>

                Healthy

            </div>

            <div>

                <span class="legend yellow"></span>

                Warning

            </div>

            <div>

                <span class="legend red"></span>

                Critical

            </div>

        </div>

    </div>

</section>

<!-- ===================== LIVE ALERTS ===================== -->

<section class="alerts-section">

    <div class="section-header">

        <h2>

            <i class="fa-solid fa-bell"></i>

            Live AI Alerts

        </h2>

    </div>

    <div class="alerts-container">

        <div class="alert warning">

            <i class="fa-solid fa-triangle-exclamation"></i>

            Brake pressure dropping in <strong>VB103</strong>

            <span>2 min ago</span>

        </div>

        <div class="alert danger">

            <i class="fa-solid fa-circle-exclamation"></i>

            Wheel vibration exceeded safe limit in <strong>VB103</strong>

            <span>5 min ago</span>

        </div>

        <div class="alert info">

            <i class="fa-solid fa-door-open"></i>

            Door response delayed in <strong>VB102</strong>

            <span>9 min ago</span>

        </div>

        <div class="alert success">

            <i class="fa-solid fa-circle-check"></i>

            Maintenance completed for <strong>VB101</strong>

            <span>12 min ago</span>

        </div>

    </div>

</section>
<!-- ===================== ANALYTICS ===================== -->

<section class="analytics-grid">

    <div class="chart-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-chart-pie"></i>

                Failure Distribution

            </h2>

        </div>

        <canvas id="failureChart"></canvas>

    </div>

    <div class="chart-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-chart-line"></i>

                Monthly Failure Trend

            </h2>

        </div>

        <canvas id="trendChart"></canvas>

    </div>

</section>

<!-- ===================== MAINTENANCE QUEUE ===================== -->

<section class="maintenance-section">

    <div class="section-header">

        <h2>

            <i class="fa-solid fa-screwdriver-wrench"></i>

            Maintenance Queue

        </h2>

    </div>

    <table class="maintenance-table">

        <thead>

            <tr>

                <th>ID</th>
                <th>Coach</th>
                <th>Issue</th>
                <th>Priority</th>
                <th>Engineer</th>
                <th>Status</th>
                <th>ETA</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>MT001</td>
                <td>VB103</td>
                <td>Wheel Bearing</td>
                <td><span class="priority-high">High</span></td>
                <td>Raj Kumar</td>
                <td><span class="warning-tag">Assigned</span></td>
                <td>3 Hours</td>

            </tr>

            <tr>

                <td>MT002</td>
                <td>VB102</td>
                <td>Door Sensor</td>
                <td><span class="priority-medium">Medium</span></td>
                <td>Arun</td>
                <td><span class="healthy-tag">In Progress</span></td>
                <td>5 Hours</td>

            </tr>

            <tr>

                <td>MT003</td>
                <td>VB104</td>
                <td>HVAC Service</td>
                <td><span class="priority-low">Low</span></td>
                <td>Praveen</td>
                <td><span class="healthy-tag">Scheduled</span></td>
                <td>Tomorrow</td>

            </tr>

        </tbody>

    </table>

</section>

<!-- ===================== RECENT SIMULATIONS ===================== -->

<section class="simulation-section">

    <div class="section-header">

        <h2>

            <i class="fa-solid fa-play"></i>

            Recent Simulations

        </h2>

    </div>

    <table class="simulation-table">

        <thead>

            <tr>

                <th>Simulation</th>
                <th>Coach</th>
                <th>Failure</th>
                <th>AI Result</th>
                <th>Status</th>
                <th>Time</th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>SIM001</td>
                <td>VB101</td>
                <td>Brake Failure</td>
                <td>Brake Pad Replacement</td>
                <td><span class="healthy-tag">Completed</span></td>
                <td>09:45 AM</td>

            </tr>

            <tr>

                <td>SIM002</td>
                <td>VB103</td>
                <td>Bearing Failure</td>
                <td>Replace Bearing</td>
                <td><span class="danger-tag">Running</span></td>
                <td>10:18 AM</td>

            </tr>

            <tr>

                <td>SIM003</td>
                <td>VB102</td>
                <td>Door Failure</td>
                <td>Sensor Calibration</td>
                <td><span class="warning-tag">Pending</span></td>
                <td>10:42 AM</td>

            </tr>

        </tbody>

    </table>

</section>
<!-- ===================== ACTIVITY & AI ASSISTANT ===================== -->

<section class="bottom-grid">

    <!-- Activity Timeline -->

    <div class="activity-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-clock-rotate-left"></i>

                System Activity Timeline

            </h2>

        </div>

        <div class="timeline">

            <div class="timeline-item">

                <div class="timeline-dot success"></div>

                <div class="timeline-content">

                    <h4>10:02 AM</h4>

                    <p>Brake Failure Simulation Started - VB103</p>

                </div>

            </div>

            <div class="timeline-item">

                <div class="timeline-dot warning"></div>

                <div class="timeline-content">

                    <h4>10:04 AM</h4>

                    <p>Wheel Bearing Temperature Increased</p>

                </div>

            </div>

            <div class="timeline-item">

                <div class="timeline-dot danger"></div>

                <div class="timeline-content">

                    <h4>10:06 AM</h4>

                    <p>AI Predicted Bearing Failure (98.4%)</p>

                </div>

            </div>

            <div class="timeline-item">

                <div class="timeline-dot info"></div>

                <div class="timeline-content">

                    <h4>10:07 AM</h4>

                    <p>Maintenance Recommendation Generated</p>

                </div>

            </div>

            <div class="timeline-item">

                <div class="timeline-dot success"></div>

                <div class="timeline-content">

                    <h4>10:08 AM</h4>

                    <p>Simulation Report Saved</p>

                </div>

            </div>

        </div>

    </div>

    <!-- AI Assistant -->

    <div class="assistant-card">

        <div class="section-header">

            <h2>

                <i class="fa-solid fa-robot"></i>

                AI Assistant

            </h2>

        </div>

        <div class="chat-window">

            <div class="ai-message">

                <strong>AI</strong>

                <p>Hello Engineer. How can I assist you today?</p>

            </div>

            <div class="user-message">

                <strong>You</strong>

                <p>Why is VB103 in critical condition?</p>

            </div>

            <div class="ai-message">

                <strong>AI</strong>

                <p>
                    Wheel bearing vibration exceeded the safe threshold.
                    AI confidence is <strong>98.4%</strong>.
                    Immediate replacement is recommended.
                </p>

            </div>

        </div>

        <div class="chat-input">

            <input type="text" placeholder="Ask AI anything...">

            <button>

                <i class="fa-solid fa-paper-plane"></i>

            </button>

        </div>

    </div>

</section>

<!-- ===================== RUNNING TRAIN ===================== -->

<section class="railway-section">

    <div class="sky"></div>

    <div class="electric-line"></div>

    <div class="railway-track">

        <img src="assets/images/railway_track.png" class="track">

    </div>

    <div class="moving-train">

        <img src="assets/images/train.png" alt="Vande Bharat">

    </div>

</section>

<!-- ===================== FOOTER ===================== -->

<footer class="footer">

    <div class="footer-left">

        <h3>AI Railway Coach Failure Simulator</h3>

        <p>Version 3.0 | Railway Digital Twin & AI Operations Center</p>

    </div>

    <div class="footer-right">

        <p>

            © 2026 ICF Internship Project | Designed & Developed by Ben Shiraj

        </p>

    </div>

</footer>

</main>

</div>

<script src="dashboard.js"></script>

</body>

</html>