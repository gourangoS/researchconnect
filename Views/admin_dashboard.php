<?php include __DIR__ . '/includes/header.php'; ?>
<h1>Admin dashboard</h1>
<p class="sub">Overview of the platform.</p>
<div class="stats">
	<div class="stat"><b><?php echo $users; ?></b>Registered users</div>
	<div class="stat"><b><?php echo $approved; ?></b>Approved studies</div>
	<div class="stat"><b><?php echo $pending; ?></b>Studies awaiting approval</div>
	<div class="stat"><b><?php echo $apps; ?></b>Applications</div>
</div>

<div class="box">
<h3>Studies awaiting approval</h3>
<?php if (count($list) === 0) { ?>
	<p>No studies are waiting for approval.</p>
<?php } else { ?>
<table>
<tr><th>Study</th><th>Lead researcher</th><th>Submitted</th><th>Action</th></tr>
<?php foreach ($list as $s) { ?>
<tr>
	<td><?php echo htmlspecialchars($s['title'] === '' ? '(no title)' : $s['title']); ?></td>
	<td><?php echo htmlspecialchars($s['lead_researcher'] ?? '-'); ?></td>
	<td><?php echo $s['created_at']; ?></td>
	<td>
		<form method="post" style="display:inline">
			<input type="hidden" name="study_id" value="<?php echo $s['id']; ?>">
			<button name="action" value="approved">Approve</button>
			<button name="action" value="rejected" class="red">Reject</button>
		</form>
	</td>
</tr>
<?php } ?>
</table>
<?php } ?>
<a class="btn" href="ManageUsersController.php">Manage users</a>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
