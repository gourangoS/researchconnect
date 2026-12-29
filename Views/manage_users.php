<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Manage users</h1>
<p class="sub">View, add and remove accounts.</p>

<div class="box">
<h3>All users</h3>
<?php if (isset($_GET['ok'])) { echo '<p class="ok">User ' . htmlspecialchars($_GET['ok']) . '</p>'; } ?>
<table>
<tr><th>Name</th><th>Email</th><th>Role</th><th>Organization</th><th>Action</th></tr>
<?php foreach ($users as $u) { ?>
<tr>
	<td><?php echo htmlspecialchars($u['firstName'] . ' ' . $u['lastName']); ?></td>
	<td><?php echo htmlspecialchars($u['email']); ?></td>
	<td><span class="tag"><?php echo htmlspecialchars($u['role']); ?></span></td>
	<td><?php echo htmlspecialchars($u['organization']); ?></td>
	<td>
		<form method="post" onsubmit="return confirm('Delete this user?');">
			<input type="hidden" name="action" value="delete">
			<input type="hidden" name="email" value="<?php echo htmlspecialchars($u['email']); ?>">
			<button class="red" style="margin:0">Delete</button>
		</form>
	</td>
</tr>
<?php } ?>
</table>
</div>

<div class="box">
<h3>Add a user</h3>
<form method="post" novalidate>
	<label for="firstName">First name</label>
	<input type="text" id="firstName" name="firstName" value="<?php echo $old['firstName']; ?>"> <?php echo err($errors, 'firstName'); ?>
	<label for="lastName">Last name</label>
	<input type="text" id="lastName" name="lastName" value="<?php echo $old['lastName']; ?>"> <?php echo err($errors, 'lastName'); ?>
	<label for="email">Email</label>
	<input type="email" id="email" name="email" value="<?php echo $old['email']; ?>"> <?php echo err($errors, 'email'); ?>
	<label for="organization">Organization</label>
	<input type="text" id="organization" name="organization" value="<?php echo $old['organization']; ?>">
	<label for="role">Role</label>
	<select id="role" name="role">
		<?php foreach ($roles as $r) { ?>
		<option <?php echo $old['role'] === $r ? 'selected' : ''; ?>><?php echo $r; ?></option>
		<?php } ?>
	</select> <?php echo err($errors, 'role'); ?>
	<label for="password">Password</label>
	<input type="password" id="password" name="password"> <?php echo err($errors, 'password'); ?>
	<br><button type="submit">Add user</button>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
