# Relevant Animations: інструкції для нового чату

Власний плагін WordPress: анімації для будь-яких елементів сайту. Правило
вибирає елементи селектором (клас, тег, id) і дає їм анімацію — свою для
тексту, картинок і блоків — з налаштуваннями. Автор Relevant AS,
репозиторій `Andrusi4ka/Relevant-Animations`, одна гілка `main`. Цей файл і
`docs/` не потрапляють у реліз (`export-ignore` у `.gitattributes`).

Тут — лише те, що треба пам'ятати завжди. **Рішення користувача, план
етапів і чому так — у [docs/decisions.md](docs/decisions.md).** Що в якому
релізі — changelog у `readme.txt` і `git log`.

## Як працювати з користувачем

- Відповідай українською. Інтерфейс плагіна — лише англійською.
- Питання й «чи можна…» — це обговорення. Код — лише після явного «так /
  давай / зроби». Кілька варіантів — коротко план і порада.
- Працюємо етапами (план — `docs/decisions.md`), кожен етап — після «так».
- Перед зміною коду — точка відкату (zip у `_backups` поруч із сайтом).
- На кожну нову функцію — тести в `tests/`. Перед комітом — весь PHPUnit,
  а якщо змінено сайт або адмінку — і в браузері.
- Комітить, пушить і випускати реліз — лише на прохання. Автор комітів —
  тільки `Andrii Boiko <Andrusi4ka1985@gmail.com>`, без співавторів і без
  «Generated with …».
- **Не оновлювати плагін через WordPress на сайті з робочою копією** (тека
  з `.git`): оновлення стирає теку. Копія з `.git` оновлень не отримує
  (`Relevant_Animations_Updates::is_working_copy()`) — не прибирати.

## Стандарт плагінів користувача (усі 10 пунктів)

Автор Relevant AS; `uninstall.php` прибирає все з бази; Settings з ролями
(адміністратор завжди); «What's new» після оновлення; малі файли й функції;
безпека; питання про незбережене; рядок у списку плагінів «Version | By
Relevant AS | View details | Check for updates» (тому **немає** `Plugin URI`);
оновлення з релізів GitHub; нагадати про скріншот для README.

## Не міняти без прохання

- `beacon/` — однакова тека в усіх плагінах Relevant: тут не правити.
  `beacon/config.php` не міняти. `README.md` іде в zip (маячок читає з
  нього скріншоти).
- Slug і тека `relevant-animations`, text domain, опції `relevant_animations_*`,
  можливість `relevant_animations_access`, класи CSS `rlan-` — не
  перейменовувати: сайти втратять оновлення чи налаштування.
- Права — на льоту фільтром `user_has_cap`, у ролі не записуються.
- Без бібліотек анімацій (GSAP тощо) — рішення користувача 2026-12-22;
  можливо пізніше, лише для сцен, прив'язаних до прокрутки.

## Як влаштований код

- `relevant-animations.php` — заголовок, константи, підключення, `init()`.
- `includes/class-relevant-animations-<тема>.php` — один клас на тему:
  `roles` (доступ), `menu` (меню «Animations»), `roles-page` (Settings),
  `unsaved`, `changelog`, `whats-new`, `updates`; правила: `schema` (поля,
  межі, списки анімацій — одне місце для всього), `behaviour` (як поводиться
  кожна анімація: kind enter / keep / scroll, fades, uses, старт у head), `sanitize` (очищення
  правила й селектора), `rules` (опція `relevant_animations_rules`, id =>
  правило, autoload), `actions` (admin-post: save — усі елементи редактора JSON-ом, nonce +
  доступ; `Rules::replace()`), `rules-page` (сторінка-редактор «Elements»:
  плитки + налаштування вибраного, дані для `editor.js`), `fields` і
  `pages-field` (поля форми); сайт: `frontend` (які правила тут, файли,
  конфіг, клас `rlan-js` у head), `head-css` (CSS, що ховає елементи до
  старту скрипта), `theme` (що анімує сама тема — Woodmart, WPBakery;
  правило їх пропускає або анімує все одно); форма: `preview` (прев'ю праворуч: сторінка-зразок
  `views/preview-frame.php` в iframe у розмірі пристрою, малюнки
  `assets/images/devices/`), `picker` (вибір
  кліком: сторінка сайту з `?rlan_pick=<nonce>` в iframe).
  Помічники — `includes/functions.php` (`relevant_animations_view()`,
  `…_enqueue_style()`, `…_enqueue_script()`).
