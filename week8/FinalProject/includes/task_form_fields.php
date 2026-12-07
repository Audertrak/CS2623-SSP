<?php
declare(strict_types=1);
?>
      <p>
        <label for="title">Title</label>
        <input type="text" id="title" name="title" maxlength="200" required value="<?php echo htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8'); ?>">
      </p>
      <p>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" cols="50"><?php echo htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
      </p>
      <p>
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
          <option value="">None</option>
<?php foreach ($categories as $category) {
    $category_id = (string) $category['id'];
    $selected = $values['category_id'] === $category_id;
?>
          <option value="<?php echo htmlspecialchars($category_id, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $selected ? ' selected' : ''; ?>><?php echo htmlspecialchars((string) $category['name'], ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
        </select>
      </p>
      <p>
        <label for="priority">Priority</label>
        <select id="priority" name="priority">
<?php foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label) { ?>
          <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $values['priority'] === $value ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
        </select>
      </p>
      <p>
        <label for="status">Status</label>
        <select id="status" name="status">
<?php foreach (['pending' => 'Pending', 'in_progress' => 'In progress', 'done' => 'Done'] as $value => $label) { ?>
          <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $values['status'] === $value ? ' selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
<?php } ?>
        </select>
      </p>
      <p>
        <label for="due_date">Due date</label>
        <input type="date" id="due_date" name="due_date" value="<?php echo htmlspecialchars($values['due_date'], ENT_QUOTES, 'UTF-8'); ?>">
      </p>
