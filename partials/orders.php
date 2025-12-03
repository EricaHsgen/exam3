<?php

$rows = ordered($_SESSION['user_id']);
// print_r($rows);

?>
<h1>Orders for <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong></h1>
<table>
    <thead>
        <tr>
            <th>Purchase Date</th>
            <th>Title</th>
        </tr>  
    </thead>
    <tbody>
        <tr>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo($row['purchase_date'])?></td>
                    <td><?php echo($row['title'])?></td>
                </tr>
            <?php endforeach; ?>
        </tr> 
    </tbody>
</table>