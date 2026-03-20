<?php
/**
 * OCBox Sitemap - Russian Language
 */

// Heading
$_['heading_title']          = 'OCBox Sitemap';
$_['text_home']              = 'Главная';

// Text
$_['text_extension']         = 'Модули';
$_['text_success']           = 'Настройки сохранены!';
$_['text_edit']              = 'Настройки OCBox Sitemap';
$_['text_enabled']           = 'Включено';
$_['text_disabled']          = 'Отключено';
$_['text_yes']               = 'Да';
$_['text_no']                = 'Нет';
$_['text_open']                = 'Открыть';

// Changefreq
$_['text_always']            = 'Постоянно';
$_['text_hourly']            = 'Ежечасно';
$_['text_daily']             = 'Ежедневно';
$_['text_weekly']            = 'Еженедельно';
$_['text_monthly']           = 'Ежемесячно';
$_['text_yearly']            = 'Ежегодно';
$_['text_never']             = 'Никогда';

// Tabs
$_['tab_general']            = 'Общие';
$_['tab_entities']           = 'Типы URL';
$_['tab_home']               = 'Главная';
$_['tab_products']           = 'Товары';
$_['tab_categories']         = 'Категории';
$_['tab_information']        = 'Информация';
$_['tab_manufacturers']      = 'Производители';
$_['tab_blog']               = 'Блог';
$_['tab_hreflang']           = 'Hreflang';
$_['tab_cron']               = 'Cron';
$_['tab_exclude']            = 'Исключения';
$_['tab_stats']              = 'Статистика';

// Entity table
$_['text_entity']            = 'Сущность';
$_['text_extra']             = 'Дополнительно';

// Entry
$_['entry_status']           = 'Статус';
$_['entry_priority']         = 'Приоритет';
$_['entry_changefreq']       = 'Частота обновления';
$_['entry_images']           = 'Включать изображения';
$_['entry_image_width']      = 'Ширина изображения';
$_['entry_image_height']     = 'Высота изображения';
$_['entry_hreflang_status']  = 'Включить hreflang';
$_['entry_hreflang_default'] = 'Язык по умолчанию (x-default)';
$_['entry_max_urls']         = 'Максимум URL на файл';
$_['entry_sitemap_url']      = 'Sitemap URL';
$_['entry_exclude_products'] = 'Исключить товары';
$_['entry_exclude_categories'] = 'Исключить категории';
$_['entry_exclude_informations'] = 'Исключить страницы';
$_['entry_exclude_manufacturers'] = 'Исключить производителей';

// Help
$_['help_priority']          = 'Приоритет страницы от 0.0 до 1.0. Большее значение = более важная страница для поисковика.';
$_['help_changefreq']        = 'Как часто обновляется контент. Это подсказка для поисковиков, а не гарантия.';
$_['help_images']            = 'Добавлять изображения в sitemap для индексации в Google Images.';
$_['help_image_size']        = 'Размеры изображений для sitemap. 0 = авто (наибольшие из настроек темы: popup).';
$_['help_hreflang']          = 'Добавлять alternate ссылки для разных языковых версий страниц.';
$_['help_hreflang_default']  = 'Язык для x-default (показывается пользователям без определенного языка).';
$_['help_max_urls']          = 'Максимум 50000 URL на файл согласно стандарту. При превышении будет создан sitemap index.';

// Button
$_['button_save']            = 'Сохранить';
$_['button_cancel']          = 'Отмена';
$_['button_generate']        = 'Сгенерировать Sitemap';
$_['button_warmup']          = 'Прогреть кеш';

// Stats
$_['text_total_urls']        = 'Всего URL';
$_['text_last_generated']    = 'Последняя генерация';
$_['text_sitemap_files']     = 'Файлы Sitemap';
$_['text_sitemap_static']    = 'Статический Sitemap';
$_['text_sitemap_dynamic']   = 'Динамический Sitemap';
$_['text_file']              = 'файл';
$_['text_route']             = 'роут';
$_['text_never_generated']   = 'Еще не генерировался';
$_['text_generate_success']  = 'Sitemap успешно сгенерирован! Всего URL: %d, Файлов: %d';
$_['text_warmup_success']    = 'Кеш изображений прогрет! Закешировано: %d из %d';

// SEO Engine
$_['text_seo_engine']           = 'SEO Движок';
$_['text_seo_languages']        = 'Настроенные языки';
$_['text_supported_languages']  = 'Поддерживаемые языки';
$_['text_seolang_detected']     = 'SEOLang (Langmark) обнаружен!';
$_['text_seolang_detected_desc'] = 'Модуль автоматически генерирует hreflang ссылки на основе настроек языков.';
$_['text_seopro_detected']      = 'ocStore SEO Pro обнаружен!';
$_['text_seopro_detected_desc'] = 'Модуль автоматически генерирует hreflang ссылки с языковыми префиксами (ua/, ru/).';
$_['text_exclude_coming_soon']  = 'Функция исключения будет доступна в следующей версии модуля.';

