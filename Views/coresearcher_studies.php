<?php include __DIR__ . '/includes/header.php'; ?>
<h1>My studies</h1>
<p class="sub">All studies on the platform.</p>

<div class="box">
<h3>Search studies</h3>
<form method="get">
	<label for="q">Study title</label>
	<input type="text" id="q" name="q" value="<?php echo htmlspecialchars($q); ?>">
	<label for="st">Approval</label>
	<select id="st" name="st">
		<option value="">All</option>
		<?php foreach (['pending', 'approved', 'rejected'] as $o) { ?>
		<option value="<?php echo $o; ?>" <?php echo $st === $o ? 'selected' : ''; ?>><?php echo ucfirst($o); ?></option>
		<?php } ?>
	</select>
	<br><button type="submit">Search</button>
</form>
</div>

<div class="box">
<h3>Studies</h3>
<?php if (count($studies) === 0) { ?>
	<p>No studies found.</p>
<?php } else { ?>
<table>
<tr><th>Study</th><th>Lead researcher</th><th>Accepted / needed</th><th>Approval</th><th></th></tr>
<?php foreach ($studies as $s) {
	$cls = $s['approval'] === 'approved' ? '' : ($s['approval'] === 'rejected' ? 'bad' : 'wait'); ?>
<tr>
	<td><?php echo htmlspecialchars($s['title']); ?></td>
	<td><?php echo htmlspecialchars($s['lead_researcher'] ?? '-'); ?></td>
	<td><?php echo $s['accepted']; ?> / <?php echo $s['participants_needed']; ?></td>
	<td><span class="tag <?php echo $cls; ?>"><?php echo ucfirst($s['approval']); ?></span></td>
	<td><a class="link" href="WorkspaceController.php?study_id=<?php echo $s['id']; ?>">Open workspace</a></td>
</tr>
<?php } ?>
</table>
<?php } ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
