
<!DOCTYPE html>
<html>
<head>
<title>Cricket Players</title>
<style>
body {
    background:lightblue;
    text-align:center;
    font-family:Arial;
}
.container {
    background:white;
    width:450px;
    margin:50px auto;
    padding:25px;
    border-radius:20px;
}
h2 {
    color:blue;
}
table {
    width:100%;
    border-collapse:collapse;
}
th {
    background:blue;
    color:white;
}
td,th {
    padding:10px;
    border:1px solid #ddd;
}
</style>
</head>
<body>

<div class="container">
<h2>INDIAN CRICKET PLAYERS</h2>

<?php

$players = array(
    "Virat Kohli" => "₹3 Crore",
    "Rohit Sharma" => "₹3 Crore",
    "MS Dhoni" => "Not listed",
    "Jasprit Bumrah" => "₹5 Crore",
    "Hardik Pandya" => "₹3 Crore"
);

echo "<table>";
echo "<tr>
        <th>Sl.No</th>
        <th>Player Name</th>
        <th>Annual Salary</th>
      </tr>";

$i = 1;

foreach($players as $player => $salary) {
    echo "<tr>
            <td>$i</td>
            <td>$player</td>
            <td>$salary</td>
          </tr>";
    $i++;
}

echo "</table>";

?>

</div>
</body>
</html>

