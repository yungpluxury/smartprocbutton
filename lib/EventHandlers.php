<?php
namespace Yungpluxury\Smartprocbutton;

use CJSCore;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Page\Asset;

final class EventHandlers
{
    public static function onProlog(): void
    {
        $requestUri = (string)($_SERVER['REQUEST_URI'] ?? '');

        if ($requestUri === '') {
            return;
        }

        if (preg_match('#^/crm/deal/details/\d+/\?(?=.*\bIFRAME=Y\b)(?=.*\bIFRAME_TYPE=SIDE_SLIDER\b)#', $requestUri)) {
            $raw = (string)Option::get('yungpluxury.smartprocbutton', 'allowed_type_ids', '');
            $ids = array_values(array_filter(array_map(static function ($v) {
                $v = trim((string)$v);
                return ctype_digit($v) ? (int)$v : null;
            }, preg_split('/[\s,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY))));
            // Exclude system entity types 31 and 36 just in case they were saved earlier
            $ids = array_values(array_filter($ids, static function ($id) {
                return (int)$id !== 31 && (int)$id !== 36;
            }));

            if (empty($ids)) {
                return;
            }

            $json = json_encode($ids, JSON_THROW_ON_ERROR);
            $byTypeRaw = (string)Option::get('yungpluxury.smartprocbutton', 'button_text_by_type', '{}');
            $byType = json_decode($byTypeRaw, true) ?: [];
            // sanitize and exclude 31,36
            $byTypeSanitized = [];
            foreach ($byType as $k => $v) {
                if (ctype_digit((string)$k) && is_string($v) && $v !== '') {
                    $ik = (int)$k;
                    if ($ik === 31 || $ik === 36) { continue; }
                    $byTypeSanitized[$ik] = mb_substr($v, 0, 200);
                }
            }
            $byTypeEsc = json_encode($byTypeSanitized, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

            Asset::getInstance()->addString('<script>window.vendorSearchResultsAllowedTypes=' . $json . ';window.vendorSearchResultsButtonTextByType=' . $byTypeEsc . ';</script>', true);
            CJSCore::RegisterExt(
                'vendor.search.results.button',
                [
                    'js' => '/local/modules/yungpluxury.smartprocbutton/install/resources/Extensions/vendor.search.results.button/js/script.js',
                ]
            );
            CJSCore::Init(['vendor.search.results.button']);
        }
    }
}


