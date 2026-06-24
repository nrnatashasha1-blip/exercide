<?php

// ======================
// FUNCTION
// ======================
function calculateElectricity($voltage, $current, $rate)
{
    // Power in kW
    $power = ($voltage * $current) / 1000;

    // Convert sen to RM
    $rateRM = $rate / 100;

    return [
        'power' => $power,
        'rateRM' => $rateRM
    ];
}

$result = null;

// ======================
// HANDLE FORM SUBMISSION
// ======================
if (isset($_POST['calculate'])) {

    $voltage = (float) $_POST['voltage'];
    $current = (float) $_POST['current'];
    $rate = (float) $_POST['rate'];

    if ($voltage > 0 && $current > 0 && $rate > 0) {
        $result = calculateElectricity($voltage, $current, $rate);
    } else {
        $error = "Please enter valid values greater than 0.";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Electricity Calculator</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 30px;
        display: flex;
        justify-content: center;
    }

    .container {
        width: 750px;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    label {
        font-weight: bold;
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        color: #444;
    }

    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
        transition: 0.2s;
    }

    input:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 5px rgba(74,144,226,0.3);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #4a90e2;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }

    button:hover {
        background: #357ab8;
    }

    .result-box {
        margin-top: 20px;
        padding: 15px;
        border-radius: 8px;
        background: #eef6ff;
        border-left: 5px solid #4a90e2;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        overflow: hidden;
        border-radius: 8px;
    }

    th {
        background: #4a90e2;
        color: white;
        padding: 12px;
    }

    td {
        padding: 10px;
        text-align: center;
    }

    tr:nth-child(even) {
        background: #f2f2f2;
    }

    tr:hover {
        background: #e6f0ff;
    }

    .error {
        color: red;
        text-align: center;
        margin-top: 10px;
    }
</style>

</head>

<body>

<div class="container">

<h2>Electricity Calculator</h2>

<form method="POST">

    <label>Voltage (V)</label>
    <input type="number" step="0.01" name="voltage" required>

    <label>Current (A)</label>
    <input type="number" step="0.01" name="current" required>

    <label>Current Rate (sen/kWh)</label>
    <input type="number" step="0.01" name="rate" required>

    <button type="submit" name="calculate">Calculate</button>

</form>

<?php if (isset($error)) { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<?php if ($result) { ?>

<div class="result-box">
    <p><strong>POWER : <?php echo number_format($result['power'], 5); ?> kW</strong></p>
    <p><strong>RATE : <?php echo number_format($result['rateRM'], 3); ?> RM</strong></p>
</div>

<table>
    <tr>
        <th>#</th>
        <th>Hour</th>
        <th>Energy (kWh)</th>
        <th>Total (RM)</th>
    </tr>

    <?php
    for ($hour = 1; $hour <= 24; $hour++) {

        $energy = $result['power'] * $hour;
        $total = $energy * $result['rateRM'];
    ?>

    <tr>
        <td><?php echo $hour; ?></td>
        <td><?php echo $hour; ?></td>
        <td><?php echo number_format($energy, 5); ?></td>
        <td><?php echo number_format($total, 2); ?></td>
    </tr>

    <?php } ?>
</table>

<?php } ?>

</div>

</body>
</html>