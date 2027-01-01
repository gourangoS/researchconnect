<?php
// Adnan - small helpers for my views

// Make text safe to print in HTML
if (!function_exists('h')) {
	function h($text) {
		return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
	}
}

// The red message under a field (empty when there is no error)
if (!function_exists('fieldError')) {
	function fieldError($errors, $key) {
		return '<span class="error">' . h($errors[$key] ?? '') . '</span>';
	}
}

// Adds the red border class when the field has an error
if (!function_exists('invalidClass')) {
	function invalidClass($errors, $key) {
		return isset($errors[$key]) ? 'invalid' : '';
	}
}

// <option> tags from a simple list: ['Edit', 'Full access']
if (!function_exists('listOptions')) {
	function listOptions($list, $selected) {
		$html = '<option value="">Select</option>';
		foreach ($list as $item) {
			$mark = ((string)$item === (string)$selected) ? ' selected' : '';
			$html .= '<option value="' . h($item) . '"' . $mark . '>' . h($item) . '</option>';
		}
		return $html;
	}
}

// <option> tags from database rows: value = $valueKey, text = $textKey
if (!function_exists('rowOptions')) {
	function rowOptions($rows, $valueKey, $textKey, $selected) {
		$html = '<option value="">Select</option>';
		foreach ($rows as $row) {
			$mark = ((string)$row[$valueKey] === (string)$selected) ? ' selected' : '';
			$html .= '<option value="' . h($row[$valueKey]) . '"' . $mark . '>' . h($row[$textKey]) . '</option>';
		}
		return $html;
	}
}

// <option> tags from an array like ['coresearcher' => 'Co-researcher']
if (!function_exists('keyOptions')) {
	function keyOptions($map, $selected) {
		$html = '<option value="">Select</option>';
		foreach ($map as $value => $text) {
			$mark = ((string)$value === (string)$selected) ? ' selected' : '';
			$html .= '<option value="' . h($value) . '"' . $mark . '>' . h($text) . '</option>';
		}
		return $html;
	}
}
