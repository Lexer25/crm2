https://kohana.top/3.3/guide/kohana/files
Это модуль для  работы с бюро пропусков.
Содержимое этой папке равносильно включению файлов папки template в папку 


для включения модуля в файле C:\xampp\htdocs\citycrm\application\bootstrap.php
надо разрешить подключение этого модуля строкой
	'Passoffice' => MODPATH . 'Passoffice', // подключение модуля Passoffice
	
Исп. Бухаров А.В.
23.06.2024

Вер. 4.6.3
15.11.2026
[*]
Bootstrap
Отключен профайлер.
Уровень логирования задан как info
В файлах некоторые add(Log::DEBUG заменены на add(Log::INFO


логирование сделано только на уроверь INFO.
[+]

Добавлены индексы в базу данных:
CREATE INDEX IX_GUESTORDER_GUEST ON GUESTORDER (ID_GUEST, ID_GUESTORDER);  -- MAX() и «последняя заявка»
CREATE INDEX IX_GUESTORDER_BURO  ON GUESTORDER (ID_BURO);
CREATE INDEX IX_GUESTORDER_TIME  ON GUESTORDER (TIMEORDER);
CREATE INDEX IX_GUESTORDER_PLAN  ON GUESTORDER (TIMEPLAN);
CREATE INDEX IX_CARD_PEP         ON CARD (ID_PEP);
CREATE INDEX IX_CARD_CARD        ON CARD (ID_CARD);
CREATE INDEX IX_PEOPLE_NUMDOC    ON PEOPLE (NUMDOC);        -- isDocumentUnique, поиск по документу
CREATE INDEX IX_PEOPLE_LOGIN     ON PEOPLE (LOGIN);         -- авторизация
CREATE INDEX IX_EVENTS_ESS1      ON EVENTS (ESS1, ID_EVENT);
CREATE INDEX IX_EVENTS_PEP       ON EVENTS (ID_PEP, ID_EVENT);
CREATE INDEX IX_ORG_PARENT       ON ORGANIZATION (ID_PARENT);
CREATE INDEX IX_SSACCESSUSER_PEP ON SS_ACCESSUSER (ID_PEP);

[-]

