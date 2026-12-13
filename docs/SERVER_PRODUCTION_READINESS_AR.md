# تجهيز سيرفر Cashier للإنتاج والحمل العالي

هذا الملف هو قائمة التنفيذ المطلوبة لتشغيل النظام كمنصة Multi-Tenant تستقبل طلبات كثيرة ومتزامنة، وتشغّل مزامنة Cloud/Edge والتنبيهات الفورية بأمان.

## 1. الشكل المطلوب للبنية

الحد الأدنى المقبول للإنتاج:

- خادم تطبيق Laravel/Nginx/PHP-FPM واحد، مع إمكانية إضافة خوادم تطبيق أخرى خلف Load Balancer.
- MySQL 8 على خادم منفصل وقرص NVMe، أو خدمة MySQL مُدارة.
- Redis دائم ومخصص للـQueue والـCache والـSessions وReverb Scaling.
- Supervisor يدير Queue Workers وScheduler وReverb ويعيد تشغيلهم تلقائيًا.
- HTTPS/WSS بشهادة TLS صالحة، ولا يتم فتح MySQL أو Redis للعامة.
- نسخ احتياطي مشفر لقواعد البيانات واختبار الاستعادة دوريًا.

لبداية إنتاج جادة، التوصية هي:

| الجزء | مواصفات بداية مقترحة |
|---|---|
| Application | 8 vCPU، ذاكرة 16 GB، قرص NVMe |
| MySQL | 8 vCPU، ذاكرة 32 GB، قرص NVMe سريع |
| Redis | 2 vCPU، ذاكرة 4 GB مع Persistence |
| الشبكة | اتصال داخلي سريع بين Application وMySQL وRedis |

إذا كانت كل الخدمات على جهاز واحد مؤقتًا، يفضّل ألا يقل عن 16 vCPU و32 GB RAM وNVMe. هذه نقطة بداية وليست ضمان سعة؛ الرقم النهائي يعتمد على اختبار حمل مماثل لحجم البيانات والإضافات الفعلية.

## 2. البرامج والخدمات المطلوبة

- Linux حديث مدعوم، ويفضل Ubuntu LTS.
- Nginx.
- PHP 8.3 أو الإصدار المطابق لصورة الإنتاج، مع `php-fpm`, `php-cli`, `php-mysql`, `php-redis`, `php-mbstring`, `php-xml`, `php-curl`, `php-zip`, `php-intl`, `php-bcmath`, `php-gd`, وOPcache.
- Composer 2.
- Node.js لبناء ملفات الواجهة أثناء النشر فقط.
- MySQL 8.
- Redis 7 أو أحدث.
- Supervisor.
- Cron إذا لم يكن `schedule:work` تحت Supervisor.

## 3. إعدادات البيئة الأساسية

يجب ضبط القيم التالية في `.env` على خادم الإنتاج، مع استخدام كلمات مرور ومفاتيح حقيقية وعدم نسخ القيم الافتراضية:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cashier.example.com
APP_TIMEZONE=Africa/Cairo

QUEUE_CONNECTION=redis
QUEUE_AFTER_COMMIT=true
REDIS_QUEUE_RETRY_AFTER=1800
REDIS_QUEUE_BLOCK_FOR=5

CACHE_STORE=redis
SESSION_DRIVER=redis
SESSION_CONNECTION=default

REDIS_CLIENT=phpredis
REDIS_HOST=10.0.0.20
REDIS_PORT=6379
REDIS_PASSWORD=CHANGE_TO_A_LONG_RANDOM_PASSWORD

BROADCAST_CONNECTION=reverb
REVERB_SCALING_ENABLED=true
REVERB_HOST=ws.cashier.example.com
REVERB_PORT=443
REVERB_SCHEME=https
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080
REVERB_ALLOWED_ORIGINS=https://cashier.example.com,https://*.cashier.example.com

