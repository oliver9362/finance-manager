<?php
include("master.php");
include("data.php");

function processForm($pformdata) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ["valid" => false];
    }

    //Validates user inputs to ensure all fields filled in and correct
    $tvalid = true;

    if (empty($pformdata["email"])) {
        $tvalid = false;
        $pformdata["err-email"] = "<p class='form-error'>Email required</p>";
    }

    if (empty($pformdata["password"])) {
        $tvalid = false;
        $pformdata["err-password"] = "<p class='form-error'>Password required</p>";
    }

    $pformdata["valid"] = $tvalid;
    return $pformdata;
}

//Creates content for the page
function createPage($pmethod, $paction, array $pform) {      
    $fields = [
        "email", "password", "currency", "err-password", "err-email", "err-login"
    ];

    foreach ($fields as $field) {
        if (!isset($pform[$field])) $pform[$field] = "";
    }
    
    //Main HTML content on page
$tcontent = <<<PAGE
<div class= "form-page">
    <div class="form">
        <h2>Sign In</h2>
        <form method = "POST" action="{$paction}">
            <div class = "form-row">
                <div class="form-input">
		            <label for="email">Email</label>
		            <input type="email" class="form-control" id="email" aria-required="true" name="email" placeholder="Email" value="{$pform["email"]}">
					{$pform["err-email"]}
		        </div>
            </div>
		    <div class="form-row">
		        <div class="form-input">
		            <label for="password">Password</label>
		            <input type="password" class="form-control" id="password" aria-required="true" name="password" placeholder="Password">
					{$pform["err-password"]}
		        </div>
		    </div>
            <div class="form-group">
                {$pform['err-login']}
		        <input type="submit" class="btn-full" value="Sign In">
                <p class="help">Don't have an account? <a href="register.php">Register.</a></p>
		    </div>
		</form>
    </div>
</div>
PAGE;
    return $tcontent;
}

session_start();

$taction = $_SERVER['PHP_SELF'];
$tmethod = $_SERVER['REQUEST_METHOD'];
$tformdata = processForm($_REQUEST) ?? array();

if (($tformdata["valid"] ?? false) && $tmethod == "POST" ){
    $users = getUsers();
    $loggedIn = false;
    //Finds user matching log in details
    foreach ($users as $user) {
        if ($user['email'] == $tformdata['email'] &&
        password_verify($tformdata['password'], $user['password'])) {
            //Stores details for rest of the session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['first_name'] = $user['firstName'];
            $loggedIn = true;
            break;
        }
    }

    if ($loggedIn) {
        //If account found, logged in and taken to dashboard
        header ("Location: dashboard.php");
        exit();

    }   else {
        //Error message if login fails
        $tformdata['err-login'] = "<p class='form-error'>Incorrect email or password</p>";
        $tpagecontent = createPage($tmethod, $taction, $tformdata);
    }

}   else {
    $tpagecontent = createPage($tmethod, $taction, $tformdata);
}
	
$tpage = new HTMLPage("Sign In");
$tpage->setLogoBar(); //Partial nav bar before logged in
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>