// Home & Blog
$_['text_home_info']            = 'Главная страница всегда добавляется первой в sitemap с наивысшим приоритетом.';
$_['text_blog_detected']        = 'Блог ocStore обнаружен! Статьи и категории блога будут добавлены в sitemap.';
$_['text_platform']             = 'Платформа';
$_['text_blog_status']          = 'Блог';
$_['text_blog_available']       = 'Доступен';
$_['text_blog_not_available']   = 'Не установлен';

// Cron
$_['text_cron_constructor']     = 'Конструктор Cron команды';
$_['text_cron_token']           = 'Токен безопасности';
$_['text_generate_token']       = 'Сгенерировать новый токен';
$_['text_cron_command']         = 'Cron команда';
$_['text_copy']                 = 'Копировать';
$_['text_cron_help']            = 'Скопируйте команду и выполните в SSH терминале';
$_['text_cron_instruction_title'] = 'Как настроить автоматическую генерацию';
$_['text_cron_instruction_desc'] = 'Скопируйте нужную команду ниже и выполните её в SSH терминале вашего сервера. Команда "Добавить" добавит задачу в crontab, команда "Удалить" - удалит её.';
$_['text_cron_add_label']       = 'Команда для ДОБАВЛЕНИЯ в cron (скопировать → выполнить в SSH)';
$_['text_cron_remove_label']    = 'Команда для УДАЛЕНИЯ из cron (скопировать → выполнить в SSH)';
$_['text_cron_manage']          = 'Управление Cron';
$_['text_cron_add']             = 'Добавить в Cron';
$_['text_cron_remove']          = 'Удалить из Cron';
$_['text_copied']               = 'Скопировано';
$_['text_loading']              = 'Загрузка...';
$_['text_generating']           = 'Генерация Sitemap';
$_['text_step_init']            = 'Инициализация...';
$_['text_step_home']            = 'Обработка главной страницы...';
$_['text_step_products']        = 'Обработка товаров: %d / %d';
$_['text_step_categories']      = 'Обработка категорий...';
$_['text_step_information']     = 'Обработка информационных страниц...';
$_['text_step_manufacturers']   = 'Обработка производителей...';
$_['text_step_blog']            = 'Обработка блога...';
$_['text_no_sitemap']           = 'Sitemap не сгенерирован';
$_['text_click_generate']       = 'Нажмите "Генерировать" для создания';
$_['text_cron_add_instruction'] = 'Команда скопирована! Выполните её в SSH терминале для добавления в crontab.';
$_['text_cron_remove_instruction'] = 'Команда скопирована! Выполните её в SSH терминале для удаления из crontab.';
$_['text_cron_schedule']        = 'Расписание';
$_['text_schedule_daily']       = 'Ежедневно';
$_['text_schedule_weekly']      = 'Еженедельно';
$_['text_schedule_6hours']      = 'Каждые 6 часов';
$_['text_schedule_12hours']     = 'Каждые 12 часов';
$_['text_schedule_custom']      = 'Свой';
$_['text_sunday']               = 'Воскресенье';
$_['text_cron_actions']         = 'Действия при запуске';
$_['text_cron_generate']        = 'Генерировать sitemap';
$_['text_cron_audit']           = 'Аудит URL';
$_['text_cron_ping']            = 'Пинг поисковиков';
$_['text_ping_settings']        = 'Настройки пинга';
$_['text_indexnow_placeholder'] = 'API ключ IndexNow (опционально)';
$_['text_indexnow_help']        = 'IndexNow работает с Bing, Seznam и другими. Получите ключ на indexnow.org';
$_['text_cron_history']         = 'История запусков';
$_['text_date']                 = 'Дата';
$_['text_action']               = 'Действие';
$_['text_status']               = 'Статус';
$_['text_time']                 = 'Время';
$_['text_success']              = 'Успешно';
$_['text_error']                = 'Ошибка';
$_['text_no_cron_history']      = 'История запусков пуста';

// Warmup
$_['text_cron_warmup']          = 'Прогрев кеша изображений';
$_['text_warmup_settings']      = 'Настройки прогрева';
$_['text_warmup_batch']         = 'Размер пакета';
$_['text_warmup_timeout']       = 'Таймаут запроса';
$_['text_warmup_help']          = 'Прогрев кеша генерирует превью изображений для быстрого отображения в поисковых системах';
$_['text_last_warmup']          = 'Последний прогрев';
$_['text_images_cached']        = 'Изображений закешировано';

// Cron Status
$_['text_cron_status']          = 'Статус Cron';
$_['text_exec_status']          = 'Функция exec()';
$_['text_cron_installed']       = 'Cron задание';
$_['text_last_run']             = 'Последний запуск';
$_['text_cron_run_now']         = 'Запустить сейчас';
$_['text_refresh']              = 'Обновить';
$_['text_available']            = 'Доступна';
$_['text_not_available']        = 'Недоступна';
$_['text_installed']            = 'Установлено';
$_['text_not_installed']        = 'Не установлено';
$_['text_never']                = 'Никогда';
$_['text_cron_installed_msg']   = 'Cron задание успешно установлено';
$_['text_cron_removed']         = 'Cron задание успешно удалено';
$_['text_cron_remove_confirm']  = 'Вы уверены, что хотите удалить cron задание?';
$_['text_cron_executed']        = 'Cron успешно выполнен';

