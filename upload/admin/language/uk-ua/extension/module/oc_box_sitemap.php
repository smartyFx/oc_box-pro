<?php
/**
 * OCBox Sitemap - Ukrainian Language
 */

// Heading
$_['heading_title']          = 'OCBox Sitemap';
$_['text_home']              = 'Головна';

// Text
$_['text_extension']         = 'Модулі';
$_['text_success']           = 'Налаштування збережено!';
$_['text_edit']              = 'Налаштування OCBox Sitemap';
$_['text_enabled']           = 'Увімкнено';
$_['text_disabled']          = 'Вимкнено';
$_['text_yes']               = 'Так';
$_['text_no']                = 'Ні';
$_['text_open']                = 'Відкрити';

// Changefreq
$_['text_always']            = 'Постійно';
$_['text_hourly']            = 'Щогодини';
$_['text_daily']             = 'Щодня';
$_['text_weekly']            = 'Щотижня';
$_['text_monthly']           = 'Щомісяця';
$_['text_yearly']            = 'Щороку';
$_['text_never']             = 'Ніколи';

// Tabs
$_['tab_general']            = 'Загальні';
$_['tab_entities']           = 'Типи URL';
$_['tab_home']               = 'Головна';
$_['tab_products']           = 'Товари';
$_['tab_categories']         = 'Категорії';
$_['tab_information']        = 'Інформація';
$_['tab_manufacturers']      = 'Виробники';
$_['tab_blog']               = 'Блог';
$_['tab_hreflang']           = 'Hreflang';
$_['tab_cron']               = 'Cron';
$_['tab_exclude']            = 'Виключення';
$_['tab_stats']              = 'Статистика';

// Entity table
$_['text_entity']            = 'Сутність';
$_['text_extra']             = 'Додатково';

// Entry
$_['entry_status']           = 'Статус';
$_['entry_priority']         = 'Пріоритет';
$_['entry_changefreq']       = 'Частота оновлення';
$_['entry_images']           = 'Включати зображення';
$_['entry_image_width']      = 'Ширина зображення';
$_['entry_image_height']     = 'Висота зображення';
$_['entry_hreflang_status']  = 'Увімкнути hreflang';
$_['entry_hreflang_default'] = 'Мова за замовчуванням (x-default)';
$_['entry_max_urls']         = 'Максимум URL на файл';
$_['entry_sitemap_url']      = 'Sitemap URL';
$_['entry_exclude_products'] = 'Виключити товари';
$_['entry_exclude_categories'] = 'Виключити категорії';
$_['entry_exclude_informations'] = 'Виключити сторінки';
$_['entry_exclude_manufacturers'] = 'Виключити виробників';

// Help
$_['help_priority']          = 'Пріоритет сторінки від 0.0 до 1.0. Вища цифра = більш важлива сторінка для пошуковика.';
$_['help_changefreq']        = 'Як часто оновлюється контент. Це підказка для пошуковиків, а не гарантія.';
$_['help_images']            = 'Додавати зображення в sitemap для індексації в Google Images.';
$_['help_image_size']        = 'Розміри зображень для sitemap. 0 = авто (найбільші з налаштувань теми: popup).';
$_['help_hreflang']          = 'Додавати alternate посилання для різних мовних версій сторінок.';
$_['help_hreflang_default']  = 'Мова для x-default (показується користувачам без визначеної мови).';
$_['help_max_urls']          = 'Максимум 50000 URL на файл згідно стандарту. При перевищенні буде створено sitemap index.';

// Button
$_['button_save']            = 'Зберегти';
$_['button_cancel']          = 'Скасувати';
$_['button_generate']        = 'Згенерувати Sitemap';
$_['button_warmup']          = 'Прогріти кеш';

// Stats
$_['text_total_urls']        = 'Всього URL';
$_['text_last_generated']    = 'Остання генерація';
$_['text_sitemap_files']     = 'Файли Sitemap';
$_['text_sitemap_static']    = 'Статичний Sitemap';
$_['text_sitemap_dynamic']   = 'Динамічний Sitemap';
$_['text_file']              = 'файл';
$_['text_route']             = 'роут';
$_['text_never_generated']   = 'Ще не генерувалося';
$_['text_generate_success']  = 'Sitemap успішно згенеровано! Всього URL: %d, Файлів: %d';
$_['text_warmup_success']    = 'Кеш зображень прогріто! Закешовано: %d з %d';

// SEO Engine
$_['text_seo_engine']           = 'SEO Движок';
$_['text_seo_languages']        = 'Налаштовані мови';
$_['text_supported_languages']  = 'Підтримувані мови';
$_['text_seolang_detected']     = 'SEOLang (Langmark) виявлено!';
$_['text_seolang_detected_desc'] = 'Модуль автоматично генерує hreflang посилання на основі налаштувань мов.';
$_['text_seopro_detected']      = 'ocStore SEO Pro виявлено!';
$_['text_seopro_detected_desc'] = 'Модуль автоматично генерує hreflang посилання з мовними префіксами (ua/, ru/).';
$_['text_exclude_coming_soon']  = 'Функція виключення буде доступна в наступній версії модуля.';

