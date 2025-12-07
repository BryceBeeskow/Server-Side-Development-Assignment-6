<?php
    /*
        File: priceEdit.php
        Purpose: Edit JSON data for client products and preview on homepage
        Course: Your Course Name, JSON Project
        Author: Bryce Beeskow, beeskowb@csp.edu
        Date: 12/7/2025
        Revisions: None
    */

session_start();

// Load JSON file
$jsonFile = "priceData.json";
$jsonData = file_get_contents($jsonFile);
$productArray = json_decode($jsonData, true);

// Handle save action
if (isset($_POST['save'])) {

    foreach ($productArray as $index => $product) {
        $productArray[$index]['footballEquipment'] = $_POST['footballEquipment'][$index];
        $productArray[$index]['price'] = $_POST['price'][$index];
        $productArray[$index]['sku'] = $_POST['sku'][$index];
        $productArray[$index]['description'] = $_POST['description'][$index];
    }

    $encoded = json_encode($productArray, JSON_PRETTY_PRINT);

    file_put_contents($jsonFile, $encoded);

    $jsonData = file_get_contents($jsonFile);
    $productArray = json_decode($jsonData, true);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Football Equipment JSON Editor</title>

<style>
    body {
        font-family: Arial;
        background: rgba(121, 218, 121, 1);
        padding: 20px;
    }

    fieldset { border: 2px solid #ff0000ff; padding: 15px; }
    legend { font-weight: bold; }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
        background: rgba(255, 159, 231, 1);
    }

    th {
        background: #ff0000ff;
        padding: 8px;
        font-size: 14px;
    }

    td {
        padding: 6px;
        border-bottom: 1px solid #000000ff;
    }

    .preview-box {
        width: 180px;
        height: 100px;
        color: Red;
        font-size: 22px;
        text-align: center;
        vertical-align: middle;
        padding-top: 20px;
        border: 2px solid #000;
        margin-bottom: 8px;
        background: #000000ff;
    }

    .btn {
        padding: 10px 20px;
        background: #444;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 16px;
    }
</style>

</head>
<body>

<table>
<tr>
    <td style="width: 220px; vertical-align: top;">

        <fieldset>
            <legend>Equipment Preview</legend>

            <?php foreach ($productArray as $item): ?>
                <section class="preview-box">
                    $<?php echo $item['price']; ?><br>
                    <?php echo $item['footballEquipment']; ?><br>
                    <span style="font-size: 12px;"><?php echo $item['description']; ?></span>
                </section>
            <?php endforeach; ?>

        </fieldset>

    </td>

    <td style="vertical-align: top;">

        <form method="post">

            <fieldset>
                <legend>Edit Football Equipment</legend>

                <table>
                    <tr>
                        <th>Price</th>
                        <th>Item Name</th>
                        <th>SKU</th>
                        <th>Description</th>
                    </tr>

                    <?php foreach ($productArray as $i => $product): ?>
                        <tr>
                            <td><input type="text" name="price[<?= $i ?>]" value="<?= $product['price'] ?>"></td>
                            <td><input type="text" name="footballEquipment[<?= $i ?>]" value="<?= $product['footballEquipment'] ?>"></td>
                            <td><input type="text" name="sku[<?= $i ?>]" value="<?= $product['sku'] ?>"></td>
                            <td><input type="text" name="description[<?= $i ?>]" style="width: 100%;" value="<?= $product['description'] ?>"></td>
                        </tr>
                    <?php endforeach; ?>

                </table>

                <input type="submit" name="save" value="Save" class="btn">

            </fieldset>

        </form>

    </td>
</tr>
</table>

<br><br>

<fieldset>
<legend>AJAX Explanation</legend>

<ul>
    <li><strong>What is AJAX?</strong><br>
        Using AJAX allows you to update the the webpage information without refreshing the webpage.  
        It sends requests to the server in the background and updates only the needed section.
    </li>

    <li><strong>How PHP generates JSON from a database:</strong><br>
        PHP runs a SQL query, loops through the results, and uses <code>json_encode()</code> to output JSON.
    </li>

    <li><strong>Algorithm for JSON Server with AJAX:</strong>
        <ol>
            <li>Browser sends AJAX request</li>
            <li>Server connects to database</li>
            <li>Server runs SQL SELECT</li>
            <li>Server converts results to JSON</li>
            <li>Server sends JSON back</li>
            <li>AJAX receives JSON</li>
            <li>JavaScript updates webpage without reload</li>
        </ol>
    </li>
</ul>

</fieldset>

</body>
</html>