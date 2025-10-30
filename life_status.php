<?php if ($_SESSION['role'] === 'admin'): ?>
    <form method="post" action="update_life_status.php">
        <input type="hidden" name="senior_id" value="<?= $row['id'] ?>">
        <select name="life_status">
            <option value="Alive" <?= $row['life_status'] == 'Alive' ? 'selected' : '' ?>>Alive</option>
            <option value="Deceased" <?= $row['life_status'] == 'Deceased' ? 'selected' : '' ?>>Deceased</option>
        </select>
        <button type="submit" name="update">Update</button>
    </form>
<?php else: ?>
    <?= $row['life_status']; ?>
<?php endif; ?>
