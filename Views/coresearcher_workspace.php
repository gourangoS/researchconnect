<?php include __DIR__ . '/includes/header.php'; ?>
<h1><?php echo htmlspecialchars($studyTitle); ?></h1>
<p class="sub">Study ID: <?php echo $study_id; ?></p>

<div class="box">
<h3>Shared documents</h3>
<?php if (isset($_GET['ok'])) { echo '<p class="ok">Document uploaded</p>'; } ?>
<?php if (count($docs) === 0) { ?>
	<p>No documents yet. Upload the first one below.</p>
<?php } else { ?>
<table>
<tr><th>Title</th><th>Type</th><th>Status</th><th>Feedback</th><th>Uploaded</th><th></th></tr>
<?php foreach ($docs as $d) {
	$cls = $d['status'] === 'Approved' ? '' : ($d['status'] === 'Rejected' ? 'bad' : 'wait'); ?>
<tr>
	<td><?php echo htmlspecialchars($d['document_title']); ?></td>
	<td><?php echo htmlspecialchars($d['doc_type']); ?></td>
	<td><span class="tag <?php echo $cls; ?>"><?php echo htmlspecialchars($d['status']); ?></span></td>
	<td><?php echo htmlspecialchars($d['feedback']); ?></td>
	<td><?php echo htmlspecialchars($d['uploaded_at']); ?></td>
	<td><a class="link" href="../<?php echo htmlspecialchars($d['file_path']); ?>" target="_blank">Open</a></td>
</tr>
<?php } ?>
</table>
<?php } ?>
</div>

<div class="box">
<h3>Upload a document</h3>
<?php if ($error !== "") { echo '<p class="err">' . $error . '</p>'; } ?>
<form action="WorkspaceController.php?study_id=<?php echo $study_id; ?>" method="post" enctype="multipart/form-data" novalidate>
	<label for="document_title">Title</label>
	<input type="text" id="document_title" name="document_title" value="<?php echo htmlspecialchars($_POST['document_title'] ?? ''); ?>">
	<label for="document_description">Description</label>
	<textarea id="document_description" name="document_description" rows="3"><?php echo htmlspecialchars($_POST['document_description'] ?? ''); ?></textarea>
	<label for="doc_type">Type</label>
	<select id="doc_type" name="doc_type">
		<option>Abstract</option><option>Reference paper</option><option>Other</option>
	</select>
	<label for="file">PDF file</label>
	<input type="file" id="file" name="file" accept=".pdf">
	<br><button type="submit">Upload document</button>
</form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
