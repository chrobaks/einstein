class MainApp
{
    appProxy;
    GameLandingPage;
    GameApp;
    GameRegistration;
    GameTranslation;
    imgList;
    isLoadingNewAttempt = false;

    constructor (AppConfig)
    {
        this.imgList = AppConfig.images;
        this.startButton = document.getElementById('btnIntroCtrl');
        this.initializationError = document.getElementById('gameInitializationError');
        this.startButton.disabled = true;
        this.ready = this.initialize(
            AppConfig.puzzleVariantId,
            AppConfig.gameAttemptId,
            AppConfig.puzzleJsonId,
            AppConfig.translationConfig,
            AppConfig.gameConf,
        );
    }

    async initialize (puzzleVariantId, gameAttemptId, jsonId, translationConfig, gameConfig)
    {
        try {
            this.GameTranslation = new GameTranslation(jsonId, translationConfig);
            if (!await this.GameTranslation.initialize()) {
                throw new Error('Translation data could not be initialized');
            }
            this.setPreLoad();
            this.setAppProxy();
            this.GameApp = new GameApp(
                this.GameTranslation,
                puzzleVariantId,
                gameConfig,
                this.appProxy,
                gameAttemptId,
            );
            this.GameRegistration = new GameRegistration(
                this.appProxy,
                this.GameTranslation,
                gameAttemptId,
            );
            this.GameLandingPage = new GameLandingPage(this.appProxy);
            this.startButton.disabled = false;
            return true;
        } catch (error) {
            console.error('MainAppException:: Could not initialize game', error);
            this.initializationError.hidden = false;
            return false;
        }
    }

    setPreLoad ()
    {
        GameUi.preLoadImg('image', 0, this.imgList['image']);
        GameUi.preLoadImg('items', 0, this.imgList['items']);
    }

    setAppProxy ()
    {
        this.appProxy = new GameProxy({}, {
            set: (target, key, obj) => {
                switch(key) {
                    case 'clickButtonShowGame':
                        // obj is boolean
                        GameUi.setDisplay(this.GameLandingPage.container, false);
                        GameUi.setDisplay(this.GameApp.container);
                        break;
                    case 'gameEventShowRegistration':
                        // obj is boolean
                        GameUi.setDisplay(this.GameApp.container, false);
                        GameUi.setDisplay(this.GameRegistration.container);
                        break;
                    case 'gameEventNewAttempt':
                        this.requestNewAttempt();
                        break;
                }
                return true;
            }
        });
    }

    async requestNewAttempt()
    {
        if (this.isLoadingNewAttempt) {return;}
        this.isLoadingNewAttempt = true;
        const previousPointerEvents = this.GameApp.container.style.pointerEvents;
        this.GameApp.container.style.pointerEvents = 'none';

        try {
            const response = await fetch('backend/game.php', {
                method: 'post',
                body: JSON.stringify(GameUi.formPostData({
                    act: 'newAttempt',
                    gameAttemptId: this.GameApp.gameAttemptId,
                    language: this.GameTranslation.lang,
                })),
                headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
            });
            const data = await response.json();
            if (!response.ok || data?.status !== 'success' || data?.code !== 'attemptCreated'
                || typeof data.gameAttemptId !== 'string'
                || typeof data.puzzleVariantId !== 'string') {
                throw new Error(data?.code ?? `HTTP ${response.status}`);
            }

            await this.GameTranslation.replacePuzzleTranslations(data.translations);
            this.GameApp.applyNewAttempt(data);
            this.GameRegistration.gameAttemptId = data.gameAttemptId;
            GameUi.setDisplay(this.GameRegistration.container, false);
            GameUi.setDisplay(this.GameApp.container);
        } catch (error) {
            console.error('Error loading a new puzzle attempt:', error.message);
            this.GameApp.gameProxy.setEvent('eventShowRequestError', '');
        } finally {
            this.GameApp.container.style.pointerEvents = previousPointerEvents;
            this.isLoadingNewAttempt = false;
        }
    }
}
