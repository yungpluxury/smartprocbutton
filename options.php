<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Bitrix\Crm\Model\Dynamic\TypeTable;

defined('B_PROLOG_INCLUDED') || die();

Loc::loadMessages(__FILE__);

$moduleId = 'yungpluxury.smartprocbutton';

if (!Loader::includeModule('main')) {
	return;
}
Loader::includeModule('crm');

if (!check_bitrix_sessid()) {
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Update']) && check_bitrix_sessid()) {
    $selected = [];
    if (isset($_POST['allowed_type_ids']) && is_array($_POST['allowed_type_ids'])) {
        foreach ($_POST['allowed_type_ids'] as $val) {
            $val = (string)$val;
            if ($val !== '' && ctype_digit($val)) {
                $intVal = (int)$val;
                if ($intVal === 31 || $intVal === 36) {
                    continue;
                }
                $selected[] = $intVal;
            }
        }
    }
    $selected = array_values(array_unique($selected));
    Option::set($moduleId, 'allowed_type_ids', implode(',', $selected));

	// Per-type button texts
	$byType = [];
	if (isset($_POST['button_text_by_type']) && is_array($_POST['button_text_by_type'])) {
		foreach ($_POST['button_text_by_type'] as $k => $v) {
			$k = (string)$k;
			if ($k !== '' && ctype_digit($k)) {
				$intKey = (int)$k;
				if ($intKey === 31 || $intKey === 36) { continue; }
				$val = trim((string)$v);
				if ($val !== '') {
					$byType[$intKey] = mb_substr($val, 0, 200);
				}
			}
		}
	}
	Option::set($moduleId, 'button_text_by_type', json_encode($byType, JSON_UNESCAPED_UNICODE));
}

$savedRaw = (string)Option::get($moduleId, 'allowed_type_ids', '');
$savedIds = array_values(array_filter(array_map(static function ($v) {
    $v = trim((string)$v);
    return ctype_digit($v) ? (int)$v : null;
}, preg_split('/[\s,;]+/', $savedRaw, -1, PREG_SPLIT_NO_EMPTY))));
$savedByType = [];
$savedByTypeJson = (string)Option::get($moduleId, 'button_text_by_type', '{}');
if ($savedByTypeJson !== '') {
    $decoded = json_decode($savedByTypeJson, true);
    if (is_array($decoded)) {
        foreach ($decoded as $k => $v) {
            if (ctype_digit((string)$k) && is_string($v) && $v !== '') {
                $ik = (int)$k;
                if ($ik === 31 || $ik === 36) { continue; }
                $savedByType[$ik] = $v;
            }
        }
    }
}

$types = [];
if (Loader::includeModule('crm')) {
    $rows = TypeTable::getList([
        'select' => ['ENTITY_TYPE_ID', 'TITLE', 'IS_INITIALIZED'],
        'order' => ['TITLE' => 'ASC'],
    ]);
    while ($row = $rows->fetch()) {
        if (array_key_exists('IS_INITIALIZED', $row) && (string)$row['IS_INITIALIZED'] === 'N') {
            continue;
        }
        $entityTypeId = (int)$row['ENTITY_TYPE_ID'];
        if ($entityTypeId === 31 || $entityTypeId === 36) {
            continue;
        }
        $types[] = [
            'ID' => $entityTypeId,
            'TITLE' => (string)$row['TITLE'],
        ];
    }
}

?>
<?php \Bitrix\Main\UI\Extension::load(['ui.alerts','ui.forms','ui.buttons']); ?>
<style>
	.test-module-settings { max-width: 920px; }
	.test-module-settings .ui-alert { margin-bottom: 16px; }
	.test-module-settings .sp-toolbar { display: flex; gap: 8px; align-items: center; margin: 12px 0; }
	.test-module-settings .sp-search { width: 320px; }
	.test-module-settings .sp-list { border: 1px solid #e0e0e0; border-radius: 6px; max-height: 360px; overflow: auto; }
	.test-module-settings .sp-list-item { display: flex; align-items: center; padding: 8px 12px; border-bottom: 1px solid #f0f0f0; }
	.test-module-settings .sp-list-item:last-child { border-bottom: none; }
	.test-module-settings .sp-list-title { margin-left: 8px; }
</style>

<form class="test-module-settings" method="post" action="<?echo $APPLICATION->GetCurPage()?>?mid=<?echo htmlspecialcharsbx($moduleId)?>&lang=<?echo LANGUAGE_ID?>">
	<?echo bitrix_sessid_post(); ?>

	<div class="ui-alert ui-alert-primary">
		<span class="ui-alert-message"><?echo Loc::getMessage('TEST_MODULE_OPT_HELP')?></span>
	</div>

	<div class="sp-toolbar">
		<div class="ui-ctl ui-ctl-textbox ui-ctl-after-icon sp-search">
			<div class="ui-ctl-after ui-ctl-icon-search"></div>
			<input type="text" class="ui-ctl-element" placeholder="<?echo Loc::getMessage('TEST_MODULE_OPT_SEARCH_PLACEHOLDER')?>" oninput="(function(i){var q=i.value.toLowerCase();var items=document.querySelectorAll('.sp-list-item');items.forEach(function(n){var t=n.getAttribute('data-title');n.style.display=t.indexOf(q)>-1?'flex':'none';});})(this)" />
		</div>
		<button type="button" class="ui-btn ui-btn-light" onclick="document.querySelectorAll('.sp-list input[type=checkbox]').forEach(function(c){c.checked=true;});"><?echo Loc::getMessage('TEST_MODULE_OPT_SELECT_ALL')?></button>
		<button type="button" class="ui-btn ui-btn-light" onclick="document.querySelectorAll('.sp-list input[type=checkbox]').forEach(function(c){c.checked=false;});"><?echo Loc::getMessage('TEST_MODULE_OPT_CLEAR')?></button>
	</div>

	<div class="sp-list">
		<?php if (!empty($types)): ?>
			<?php foreach ($types as $t): ?>
				<div class="sp-list-item" data-title="<?echo htmlspecialcharsbx(mb_strtolower($t['TITLE']))?>">
					<label style="display:flex; align-items:center; gap: 8px; flex: 1;">
						<input type="checkbox" name="allowed_type_ids[]" value="<?echo (int)$t['ID']?>" <?echo in_array((int)$t['ID'], $savedIds, true) ? 'checked' : ''?> />
						<span class="sp-list-title" style="flex:1; "><?echo htmlspecialcharsbx($t['TITLE'])?> (<?echo (int)$t['ID']?>)</span>
					</label>
					<div class="ui-ctl ui-ctl-textbox" style="max-width:360px;">
						<input type="text" name="button_text_by_type[<?echo (int)$t['ID']?>]" class="ui-ctl-element" placeholder="<?echo Loc::getMessage('TEST_MODULE_OPT_BUTTON_TEXT_PH')?>" value="<?
							$val = isset($savedByType[(int)$t['ID']]) ? (string)$savedByType[(int)$t['ID']] : '';
							echo htmlspecialcharsbx($val);
						?>" />
					</div>
				</div>
			<?php endforeach; ?>
		<?php else: ?>
			<div style="padding: 12px; color:#888; "><?echo Loc::getMessage('TEST_MODULE_OPT_NO_TYPES')?></div>
		<?php endif; ?>
	</div>



	<div style="margin-top: 16px;">
		<input type="submit" name="Update" value="<?echo Loc::getMessage('TEST_MODULE_OPT_SAVE')?>" class="adm-btn-save" />
	</div>
</form>


