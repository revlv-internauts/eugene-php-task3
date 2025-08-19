<html>
    <head>
        <title>Student Information</title>
    </head>
    <body>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse; 
            
        }
        th {
            background-color: lightskyblue;
        }
        td {
            text-align: center;
        }
        th:hover {background-color: deepskyblue;}
        tr:hover {background-color: beige;}

        input[type=text] {
        width: 100%;
        padding: 12px 20px;
        box-sizing: border-box;
        }
        input[type=number] {
        width: 100%;
        padding: 12px 20px;
        box-sizing: border-box;
        }
        button[type=submit] {
        width: 100%;
        padding: 12px 20px;

        box-sizing: border-box;
        background-color: lightskyblue;
        border: none;
        cursor: pointer;
        }

    </style>
    
    <h2 style="text-align: center;">Student Information - Third PHP Tasks</h2>

    <h2>Please Enter Student Information</h2>
    <form action="/index.php" method="POST">
        <label for="first_name"><h4>First Name:</h4></label>
        <input type="text" name="first_name" required><br><br>
        <label for="last_name"><h4>Last Name:</h4></label>
        <input type="text" name="last_name" required><br><br>
        <label for="middle_name"><h4>Middle Name:</h4></label>
        <input type="text" name="middle_name" required><br><br>
        <label for="age"><h4>Age:</h4></label>
        <input type="number" name="age" required><br><br>
        <button type="submit">Submit</button>
    </form>

    <ul>
        <?php foreach ($detailDatas as $information) : ?>
            <table style="width: 100%; text-align: center;">
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Middle Name</th>
                    <th>Age</th>
                    <th>Created At</th>
                </tr>
                <tr>
                    <td><?= $information->first_name; ?></td>
                    <td><?= $information->last_name; ?></td>
                    <td><?= $information->middle_name; ?></td>
                    <td><?= $information->age; ?></td>
                    <td><?= $information->created_at; ?></td>
                </tr>
            </table>
        <?php endforeach; ?>
    </ul>
    </body>
</html>