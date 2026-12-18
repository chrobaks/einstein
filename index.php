<?php
$View = require __DIR__ . '/backend/bootstrap.php';
$page = $View['pageTranslation'];
?>

<!DOCTYPE html>
<html lang="<?=$View['language'];?>">
<head>
    <meta charset="UTF-8">
    <title data-trans-key="landing.pageTitle"><?= $page->text('landing.pageTitle') ?></title>
    <link rel="icon" href="image/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="app/css/main.css">
    <link rel="stylesheet" href="app/css/app.css">
    <script src="app/js/GameConfig.js"></script>
    <script src="app/js/GameUi.js"></script>
    <script src="app/js/GameProxy.js"></script>
    <script src="app/js/GameLandingPage.js"></script>
    <script src="app/js/GameApp.js"></script>
    <script src="app/js/GameRegistration.js"></script>
    <script src="app/js/GameTranslation.js"></script>
    <script src="app/js/MainApp.js"></script>
    <script>
        window.onload = () => {
            const AppConfig = {
                'puzzleVariantId'   : '<?=$View['puzzleVariantId'];?>',
                'gameAttemptId'     : '<?=$View['gameAttemptId'];?>',
                'puzzleJsonId'      : '<?=$View['puzzleJsonId'];?>',
                'translationConfig' : <?=$View['translationConfig'];?>,
                'gameConf'          : GAME_CONF,
                'images'            : IMAGES,
            };
            const InstMainApp = new MainApp(AppConfig);
        };
    </script>
    <script type="application/json" id="<?=$View['puzzleJsonId'];?>">
        <?=$View['puzzleData'];?>
    </script>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="header-title"><?= $page->span('common.brand') ?></div>
            <div class="header-ctrl-trans"><button data-trans-value="de" class="btn ctrl-trans"><?= $page->span('common.languages.de') ?></button> | <button data-trans-value="en" class="btn ctrl-trans"><?= $page->span('common.languages.en') ?></button></div>
        </div>
    </div>
    <div id="GameLandingPage" class="container-landingpage">
        <div class="landingpage-content">
            <h2><?= $page->span('landing.title') ?></h2>
            <p>
                <?= $page->span('landing.legend') ?><br>&nbsp;<br>
                <strong><?= $page->span('landing.challenge') ?></strong>
            </p>
            <h3><?= $page->span('landing.motivation.title') ?></h3>
            <p>
                <strong><?= $page->span('landing.motivation.lead') ?></strong><br>
                <?= $page->span('landing.motivation.description') ?>
                <br>&nbsp;<br>
                <small><?= $page->span('landing.motivation.towelNote') ?></small>
                <br>&nbsp;<br>
                <strong><?= $page->span('landing.motivation.tipsLead') ?></strong><br>
                <?= $page->span('landing.motivation.tipsDescription') ?>
            </p>
            <h3><?= $page->span('landing.rules.title') ?></h3>
            <p>
                <strong><?= $page->span('landing.rules.goalTitle') ?></strong><br>
                <?= $page->htmlSpan('landing.rules.goal') ?>
            </p>
            <p>
                <strong><?= $page->span('landing.rules.iconsTitle') ?></strong><br>
                <?= $page->span('landing.rules.categoriesIntro') ?><br>&nbsp;<br>
                <?= $page->span('landing.rules.categories.color') ?><br>
                <?= $page->span('landing.rules.categories.animal') ?><br>
                <?= $page->span('landing.rules.categories.sport') ?><br>
                <?= $page->span('landing.rules.categories.country') ?><br>
                <?= $page->span('landing.rules.categories.drink') ?><br>
                <br>&nbsp;<br>
                <?= $page->span('landing.rules.assign') ?>
                <br>&nbsp;<br>
                <?= $page->span('landing.rules.replace') ?>
                <br>&nbsp;<br>
                <?= $page->span('landing.rules.remove') ?>
            </p>
            <h3><?= $page->span('landing.tips.title') ?></h3>
            <ul>
                <li><strong><?= $page->span('game.clues.group1.title') ?></strong></li>
                <li><?= $page->span('game.clues.group1.items.0') ?></li>
                <li><?= $page->span('game.clues.group1.items.1') ?></li>
                <li><?= $page->span('game.clues.group1.items.2') ?></li>
                <li><?= $page->span('game.clues.group1.items.3') ?></li>
                <li><?= $page->span('game.clues.group1.items.4') ?></li>
            </ul>
            <ul>
                <li><strong><?= $page->span('game.clues.group2.title') ?></strong></li>
                <li><?= $page->span('game.clues.group2.items.0') ?></li>
                <li><?= $page->span('game.clues.group2.items.1') ?></li>
                <li><?= $page->span('game.clues.group2.items.2') ?></li>
                <li><?= $page->span('game.clues.group2.items.3') ?></li>
                <li><?= $page->span('game.clues.group2.items.4') ?></li>
            </ul>
            <ul>
                <li><strong><?= $page->span('game.clues.group3.title') ?></strong></li>
                <li><?= $page->span('game.clues.group3.items.0') ?></li>
                <li><?= $page->span('game.clues.group3.items.1') ?></li>
                <li><?= $page->span('game.clues.group3.items.2') ?></li>
                <li><?= $page->span('game.clues.group3.items.3') ?></li>
                <li><?= $page->span('game.clues.group3.items.4') ?></li>
            </ul>
            <p><?= $page->span('landing.tips.reminder') ?></p>
            <h3><?= $page->span('landing.gameHelp.title') ?></h3>
            <p>
                <?= $page->htmlSpan('landing.gameHelp.description') ?><br>
            </p>
            <h3><?= $page->span('landing.privacy.title') ?></h3>
            <p>
                <?= $page->span('landing.privacy.description') ?>
                <a href="privacy.html"><?= $page->span('landing.privacy.link') ?></a>
            </p>
            <h3><?= $page->span('landing.ready.title') ?></h3>
            <p>
                <strong><?= $page->span('landing.ready.description') ?></strong><br>
            </p>
            <p class="footer">
                <?= $page->span('common.footer.projectDescription') ?> <a href="http://www.netcodev.de" title="http://www.netcodev.de" target="_blank">NetCoDev</a><?= $page->span('common.footer.idea') ?>
                <br>&nbsp;<br>
                <?= $page->span('common.footer.history') ?>
                <br>&nbsp;<br>
                <?= $page->span('common.footer.sourceLabel') ?><br>
                <a href="https://github.com/chrobaks/einstein" title="https://github.com/chrobaks/einstein" target="_blank">github.com/chrobaks/einstein</a>
                <br><br>
                <a href="privacy.html"><?= $page->span('common.footer.privacy') ?></a>

            </p>
        </div>
        <div class="landingpage-btn">
            <button id="btnIntroCtrl" class="btn" disabled><?= $page->span('landing.buttons.start') ?></button>
            <p id="gameInitializationError" role="alert" hidden>Das Spiel konnte nicht geladen werden. Bitte lade die Seite erneut. / The game could not be loaded. Please reload the page.</p>
        </div>
    </div>
    <div id="GameApp" class="container-game"></div>
    <div id="GameRegistration" class="container-landingpage">
        <div class="landingpage-content">
            <h2><?= $page->span('registration.title') ?></h2>
            <p>
                <strong><?= $page->span('registration.congratulations') ?></strong>
            </p>
            <h3><?= $page->span('registration.invitation') ?></h3>
                <form name="formUser" method="post">
                        <strong><?= $page->span('registration.fields.email.label') ?></strong><small> <?= $page->span('registration.fields.email.hint') ?></small><br>
                        <input name="email">
                        <br>&nbsp;<br>
                        <strong><?= $page->span('registration.fields.name.label') ?></strong><small> <?= $page->span('registration.fields.name.hint') ?></small><br>
                        <input name="name">

                </form>
                <div class="form-msg"></div>
            <p>
                <button class="btn btn-submit"><?= $page->span('registration.buttons.save') ?></button> <a href="hof.html" target="_blank" class="btn btn-hof btn-green"><?= $page->span('registration.buttons.hallOfFame') ?></a>
            </p>
            <p class="footer">
                <?= $page->span('common.footer.projectDescription') ?> <a href="http://www.netcodev.de" title="http://www.netcodev.de" target="_blank">NetCoDev</a><?= $page->span('common.footer.idea') ?>
                <br>&nbsp;<br>
                <?= $page->span('common.footer.history') ?>
                <br>&nbsp;<br>
                <?= $page->span('common.footer.sourceLabel') ?><br>
                <a href="https://github.com/chrobaks/einstein" title="https://github.com/chrobaks/einstein" target="_blank">github.com/chrobaks/einstein</a>
                <br><br>
                <a href="privacy.html"><?= $page->span('common.footer.privacy') ?></a>
            </p>
        </div>
    </div>
</body>
</html>
