<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students List</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f2f6fc;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 85%;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        h2 {
            text-align: center;
            color: #004080;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 16px;
        }
        th {
            background: #007acc;
            color: white;
            padding: 12px;
            font-weight: bold;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        tr:hover {
            background: #e6f3ff;
        }
        .footer {
            background: #007acc;
            color: #fff;
            padding: 12px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Students List - 2024/2025</h2>

    <?php
    $students = [
        ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
        ['stdNo' => '30304', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
        ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
        ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
        ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7]
    ];
    ?>

    <table>
        <tr>
            <th>#</th>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Email</th>
            <th>GPA</th>
        </tr>
        <?php
        $i = 1;
        foreach ($students as $student) {
            echo "<tr>";
            echo "<td>" . $i++ . "</td>";
            echo "<td>" . $student['stdNo'] . "</td>";
            echo "<td>" . $student['stdName'] . "</td>";
            echo "<td>" . $student['stdEmail'] . "</td>";
            echo "<td>" . $student['stdGAP'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="footer">
        Total Students: <?php echo count($students); ?>
    </div>
</div>

</body>
</html>