// Help Tab
$_['tab_help']                  = 'Справка';
$_['text_help_title']           = 'Руководство пользователя';
$_['text_help_quickstart']      = 'Быстрый старт';
$_['text_help_step1']           = 'Включите модуль и настройте параметры сущностей (Товары, Категории и др.)';
$_['text_help_step2']           = 'Нажмите кнопку "Сгенерировать Sitemap" для создания sitemap.xml';
$_['text_help_step3']           = 'Добавьте URL sitemap в Google Search Console и другие поисковые системы';
$_['text_help_step4']           = 'Настройте CRON для автоматического обновления (рекомендуется: ежедневно)';
$_['text_help_features']        = 'Ключевые возможности';
$_['text_help_feature_cron']    = 'Фоновая генерация';
$_['text_help_feature_cron_desc'] = 'Генерация sitemap через CRON без замедления магазина';
$_['text_help_feature_chunks']  = 'Автоматические чанки';
$_['text_help_feature_chunks_desc'] = 'Автоматическое разбиение на файлы по 50 000 URL для больших магазинов';
$_['text_help_feature_hreflang'] = 'Hreflang поддержка';
$_['text_help_feature_hreflang_desc'] = 'Мультиязычные alternate ссылки согласно стандартам Google';
$_['text_help_feature_images']  = 'Google Images';
$_['text_help_feature_images_desc'] = 'Включение изображений товаров для индексации в Google Images';
$_['text_help_feature_seo']     = 'SEO совместимость';
$_['text_help_feature_seo_desc'] = 'Работает с SEO Pro, SEOLang (Langmark) и стандартными URL OpenCart';
$_['text_help_urls']            = 'URL карты сайта';
$_['text_help_static_file']     = 'Статический файл';
$_['text_help_dynamic_route']   = 'Динамический route';
$_['text_help_urls_hint']       = 'Для поисковых систем используйте URL статического файла. Динамический route генерирует sitemap на лету если файл отсутствует.';
$_['text_about']                = 'О модуле';
$_['text_support']              = 'Поддержка';
$_['text_support_desc']         = 'Вопросы или предложения? Свяжитесь с нами через Telegram или OpenCart Forum.';

// FAQ
$_['text_faq_title']            = 'Часто задаваемые вопросы (FAQ)';
$_['text_faq_q1']               = 'Почему sitemap пустой (0 URL)?';
$_['text_faq_a1']               = 'Проверьте что модуль включен (Статус = Включено) и хотя бы одна сущность активна (Товары, Категории и т.д.). Также проверьте что в магазине есть активные товары/категории.';
$_['text_faq_q2']               = 'Как работает CRON генерация?';
$_['text_faq_a2']               = 'CRON запускает CLI скрипт cli/oc_box_sitemap.php который генерирует sitemap в фоновом режиме. Это не нагружает сайт во время работы посетителей. Рекомендуем настроить ежедневную генерацию в 03:00.';
$_['text_faq_q3']               = 'Поддерживается ли многоязычность?';
$_['text_faq_a3']               = 'Да! Модуль поддерживает hreflang для многоязычных магазинов. Включите опцию "Hreflang" и выберите язык по умолчанию (x-default). Работает с SEO Pro, SEOLang и стандартными URL.';
$_['text_faq_q4']               = 'Сколько URL может содержать sitemap?';
$_['text_faq_a4']               = 'Стандарт Google ограничивает 50 000 URL на файл. Модуль автоматически разбивает большие sitemap на части (sitemap-1.xml, sitemap-2.xml...) и создает sitemap-index.xml.';
$_['text_faq_q5']               = 'Как проверить sitemap в Google?';
$_['text_faq_a5']               = 'Добавьте URL sitemap.xml в Google Search Console (Индексирование → Файлы Sitemap). Google проверит файл и покажет статистику индексации.';

// Error
$_['error_permission']          = 'У вас нет прав для редактирования этого модуля!';
$_['error_generate']            = 'Ошибка при генерации sitemap!';
$_['error_exec_disabled']       = 'Функция exec() отключена на этом сервере';
$_['error_cron_token_empty']    = 'Токен cron пустой. Сначала сгенерируйте его и сохраните настройки.';
$_['error_cron_install_failed'] = 'Не удалось установить cron задание';
$_['error_cron_remove_failed']  = 'Не удалось удалить cron задание';
$_['error_cron_not_found']      = 'Cron задание не найдено';
$_['error_cron_file_not_found'] = 'Файл cron не найден: %s';
$_['error_cron_exec_failed']    = 'Ошибка выполнения cron (код %s): %s';