// Home & Blog
$_['text_home_info']            = 'Головна сторінка завжди додається першою в sitemap з найвищим пріоритетом.';
$_['text_blog_detected']        = 'Блог ocStore виявлено! Статті та категорії блогу будуть додані до sitemap.';
$_['text_platform']             = 'Платформа';
$_['text_blog_status']          = 'Блог';
$_['text_blog_available']       = 'Доступний';
$_['text_blog_not_available']   = 'Не встановлено';

// Cron
$_['text_cron_constructor']     = 'Конструктор Cron команди';
$_['text_cron_token']           = 'Токен безпеки';
$_['text_generate_token']       = 'Згенерувати новий токен';
$_['text_cron_command']         = 'Cron команда';
$_['text_copy']                 = 'Копіювати';
$_['text_cron_help']            = 'Скопіюйте команду та виконайте в SSH терміналі';
$_['text_cron_instruction_title'] = 'Як налаштувати автоматичну генерацію';
$_['text_cron_instruction_desc'] = 'Скопіюйте потрібну команду нижче та виконайте її в SSH терміналі вашого сервера. Команда "Додати" додасть задачу в crontab, команда "Видалити" - видалить її.';
$_['text_cron_add_label']       = 'Команда для ДОДАВАННЯ в cron (скопіювати → виконати в SSH)';
$_['text_cron_remove_label']    = 'Команда для ВИДАЛЕННЯ з cron (скопіювати → виконати в SSH)';
$_['text_cron_manage']          = 'Керування Cron';
$_['text_cron_add']             = 'Додати в Cron';
$_['text_cron_remove']          = 'Видалити з Cron';
$_['text_copied']               = 'Скопійовано';
$_['text_loading']              = 'Завантаження...';
$_['text_generating']           = 'Генерація Sitemap';
$_['text_step_init']            = 'Ініціалізація...';
$_['text_step_home']            = 'Обробка головної сторінки...';
$_['text_step_products']        = 'Обробка товарів: %d / %d';
$_['text_step_categories']      = 'Обробка категорій...';
$_['text_step_information']     = 'Обробка інформаційних сторінок...';
$_['text_step_manufacturers']   = 'Обробка виробників...';
$_['text_step_blog']            = 'Обробка блогу...';
$_['text_no_sitemap']           = 'Sitemap не згенеровано';
$_['text_click_generate']       = 'Натисніть "Генерувати" для створення';
$_['text_cron_add_instruction'] = 'Команду скопійовано! Виконайте її в SSH терміналі для додавання в crontab.';
$_['text_cron_remove_instruction'] = 'Команду скопійовано! Виконайте її в SSH терміналі для видалення з crontab.';
$_['text_cron_schedule']        = 'Розклад';
$_['text_schedule_daily']       = 'Щодня';
$_['text_schedule_weekly']      = 'Щотижня';
$_['text_schedule_6hours']      = 'Кожні 6 годин';
$_['text_schedule_12hours']     = 'Кожні 12 годин';
$_['text_schedule_custom']      = 'Власний';
$_['text_sunday']               = 'Неділя';
$_['text_cron_actions']         = 'Дії при запуску';
$_['text_cron_generate']        = 'Генерувати sitemap';
$_['text_cron_audit']           = 'Аудит URL';
$_['text_cron_ping']            = 'Пінг пошуковиків';
$_['text_ping_settings']        = 'Налаштування пінгу';
$_['text_indexnow_placeholder'] = 'API ключ IndexNow (опціонально)';
$_['text_indexnow_help']        = 'IndexNow працює з Bing, Seznam та іншими. Отримайте ключ на indexnow.org';
$_['text_cron_history']         = 'Історія запусків';
$_['text_date']                 = 'Дата';
$_['text_action']               = 'Дія';
$_['text_status']               = 'Статус';
$_['text_time']                 = 'Час';
$_['text_success']              = 'Успішно';
$_['text_error']                = 'Помилка';
$_['text_no_cron_history']      = 'Історія запусків порожня';

// Warmup
$_['text_cron_warmup']          = 'Прогрів кешу зображень';
$_['text_warmup_settings']      = 'Налаштування прогріву';
$_['text_warmup_batch']         = 'Розмір пакету';
$_['text_warmup_timeout']       = 'Таймаут запиту';
$_['text_warmup_help']          = 'Прогрів кешу генерує превʼю зображень для швидкого відображення в пошукових системах';
$_['text_last_warmup']          = 'Останній прогрів';
$_['text_images_cached']        = 'Зображень закешовано';

// Cron Status
$_['text_cron_status']          = 'Статус Cron';
$_['text_exec_status']          = 'Функція exec()';
$_['text_cron_installed']       = 'Cron завдання';
$_['text_last_run']             = 'Останній запуск';
$_['text_cron_run_now']         = 'Запустити зараз';
$_['text_refresh']              = 'Оновити';
$_['text_available']            = 'Доступна';
$_['text_not_available']        = 'Недоступна';
$_['text_installed']            = 'Встановлено';
$_['text_not_installed']        = 'Не встановлено';
$_['text_never']                = 'Ніколи';
$_['text_cron_installed_msg']   = 'Cron завдання успішно встановлено';
$_['text_cron_removed']         = 'Cron завдання успішно видалено';
$_['text_cron_remove_confirm']  = 'Ви впевнені, що хочете видалити cron завдання?';
$_['text_cron_executed']        = 'Cron успішно виконано';

