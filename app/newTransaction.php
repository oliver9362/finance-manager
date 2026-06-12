<?php
include("master.php");
include("data.php");


function processForm($pformdata) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ["valid" => false];
    }

    
    //Validating user inputs
    $tvalid = true;

    if (empty($pformdata["amount"]) || !is_numeric($pformdata["amount"]) || $pformdata["amount"] <= 0) {
        $tvalid = false;
        $pformdata["err-amount"] = "<p class='form-error'>Valid amount required</p>";
    }

    if (empty($pformdata["categoryId"])) {
        $tvalid = false;
        $pformdata["err-category"] = "<p class='form-error'>Category required</p>";
    }

    if (empty($pformdata["date"])) {
        $tvalid = false;
        $pformdata["err-date"] = "<p class='form-error'>Date required</p>";
    }

    if (empty($pformdata["name"])) {
        $tvalid = false;
        $pformdata["err-name"] = "<p class='form-error'>Name required</p>";
    }

    $pformdata["valid"] = $tvalid;
    return $pformdata;
}

function createPage($pmethod, $paction, array $pform) {      
    $fields = [
        "type", "amount", "currency", "categoryId", "date", "name", "description", "err-amount", "err-category", "err-date", "err-name"
    ];

    foreach ($fields as $field) {
        if (!isset($pform[$field])) $pform[$field] = "";
    }

    $selectedType = $pform["type"] ?: "income";
    $incomeChecked = $selectedType === "income" ? "checked" : "";
    $expenseChecked = $selectedType === "expense" ? "checked" : "";

    //Currency dropdown from JSON
    $currencies = getCurrencies();
    $currencyOptions = "";
    foreach ($currencies as $currency) {
        $selected = $pform["currency"] == $currency["code"] ? "selected" : "";
        $currencyOptions .= "<option value='{$currency['code']}' {$selected}>{$currency['code']} ({$currency['symbol']})</option>" ;
    }

    //Category dropdown from JSON
    $categories = getCategories();
    $categoryOptions = "";
    foreach ($categories as $category) {
        $selected = $pform["categoryId"] == $category["id"] ? "selected" : "";
        $categoryOptions .= "<option value='{$category['id']}'>{$category['name']}</option>" ;
    }
    
$tcontent = <<<PAGE
<div class= "form-page">
    <div class="form">
        <h2>New Transaction</h2>
        <form method = "POST" action="{$paction}">
            <div class = "form-row">
                <div class="form-input">
		            <label for="type">Type</label>
                    <div class="toggle-group">
                        <label for="income" class="toggle-button">Income</label>
                        <input type="radio" id="income" name="type" value="income" {$incomeChecked}>
                        <label for="expense" class="toggle-button">Expense</label>
                        <input type="radio" id="expense" name="type" value="expense" {$expenseChecked}>
                    </div>
		        </div>
            </div>
		    <div class="form-row">
		        <div class="form-input">
		            <label for="amount">Amount</label>
		            <input type="number" step="0.01" aria-required="true" class="form-control" id="amount" name="amount" placeholder="amount" value="{$pform['amount']}">
					{$pform["err-amount"]}
		        </div>
		    </div>
            <div class="form-row">
                <div class="form-input">
		            <label for="currency">Currency</label>
		            <select id="currency" name="currency">
                        {$currencyOptions}
                    </select>
                </div>
            </div>
			<div class="form-row">
                <div class="form-input">	
                    <label for="categoryId">Category</label>
		            <select id="categoryId" name="categoryId">
                        {$categoryOptions}
                    </select>
                </div>
            </div>	
		    <div class="form-row">
		        <div class="form-input">
		            <label for="date">Date</label>
		            <input type="date" class="form-control" aria-required="true" id="date" name="date" placeholder="date" value="{$pform['date']}">
					{$pform["err-date"]}
		        </div>
		    </div>
             <div class="form-row">
		        <div class="form-input">
		            <label for="name">Transaction Name</label>
		            <input class="form-control" aria-required="true" id="name" name="name" placeholder="name" value="{$pform['name']}">
					{$pform["err-name"]}
		        </div>
		    </div>
            <div class="form-row">
		        <div class="form-input">
		            <label for="description">Description</label>
		            <input class="form-control" id="description" name="description" placeholder="description" value="{$pform['description']}">
		        </div>
		    </div>
            <div class="form-group">
		        <input type="submit" class="btn-full" value="Submit">
		    </div>
		</form>
    </div>
</div>
PAGE;
    return $tcontent;
}

session_start();

//Redirect users not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$taction = $_SERVER['PHP_SELF'];
$tmethod = $_SERVER['REQUEST_METHOD'];
$tformdata = processForm($_REQUEST) ?? array();

if ($tmethod === "GET") {
    $users = getUsers();
    foreach ($users as $user) {
        if ($user["id"] === $_SESSION["user_id"]) {
            $tformdata["currency"] = $user["currency"];
            break;
        }
    }
}

if (($tformdata["valid"] ?? false) && $tmethod == "POST" ){
    $transactions = getTransactions();
    //If form data is valid, create the new transaction
    $newTransaction = [
        "id" => uniqid(),
        "userId" => $_SESSION['user_id'],
        "date" => $tformdata["date"],
        "name" => $tformdata["name"],
        "description" => $tformdata["description"],
        "amount" => $tformdata["amount"],
        "currency" => $tformdata["currency"],
        "type" => $tformdata["type"],
        "categoryId" => $tformdata["categoryId"]
    ];
    $transactions[] = $newTransaction;
    saveTransactions($transactions);
    header("Location: dashboard.php");
    exit();
    } else {
        $tpagecontent = createPage($tmethod, $taction, $tformdata);
    }

	
$tpage = new HTMLPage("New Transaction");
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>