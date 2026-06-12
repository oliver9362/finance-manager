<?php
include("master.php");
include("data.php");

function createPage($transactions) {

    //SEtting up chart, separating expenses by category
    $categoryTotals = [];
    foreach ($transactions as $transaction) {
        if ($transaction["type"] === "expense") {
            $categoryId = $transaction["categoryId"];
            if (!isset($categoryTotals[$categoryId])) {
                $categoryTotals[$categoryId] = 0;
            }
            $categoryTotals[$categoryId] += $transaction["amount"];
        }
    }

    //Category names for chart
    $categories = getCategories();
    $categoryList = [];
    foreach ($categories as $category) {
        $categoryList[$category["id"]] = $category["name"];
    }

    //Currencies symbol from code in transaction
    $currencies = getCurrencies();
    $currencyList = [];
    foreach ($currencies as $currency) {
        $currencyList[$currency['code']] = $currency['symbol'];
    }

    $labels = [];
    $data = [];
    foreach ($categoryTotals as $categoryId => $total) {
        $labels[] = $categoryList[$categoryId];
        $data[] = $total;
    }

    //Encoded as JSON for chart.js
    $labelsJson = json_encode($labels);
    $dataJson = json_encode($data);

    //Building table displaying user transactions
    $rows = "";
    if (empty($transactions)) {
        $rows = "<tr><td colspan='6'>No transactions found.</td></tr>";
    } else {
        foreach ($transactions as $transaction) {
            $categoryName = $categoryList[$transaction['categoryId']];
            $symbol = $currencyList[$transaction['currency']];
            $rows .= "<tr>";
            $rows .= "<td>" . htmlspecialchars($transaction['date']) . "</td>";
            $rows .= "<td>" . htmlspecialchars($transaction['type']) . "</td>";
            $rows .= "<td>" . htmlspecialchars($categoryName) . "</td>";
            $rows .= "<td>" . htmlspecialchars($transaction['name']) . "</td>";
            $rows .= "<td>" . htmlspecialchars($transaction['description']) . "</td>";
            $rows .= "<td>" . htmlspecialchars($symbol) . htmlspecialchars($transaction['amount']) . "</td>";
            $rows .= "</tr>";
        }
    }

    $tcontent = <<<PAGE
<div class="report-page">
    <h1>Transactions</h1>
    <div class="chart">
        <canvas id="myChart" style="width:100%;max-width:800px"></canvas>
    </div>
    <script>
    new Chart("myChart", {
        type: "pie",
        data: {
            labels: {$labelsJson},
            datasets: [{
                 backgroundColor: ['#FFFFFF', '#0094CA', '#1B28B5', '#E6E6EA', '#03f8fc', '#3b5657'],
            data: {$dataJson}
        }]
    },
    options: {
        title: {
            display: true,
            text: "Expenses by Category"
        }
    }
});
    </script>
    <table class="transaction-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Category</th>
            <th>Name</th>
            <th>Description</th>
            <th>Amount</th>
        </tr>
    </thead>
    <tbody>
        {$rows}
    </tbody>
    </table>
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

$transactions = getUserTransactions($_SESSION['user_id']);

$tpagecontent = createPage($transactions);


$tpage = new HTMLPage("Dashboard");
$tpage->setBody($tpagecontent);
$tpage->renderPage();
?>