// Help Tab
$_['tab_help']                  = 'Довідка';
$_['text_help_title']           = 'Інструкція користувача';
$_['text_help_quickstart']      = 'Швидкий старт';
$_['text_help_step1']           = 'Увімкніть модуль і налаштуйте параметри сутностей (Товари, Категорії та ін.)';
$_['text_help_step2']           = 'Натисніть кнопку "Згенерувати Sitemap" для створення sitemap.xml';
$_['text_help_step3']           = 'Додайте URL sitemap в Google Search Console та інші пошукові системи';
$_['text_help_step4']           = 'Налаштуйте CRON для автоматичного оновлення (рекомендовано: щодня)';
$_['text_help_features']        = 'Ключові можливості';
$_['text_help_feature_cron']    = 'Фонова генерація';
$_['text_help_feature_cron_desc'] = 'Генерація sitemap через CRON без гальмування магазину';
$_['text_help_feature_chunks']  = 'Автоматичні чанки';
$_['text_help_feature_chunks_desc'] = 'Автоматичний поділ на файли по 50 000 URL для великих магазинів';
$_['text_help_feature_hreflang'] = 'Hreflang підтримка';
$_['text_help_feature_hreflang_desc'] = 'Мультимовні alternate посилання згідно стандартів Google';
$_['text_help_feature_images']  = 'Google Images';
$_['text_help_feature_images_desc'] = 'Включення зображень товарів для індексації в Google Images';
$_['text_help_feature_seo']     = 'SEO сумісність';
$_['text_help_feature_seo_desc'] = 'Працює з SEO Pro, SEOLang (Langmark) та стандартними URL OpenCart';
$_['text_help_urls']            = 'URL карти сайту';
$_['text_help_static_file']     = 'Статичний файл';
$_['text_help_dynamic_route']   = 'Динамічний route';
$_['text_help_urls_hint']       = 'Для пошукових систем використовуйте URL статичного файлу. Динамічний route генерує sitemap на льоту якщо файл відсутній.';
$_['text_about']                = 'Про модуль';
$_['text_support']              = 'Підтримка';
$_['text_support_desc']         = 'Питання чи пропозиції? Зв\'яжіться з нами через Telegram або OpenCart Forum.';

// FAQ
$_['text_faq_title']            = 'Часті питання (FAQ)';
$_['text_faq_q1']               = 'Чому sitemap порожній (0 URL)?';
$_['text_faq_a1']               = 'Перевірте що модуль увімкнено (Статус = Увімкнено) і хоча б одна сутність активна (Товари, Категорії тощо). Також перевірте що в магазині є активні товари/категорії.';
$_['text_faq_q2']               = 'Як працює CRON генерація?';
$_['text_faq_a2']               = 'CRON запускає CLI скрипт cli/oc_box_sitemap.php який генерує sitemap у фоновому режимі. Це не навантажує сайт під час роботи відвідувачів. Рекомендуємо налаштувати щоденну генерацію о 03:00.';
$_['text_faq_q3']               = 'Чи підтримується багатомовність?';
$_['text_faq_a3']               = 'Так! Модуль підтримує hreflang для багатомовних магазинів. Увімкніть опцію "Hreflang" та оберіть мову за замовчуванням (x-default). Працює з SEO Pro, SEOLang та стандартними URL.';
$_['text_faq_q4']               = 'Скільки URL може містити sitemap?';
$_['text_faq_a4']               = 'Стандарт Google обмежує 50 000 URL на файл. Модуль автоматично розбиває великі sitemap на частини (sitemap-1.xml, sitemap-2.xml...) і створює sitemap-index.xml.';
$_['text_faq_q5']               = 'Як перевірити sitemap в Google?';
$_['text_faq_a5']               = 'Додайте URL sitemap.xml в Google Search Console (Індексування → Файли Sitemap). Google перевірить файл і покаже статистику індексації.';

// Error
$_['error_permission']          = 'У вас немає прав для редагування цього модуля!';
$_['error_generate']            = 'Помилка при генерації sitemap!';
$_['error_exec_disabled']       = 'Функція exec() вимкнена на цьому сервері';
$_['error_cron_token_empty']    = 'Токен cron порожній. Спочатку згенеруйте його та збережіть налаштування.';
$_['error_cron_install_failed'] = 'Не вдалося встановити cron завдання';
$_['error_cron_remove_failed']  = 'Не вдалося видалити cron завдання';
$_['error_cron_not_found']      = 'Cron завдання не знайдено';
$_['error_cron_file_not_found'] = 'Файл cron не знайдено: %s';
$_['error_cron_exec_failed']    = 'Помилка виконання cron (код %s): %s';
