<html>
        <title>Tasks</title>

        <center><h1>To do Practice</h1></center>
        <table>
            <tr>
                <th>Description</th>
                <th>Complete</th>
            </tr>
            <?php foreach ($tasks as $task) : ?>
                <tr>
                    <td><?php echo $task->description; ?></td>
                    <td><?php echo $task->isComplete() ? 'Yes' : 'No'; ?></td>
                </tr>
            <?php endforeach; ?>
        </table> 
</html>