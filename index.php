<?php
include("app/master.php");

function createPage() {     
    // Hero and features grid setup with PHP
$tcontent = <<<PAGE
    <div class="hero">
        <div class = "hero-text">
            <h1>Finance Manager</h1>
            <p>Track spending and income, categorise and receive spending reports.</p>
            <a href = "app/login.php" class = "login">Sign In</a>
            <a href = "app/register.php" class = "register">Register</a>
        </div>
        <div class = "hero-img">
            <img src = "img/logo.png" alt = "Logo">
        </div>
    </div>

    <div class = "features-grid">
        <div class = "feature-item">
            <img src = "img/track.png" alt = "Wallet">
            <p>Track Spending</p>
        </div>
        <div class = "feature-item">
            <img src = "img/graph.png" alt = "Graph">
            <p>Get Insights</p>
        </div>
        <div class = "feature-item">
            <img src = "img/piggy.png" alt = "Piggy bank">
            <p>Save</p>
            </div>
    </div>
PAGE;
    return $tcontent;
}

session_start();

$tpagecontent = createPage();
//false sets up the page without nav bar
$tpage = new HTMLPage("Home", false);
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>