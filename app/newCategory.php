<?php
include("master.php");
include("data.php");

function processForm($pformdata) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return ["valid" => false];
    }

    if (isset($pformdata["selectEdit"])) {
        return $pformdata;
    }

    //Validate data
    $tvalid = true;

    if (empty($pformdata["categoryName"])) {
        $tvalid = false;
        $pformdata["err-categoryName"] = "<p class='form-error'>Category name required</p>";
    }

    $pformdata["valid"] = $tvalid;
    return $pformdata;
}

function createPage($pmethod, $paction, array $pform) {      
    $fields = [
        "categoryName", "err-categoryName", "editName", "editId"
    ];

    foreach ($fields as $field) {
        if (!isset($pform[$field])) $pform[$field] = "";
    }

    $categories = getCategories();

    //Find users who created category off ID
    $users = getUsers();
    $userSelection = [];
    foreach ($users as $user) {
        $userSelection[$user["id"]] = $user["firstName"];
    }

    //Create table of categories
    $categoryTable = "";
    foreach ($categories as $category) {
        $createdBy = isset($category["createdBy"]) ? ($userSelection[$category["createdBy"]] ?? "System") : "System";
        $categoryTable .= "<tr>";
        $categoryTable .= "<td>" . htmlspecialchars($category["name"]) . "</td>";
        $categoryTable .= "<td>" . htmlspecialchars($createdBy) . "</td>";
        $categoryTable .= "<td>
            <form method='POST' action='{$paction}'>
                <input type='hidden' name='editName' value='" . htmlspecialchars($category['name'], ENT_QUOTES) . "'>
                <input type='hidden' name='editId' value='" . htmlspecialchars($category['id'], ENT_QUOTES) . "'>
                <button type='submit' name='selectEdit'>Edit</button>
            </form>";
        $categoryTable .= "</tr>";
    }

    $fillName = !empty($pform["editName"]) ? $pform["editName"] : $pform["categoryName"];
    $fillId = !empty($pform["editId"]) ? $pform["editId"] : "";

$tcontent = <<<PAGE

<div class="form-page">
    <div class="form">
    <h2>Categories</h2>
    <form method="POST" action="{$paction}">
        <div class = "form-row">
            <div class="form-input">
                <label for="categoryName">Category Name</label>
                <input type="text" id="categoryName" aria-required="true" name="categoryName" placeholder="Category Name" value="{$fillName}">
                <input type="hidden" name="editId" value="{$fillId}">
                {$pform["err-categoryName"]}
            </div>
        </div>
            <div class="form-group">
            <input type="submit" class="btn-full" value="Save">
        </div>
    </form>

    <table class="transaction-table">
        <thead>
            <tr>
                <th>Category</th>
                <th>Created By</th>
                <th>Edit</th>
            </tr>
        </thead>
        <tbody>
            {$categoryTable}
        </tbody>
    </table>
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

if ($tmethod =="POST") {
    if (isset($tformdata["selectEdit"])) {
        //Populate form with category data when edit button pressed
        $tpagecontent = createPage($tmethod, $taction, $tformdata);

    } elseif (!empty($tformdata["editId"]) && ($tformdata["valid"] ?? false)) {
        $categories = getCategories();
        foreach ($categories as &$category) {
            if ($category["id"] === $tformdata["editId"]) {
                $category["name"] = $tformdata["categoryName"];
                break;
            }
        }
        saveCategories($categories);
        header("Location: newCategory.php");
        exit();

    } elseif ($tformdata["valid"] ?? false) {
        $categories = getCategories();

        $exists = false;
        foreach ($categories as $category) {
            //Check for duplicate categories
            if (strtolower($category["name"]) === strtolower($tformdata["categoryName"])) {
                $exists = true;
                break;
            }
        }
        
        if ($exists) {
             $tformdata["err-categoryName"] = "<p class='form-error'>Category name already exists</p>";
             $tformdata["valid"] = false;
             $tpagecontent = createPage($tmethod, $taction, $tformdata);
        } else {
            $categories[]  = [
            "id" => uniqid(),
            "name" => $tformdata["categoryName"],
            "createdBy" => $_SESSION['user_id']
        ];
        saveCategories($categories);
        header("Location: newCategory.php");
        exit();
        }

    } else {
        //Show errors if fails
        $tpagecontent = createPage($tmethod, $taction, $tformdata);
    }
} else {
    $tpagecontent = createPage($tmethod, $taction, $tformdata);
}
	
$tpage = new HTMLPage("New Category");
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>