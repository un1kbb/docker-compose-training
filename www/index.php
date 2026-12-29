<!-- put in ./www directory -->

<html>
 <head>
  <title>Hello...</title>

  <!-- <meta charset="utf-8">  -->

  <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
  <script src="http://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Hi! I'm happy</h1>


    <?php
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = @mysqli_connect('db', 'user', 'test', 'myDb');

    if (mysqli_connect_errno()) {
      echo "MySQL is unavailable. Please refresh the page in a few seconds.";
      exit();
    }

    echo '<h2>MySQL</h2>';

    $query = "SELECT * From Person";
    $result = mysqli_query($conn, $query);

    echo '<table class="table table-striped">';
    echo '<thead><tr><th></th><th>id</th><th>name</th></tr></thead>';
    while($value = $result->fetch_assoc())
    {
        echo '<tr>';
        echo '<td><a href="#"><span class="glyphicon glyphicon-search"></span></a></td>';
        foreach($value as $element){
            echo '<td>' . htmlspecialchars($element) . '</td>';
        }

        echo '</tr>';
    }
    echo '</table>';

    $result->close();

    mysqli_close($conn);

    echo '<h2>PostgreSQL</h2>';
    $pg = @pg_connect("host=postgresql dbname=myDb user=user password=test");
    if (!$pg) {
        exit("PostgreSQL is unavailable. Please refresh the page in a few seconds.");
    }

    $result = pg_query($pg, "SELECT id, name FROM person ORDER BY id");
    echo '<table class="table table-striped">';
    echo '<thead><tr><th>id</th><th>name</th></tr></thead>';
    while ($row = pg_fetch_assoc($result)) {
        echo '<tr><td>' . $row['id'] . '</td><td>' . htmlspecialchars($row['name']) . '</td></tr>';
    }
    echo '</table>';
    pg_close($pg);

    ?>
    </div>
</body>
</html>
