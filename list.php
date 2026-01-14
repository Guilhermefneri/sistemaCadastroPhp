<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f0fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 50px;
            margin: 0;
        }

        h3 {
            color: #4b0082;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .table-container {
            width: 80%;
            max-width: 900px;
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        thead tr {
            background-color: #8e24aa;
            color: white;
            text-align: left;
        }

        th {
            padding: 15px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
            text-align: center;
        }

        td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #f0e6ff;
            color: #444;
        }

        tbody tr:nth-child(even) {
            background-color: #fcfaff;
        }

        tbody tr:hover {
            background-color: #f3e5f5;
            transition: background-color 0.2s ease;
        }

        .id-column {
            font-weight: bold;
            color: #9c27b0;
        }
    </style>
</head>

<body>
    <h3>Usuários Cadastrados</h3>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("./config/conn.php");
                $result = mysqli_query($conn, "SELECT id, nome, email FROM register");

                //percorre cada linha ate o fim dos registros
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td class='id-column'>#" . $row['id'] . "</td>";
                    echo "<td>" . $row['nome'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>