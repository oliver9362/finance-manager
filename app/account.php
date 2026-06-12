<?php
//Include master.php for page setup and data.php for JSON data fetching and saving
include("master.php");
include("data.php");
 

function processForm($pformdata) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ["valid" => false];
    }

    //Validate all form inputs
    $tvalid = true;

    if (empty($pformdata["firstName"])) {
        $tvalid = false;
        $pformdata["err-firstName"] = "<p class='form-error'>First name required</p>";
    }

    if (empty($pformdata["lastName"])) {
        $tvalid = false;
        $pformdata["err-lastName"] = "<p class='form-error'>Last name required</p>";
    }
    
    if (empty($pformdata["email"])) {
        $tvalid = false;
        $pformdata["err-email"] = "<p class='form-error'>Email required</p>";
    }

    if (empty($pformdata["currency"])) {
        $tvalid = false;
        $pformdata["err-currency"] = "<p class='form-error'>Currency required</p>";
    }

    $pformdata["valid"] = $tvalid;
    return $pformdata;
}

function createPage($pmethod, $paction, array $pform) {      
    $fields = [
        "firstName", "lastName", "email", "currency", "err-firstName", "err-lastName", "err-currency", "err-email"
    ];

    foreach ($fields as $field) {
        if (!isset($pform[$field])) $pform[$field] = "";
    }

    //Currency dropdown from JSON
    $currencies = getCurrencies();
    $currencyOptions = "";
    foreach ($currencies as $currency) {
        $selected = $pform["currency"] === $currency["code"] ? "selected" : "";
        $currencyOptions .= "<option value='{$currency['code']}' {$selected}>{$currency['code']} ({$currency['symbol']})</option>" ;
    }
    

$tcontent = <<<PAGE
<div class= "form-page">
    <div class="form">
        <h2>Account</h2>
        <form method = "POST" action="{$paction}">
            <div class = "form-row">
                <div class="form-input">
                    <label for = "firstName">First Name</label>
                    <input type="text" class="form-control" aria-required="true" id="firstName" name="firstName" placeholder="First Name" value="{$pform["firstName"]}">
                    {$pform["err-firstName"]}
                </div>
                <div class="form-input">
                    <label for = "lastName">Last Name</label>
                    <input type="text" class="form-control" aria-required="true" id="lastName" name="lastName" placeholder="Last Name" value="{$pform["lastName"]}">
                    {$pform["err-lastName"]}
                </div>
            </div>
		    <div class="form-row">
                <div class="form-input">
		            <label for="email">Email</label>
		            <input type="email" class="form-control" aria-required="true" id="email" name="email" placeholder="Email" value="{$pform["email"]}">
					{$pform["err-email"]}
		        </div>
		    </div>
            <div class="form-row">
                <div class="form-input">
                    <div class="form-center">
                        <label for="currency">Currency:</label>
                        <select class="form-control" name="currency">
                            {$currencyOptions}
                        </select>
                        {$pform["err-currency"]}
                    </div>
		       </div>
            </div>
            <div class="form-group">
		        <input type="submit" class="btn-full" value="Update Information">
		    </div>
		</form>
    </div>
</div>
PAGE;
    return $tcontent;
}

session_start();

//Redirect users not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$taction = $_SERVER['PHP_SELF'];
$tmethod = $_SERVER['REQUEST_METHOD'];

$users = getUsers();
$currentUser = null;
foreach ($users as $user) {
    if ($user["id"] === $_SESSION["user_id"]) {
        $currentUser = $user;
        break;
    }
}

//Populate the form with users details
if ($tmethod === "GET") {
    $tformdata = [
        "firstName" => $currentUser["firstName"],
        "lastName" => $currentUser["lastName"],
        "email" => $currentUser["email"],
        "currency" => $currentUser["currency"]
    ];
} else {
    $tformdata = processForm($_REQUEST);
}

if (($tformdata["valid"] ?? false) && $tmethod == "POST" ){
    $users = getUsers();
    //Check an account doesn't already exist under email
    $emailExists = false;
    foreach ($users as $user) {
        if ($user['email'] == $tformdata['email'] && $user['id'] !== $_SESSION['user_id']) {
            $emailExists = true;
            break;
        }
    }

    if ($emailExists) {
        $tformdata["err-email"] = "<p class='form-error'>Account already exists with this email</p>";
        $tformdata["valid"] = false;
        $tpagecontent = createPage($tmethod, $taction, $tformdata);

    }   else {
        //Update user record with new information
        foreach ($users as &$user) {
            if ($user["id"] === $_SESSION["user_id"]) {
                $user["firstName"] = $tformdata["firstName"];
                $user["lastName"] = $tformdata["lastName"];
                $user["email"] = $tformdata["email"];
                $user["currency"] = $tformdata["currency"];
                break;
            }
        }
    saveUsers($users);
    header("Location: account.php");
    exit();
    }
} else {
    $tpagecontent = createPage($tmethod, $taction, $tformdata);
}

$tpage = new HTMLPage("Account");
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>