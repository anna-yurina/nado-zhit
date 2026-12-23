<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
IncludeTemplateLangFile(__FILE__);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ru" lang="ru">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?$APPLICATION->ShowTitle()?></title>
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico" />

    <link rel="stylesheet" type="text/css" href="<?=SITE_TEMPLATE_PATH?>/common.css" />
    <link rel="stylesheet" type="text/css" href="<?=SITE_TEMPLATE_PATH?>/colors.css" />

    <?$APPLICATION->ShowHead();?>

    <script data-skip-moving="true">
        // Предпросмотр оформления действует только в этом браузере.
        (() => {
            const key = 'need_live.design';
            const themes = new Map([
                ['new', 'Благородный изумруд'],
                ['paper', 'Старая рукопись'],
                ['minimal', 'Скандинавский минимализм'],
                ['night', 'Ночной писатель'],
                ['autumn', 'Осенний лес'],
                ['classic', 'Современная классика'],
                ['glass', 'Прозрачное стекло'],
                ['old', 'Вернуть исходный дизайн']
            ]);

            function remember(name) {
                try {
                    if (name === 'old') localStorage.removeItem(key);
                    else localStorage.setItem(key, name);
                } catch {
                    // При запрете хранения выбор действует на текущей странице.
                }
            }

            let choice = new URLSearchParams(location.search).get('design');
            if (themes.has(choice)) remember(choice);
            else {
                try { choice = localStorage.getItem(key); } catch { return; }
            }
            if (!themes.has(choice) || choice === 'old') return;

            function stylesheet(name) {
                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.href = '<?=SITE_TEMPLATE_PATH?>/' + name + '.css?v=1';
                link.setAttribute('blocking', 'render');
                document.head.append(link);
                return link;
            }

            const viewport = document.createElement('meta');
            viewport.name = 'viewport';
            viewport.content = 'width=device-width, initial-scale=1';
            document.head.append(viewport);
            const base = stylesheet('emerald');
            const preview = stylesheet('preview');
            let variant = choice === 'new' ? null : stylesheet(choice);
            const picker = document.createElement('select');
            picker.id = 'design-picker';
            picker.setAttribute('aria-label', 'Оформление сайта');
            themes.forEach((title, name) => picker.add(new Option(title, name)));
            picker.value = choice;

            function stopPreview() {
                [picker, variant, preview, base, viewport].forEach(node => node?.remove());
            }

            base.addEventListener('error', stopPreview);
            document.addEventListener('DOMContentLoaded', () => {
                if (base.isConnected) document.body.append(picker);
            });
            picker.addEventListener('change', () => {
                const name = picker.value;
                if (!themes.has(name)) return;
                remember(name);
                const url = new URL(location.href);
                url.searchParams.set('design', name);
                history.replaceState(history.state, '', url);
                variant?.remove();
                if (name === 'old') stopPreview();
                else variant = name === 'new' ? null : stylesheet(name);
            });
        })();
    </script>

    <!--[if lte IE 6]>
    <style type="text/css">
        #support-question {
            background-image: none;
            filter: progid:DXImageTransform.Microsoft.AlphaImageLoader(src='./images/question.png', sizingMethod = 'crop');
        }
        #support-question { left: -9px;}
        #banner-overlay {
            background-image: none;
            filter: progid:DXImageTransform.Microsoft.AlphaImageLoader(src='./images/overlay.png', sizingMethod = 'crop');
        }
    </style>
    <![endif]-->
</head>
<body>
<div id="page-wrapper">

    <div id="panel"><?$APPLICATION->ShowPanel();?></div>

    <?php
    $currentPage = $APPLICATION->GetCurPage(false);
    $isVseZhivi = str_starts_with($currentPage, SITE_DIR . 'vse-zhivi/');
    if ($currentPage != SITE_DIR):
    ?>

    <div id="header">
        <table>
            <tr>
                <td id="logo">
                    <a href="<?=SITE_DIR?>" title="<?=GetMessage("HDR_GOTO_MAIN")?>">
                        <?$APPLICATION->IncludeFile(
                            SITE_DIR."include/company_name.php",
                            Array(),
                            Array("MODE"=>"html")
                        );?>
                    </a>
                </td>
                <td id="slogan">
                    <?$APPLICATION->IncludeFile(
                        SITE_DIR."include/company_slogan.php",
                        Array(),
                        Array("MODE"=>"html")
                    );?>
                </td>
            </tr>
        </table>
    </div>

    <?php if (!$isVseZhivi): ?>
    <?$APPLICATION->IncludeComponent("bitrix:menu", "top", array(
        "ROOT_MENU_TYPE" => "top",
        "MENU_CACHE_TYPE" => "N",
        "MENU_CACHE_TIME" => "36000000",
        "MENU_CACHE_USE_GROUPS" => "Y",
        "MENU_CACHE_GET_VARS" => array(),
        "MAX_LEVEL" => "1",
        "CHILD_MENU_TYPE" => "left",
        "USE_EXT" => "N",
        "ALLOW_MULTI_SELECT" => "N"
    ), false);?>
    <?php endif; ?>

    <div id="content-wrapper">
        <div id="content">
            <div id="breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "custom.breadcrumb", array(
                            "START_FROM" => $isVseZhivi ? "0" : "1",
                            "PATH" => "",
                            "SITE_ID" => SITE_ID
                        ), false);?>
                    </ol>
                </nav>
            </div>

            <div id="workarea-wrapper">
                <div id="left-menu">
                    <?$APPLICATION->IncludeComponent("bitrix:menu", "tree", array(
                        "ROOT_MENU_TYPE" => "leftfirst",
                        "MENU_CACHE_TYPE" => "Y",
                        "MENU_CACHE_TIME" => "36000000",
                        "MENU_CACHE_USE_GROUPS" => "Y",
                        "MENU_CACHE_GET_VARS" => array(),
                        "MAX_LEVEL" => "4",
                        "CHILD_MENU_TYPE" => "left",
                        "USE_EXT" => "N",
                        "ALLOW_MULTI_SELECT" => "N"
                    ), false);?>
                </div>

                <div id="workarea">
                    <div id="workarea-inner">
                        <h5><?$APPLICATION->ShowTitle(false);?></h5>

                        <?php endif; ?>
