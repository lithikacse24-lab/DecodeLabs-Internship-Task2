<?php
header("Content-Type: application/json");
$expenses = [
    [
        "id" => 1,
        "title" => "Food",
        "amount" => 250
    ],
    [
        "id" => 2,
        "title" => "Travel",
        "amount" => 150
    ]
];
$requestMethod = $_SERVER['REQUEST_METHOD'];
if ($requestMethod == "GET") {
    echo json_encode([
        "status" => "success",
        "expenses" => $expenses
    ]);
} 
elseif ($requestMethod == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (
        empty($data['title']) ||
        empty($data['amount'])
    ) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Title and Amount are required"
        ]);
        exit();
    }
    if ($data['amount'] <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Amount must be greater than zero"
        ]);
        exit();
    }
    $newExpense = [
        "id" => count($expenses) + 1,
        "title" => $data['title'],
        "amount" => $data['amount']
    ];
    http_response_code(201);
    echo json_encode([
        "status" => "success",
        "message" => "Expense added successfully",
        "expense" => $newExpense
    ]);
} 
else {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Method Not Allowed"
    ]);
}

?>