# TwixserRP launcher: серверная часть и что нужно для игры

## Файлы на сервере (папка twixser/ на вашем домене)
- servers.json — список серверов БЕЗ ip и порта (id, name, online, max, status, color).
- news.json — новости: title, image, url.
- version.json — версия лаунчера: versionCode (целое), versionName, apkUrl, changelog.
- launch.php — отдаёт ip и порт ТОЛЬКО для одного id и только если status = online.

Важно: всё, что лаунчер скачивает, можно посмотреть. launch.php скрывает адреса от
списка, но не защищает от перебора id. Для защиты нужен токен или отдельный сервис.

## В приложении
- Адреса задаются в app/src/main/java/com/blackrussia/launcher/config/AppConfig.java.
- Сменить BASE_URL на свой домен (нужен https).
- Версия приложения: app/build.gradle, versionCode и versionName. Должна совпадать
  с версией в version.json, иначе обновление будет предлагаться постоянно.

## Что нужно для запуска игры (что сделано)
1. Лаунчер берёт список серверов из servers.json — сделано.
2. Игрок выбирает сервер (диалог ServerPicker) — сделано.
3. Лаунчер запрашивает launch.php?id=... и получает ip и порт — сделано.
4. Лаунчер пишет в /storage/emulated/0/BlackRussia/SAMP/settings.ini:
   [client] name = <ник>, last_server = <ip>:<порт> — сделано.
   Путь и ключ last_server найдены в libsamp.so (строки %sSAMP/settings.ini и last_server).
5. Запуск GTASA — сделано.

Чего нет и что проверить на устройстве:
- Точная секция для last_server (сейчас [client]). Если игра не подхватывает сервер,
  проверьте, в какой секции она ищет ключ, и поправьте GameLauncher.writeSettings.
- Наличие папки игры (cache/, mod/) на устройстве — лаунчер её не создаёт.
- Проверка обновления работает только при versionCode на сервере больше текущего.

## Что ещё в проекте и требует внимания
- SplashActivity по-прежнему обращается к чужому адресу http://vbd.fdv.dd/ (старые новости
  Retrofit). Замените на AppConfig или удалите.
- ForumFragment открывает https://forum-blackrussiab.tk/ — это чужой ресурс, замените на свой.
- Экран профиля (ник, уровень) пока не выведен отдельным блоком в layout — есть класс
  Profile с getNick() и getSelectedServerId(). Блок нужно добавить в activity_main.xml.