EDGE_REQUIRE_REQUEST_SIGNATURES=true
EDGE_REQUIRE_TLS=true
EDGE_PROCESS_EVENTS_INLINE=false
EDGE_MAX_SYNC_BATCH_SIZE=100
EDGE_SIGNATURE_TTL_SECONDS=120
```

أنشئ قيم `APP_KEY` و`REVERB_APP_ID` و`REVERB_APP_KEY` و`REVERB_APP_SECRET` و`PLATFORM_API_SECRET` عشوائية وقوية. مفاتيح توقيع كل Edge تُنشأ من النظام ولا تُشارك بين الفروع.

## 4. توزيع الـQueue Workers

ملف الإنتاج [supervisord.conf](../docker/production/supervisord.conf) أصبح يشغّل:

- `4` Workers لطابور `edge-sync`: أولوية قصوى لأحداث الأوردرات والمزامنة.
- `2` Workers لطابور `default`: الرسائل والأعمال العامة.
- `1` Worker لطابور `tenant-provisioning`: إنشاء قواعد التينتات وترحيلاتها بعيدًا عن الأوردرات.

إجمالي البداية هو `7 Queue Workers` على كل Application Server. Redis يوزع كل Job تلقائيًا على أول Worker متاح، ولا ينفذ Workerان نفس الـJob. قفل الـaggregate يمنع تنفيذ حدثين متعارضين لنفس الأوردر في الوقت نفسه، بينما يسمح لأوردرات مختلفة أن تعمل بالتوازي.

عند زيادة الحمل، زِد `numprocs` في مجموعة `queue-edge-sync` تدريجيًا: `4` ثم `8` ثم `12`، بعد مراقبة CPU وذاكرة PHP واتصالات MySQL وزمن انتظار الطابور. لا تزِد Workers عشوائيًا إذا كانت قاعدة البيانات هي الاختناق.

لتطبيق تغييرات Supervisor على تثبيت غير Docker:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl restart queue-edge-sync:*
sudo supervisorctl restart queue-default:*
sudo supervisorctl restart queue-tenant-provisioning:*
sudo supervisorctl status
```

أثناء كل عملية نشر، أعد تشغيل الـWorkers تدريجيًا حتى يحمّلوا الكود الجديد:

```bash
php artisan queue:restart
```

## 5. Redis

- استخدم Redis خاصًا بالشبكة الداخلية مع Password وFirewall.
- فعّل AOF (`appendonly yes`) مع سياسة مناسبة مثل `appendfsync everysec` إذا كان Redis غير مُدار.
- امنع Eviction للـQueue؛ الأفضل فصل Cache في Redis Database/Instance عن Queue عند الحمل الكبير.
- راقب الذاكرة و`blocked_clients` و`evicted_keys` وعمق كل Queue.
- في الإنتاج عالي التوفر استخدم Redis Sentinel/Cluster أو خدمة مُدارة تدعم Failover.

## 6. MySQL والـMulti-Tenant

- كل Tenant له قاعدة بيانات مستقلة، لكن كل القواعد تشترك في موارد MySQL؛ لذلك راقب CPU وIOPS والـBuffer Pool والاتصالات.
- اضبط `innodb_buffer_pool_size` ليتناسب مع ذاكرة خادم قاعدة البيانات، عادةً 60–70% إذا كان MySQL هو الخدمة الأساسية على الجهاز.
- اجعل `max_connections` أكبر من مجموع PHP-FPM وQueue Workers وأعمال الإدارة، مع هامش أمان، ولا ترفعه بدون حساب الذاكرة.
- فعّل Slow Query Log وراقب الاستعلامات البطيئة والفهارس.
- استخدم مستخدم MySQL بصلاحيات محدودة للتطبيق، ومستخدمًا منفصلًا لعمليات النسخ الاحتياطي.
- لا تفتح المنفذ `3306` للإنترنت؛ اسمح فقط لخوادم التطبيق وشبكة الإدارة.

## 7. Reverb وWebSocket

- شغّل `php artisan reverb:start --host=0.0.0.0 --port=8080` تحت Supervisor أو كخدمة مستقلة.
- وجّه `wss://ws.cashier.example.com` من Nginx/Load Balancer إلى المنفذ الداخلي `8080` مع دعم Upgrade headers ووقت اتصال طويل.
- استخدم Redis Scaling كما هو مضبوط حتى تتبادل عدة نسخ Reverb الرسائل.
- شغّل نسخة Reverb واحدة على كل Application Server خلف Load Balancer عند التوسع الأفقي.
- الـPolling يظل مسارًا احتياطيًا، لكنه لا يغني عن تشغيل Reverb للتنبيه الفوري.

## 8. Nginx وPHP-FPM

