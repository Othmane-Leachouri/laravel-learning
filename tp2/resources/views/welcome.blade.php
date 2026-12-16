<!DOCTYPE html>
<html>


<head>
    <title>Students</title>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</head>
<body>

<h1>Liste des étudiants</h1>

<table border="1" class="table-dark">
    <tr>
        <th>ID</th>
        <th>CEP</th>
        <th>Nom</th>
        <th>Prénom</th>
    </tr>

    <?php foreach ($tableaus as $student) { ?>

        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['cep']; ?></td>
            <td><?php echo $student['nom']; ?></td>
            <td><?php echo $student['prenom']; ?></td>
            <td><a href="/edit">Edit</td>
            <td><a href="/edit">Delete</td>
        </tr>

    <?php } ?>

</table>

</body>
</html>