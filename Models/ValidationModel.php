<?php
// Small helpers used by the dashboard, co-researchers and login pages

function h($value) {
	return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function invalidClass($errors, $field) {
	return isset($errors[$field]) ? 'invalid' : '';
}

function fieldError($errors, $field) {
	return isset($errors[$field]) ? '<small class="error">' . h($errors[$field]) . '</small>' : '';
}

function chkStudyInList($id, $studies) {
	foreach ($studies as $study) {
		if ((string)$study['id'] === (string)$id) {
			return true;
		}
	}
	return false;
}

function chkFutureDate($date) {
	$d = DateTime::createFromFormat('Y-m-d', $date);
	return $d && $d->format('Y-m-d') === $date && $date >= date('Y-m-d');
}

function optionTag($value, $text, $selected) {
	$mark = (string)$value === (string)$selected ? ' selected' : '';
	return '<option value="' . h($value) . '"' . $mark . '>' . h($text) . '</option>';
}

function keyOptions($items, $selected) {
	$html = '<option value="">Select</option>';
	foreach ($items as $key => $text) {
		$html .= optionTag($key, $text, $selected);
	}
	return $html;
}

function listOptions($items, $selected) {
	$html = '<option value="">Select</option>';
	foreach ($items as $text) {
		$html .= optionTag($text, $text, $selected);
	}
	return $html;
}

function rowOptions($rows, $valueKey, $textKey, $selected) {
	$html = '<option value="">Select</option>';
	foreach ($rows as $row) {
		$html .= optionTag($row[$valueKey], $row[$textKey], $selected);
	}
	return $html;
}