- فعّل HTTP/2 أو HTTP/3 وTLS حديثًا.
- حدّد حجم الطلب وtimeouts بما يناسب API، ولا تسمح برفع ملفات ضخمة على مسارات المزامنة.
- اضبط عدد PHP-FPM children وفق الذاكرة الفعلية بعد قياس استهلاك العملية، وليس وفق عدد الأنوية فقط.
- فعّل OPcache في الإنتاج وعطّل إظهار الأخطاء للعميل.
- عند وجود أكثر من Application Server، استخدم Load Balancer مع Health Check؛ الـSessions والـCache في Redis لذلك لا تحتاج Sticky Sessions للـHTTP العادي.

## 9. Firewall والأمان

- افتح للعامة `80/443` فقط، واجعل `80` يعيد التوجيه إلى HTTPS.
- اسمح بـSSH من IP إداري أو VPN فقط.
- MySQL وRedis وReverb الداخلي غير متاحة مباشرة من الإنترنت.
- فعّل Rate Limiting وWAF على الـLoad Balancer عند توفره.
- احتفظ بالأسرار في Secret Manager أو Environment آمن، ولا تضع `.env` في Git.
- مزامنة Edge تستخدم HTTPS بالإضافة إلى Bearer Token وتوقيع HMAC وTimestamp وNonce لمنع العبث وإعادة تشغيل الطلبات.

## 10. خطوات النشر

```bash
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan migrate --force --no-interaction
php artisan tenants:migrate --force --no-interaction
php artisan optimize
php artisan storage:link
php artisan queue:restart
```

نفّذ الترحيلات أولًا على نسخة Stage واحتفظ بنسخة احتياطية قبل ترحيلات الإنتاج. تأكد أن مستخدم `www-data` يملك الكتابة في `storage` و`bootstrap/cache` فقط.

## 11. المراقبة والتنبيهات

يجب إنشاء تنبيه عند:

- ازدياد انتظار `edge-sync` عن 10 ثوانٍ بصورة مستمرة.
- وجود Failed Jobs أو زيادة معدل إعادة المحاولة.
- توقف أي Worker أو Scheduler أو Reverb.
- وصول CPU إلى 80% أو الذاكرة إلى 85% لفترة مستمرة.
- ارتفاع اتصالات MySQL إلى 80% من `max_connections`.
- وجود Redis evictions أو نفاد الذاكرة.
- ارتفاع زمن API p95 أو p99 أو زيادة أخطاء 5xx.
- تحول Edge إلى Offline أو ازدياد Sync Backlog/Sync Lag.

أوامر الفحص السريع:

```bash
sudo supervisorctl status
php artisan queue:failed
php artisan schedule:list
redis-cli -a "$REDIS_PASSWORD" LLEN queues:edge-sync
redis-cli -a "$REDIS_PASSWORD" LLEN queues:default
mysqladmin status
```

## 12. النسخ الاحتياطي والتعافي

- نسخة يومية كاملة لكل قواعد التينتات والقاعدة المركزية، مع نسخ Incremental/Binlog حسب هدف الاستعادة.
- تخزين نسخة خارج نفس السيرفر والمنطقة، مع تشفيرها.
- تحديد RPO وRTO قبل الإطلاق.
- اختبار استعادة Tenant واحد واختبار استعادة كاملة دوريًا؛ وجود Backup بدون اختبار Restore غير كافٍ.

## 13. اختبار الحمل قبل الإطلاق

لا يُعتمد رقم ثابت للطلبات في الثانية من مواصفات السيرفر وحدها. نفّذ اختبارًا تدريجيًا على Stage بنفس بنية الإنتاج:

1. 50 اتصالًا متزامنًا ثم 100 ثم 250 ثم 500.
2. خليط من إنشاء الطلبات، Edge push/pull، heartbeat، KDS، والتقارير الخفيفة.
3. راقب زمن API وQueue Lag وMySQL وRedis وعدم تكرار الطلبات.
4. يجب أن تبقى استجابة استقبال المزامنة سريعة لأن المعالجة الثقيلة تتم داخل Queue.
5. زِد Workers أو Application Servers بناءً على الاختناق المقاس، ثم أعد الاختبار.

معيار القبول المقترح: لا فقد أو تكرار للأحداث، لا أخطاء 5xx مستمرة، Queue Lag ضمن الحد التشغيلي، واستمرار وصول التنبيهات الفورية مع نجاح Polling الاحتياطي عند إعادة تشغيل Reverb.
