<?php
//master.php used to generate pages across files
class HTMLPage
{
    //CLASS MEMBERS
    private $_head_title = "";
    private $_head_html = "";
    private $_nav_bar = "";
    private $_body_content = "";
    private $_page_content = "";
    
    //CONSTRUCTORS
    function __construct($page_title, $showNav = true)
    {
        $this->setPageTitle($page_title);
        $this->setHead();
        if ($showNav) {
            $this->setNavBar();
        }
    }

    //SETTERS
    public function setPageTitle($ptitle)
    {
        $this->_head_title = $ptitle; //Sets page title from variable
    }
    
    public function setHead()
    {
        $this->_head_html = <<<HEAD
<head>
    <meta charset="UTF-8">
    <title>$this->_head_title</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/cw2/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="/cw2/css/style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
</head>
HEAD;
    }
        
    public function setNavBar()
    {
        //Main nav bar once user is signed in
        $firstName = htmlspecialchars($_SESSION['first_name']);
        $this->_nav_bar = <<<NAV
<nav>
    <a href="/cw2/app/dashboard.php">Finance Manager</a>
    <ul class="nav nav-pills pull-right">
		<li><a href="/cw2/app/newCategory.php">New Category</a></li>
        <li><a href="/cw2/app/newTransaction.php">New Transaction</a></li>
        <li><a href="/cw2/app/dashboard.php">Report</a></li>
        <li><a href="/cw2/app/logout.php">Logout</a></li>
        <li><a href="/cw2/app/account.php">Account</a></li>
	</ul>
</nav>
NAV;

    }

    public function setLogoBar()
    {
        //Reduced nav bar before the user signs in
        $this->_nav_bar = <<<NAV
        
<nav>
    <a href="/cw2/index.php">Finance Manager</a>
</nav>
NAV;
    }
    
    public function setBody($pbodycontent)
    {
        $this->_body_content = $pbodycontent;
    }
    
    //PUBLIC FUNCTIONS
    
    public function renderPage()
    {
        echo $this->createPage();
    }
    
    //HTML page markup
    public function createPage()
    {
        $thtmlmarkup = <<<HTML
<!DOCTYPE html>
<html lang="en">
$this->_head_html
<body>
$this->_nav_bar
$this->_body_content
</body>
</html>
HTML;
return $thtmlmarkup;
    }
}
?>