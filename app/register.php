<?php
include("master.php");
include("data.php");

function processForm($pformdata) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ["valid" => false];
    }

    //Validate all user inputs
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

    if (empty($pformdata["password"])) {
        $tvalid = false;
        $pformdata["err-password"] = "<p class='form-error'>Password required</p>";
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
        "firstName", "lastName", "email", "password", "currency", "err-firstName", "err-lastName", "err-password", "err-currency", "err-email"
    ];

    foreach ($fields as $field) {
        if (!isset($pform[$field])) $pform[$field] = "";
    }

    $currencies = getCurrencies();
    $currencyOptions = "";
    foreach ($currencies as $currency) {
        $currencyOptions .= "<option value='{$currency['code']}'>{$currency['code']} ({$currency['symbol']})</option>" ;
    }
    

$tcontent = <<<PAGE
<div class= "form-page">
    <div class="form">
        <h2>Register</h2>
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
		        <div class="form-input">
		            <label for="password">Password</label>
		            <input type="password" class="form-control" aria-required="true" id="password" name="password" placeholder="Password">
					{$pform["err-password"]}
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
		        <input type="submit" class="btn-full" value="Create account">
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
    $emailExists = false;
    //Check account does not exist with email
    foreach ($users as $user) {
        if ($user['email'] == $tformdata['email']) {
            $emailExists = true;
            break;
        }
    }

    if ($emailExists) {
        $tformdata["err-email"] = "<p class='form-error'>Account already exists with this email</p>";
        $tformdata["valid"] = false;
        $tpagecontent = createPage($tmethod, $taction, $tformdata);
    }   else {
        //If registration is successful, create new user with data
        $newUser = [
            "id" => uniqid(),
            "firstName" => $tformdata["firstName"],
            "lastName" => $tformdata["lastName"],
            "email" => $tformdata["email"],
            "password" => password_hash($tformdata["password"], PASSWORD_DEFAULT),
            "currency" => $tformdata["currency"]
	];
    $users[] = $newUser;
    saveUsers($users);
    
    $_SESSION['user_id'] = $newUser['id'];
    $_SESSION['first_name'] = $newUser['firstName'];

    header("Location: dashboard.php");
    exit();
    }
} else {
    $tpagecontent = createPage($tmethod, $taction, $tformdata);
}

$tpage = new HTMLPage("Register");
$tpage->setLogoBar();
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>