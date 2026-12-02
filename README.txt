LUMERA — PHP + MySQL учебный проект

УСТАНОВКА В XAMPP
1. Скопируйте папку site в C:\xampp\htdocs\lumera (чтобы index.php лежал в htdocs/lumera/index.php).
2. Запустите Apache и MySQL в XAMPP Control Panel.
3. Откройте http://localhost/phpmyadmin, выберите Import и загрузите database.sql.
4. Откройте http://localhost/lumera/
5. Зарегистрируйте пользователя на register.php. Чтобы сделать его администратором, в phpMyAdmin выполните: UPDATE users SET role='admin' WHERE email='ваш-email@example.com';
6. Войдите в аккаунт. Админ-панель доступна по /admin.php только пользователю с ролью admin.

ФУНКЦИИ
Главная с исходным дизайном и изображениями; каталог, фильтрация и карточки туров; регистрация/вход/выход; личный кабинет; избранное; демонстрационные заявки без оплаты; админ-панель заявок и список пользователей; новости; отзывы с модерацией (в базе); контакты; JSON AJAX поиск; XML/XSLT пример.

ПОДКЛЮЧЕНИЕ БД
По умолчанию: localhost, база lumera, пользователь root, пустой пароль — стандартные настройки XAMPP. При необходимости измените параметры в includes/bootstrap.php.

БЕЗОПАСНОСТЬ
PDO prepared statements, password_hash/password_verify, CSRF-токены, проверка роли администратора, экранирование HTML. Платежей нет.