- Розмітка сторінок — `views/*.php` (редактор: `editor` + `editor-elements`
  (плитки, блок «Add element» + вікно `add-modal`) + `editor-settings` (меню
  й розділи `rule-element`, `rule-animation`, `rule-timing`, `rule-start`,
  `rule-where` — картки; `rule-preview`), бічна `rule-save`; плитки й обмін
  полями з вибраним елементом — `editor.js`, перетягування плиток —
  `tiles-drag.js`, меню розділів — `sections.js`; рядок із
  `data-rlan-when` / `data-rlan-values` показує `rule-edit.js`); стилі й скрипти — `assets/`.
- Сайт: `assets/js/animate.js` + `assets/css/animate.css`, без бібліотек.
  Елемент отримує `data-rlan="<анімація>"` і змінні `--rlan-*`, потім клас
  `rlan-in`; рухи — властивості `translate` / `scale` / `rotate`, НЕ
  `transform` (не ламати transform теми). Зіграно раз — усе наше знімається,
  лишається `data-rlan-done`. Head CSS діє лише поки `html.rlan-js` без
  `rlan-ready`; селектор — у `:is()`. Нова анімація = пункт у
  `Schema::animations()` + правило в `animate.css` + рядок у
  `Behaviour::ALL`, якщо поводиться не як звичайна поява (тест
  `test_every_animation_has_a_known_behaviour`). Паралакс — окремий
  `assets/js/parallax.js` (лише де є такі правила). Зум «у рамці» —
  `scale` + `clip-path: inset(--rlan-inset)`, щоб не виходити за свій блок.
  Текст — окремий `assets/js/text.js` (ділить на слова / літери / рядки лише
  через текстові вузли й `textContent`, після анімації зливає назад).
  Прев'ю й «Try here» грають тими самими файлами через
  `window.relevantAnimations.show()` / `.clear()` (`preview.js`, `picker.js`,
  `picker-modal.js`).
  Старт ставиться без переходу (`takeStart()`), інакше елемент «їде» до старту.
- Межі: PHP-файл ≤ 400 рядків, функція ≤ 60 (`tests/test-code-size.php`).
  Одна функція — одна задача; не більше 4–5 параметрів і 3 рівнів
  вкладеності; без повторів.
- Безпека: nonce і `current_user_can` на кожну дію, екранування при
  виведенні, санітизація при збереженні; жодних завантажень файлів і
  стороннього коду. Селектор правила — лише текст для `querySelectorAll`
  на сайті, ніколи не вставляється в HTML/CSS без очищення.

## Реліз (на прохання)

1. Версія в `relevant-animations.php` (`Version:` і
   `RELEVANT_ANIMATIONS_VERSION`) та в `readme.txt` (`Stable tag:`), changelog.
2. `.pot`: `wp i18n make-pot . languages/relevant-animations.pot
   --exclude=vendor,tests,docs,beacon` (WP-CLI 2.11.0 phar, SHA-512 звірити).
3. Тег `vX.Y.Z` → workflow Release (спершу тести): zip
   `relevant-animations.zip` (JS і CSS мінімізовано) і `update.json`. Без
   `update.json` сайти оновлення не побачать.
4. Перед першим релізом — скріншот `docs/screenshot.png` і рядок
   `![…](docs/screenshot.png)` у `README.md`; нагадати користувачу.

## Тести

`tests/README.md`. База лише для тестів `relevant_animations_tests`.
На роботі: `WP_CORE_DIR=<копія ядра без wp-content> WP_TESTS_DB_HOST=MySQL-8.0
C:/OSPanel/modules/PHP-8.3/php.exe -d display_startup_errors=0 tests/vendor/bin/phpunit`
(і `PHP-7.4/php.exe`). Composer на роботі немає: `tests/vendor` скопійовано
з Relevant Slider (у git не йде).
